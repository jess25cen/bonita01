<?php
/**
 * Controlador de Inicio - Bonita Shop
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\CourseModel;

class HomeController extends Controller
{
    public function index(): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $courseModel   = new CourseModel();

        $this->render('home', [
            'currentPage'      => 'inicio',
            'pageTitle'        => 'Inicio',
            'quickCategories'  => $categoryModel->getAll(true),
            'featuredProducts' => $productModel->getFeatured(6),
            'offerProducts'    => $productModel->getOffers(4),
            'newProducts'      => $productModel->getNewArrivals(4),
            'courses'          => $courseModel->getAll(),
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'currentPage' => '',
            'pageTitle'   => 'Página no encontrada',
        ]);
    }
}
