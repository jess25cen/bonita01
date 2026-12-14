<?php
/**
 * Controlador de Carrito de Compras y Favoritos - Bonita Shop
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProductModel;

class CartController extends Controller
{
    public function index(): void
    {
        $productModel = new ProductModel();

        $this->render('cart', [
            'currentPage'       => 'carrito',
            'pageTitle'         => 'Carrito de Compras',
            'suggestedProducts' => $productModel->getFeatured(4),
        ]);
    }

    public function favorites(): void
    {
        $this->render('favorites', [
            'currentPage' => 'favoritos',
            'pageTitle'   => 'Mis Favoritos',
        ]);
    }
}
