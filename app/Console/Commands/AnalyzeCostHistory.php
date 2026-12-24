<?php
// app/Console/Commands/AnalyzeCostHistory.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\OrderDetail;
use Carbon\Carbon;

class AnalyzeCostHistory extends Command
{
    protected $signature = 'orders:analyze-cost-history
                            {--months=24 : Analizar cambios en los últimos N meses}
                            {--export : Exportar resultado a CSV}
                            {--product= : ID específico de producto}';

    protected $description = 'Analiza el historial de cambios de cost_unit para decidir si el backfill es seguro';

    public function handle()
    {
        $months = (int) $this->option('months');
        $export = $this->option('export');
        $productId = $this->option('product');

        $since = now()->subMonths($months);

        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("  📊 Análisis de historial de cost_unit");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("  Período analizado: últimos {$months} meses");
        $this->line("  Fecha inicio: " . $since->format('Y-m-d'));
        $this->line("  Fecha fin:    " . now()->format('Y-m-d'));
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        // ============================================
        // 1. CAMBIOS EN AUDIT LOG
        // ============================================
        $query = AuditLog::where('model_type', 'App\Models\Product')
            ->where('action', 'updated')
            ->where('created_at', '>=', $since);

        if ($productId) {
            $query->where('model_id', $productId);
        }

        $logs = $query->orderBy('created_at')->get();

        $this->newLine();
        $this->info("📝 Total de actualizaciones de productos: {$logs->count()}");

        // Filtrar solo los que cambiaron cost_unit
        $costChanges = $logs->filter(function ($log) {
            $oldCost = $log->old_values['cost_unit'] ?? null;
            $newCost = $log->new_values['cost_unit'] ?? null;
            return $oldCost !== null && $newCost !== null && (float)$oldCost !== (float)$newCost;
        });

        $this->info("💰 Actualizaciones que cambiaron cost_unit: {$costChanges->count()}");

        if ($costChanges->isEmpty()) {
            $this->newLine();
            $this->info("✅ ¡Excelente! Ningún cost_unit ha cambiado en el período analizado.");
            $this->info("   → BACKFILL ES SEGURO (costo actual = costo histórico)");
            return Command::SUCCESS;
        }

        // ============================================
        // 2. PRODUCTOS AFECTADOS
        // ============================================
        $affectedProductIds = $costChanges->pluck('model_id')->unique();
        $affectedCount = $affectedProductIds->count();
        $totalProducts = Product::count();

        $this->newLine();
        $this->info("📦 Productos con cost_unit cambiado: {$affectedCount} de {$totalProducts}");

        // ============================================
        // 3. IMPACTO EN ÓRDENES EXISTENTES
        // ============================================
        $this->newLine();
        $this->info("🔍 Impacto potencial en órdenes existentes:");

        // Órdenes afectadas por esos cambios
        $affectedOrders = OrderDetail::whereIn('product_id', $affectedProductIds)
            ->whereNull('cost_unit') // solo las que se van a backfillear
            ->count();

        $this->line("  Órdenes sin costo (a backfillear) con productos afectados: {$affectedOrders}");

        // ============================================
        // 4. ANÁLISIS DE MAGNITUD DEL CAMBIO
        // ============================================
        $this->newLine();
        $this->info("📊 Magnitud de los cambios por producto (top 20):");

        // Agrupar cambios por producto
        $changesByProduct = $costChanges->groupBy('model_id');

        $rows = [];
        foreach ($changesByProduct->take(20) as $prodId => $changes) {
            $product = Product::find($prodId);
            if (!$product) continue;

            $firstCost = (float) ($changes->first()->old_values['cost_unit'] ?? 0);
            $lastCost = (float) $product->cost_unit;

            $changePct = $firstCost > 0
                ? (($lastCost - $firstCost) / $firstCost) * 100
                : 0;

            $rows[] = [
                $prodId,
                substr($product->name, 0, 35),
                count($changes),
                '$' . number_format($firstCost, 2),
                '$' . number_format($lastCost, 2),
                ($changePct >= 0 ? '+' : '') . number_format($changePct, 1) . '%',
            ];
        }

        $this->table(
            ['ID', 'Producto', 'Cambios', 'Costo Inicial', 'Costo Actual', 'Variación'],
            $rows
        );

        if ($changesByProduct->count() > 20) {
            $this->line("  <fg=gray>... y " . ($changesByProduct->count() - 20) . " productos más</>");
        }

        // ============================================
        // 5. ESTIMAR ERROR DEL BACKFILL
        // ============================================
        $this->newLine();
        $this->info("⚠️  Estimación de error si haces backfill:");

        // Total de órdenes a backfillear
        $allOrders = OrderDetail::whereNull('cost_unit')
            ->where('quantity', '>', 0)
            ->get();

        $totalOrders = $allOrders->count();
        $safeOrders = $allOrders->whereNotIn('product_id', $affectedProductIds)->count();
        $riskyOrders = $totalOrders - $safeOrders;

        $safePct = $totalOrders > 0 ? ($safeOrders / $totalOrders) * 100 : 0;

        $this->line("  Total de órdenes a backfillear:  {$totalOrders}");
        $this->line("  ✅ Seguras (costo no cambió):     {$safeOrders} ({$safePct}%)");
        $this->line("  ⚠️  Riesgo (costo cambió):        {$riskyOrders}");

        // ============================================
        // 6. RECOMENDACIÓN
        // ============================================
        $this->newLine();
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("  📋 RECOMENDACIÓN");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        if ($riskyOrders === 0) {
            $this->info("  ✅ BACKFILL TOTAL SEGURO");
            $this->line("  → Ningún producto cambió de cost_unit");
            $this->line("  → Ejecuta: php artisan orders:backfill-costs");
        } elseif ($safePct >= 90) {
            $this->info("  ✅ BACKFILL MAYORITARIAMENTE SEGURO");
            $this->line("  → 90%+ de las órdenes no tienen riesgo");
            $this->line("  → Ejecuta: php artisan orders:backfill-costs-safe");
            $this->line("  → O revisa los {$riskyOrders} casos riesgosos manualmente");
        } elseif ($safePct >= 60) {
            $this->warn("  ⚠️  BACKFILL PARCIALMENTE SEGURO");
            $this->line("  → Solo " . number_format($safePct, 0) . "% de las órdenes son seguras");
            $this->line("  → Recomendado: backfill selectivo con --days=60");
            $this->line("  → Ejecuta: php artisan orders:backfill-costs-safe --days=60");
        } else {
            $this->error("  ❌ BACKFILL NO RECOMENDADO");
            $this->line("  → Muchos costos cambiaron");
            $this->line("  → El backfill introducirá error en el histórico");
            $this->line("  → Recomendado: dejar NULL y usar ratio como fallback");
        }

        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        // ============================================
        // 7. EXPORT OPCIONAL A CSV
        // ============================================
        if ($export) {
            $this->exportToCsv($costChanges, $affectedProductIds);
        }

        return Command::SUCCESS;
    }

    protected function exportToCsv($costChanges, $affectedProductIds)
    {
        $filename = 'cost_history_analysis_' . now()->format('Ymd_His') . '.csv';
        $path = storage_path("app/{$filename}");

        $fp = fopen($path, 'w');
        fwrite($fp, "\xEF\xBB\xBF"); // BOM UTF-8

        fputcsv($fp, [
            'product_id', 'product_name', 'sku',
            'fecha_cambio', 'costo_anterior', 'costo_nuevo',
            'variacion_pct', 'usuario', 'ordenes_afectadas'
        ]);

        foreach ($costChanges as $log) {
            $product = Product::find($log->model_id);
            if (!$product) continue;

            $oldCost = (float) ($log->old_values['cost_unit'] ?? 0);
            $newCost = (float) ($log->new_values['cost_unit'] ?? 0);
            $changePct = $oldCost > 0 ? (($newCost - $oldCost) / $oldCost) * 100 : 0;

            // Órdenes afectadas por este cambio (creadas ANTES del cambio)
            $affectedOrders = OrderDetail::where('product_id', $log->model_id)
                ->whereNull('cost_unit')
                ->whereHas('order', function ($q) use ($log) {
                    $q->where('created_at', '<', $log->created_at);
                })
                ->count();

            fputcsv($fp, [
                $log->model_id,
                $product->name,
                $product->sku ?? '',
                $log->created_at->format('Y-m-d H:i:s'),
                number_format($oldCost, 2, '.', ''),
                number_format($newCost, 2, '.', ''),
                number_format($changePct, 1, '.', ''),
                $log->user->name ?? 'Sistema',
                $affectedOrders,
            ]);
        }

        fclose($fp);

        $this->newLine();
        $this->info("📥 CSV exportado: {$path}");
    }
}
