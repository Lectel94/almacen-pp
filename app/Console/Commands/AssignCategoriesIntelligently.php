<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class AssignCategoriesIntelligently extends Command
{
    protected $signature = 'products:assign-categories-intelligent';
    protected $description = 'Asigna categorías inteligentemente basado en el nombre del producto';

    // Mapeo optimizado basado en los productos reales
    protected $categoryKeywords = [
        'Despensa y Abarrotes' => [
            'aceite', 'arroz', 'azúcar', 'sal', 'harina', 'pasta', 'fideo', 'atún', 'sardina',
            'conserva', 'legumbre', 'lenteja', 'garbanzo', 'frijol', 'poroto', 'cereal', 'avena',
            'café', 'té', 'yerba', 'condimento', 'especia', 'salsa', 'mayonesa', 'mostaza', 'ketchup',
            'vinagre', 'caldo', 'cubo', 'sopas', 'pure', 'despensa', 'abarrote', 'granos', 'leguminosa',
            'chicharos', 'maíz', 'soya', 'habichuela', 'guandú', 'bijol', 'sazón', 'adobo', 'pimienta',
            'orégano', 'comino', 'curcuma', 'paprika', 'pimentón', 'canela', 'anís', 'clavo', 'achiote',
            'tomillo', 'romero', 'albahaca', 'perejil', 'cilantro', 'laurel', 'jengibre', 'cúrcuma',
            'macarrón', 'spaghetti', 'codito', 'fideo', 'rigatoni', 'lasaña', 'tallarín', 'canelón'
        ],

        'Snacks y Confituras' => [
            'chocolate', 'dulce', 'caramelo', 'galleta', 'snack', 'papas', 'chips', 'mani', 'cacahuate',
            'fruta seca', 'nuez', 'almendra', 'confitura', 'goma', 'chicle', 'gomita', 'paleta', 'chupetin',
            'helado', 'postre', 'pastel', 'torta', 'bizcocho', 'dulcería', 'golosina', 'chuchería',
            'pretzel', 'rosquilla', 'barra', 'cheetos', 'doritos', 'ruffles', 'wafer', 'turrón',
            'bombón', 'bonbon', 'chupachupa', 'merengue', 'merenguito', 'rosquita', 'croqueta',
            'alfajor', 'brownie', 'cupcake', 'donut', 'muffin', 'panque', 'pastelillo', 'empanada',
            'alcapurria', 'sorullo', 'tequeño', 'chicharrita', 'fritura', 'tostón', 'toston', 'yuquita'
        ],

        'Bebidas' => [
            'agua', 'refresco', 'gaseosa', 'jugo', 'néctar', 'bebida', 'energética', 'isotónica',
            'cerveza', 'vino', 'licor', 'ron', 'whisky', 'vodka', 'tequila', 'café', 'té', 'infusión',
            'leche', 'batido', 'malteada', 'smoothie', 'zumos', 'jugos', 'soda', 'cola', 'pepsi',
            'coca', 'fanta', 'sprite', 'seven', 'powerade', 'gatorade', 'red bull', 'monster',
            'malta', 'materva', 'jupiña', 'ironbeer', 'piñita', 'kola', 'champagne', 'sunchy',
            'taoro', 'goliath', 'zuko', 'atole', 'zumo', 'coctel', 'cocktail', 'ponche', 'sangría'
        ],

        'Jamones y Chorizos' => [
            'jamón', 'jamona', 'jamónada', 'chorizo', 'salchicha', 'salchichón', 'mortadela', 'tocino', 'panceta', 'beicon',
            'embutido', 'fiambre', 'queso', 'lácteo', 'yogur', 'crema', 'mantequilla', 'embutidos',
            'carnicería', 'charcutería', 'salame', 'salami', 'butifarra', 'longaniza', 'morcilla', 'prosciutto',
            'peperoni', 'pancetta', 'jamoncillo', 'hot dog', 'perro caliente', 'hamburguesa', 'hamburguesas',
            'chistorra', 'cantimpalo', 'lomo', 'costilla', 'chuleta', 'bistec', 'carne', 'res', 'cerdo',
            'pollo', 'ternera', 'cordero', 'conejo', 'hígado', 'riñón', 'molleja', 'menudo', 'callos'
        ],

        'Frutas y Vegetales Frescos' => [
            'fruta', 'manzana', 'plátano', 'banana', 'naranja', 'limón', 'pera', 'uva', 'sandía', 'melón',
            'fresa', 'frutilla', 'piña', 'mango', 'papaya', 'vegetal', 'verdura', 'lechuga', 'tomate',
            'cebolla', 'papa', 'patata', 'zanahoria', 'brócoli', 'coliflor', 'espinaca', 'acelga',
            'pimiento', 'chile', 'ají', 'pepino', 'calabacín', 'berenjena', 'lima', 'kiwi', 'durazno', 'melocotón',
            'aguacate', 'palta', 'apio', 'perejil', 'cilantro', 'cebollín', 'cebolla', 'ajo', 'jitomate',
            'guayaba', 'guanábana', 'maracuyá', 'tamarindo', 'mamey', 'anon', 'ciruela', 'guineo',
            'malanga', 'yuca', 'ñame', 'ocumo', 'batata', 'boniato', 'quimbombo', 'okra', 'auyama',
            'calabaza', 'habichuela', 'guisante', 'arveja', 'col', 'repollo', 'rábano', 'remolacha'
        ],

        'Perfumes Arabes' => [
            'perfume', 'árabe', 'arabes', 'arab', 'oud', 'bakhoor', 'incienso', 'ambar', 'musk', 'attar',
            'esencia', 'fragancia', 'colonia', 'perfumería', 'aceite esencial', 'bakhur', 'madhani',
            'oriental', 'oudh', 'bukhoor', 'perfume árabe', 'esencia árabe', 'al jamal', 'ameerat',
            'arabia', 'asad', 'delilah', 'espada', 'graff', 'isurrection', 'lail', 'maleki', 'mandarin',
            'melina', 'melissa', 'millonario', 'royce', 'spirit', 'tharwah', 'trillion', 'yara', 'khamrah',
            'torre burj', 'victorioso', 'profumo', 'club de nuit', 'salvo', 'como moiselle', 'genius'
        ],

        'Hogar y Limpieza' => [
            'limpieza', 'detergente', 'jabón', 'lavavajillas', 'limpiavidrios', 'desinfectante',
            'cloro', 'lejía', 'suavizante', 'ambientador', 'insecticida', 'trapo', 'esponja',
            'escoba', 'recogedor', 'basura', 'bolsa', 'papel', 'higiénico', 'toalla', 'servilleta',
            'paño', 'cera', 'lustre', 'limpiador', 'desengrasante', 'quitamanchas', 'pisos',
            'limpia pisos', 'limpia muebles', 'limpia baño', 'limpia cocina', 'lavandina', 'mistolin',
            'suavitel', 'oasis', 'roma', 'foca', 'natu', 'desengrasante', 'doctor mecánico', 'arañ',
            'fraza', 'mosquitero', 'llimpieza', 'desodorante ambiental', 'aromatizante'
        ],

        'Conservas y Enlatados' => [
            'enlatado', 'conserva', 'lata', 'atún', 'sardina', 'maíz', 'choclo', 'arveja', 'guisante',
            'champiñón', 'aceituna', 'pickle', 'encurtido', 'espárrago', 'pimiento', 'tomate', 'frito',
            'salsa', 'fruta en almíbar', 'durazno en lata', 'piña en lata', 'conservas', 'envasado',
            'alimento enlatado', 'anchoas', 'bonito', 'calamar', 'mejillón', 'ostra', 'almeja', 'berberecho',
            'fabada', 'garbanzo', 'lenteja', 'judía', 'haba', 'guisantes', 'zanahoria', 'remolacha',
            'pimiento', 'alcachofa', 'espárrago', 'champiñón', 'seta', 'hongos'
        ],

        'Panes, Galletas y Pasteles' => [
            'pan', 'galleta', 'pastel', 'torta', 'bizcocho', 'bollo', 'rollo', 'baguette',
            'croissant', 'donut', 'dona', 'magdalena', 'muffin', 'cupcake', 'brownie',
            'cookie', 'biscocho', 'rosquilla', 'empanada', 'pastelería', 'panadería',
            'hojaldre', 'masa', 'dulce', 'postre', 'panecillo', 'pan dulce', 'concha',
            'cuernito', 'bolillo', 'teleras', 'pan integral', 'pan de molde', 'pan rallado',
            'pan sasonado', 'pan de barra', 'pan media noche', 'pan buns', 'pan suave',
            'pan de bolita', 'palitroque', 'pellitroque', 'polvorón', 'tortica', 'marquesita',
            'brazo gitano', 'capuchino', 'flan', 'pudín', 'quesillo', 'tres leches',
            'cuatro leches', 'merengue', 'natilla', 'caké', 'keque', 'keke', 'bizcochuelo'
        ],

        'Lacteos y Quesos' => [
            'leche', 'queso', 'yogur', 'yogurt', 'crema', 'mantequilla', 'margarina',
            'nata', 'cuajada', 'requesón', 'ricotta', 'parmesano', 'cheddar', 'mozzarella',
            'gouda', 'edam', 'manchego', 'feta', 'provolone', 'lácteo', 'derivado lácteo',
            'yogourt', 'leche condensada', 'leche evaporada', 'crema de leche', 'natilla',
            'dulce de leche', 'lechera', 'leche en polvo', 'leche entera', 'leche descremada',
            'queso fresco', 'queso blanco', 'queso amarillo', 'queso crema', 'queso cottage',
            'queso ricotta', 'queso parmesano rallado', 'queso mozzarella rallado', 'queso costeño',
            'queso llanero', 'queso panela', 'queso para freír', 'queso oaxaca', 'queso guayanés'
        ],

        'Alimentos Congelados' => [
            'congelado', 'helado', 'pizza', 'hamburguesa', 'lasaña', 'canelón', 'empanada',
            'papas fritas', 'verdura congelada', 'fruta congelada', 'marisco congelado',
            'pescado congelado', 'carne congelada', 'pollo congelado', 'verduras congeladas',
            'comida preparada', 'precocinado', 'frozen', 'helados', 'nieve', 'sorbete',
            'croqueta', 'alcapurria', 'pastelillo', 'empanadilla', 'taco', 'burrito',
            'arepa', 'cachapa', 'tequeño', 'yuquita', 'tostón', 'plátano maduro', 'yuca',
            'malanga', 'ñame', 'vianda', 'sancocho', 'ajiaco', 'sopa', 'caldo'
        ],

        'Perfumes Cubanos' => [
            'perfume cubano', 'cuba', 'habana', 'habanera', 'tabaco', 'cubano', 'fragancia cubana',
            'colonia cubana', 'esencia cubana', 'perfume de cuba', 'cuban perfume', 'habana club',
            'suchel', 'alicia', 'blue moon', 'camerata', 'mariposa', 'veguero', 'element',
            'danza', 'un toque', 'violeta', 'habanera', 'tabaco cubano', 'cohiba', 'montecristo',
            'romeo', 'julieta', 'partagás', 'punch', 'hoyo', 'rey del mundo', 'trinidad', 'vegas'
        ],

        'Higiene Personal' => [
            'shampoo', 'champú', 'acondicionador', 'jabón', 'gel', 'ducha', 'desodorante',
            'crema', 'corporal', 'facial', 'protector solar', 'bronceador', 'maquillaje',
            'rimel', 'labial', 'pintalabios', 'toallita', 'húmeda', 'pañal', 'tampón',
            'toalla sanitaria', 'cepillo', 'dental', 'pasta', 'dental', 'hilo dental',
            'enjuague bucal', 'cuchilla', 'afeitar', 'maquinilla', 'rasuradora', 'talco',
            'algodón', 'hisopo', 'desmaquillante', 'tónico', 'serum', 'humectante', 'hidratante',
            'colgate', 'dove', 'nivea', 'gillete', 'heno de pravia', 'irish spring', 'tinte',
            'tintura', 'decoloración', 'peróxido', 'keratina', 'botox', 'skala', 'kachita',
            'depilador', 'crema depiladora', 'jabón íntimo', 'protector diario', 'toalla femenina'
        ]
    ];

    public function handle()
    {
        $this->info('Iniciando asignación inteligente de categorías...');

        // 1. Crear/verificar categorías en la BD
        $this->info('Creando/verificando categorías en la base de datos...');

        $categories = [];
        foreach (array_keys($this->categoryKeywords) as $categoryName) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['name' => $categoryName]
            );
            $categories[$categoryName] = $category;
            $this->line("Categoría: {$categoryName} (ID: {$category->id})");
        }

        // 2. Procesar productos
        $products = Product::with('category')->get();
        $totalProducts = $products->count();

        $this->info("Total de productos a procesar: {$totalProducts}");

        $assignedCount = 0;
        $unchangedCount = 0;
        $noMatchCount = 0;
        $nullAssignedCount = 0;

        $this->newLine();
        $this->info("Procesando productos...");

        // Crear barra de progreso
        $bar = $this->output->createProgressBar($totalProducts);
        $bar->start();

        // Para guardar estadísticas detalladas
        $categoryStats = array_fill_keys(array_keys($this->categoryKeywords), 0);
        $unmatchedProducts = [];

        foreach ($products as $product) {
            $productName = Str::lower($product->name);
            $category = $this->findCategoryByProductName($productName);

            if ($category) {
                $newCategoryId = $categories[$category]->id;
                $categoryStats[$category]++;

                if ($product->category_id != $newCategoryId) {
                    $product->category_id = $newCategoryId;
                    $product->save();
                    $assignedCount++;
                } else {
                    $unchangedCount++;
                }
            } else {
                // NO asignar ninguna categoría si no hay coincidencia
                if (!is_null($product->category_id)) {
                    $product->category_id = null;
                    $product->save();
                    $nullAssignedCount++;
                    $unmatchedProducts[] = $product->name;
                } else {
                    $noMatchCount++;
                }
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);
        $this->info("✅ Proceso completado!");
        $this->info("📊 Resumen:");
        $this->info("   ✅ Productos con nueva categoría asignada: {$assignedCount}");
        $this->info("   🔄 Productos que mantuvieron su categoría: {$unchangedCount}");
        $this->info("   🗑️  Productos con categoría removida (sin coincidencia): {$nullAssignedCount}");
        $this->info("   ❓ Productos ya sin categoría (sin coincidencia): {$noMatchCount}");

        // Mostrar distribución por categoría
        $this->newLine();
        $this->info("📈 Distribución por categoría:");
        arsort($categoryStats);
        foreach ($categoryStats as $category => $count) {
            if ($count > 0) {
                $percentage = round(($count / $totalProducts) * 100, 1);
                $this->line("   {$category}: {$count} productos ({$percentage}%)");
            }
        }

        // Mostrar algunos ejemplos de asignaciones
        $this->newLine();
        $this->info("🔍 Ejemplos de asignaciones:");
        $sampleProducts = Product::with('category')
            ->whereNotNull('category_id')
            ->inRandomOrder()
            ->limit(10)
            ->get();

        foreach ($sampleProducts as $sample) {
            $this->line("   '{$sample->name}' → {$sample->category->name}");
        }

        // Mostrar algunos productos sin categoría
        $this->newLine();
        $this->info("⚠️  Algunos productos sin categoría (para revisión manual):");

        $nullProducts = Product::whereNull('category_id')
            ->inRandomOrder()
            ->limit(10)
            ->get();

        if ($nullProducts->count() > 0) {
            foreach ($nullProducts as $product) {
                $this->line("   '{$product->name}' → SIN CATEGORÍA");
            }
            $totalNull = Product::whereNull('category_id')->count();
            $this->info("   Total productos sin categoría: {$totalNull}");

            // Sugerir crear nuevas categorías para productos sin match
            if ($totalNull > 0) {
                $this->newLine();
                $this->info("💡 Sugerencias de nuevas categorías basadas en productos sin match:");

                // Analizar palabras comunes en productos sin categoría
                $unmatchedWords = [];
                foreach ($unmatchedProducts as $productName) {
                    $words = preg_split('/\s+/', strtolower($productName));
                    foreach ($words as $word) {
                        // Filtrar palabras cortas y números
                        if (strlen($word) > 3 && !is_numeric($word)) {
                            $unmatchedWords[$word] = isset($unmatchedWords[$word]) ? $unmatchedWords[$word] + 1 : 1;
                        }
                    }
                }

                arsort($unmatchedWords);
                $suggestedCategories = array_slice($unmatchedWords, 0, 5, true);

                foreach ($suggestedCategories as $word => $count) {
                    if ($count > 1) {
                        $this->line("   Posible categoría basada en '{$word}' ({$count} productos)");
                    }
                }
            }
        } else {
            $this->info("   ¡Todos los productos tienen categoría asignada!");
        }

        return Command::SUCCESS;
    }

    /**
     * Encuentra la categoría más apropiada basada en el nombre del producto
     */
    private function findCategoryByProductName($productName)
    {
        $productName = Str::lower($productName);
        $bestMatch = null;
        $maxMatches = 0;
        $matchedKeywords = [];

        foreach ($this->categoryKeywords as $category => $keywords) {
            $matchCount = 0;
            $categoryMatches = [];

            foreach ($keywords as $keyword) {
                $keywordLower = Str::lower($keyword);
                // Buscar la palabra clave como palabra completa
                if (preg_match('/\b' . preg_quote($keywordLower, '/') . '\b/', $productName)) {
                    $matchCount++;
                    $categoryMatches[] = $keywordLower;
                }
            }

            if ($matchCount > $maxMatches) {
                $maxMatches = $matchCount;
                $bestMatch = $category;
                $matchedKeywords = $categoryMatches;
            } elseif ($matchCount == $maxMatches && $matchCount > 0) {
                // Desempate: priorizar categorías más específicas
                if (strlen($category) < strlen($bestMatch)) {
                    $bestMatch = $category;
                    $matchedKeywords = $categoryMatches;
                }
            }
        }

        // Solo devolver categoría si hay al menos una coincidencia fuerte
        if ($maxMatches >= 1) {
            // Log para debugging
            if ($this->output->isVerbose()) {
                $this->line("Asignando: '{$productName}' → {$bestMatch} (coincidencias: " . implode(', ', $matchedKeywords) . ")");
            }
            return $bestMatch;
        }

        return null;
    }
}
