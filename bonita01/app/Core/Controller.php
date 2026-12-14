<?php
/**
 * Controlador Base MVC - Bonita Shop
 */

namespace App\Core;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\CourseModel;

abstract class Controller
{
    /**
     * Renderiza una vista dentro del layout principal compartiendo datos globales de navegación
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $courseModel   = new CourseModel();

        // Datos globales disponibles en header/footer/vistas
        $globalCategories   = $categoryModel->getAll(false);
        $allProductsCatalog = $productModel->getAll();
        $allCoursesCatalog  = $courseModel->getAll();

        $data['globalCategories']   = $globalCategories;
        $data['allProductsCatalog'] = $allProductsCatalog;
        $data['allCoursesCatalog']  = $allCoursesCatalog;
        $data['currentPage']        = $data['currentPage'] ?? 'inicio';
        $data['pageTitle']          = !empty($data['pageTitle'])
            ? $data['pageTitle'] . ' | ' . APP_NAME
            : APP_NAME . ' — Cosmética, Belleza y Cursos';

        extract($data, EXTR_SKIP);

        $viewFile = dirname(__DIR__) . '/Views/pages/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(404);
            echo 'Vista no encontrada.';
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = dirname(__DIR__) . '/Views/layouts/' . $layout . '.php';
        require $layoutFile;
    }

    /**
     * Envía respuesta JSON limpia para peticiones AJAX
     */
    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
