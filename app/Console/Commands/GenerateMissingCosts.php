<?php
// app/Console/Commands/GenerateMissingCosts.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class GenerateMissingCosts extends Command
{
    protected $signature = 'products:generate-missing-costs
                            {--mode=margin : Interpretación: margin (margen) | percentage (% del precio)}
                            {--rate=15 : Valor del margen o porcentaje (0-100)}
                            {--dry-run : Solo mostrar sin aplicar}
                            {--force : Omitir confirmación}';

    protected $description = 'Genera cost_unit para productos que lo tengan en 0, basándose en list_price';

    public function handle()
    {
        $mode = strtolower($this->option('mode'));
        $rate = (float) $this->option('rate');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        // ---- Validaciones ----
        if (!in_array($mode, ['margin', 'percentage'])) {
            $this->error('❌ El modo debe ser "margin" o "percentage"');
            return Command::FAILURE;
        }

        if ($rate <= 0 || $rate >= 100) {
            $this->error('❌ El rate debe estar entre 0 y 100 (exclusivo)');
            return Command::FAILURE;
        }

        // ---- Query: productos sin costo ----
        $products = Product::where(function ($q) {
                $q->whereNull('cost_unit')->orWhere('cost_unit', '<=', 0);
            })
            ->where('list_price', '>', 0)
            ->orderBy('name')
            ->get();

        if ($products->isEmpty()) {
            $this->info('✅ No hay productos con cost_unit pendiente y list_price > 0');
            return Command::SUCCESS;
        }

        // ---- Función de cálculo ----
        $calculateCost = function ($listPrice) use ($mode, $rate) {
            if ($mode === 'percentage') {
                // cost = price × (rate / 100)
                return round($listPrice * ($rate / 100), 2);
            }
            // mode = margin: cost = price × (1 - rate/100)
            return round($listPrice * (1 - $rate / 100), 2);
        };

        // ---- Resumen de configuración ----
        $this->newLine();
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('  📋 Generar cost_unit faltantes');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("  Modo:     <fg=cyan>{$mode}</>");
        $this->line("  Rate:     <fg=cyan>{$rate}%</>");

        if ($mode === 'percentage') {
            $marginResult = 100 - $rate;
            $this->line("  Fórmula:  cost = list_price × " . ($rate / 100));
            $this->line("  Margen resultante: <fg=yellow>{$marginResult}%</>");
        } else {
            $factor = (100 - $rate) / 100;
            $this->line("  Fórmula:  cost = list_price × " . $factor);
            $this->line("  Margen resultante: <fg=yellow>{$rate}%</>");
        }

        $this->line("  Productos a actualizar: <fg=yellow>" . $products->count() . "</>");
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // ---- Preview (top 20) ----
        $this->newLine();
        $rows = [];

        foreach ($products->take(20) as $p) {
            $listPrice = (float) $p->list_price;
            $newCost = $calculateCost($listPrice);
            $margin = $listPrice > 0 ? (($listPrice - $newCost) / $listPrice) * 100 : 0;

            $rows[] = [
                $p->id,
                substr($p->name, 0, 45),
                '$' . number_format($listPrice, 2),
                '$' . number_format($newCost, 2),
                number_format($margin, 1) . '%',
            ];
        }

        $this->table(
            ['ID', 'Producto', 'Precio', 'Costo Nuevo', 'Margen'],
            $rows
        );

        if ($products->count() > 20) {
            $this->line("  <fg=gray>... y " . ($products->count() - 20) . " productos más</>");
        }

        $this->newLine();

        // ---- Dry run ----
        if ($dryRun) {
            $this->warn('🔍 DRY RUN — no se aplicaron cambios');
            $this->comment('   Ejecuta sin --dry-run para aplicar');
            return Command::SUCCESS;
        }

        // ---- Confirmación ----
        if (!$force && !$this->confirm("¿Aplicar cambios a {$products->count()} productos?", true)) {
            $this->info('❌ Cancelado');
            return Command::SUCCESS;
        }

        // ---- Aplicar ----
        $this->newLine();
        $this->info('⏳ Actualizando...');

        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        $updated = 0;
        $errors = [];

        foreach ($products as $product) {
            try {
                $newCost = $calculateCost((float) $product->list_price);
                $product->update(['cost_unit' => $newCost]);
                $updated++;
            } catch (\Exception $e) {
                $errors[] = "ID {$product->id}: " . $e->getMessage();
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // ---- Resultado ----
        $this->info("✅ Actualizados: <fg=green>{$updated}</>");

        if (!empty($errors)) {
            $this->error("❌ Errores: " . count($errors));
            foreach ($errors as $e) {
                $this->line("   - {$e}");
            }
        }

        $this->newLine();
        $this->comment('💡 Siguiente paso:');
        $this->comment('   php artisan cache:clear');
        $this->comment('   Y en el dashboard hacer clic en 🔄 o recargar la página');

        return Command::SUCCESS;
    }
}
