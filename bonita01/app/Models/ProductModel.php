<?php
/**
 * Modelo de Productos - Bonita Shop
 */

namespace App\Models;

use App\Config\Database;

class ProductModel
{
    /**
     * Retorna todos los productos disponibles
     */
    public function getAll(): array
    {
        $pdo = Database::getConnection();
        if ($pdo !== null) {
            try {
                $stmt = $pdo->query("
                    SELECT p.*, c.name AS category_name, c.slug AS category_slug
                    FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id
                    WHERE p.active = 1
                    ORDER BY p.id ASC
                ");
                $rows = $stmt->fetchAll();
                if (!empty($rows)) {
                    return array_map([$this, 'normalizeProduct'], $rows);
                }
            } catch (\Throwable $e) {
                // Fallback limpio al catálogo integrado
            }
        }

        return $this->getSeedData();
    }

    /**
     * Filtra, busca y ordena productos según criterios del catálogo
     */
    public function filter(array $filters = []): array
    {
        $products = $this->getAll();

        // Filtro por categoría
        if (!empty($filters['categoria'])) {
            $slug = trim((string)$filters['categoria']);
            $products = array_filter($products, fn($p) => $p['category_slug'] === $slug);
        }

        // Filtro por búsqueda exacta o por primeras letras del nombre (sin mezclar descripciones)
        $searchScores = [];
        if (!empty($filters['q'])) {
            $rawQuery = trim((string)$filters['q']);
            $matched = [];
            foreach ($products as $p) {
                $score = matchTitleByPrefix($p['name'], $rawQuery);
                if ($score > 0) {
                    $searchScores[$p['id']] = $score;
                    $matched[] = $p;
                }
            }
            $products = $matched;
        }

        // Filtro solo ofertas
        if (!empty($filters['only_offers'])) {
            $products = array_filter($products, fn($p) => !empty($p['is_offer']) && !empty($p['old_price']));
        }

        // Filtro solo novedades
        if (!empty($filters['only_new'])) {
            $products = array_filter($products, fn($p) => !empty($p['is_new']));
        }

        // Filtro precio máximo
        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $max = (int)$filters['max_price'];
            $products = array_filter($products, fn($p) => $p['price'] <= $max);
        }

        $products = array_values($products);

        // Ordenamiento (priorizando mayor exactitud de prefijo cuando hay búsqueda activa)
        $sort = $filters['orden'] ?? 'destacados';
        usort($products, function ($a, $b) use ($sort, $searchScores) {
            if (!empty($searchScores)) {
                $scoreDiff = ($searchScores[$b['id']] ?? 0) <=> ($searchScores[$a['id']] ?? 0);
                if ($scoreDiff !== 0) {
                    return $scoreDiff;
                }
            }
            switch ($sort) {
                case 'precio_asc':
                    return $a['price'] <=> $b['price'];
                case 'precio_desc':
                    return $b['price'] <=> $a['price'];
                case 'nombre_asc':
                    return strcmp($a['name'], $b['name']);
                case 'nuevos':
                    return ($b['is_new'] <=> $a['is_new']) ?: ($a['id'] <=> $b['id']);
                default:
                    return ($b['is_featured'] <=> $a['is_featured']) ?: ($a['id'] <=> $b['id']);
            }
        });

        return $products;
    }

    /**
     * Obtiene productos destacados para la portada
     */
    public function getFeatured(int $limit = 6): array
    {
        $featured = array_values(array_filter($this->getAll(), fn($p) => !empty($p['is_featured'])));
        return array_slice($featured, 0, $limit);
    }

    /**
     * Obtiene productos en oferta
     */
    public function getOffers(?int $limit = null): array
    {
        $offers = array_values(array_filter($this->getAll(), fn($p) => !empty($p['is_offer'])));
        return $limit !== null ? array_slice($offers, 0, $limit) : $offers;
    }

    /**
     * Obtiene productos nuevos (Novedades)
     */
    public function getNewArrivals(?int $limit = null): array
    {
        $newItems = array_values(array_filter($this->getAll(), fn($p) => !empty($p['is_new'])));
        return $limit !== null ? array_slice($newItems, 0, $limit) : $newItems;
    }

    /**
     * Busca un producto por ID
     */
    public function findById(int $id): ?array
    {
        foreach ($this->getAll() as $product) {
            if ((int)$product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }

    /**
     * Obtiene productos relacionados de la misma categoría
     */
    public function getRelated(int $productId, string $categorySlug, int $limit = 4): array
    {
        $related = array_values(array_filter(
            $this->getAll(),
            fn($p) => $p['category_slug'] === $categorySlug && (int)$p['id'] !== $productId
        ));

        if (count($related) < $limit) {
            foreach ($this->getFeatured(6) as $fallback) {
                if ((int)$fallback['id'] !== $productId && !in_array($fallback['id'], array_column($related, 'id'), true)) {
                    $related[] = $fallback;
                }
                if (count($related) >= $limit) {
                    break;
                }
            }
        }

        return array_slice($related, 0, $limit);
    }

    /**
     * Cuenta la cantidad de productos por slug de categoría
     */
    public function countByCategory(): array
    {
        $counts = [];
        foreach ($this->getAll() as $p) {
            $slug = $p['category_slug'];
            $counts[$slug] = ($counts[$slug] ?? 0) + 1;
        }
        return $counts;
    }

    private function normalizeProduct(array $row): array
    {
        $row['id']          = (int)$row['id'];
        $row['price']       = (int)$row['price'];
        $row['old_price']   = !empty($row['old_price']) ? (int)$row['old_price'] : null;
        $row['stock']       = (int)($row['stock'] ?? 15);
        $row['is_featured'] = (bool)($row['is_featured'] ?? false);
        $row['is_offer']    = (bool)($row['is_offer'] ?? false);
        $row['is_new']      = (bool)($row['is_new'] ?? false);
        return $row;
    }

    /**
     * Catálogo completo curado de Bonita Shop con fotografías reales de alta resolución
     */
    private function getSeedData(): array
    {
        return [
            [
                'id'            => 1,
                'name'          => 'Paleta de Sombras Profesional',
                'slug'          => 'paleta-sombras-profesional',
                'brand'         => 'Bonita Beauty',
                'category_id'   => 1,
                'category_slug' => 'maquillaje',
                'category_name' => 'Maquillaje',
                'price'         => 145000,
                'old_price'     => null,
                'stock'         => 18,
                'presentation'  => '12 tonos mate y satinados',
                'description'   => 'Paleta de 12 tonos rosados, nude y tierra de alta pigmentación y textura sedosa, ideal para looks naturales de día o maquillaje social elegante.',
                'benefits'      => ['Alta pigmentación desde la primera pasada', 'Tonos nude, rosa cuarzo y cálidos', 'Fácil difuminado sin caída de polvo'],
                'image'         => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => false,
                'is_new'        => false,
            ],
            [
                'id'            => 2,
                'name'          => 'Sérum de Vitamina C Iluminador',
                'slug'          => 'serum-vitamina-c-iluminador',
                'brand'         => 'Lumière Derm',
                'category_id'   => 3,
                'category_slug' => 'serums-tratamientos',
                'category_name' => 'Sérums y Tratamientos',
                'price'         => 125000,
                'old_price'     => 155000,
                'stock'         => 24,
                'presentation'  => 'Gotero 30 ml',
                'description'   => 'Sérum antioxidante concentrado al 15% con Vitamina C estabilizada y Ácido Hialurónico. Aporta luminosidad inmediata y unifica el tono de la piel.',
                'benefits'      => ['Ilumina y revitaliza pieles apagadas', 'Textura ligera de rápida absorción', 'Apto para todo tipo de piel'],
                'image'         => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => true,
                'is_new'        => false,
            ],
            [
                'id'            => 3,
                'name'          => 'Mascarilla Facial Purificante',
                'slug'          => 'mascarilla-facial-purificante',
                'brand'         => 'Botánica Pure',
                'category_id'   => 5,
                'category_slug' => 'cuidado-piel',
                'category_name' => 'Cuidado de la Piel',
                'price'         => 85000,
                'old_price'     => null,
                'stock'         => 20,
                'presentation'  => 'Pote 120 g',
                'description'   => 'Mascarilla cremosa con arcilla rosa y extracto de camomila que limpia profundamente los poros sin resecar, dejando el rostro suave y equilibrado.',
                'benefits'      => ['Descongestiona y minimiza poros', 'Enriquecida con arcilla rosa y aloe', 'No deja sensación tirante'],
                'image'         => 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => false,
                'is_new'        => false,
            ],
            [
                'id'            => 4,
                'name'          => 'Cera Depilatoria Elástica 500 g',
                'slug'          => 'cera-depilatoria-elastica-500g',
                'brand'         => 'RoseWax Pro',
                'category_id'   => 4,
                'category_slug' => 'depilacion-cera',
                'category_name' => 'Depilación en Cera',
                'price'         => 95000,
                'old_price'     => 115000,
                'stock'         => 35,
                'presentation'  => 'Perlas rosadas 500 g',
                'description'   => 'Cera española en perlas de baja fusión con extracto de rosa mosqueta. No requiere bandas, ideal para pieles sensibles, rostro, axilas y cuerpo.',
                'benefits'      => ['Baja temperatura y máxima elasticidad', 'Sin necesidad de lienzos o bandas', 'Suave con pieles delicadas'],
                'image'         => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => true,
                'is_new'        => false,
            ],
            [
                'id'            => 5,
                'name'          => 'Base de Maquillaje Larga Duración',
                'slug'          => 'base-maquillaje-larga-duracion',
                'brand'         => 'Bonita Beauty',
                'category_id'   => 1,
                'category_slug' => 'maquillaje',
                'category_name' => 'Maquillaje',
                'price'         => 110000,
                'old_price'     => null,
                'stock'         => 16,
                'presentation'  => 'Envase dosificador 30 ml',
                'description'   => 'Base fluida con acabado satinado natural y cobertura modulable hasta 16 horas. Controla el brillo mientras mantiene la hidratación de la piel.',
                'benefits'      => ['Acabado segunda piel sin efecto máscara', 'Resistente a la humedad y al calor', 'Con vitamina E antioxidante'],
                'image'         => 'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => false,
                'is_new'        => true,
            ],
            [
                'id'            => 6,
                'name'          => 'Cepillo de Limpieza Facial Sónico',
                'slug'          => 'cepillo-limpieza-facial-sonico',
                'brand'         => 'GlowCare',
                'category_id'   => 2,
                'category_slug' => 'limpieza-facial',
                'category_name' => 'Limpieza Facial',
                'price'         => 150000,
                'old_price'     => 185000,
                'stock'         => 12,
                'presentation'  => 'Silicona hipoalergénica recargable USB',
                'description'   => 'Dispositivo facial de silicona ultra suave con pulsaciones sónicas regulables para remover impurezas, restos de maquillaje y estimular la microcirculación.',
                'benefits'      => ['100% resistente al agua (IPX7)', '5 niveles de intensidad suave', 'Silicona antibacteriana rosa pastel'],
                'image'         => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => true,
                'is_offer'      => true,
                'is_new'        => false,
            ],
            [
                'id'            => 7,
                'name'          => 'Agua Micelar Rosas & Pantenol',
                'slug'          => 'agua-micelar-rosas-pantenol',
                'brand'         => 'Botánica Pure',
                'category_id'   => 2,
                'category_slug' => 'limpieza-facial',
                'category_name' => 'Limpieza Facial',
                'price'         => 68000,
                'old_price'     => null,
                'stock'         => 28,
                'presentation'  => 'Frasco 400 ml',
                'description'   => 'Agua micelar desmaquillante 3 en 1: limpia, tonifica e hidrata rostro, ojos y labios sin dejar residuo graso. Sin alcohol ni parabenos.',
                'benefits'      => ['Remueve maquillaje a prueba de agua', 'Calma el enrojecimiento con agua de rosas', 'Oftalmológicamente testeada'],
                'image'         => 'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => true,
            ],
            [
                'id'            => 8,
                'name'          => 'Sérum Ácido Hialurónico + B5',
                'slug'          => 'serum-acido-hialuronico-b5',
                'brand'         => 'Lumière Derm',
                'category_id'   => 3,
                'category_slug' => 'serums-tratamientos',
                'category_name' => 'Sérums y Tratamientos',
                'price'         => 135000,
                'old_price'     => null,
                'stock'         => 22,
                'presentation'  => 'Gotero vidrio 30 ml',
                'description'   => 'Hidratación multicapa con ácido hialurónico de bajo y alto peso molecular combinado con provitamina B5 para rellenar líneas finas y reparar la barrera cutánea.',
                'benefits'      => ['Efecto relleno e hidratación 24 hs', 'Repara y calma la piel deshidratada', 'Libre de fragancias artificiales'],
                'image'         => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => true,
            ],
            [
                'id'            => 9,
                'name'          => 'Set de Labiales Velvet Nude & Rose',
                'slug'          => 'set-labiales-velvet-nude-rose',
                'brand'         => 'Bonita Beauty',
                'category_id'   => 1,
                'category_slug' => 'maquillaje',
                'category_name' => 'Maquillaje',
                'price'         => 98000,
                'old_price'     => 120000,
                'stock'         => 19,
                'presentation'  => 'Dúo barra + gloss hidratante',
                'description'   => 'Combinación de tonos nude rosado con acabado aterciopelado confortable, enriquecidos con manteca de karité para labios suaves todo el día.',
                'benefits'      => ['No reseca ni cuartea los labios', 'Tonos versátiles para todo subtono', 'Larga fijación con confort cremoso'],
                'image'         => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => true,
                'is_new'        => true,
            ],
            [
                'id'            => 10,
                'name'          => 'Kit Calentador Profesional + Cera + Espátulas',
                'slug'          => 'kit-calentador-profesional-cera',
                'brand'         => 'RoseWax Pro',
                'category_id'   => 4,
                'category_slug' => 'depilacion-cera',
                'category_name' => 'Depilación en Cera',
                'price'         => 235000,
                'old_price'     => 280000,
                'stock'         => 10,
                'presentation'  => 'Calentador 500 ml + 500 g cera + 50 espátulas',
                'description'   => 'Kit completo listo para uso profesional en gabinete o en casa. Incluye termostato regulable, olla interior de aluminio extraíble y loción calmante.',
                'benefits'      => ['Control preciso de temperatura', 'Ahorro en combo completo', 'Ideal para emprendedoras de estética'],
                'image'         => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => true,
                'is_new'        => false,
            ],
            [
                'id'            => 11,
                'name'          => 'Crema Corporal Nutritiva Almendras & Karité',
                'slug'          => 'crema-corporal-almendras-karite',
                'brand'         => 'Velvet Body',
                'category_id'   => 6,
                'category_slug' => 'cuidado-corporal',
                'category_name' => 'Cuidado Corporal',
                'price'         => 79000,
                'old_price'     => null,
                'stock'         => 25,
                'presentation'  => 'Envase con válvula 350 ml',
                'description'   => 'Emulsión corporal sedosa de rápida absorción con aceite de almendras dulces y manteca de karité orgánica. Nutre intensamente dejando un delicado aroma floral.',
                'benefits'      => ['Nutrición profunda por 48 horas', 'Textura ligera no pegajosa', 'Aroma delicado y femenino'],
                'image'         => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => true,
            ],
            [
                'id'            => 12,
                'name'          => 'Óleo Capilar Reparador Argán & Camelia',
                'slug'          => 'oleo-capilar-reparador-argan',
                'brand'         => 'SilkHair Pro',
                'category_id'   => 8,
                'category_slug' => 'cuidado-capilar',
                'category_name' => 'Cuidado Capilar',
                'price'         => 92000,
                'old_price'     => null,
                'stock'         => 21,
                'presentation'  => 'Frasco vidrio 60 ml',
                'description'   => 'Elixir capilar ultraligero que sella puntas abiertas, controla el frizz y aporta brillo espejo con protección térmica hasta 230 °C.',
                'benefits'      => ['Controla el frizz sin apelmazar', 'Protección térmica para planchita y secador', 'Brillo sedoso instantáneo'],
                'image'         => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => true,
            ],
            [
                'id'            => 13,
                'name'          => 'Combo Reparación Capilar Keratina & Biotina',
                'slug'          => 'combo-reparacion-capilar-keratina',
                'brand'         => 'SilkHair Pro',
                'category_id'   => 8,
                'category_slug' => 'cuidado-capilar',
                'category_name' => 'Cuidado Capilar',
                'price'         => 165000,
                'old_price'     => 198000,
                'stock'         => 14,
                'presentation'  => 'Shampoo 400 ml + Máscara 300 g',
                'description'   => 'Tratamiento profesional libre de sulfatos para cabellos teñidos, decolorados o sensibilizados. Devuelve elasticidad, fuerza y suavidad desde el primer lavado.',
                'benefits'      => ['Sin sal ni parabenos (apto post-alisado)', 'Reconstruye la fibra capilar dañada', 'Fragancia de salón de larga duración'],
                'image'         => 'https://images.unsplash.com/photo-1527799820374-dcf8d9d4a388?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => true,
                'is_new'        => false,
            ],
            [
                'id'            => 14,
                'name'          => 'Box Rutina Glow Skincare Completa',
                'slug'          => 'box-rutina-glow-skincare',
                'brand'         => 'Bonita Shop Exclusive',
                'category_id'   => 7,
                'category_slug' => 'kits-combos',
                'category_name' => 'Kits y Combos',
                'price'         => 260000,
                'old_price'     => 315000,
                'stock'         => 9,
                'presentation'  => '4 productos tamaño real + estuche rosa',
                'description'   => 'Rutina facial completa en caja de regalo: Espuma Limpiadora, Tónico de Rosas, Sérum Iluminador y Crema Hidratante Gel. Ideal para regalar o renovar tu rutina.',
                'benefits'      => ['4 pasos esenciales listos para usar', 'Presentación en caja rígida edición regalo', 'Ahorro especial frente a compra individual'],
                'image'         => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => true,
                'is_new'        => true,
            ],
            [
                'id'            => 15,
                'name'          => 'Set Profesional de 12 Brochas Rose Gold',
                'slug'          => 'set-profesional-12-brochas-rose-gold',
                'brand'         => 'Bonita Beauty',
                'category_id'   => 7,
                'category_slug' => 'kits-combos',
                'category_name' => 'Kits y Combos',
                'price'         => 138000,
                'old_price'     => null,
                'stock'         => 17,
                'presentation'  => '12 brochas fibra taklon + porta brochas nude',
                'description'   => 'Colección de brochas para rostro y ojos con virola rose gold, mango ergonómico nude y cerdas sintéticas ultra suaves cruelty-free.',
                'benefits'      => ['Cerdas densas que no absorben producto', 'Incluye estuche cilíndrico elegante', '100% libres de crueldad animal'],
                'image'         => 'https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => false,
            ],
            [
                'id'            => 16,
                'name'          => 'Bruma Corporal & Exfoliante Rose Nude',
                'slug'          => 'bruma-corporal-exfoliante-rose-nude',
                'brand'         => 'Velvet Body',
                'category_id'   => 6,
                'category_slug' => 'cuidado-corporal',
                'category_name' => 'Cuidado Corporal',
                'price'         => 112000,
                'old_price'     => null,
                'stock'         => 15,
                'presentation'  => 'Body Mist 150 ml + Scrub 200 g',
                'description'   => 'Dúo sensorial para renovar la piel del cuerpo con cristales finos de azúcar rosada y perfumarla con notas de peonía, vainilla suave y almizcle blanco.',
                'benefits'      => ['Piel luminosa y aterciopelada al instante', 'Ideal antes de la hidratación o depilación', 'Notas florales limpias y elegantes'],
                'image'         => 'https://images.unsplash.com/photo-1629198688000-71f23e745b6e?auto=format&fit=crop&w=640&q=80',
                'is_featured'   => false,
                'is_offer'      => false,
                'is_new'        => true,
            ],
        ];
    }
}
