<?php
// app/Console/Commands/BackfillOrderDetailCosts.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderDetail;
use App\Models\AuditLog;
use Carbon\Carbon;

class BackfillOrderDetailCosts extends Command
{
    protected $signature = 'orders:backfill-costs
                            {--dry-run}
                            {--skip-risky : Saltar órdenes cuyos productos cambiaron de costo}
                            {--days= : Solo órdenes de los últimos N días}';

    protected $description = 'Rellena cost_unit y cost_total en order_details existentes';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $skipRisky = $this->option('skip-risky');
        $days = $this->option('days');

        $query = OrderDetail::whereNull('cost_unit')
            ->where('quantity', '>', 0)
            ->with(['product', 'order']);

        if ($days) {
            $query->whereHas('order', function ($q) use ($days) {
                $q->where('created_at', '>=', now()->subDays((int) $days));
            });
        }

        $details = $query->get();

        if ($details->isEmpty()) {
            $this->info("✅ No hay order_details sin costo");
            return Command::SUCCESS;
        }

        $this->info("📋 Procesando {$details->count()} order_details...");

        // Si --skip-risky, identificar productos que cambiaron de costo
        $riskyProductIds = [];
        if ($skipRisky) {
            $this->line("🔍 Identificando productos con cambios de costo...");
            $riskyProductIds = AuditLog::where('model_type', 'App\Models\Product')
                ->where('action', 'updated')
                ->where('created_at', '>=', now()->subYears(2))
                ->get()
                ->filter(function ($log) {
                    $old = $log->old_values['cost_unit'] ?? null;
                    $new = $log->new_values['cost_unit'] ?? null;
                    return $old !== null && $new !== null && (float)$old !== (float)$new;
                })
                ->pluck('model_id')
                ->unique()
                ->toArray();

            $this->line("   → {$riskyProductIds} productos con cambios (se saltarán)");
        }

        $toUpdate = [];
        $skipped = 0;
        $noCost = 0;

        foreach ($details as $detail) {
            $product = $detail->product;
            if (!$product) continue;

            $costUnit = (float) ($product->cost_unit ?? 0);

            // Regla 1: no backfillear si costo es 0 (los 247 productos)
            if ($costUnit <= 0) {
                $noCost++;
                continue;
            }

            // Regla 2: no backfillear si cost >= price (datos sospechosos)
            $listPrice = (float) ($product->list_price ?? 0);
            if ($listPrice > 0 && $costUnit >= $listPrice) {
                $skipped++;
                continue;
            }

            // Regla 3: si --skip-risky, saltar productos que cambiaron
            if ($skipRisky && in_array($product->id, $riskyProductIds)) {
                $skipped++;
                continue;
            }

            $toUpdate[] = [
                'detail' => $detail,
                'cost_unit' => $costUnit,
                'cost_total' => $detail->quantity * $costUnit,
            ];
        }

        $this->newLine();
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("  📊 Resumen");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("  A actualizar:       " . count($toUpdate));
        $this->line("  Sin costo válido:   {$noCost} (quedan NULL)");
        $this->line("  Saltados (riesgo):  {$skipped} (quedan NULL)");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        if ($dryRun) {
            $this->warn("🔍 DRY RUN — no se aplican cambios");
            return Command::SUCCESS;
        }

        if (empty($toUpdate)) {
            $this->info("✅ Nada que actualizar");
            return Command::SUCCESS;
        }

        if (!$this->confirm("¿Aplicar cambios a " . count($toUpdate) . " detalles?", true)) {
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar(count($toUpdate));
        $bar->start();

        $updated = 0;
        foreach ($toUpdate as $item) {
            $item['detail']->update([
                'cost_unit'  => $item['cost_unit'],
                'cost_total' => $item['cost_total'],
            ]);
            $updated++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ Actualizados: {$updated}");

        return Command::SUCCESS;
    }
}
