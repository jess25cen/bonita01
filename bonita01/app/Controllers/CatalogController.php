<?php
/**
 * Controlador de Catálogo, Categorías, Ofertas, Novedades y Detalle de Producto
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\CourseModel;

class CatalogController extends Controller
{
    /**
     * Vista de todas las Categorías
     */
    public function categories(): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $courseModel   = new CourseModel();

        $this->render('categories', [
            'currentPage'    => 'categorias',
            'pageTitle'      => 'Categorías',
            'categories'     => $categoryModel->getAll(false),
            'categoryCounts' => $productModel->countByCategory(),
            'coursesCount'   => count($courseModel->getAll()),
        ]);
    }

    /**
     * Vista del Catálogo General con filtros, búsqueda y ordenamiento
     */
    public function index(): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $filters = [
            'categoria' => trim((string)($_GET['categoria'] ?? '')),
            'q'         => trim((string)($_GET['q'] ?? '')),
            'orden'     => trim((string)($_GET['orden'] ?? 'destacados')),
            'max_price' => trim((string)($_GET['max_price'] ?? '')),
        ];

        $activeCategory = $filters['categoria'] !== ''
            ? $categoryModel->findBySlug($filters['categoria'])
            : null;

        $products = $productModel->filter($filters);

        $title = $activeCategory ? $activeCategory['name'] : 'Catálogo de Productos';

        $this->render('catalog', [
            'currentPage'    => $activeCategory ? 'categorias' : 'catalogo',
            'pageTitle'      => $title,
            'heading'        => $title,
            'subheading'     => $activeCategory
                ? $activeCategory['description']
                : 'Explora nuestra selección de maquillaje, skincare, cuidado capilar, corporal y depilación profesional.',
            'products'       => $products,
            'categories'     => $categoryModel->getAll(false),
            'categoryCounts' => $productModel->countByCategory(),
            'filters'        => $filters,
            'activeCategory' => $activeCategory,
            'sectionMode'    => 'catalogo',
        ]);
    }

    /**
     * Vista de Ofertas Especiales
     */
    public function offers(): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $filters = [
            'categoria'   => trim((string)($_GET['categoria'] ?? '')),
            'q'           => trim((string)($_GET['q'] ?? '')),
            'orden'       => trim((string)($_GET['orden'] ?? 'destacados')),
            'only_offers' => true,
        ];

        $this->render('offers', [
            'currentPage' => 'ofertas',
            'pageTitle'   => 'Ofertas Especiales',
            'products'    => $productModel->filter($filters),
            'categories'  => $categoryModel->getAll(false),
            'filters'     => $filters,
        ]);
    }

    /**
     * Vista de Novedades / Nuevos Lanzamientos
     */
    public function newArrivals(): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $filters = [
            'categoria' => trim((string)($_GET['categoria'] ?? '')),
            'q'         => trim((string)($_GET['q'] ?? '')),
            'orden'     => trim((string)($_GET['orden'] ?? 'nuevos')),
            'only_new'  => true,
        ];

        $this->render('new-arrivals', [
            'currentPage' => 'novedades',
            'pageTitle'   => 'Novedades',
            'products'    => $productModel->filter($filters),
            'categories'  => $categoryModel->getAll(false),
            'filters'     => $filters,
        ]);
    }

    /**
     * Vista de Detalle de un Producto Individual
     */
    public function detail(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $productModel = new ProductModel();
        $product = $productModel->findById($id);

        if (!$product) {
            http_response_code(404);
            $this->render('not-found', [
                'currentPage' => 'catalogo',
                'pageTitle'   => 'Producto no encontrado',
            ]);
            return;
        }

        $related = $productModel->getRelated((int)$product['id'], $product['category_slug'], 4);

        $this->render('product-detail', [
            'currentPage'     => 'catalogo',
            'pageTitle'       => $product['name'],
            'product'         => $product,
            'relatedProducts' => $related,
        ]);
    }
}
