<?php
/**
 * Modelo de Categorías - Bonita Shop
 */

namespace App\Models;

use App\Config\Database;

class CategoryModel
{
    /**
     * Retorna todas las categorías principales de la tienda y acceso rápido a cursos
     */
    public function getAll(bool $includeCoursesLink = false): array
    {
        $pdo = Database::getConnection();
        if ($pdo !== null) {
            try {
                $sql = $includeCoursesLink
                    ? "SELECT * FROM categories ORDER BY sort_order ASC"
                    : "SELECT * FROM categories WHERE slug != 'cursos' ORDER BY sort_order ASC";
                $rows = $pdo->query($sql)->fetchAll();
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (\Throwable $e) {
                // Fallback al repositorio integrado
            }
        }

        $categories = $this->getSeedData();

        if (!$includeCoursesLink) {
            return array_values(array_filter($categories, fn($c) => $c['slug'] !== 'cursos'));
        }

        return $categories;
    }

    /**
     * Busca una categoría por su slug
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->getAll(true) as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }
        return null;
    }

    /**
     * Repositorio estructurado de categorías (Línea vectorial unificada con Bootstrap Icons)
     */
    private function getSeedData(): array
    {
        return [
            [
                'id'          => 1,
                'slug'        => 'maquillaje',
                'name'        => 'Maquillaje',
                'short_name'  => 'Maquillaje',
                'icon'        => 'bi bi-brush',
                'description' => 'Bases, paletas de sombras, labiales, rubores y brochas profesionales para cada ocasión.',
                'image'       => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 1,
            ],
            [
                'id'          => 2,
                'slug'        => 'limpieza-facial',
                'name'        => 'Limpieza Facial',
                'short_name'  => 'Limpieza Facial',
                'icon'        => 'bi bi-moisture',
                'description' => 'Geles limpiadores, aguas micelares, espumas suaves y accesorios para una piel fresca y pura.',
                'image'       => 'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 2,
            ],
            [
                'id'          => 3,
                'slug'        => 'serums-tratamientos',
                'name'        => 'Sérums y Tratamientos',
                'short_name'  => 'Serums y Tratamientos',
                'icon'        => 'bi bi-eyedropper',
                'description' => 'Fórmulas concentradas con Vitamina C, Ácido Hialurónico, Niacinamida y Retinol.',
                'image'       => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 3,
            ],
            [
                'id'          => 4,
                'slug'        => 'depilacion-cera',
                'name'        => 'Depilación en Cera',
                'short_name'  => 'Depilación en Cera',
                'icon'        => 'bi bi-droplet-half',
                'description' => 'Ceras elásticas de baja fusión, calentadores profesionales, espátulas y lociones post-depilatorias.',
                'image'       => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 4,
            ],
            [
                'id'          => 5,
                'slug'        => 'cuidado-piel',
                'name'        => 'Cuidado de la Piel',
                'short_name'  => 'Cuidado de la Piel',
                'icon'        => 'bi bi-flower2',
                'description' => 'Cremas hidratantes, mascarillas purificantes, contornos de ojos y protectores solares.',
                'image'       => 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 5,
            ],
            [
                'id'          => 6,
                'slug'        => 'cuidado-corporal',
                'name'        => 'Cuidado Corporal',
                'short_name'  => 'Cuidado Corporal',
                'icon'        => 'bi bi-droplet',
                'description' => 'Exfoliantes corporales, cremas nutritivas, aceites aromáticos y brumas hidratantes.',
                'image'       => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 6,
            ],
            [
                'id'          => 7,
                'slug'        => 'kits-combos',
                'name'        => 'Kits y Combos',
                'short_name'  => 'Kits y Combos',
                'icon'        => 'bi bi-gift',
                'description' => 'Rutinas completas de skincare, sets de maquillaje y combos de regalo con precios especiales.',
                'image'       => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 7,
            ],
            [
                'id'          => 8,
                'slug'        => 'cuidado-capilar',
                'name'        => 'Cuidado Capilar',
                'short_name'  => 'Cuidado Capilar',
                'icon'        => 'bi bi-magic',
                'description' => 'Shampoos sin sal, máscaras reparadoras, óleos nutritivos, protectores térmicos y ampollas.',
                'image'       => 'https://images.unsplash.com/photo-1527799820374-dcf8d9d4a388?auto=format&fit=crop&w=700&q=80',
                'sort_order'  => 8,
            ],
            [
                'id'          => 9,
                'slug'        => 'cursos',
                'name'        => 'Cursos de Belleza',
                'short_name'  => 'Cursos de Belleza',
                'icon'        => 'bi bi-mortarboard',
                'description' => 'Formación práctica certificada para emprender en el mundo de la estética y la belleza.',
                'image'       => url('public/images/extension-pestanas.jpg'),
                'sort_order'  => 9,
                'is_course_link' => true,
            ],
        ];
    }
}
