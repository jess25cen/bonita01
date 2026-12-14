<?php
/**
 * Enrutador MVC - Bonita Shop
 * Mantiene la dirección limpia y fija en bonita01/index.php/ ocultando rutas internas y parámetros GET.
 */

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\CatalogController;
use App\Controllers\CourseController;
use App\Controllers\CartController;
use App\Controllers\ContactController;

class Router
{
    private const SESSION_ROUTE_KEY = 'bonita_active_route';

    public function dispatch(): void
    {
        $cleanEntryUrl = url('index.php/');
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';

        // 1. Peticiones POST (formularios de contacto o preinscripción de cursos) sin exponer parámetros en la URL
        if ($method === 'POST') {
            if (isset($_POST['course_enrollment'])) {
                $_SESSION[self::SESSION_ROUTE_KEY] = ['page' => 'cursos', 'params' => []];
                $this->executeRoute('cursos');
                return;
            }

            if (isset($_POST['contact_form']) || isset($_POST['message'])) {
                $_SESSION[self::SESSION_ROUTE_KEY] = ['page' => 'contacto', 'params' => []];
                $this->executeRoute('contacto');
                return;
            }
        }

        // 2. Si la petición GET trae parámetros (?page=..., ?categoria=..., etc.), guardarlos en sesión y redirigir a index.php/
        if ($method === 'GET' && !empty($_GET)) {
            $targetPage = strtolower(trim((string)($_GET['page'] ?? '')));
            if ($targetPage === '') {
                $targetPage = $_SESSION[self::SESSION_ROUTE_KEY]['page'] ?? 'inicio';
            }

            $params = $_GET;
            unset($params['page']);

            $_SESSION[self::SESSION_ROUTE_KEY] = [
                'page'   => $targetPage,
                'params' => $params,
            ];

            header('Location: ' . $cleanEntryUrl);
            exit;
        }

        // 3. Detectar si se escribió un segmento extra tras index.php/ (ej: index.php/ofertas) o si se ingresó a la raíz /bonita01/
        if ($method === 'GET' && strtolower($uriPath) !== strtolower($cleanEntryUrl)) {
            $extraSegment = '';
            $marker = '/index.php/';
            $pos = stripos($uriPath, $marker);

            if ($pos !== false) {
                $after = trim(substr($uriPath, $pos + strlen($marker)), '/');
                if ($after !== '') {
                    $parts = explode('/', $after);
                    $extraSegment = strtolower(trim($parts[0] ?? ''));
                }
            }

            if ($extraSegment !== '') {
                $_SESSION[self::SESSION_ROUTE_KEY] = [
                    'page'   => $extraSegment,
                    'params' => [],
                ];
            } else {
                // Acceso directo a /bonita01/ o /bonita01/index.php abre Inicio en /bonita01/index.php/
                $_SESSION[self::SESSION_ROUTE_KEY] = [
                    'page'   => 'inicio',
                    'params' => [],
                ];
            }

            header('Location: ' . $cleanEntryUrl);
            exit;
        }

        // 4. URL limpia activa (bonita01/index.php/): restaurar parámetros internos desde sesión y despachar controlador
        $activeRoute = $_SESSION[self::SESSION_ROUTE_KEY] ?? [
            'page'   => 'inicio',
            'params' => [],
        ];

        $page = strtolower(trim((string)($activeRoute['page'] ?? 'inicio')));
        $params = is_array($activeRoute['params'] ?? null) ? $activeRoute['params'] : [];

        // Inyectar parámetros en $_GET únicamente en memoria interna para los controladores
        foreach ($params as $key => $value) {
            $_GET[$key] = $value;
        }

        $this->executeRoute($page);
    }

    private function executeRoute(string $page): void
    {
        switch ($page) {
            case 'inicio':
            case 'home':
                (new HomeController())->index();
                break;

            case 'categorias':
                (new CatalogController())->categories();
                break;

            case 'catalogo':
            case 'productos':
                (new CatalogController())->index();
                break;

            case 'ofertas':
                (new CatalogController())->offers();
                break;

            case 'novedades':
                (new CatalogController())->newArrivals();
                break;

            case 'producto':
                (new CatalogController())->detail();
                break;

            case 'cursos':
                (new CourseController())->index();
                break;

            case 'carrito':
                (new CartController())->index();
                break;

            case 'favoritos':
                (new CartController())->favorites();
                break;

            case 'contacto':
                (new ContactController())->index();
                break;

            default:
                http_response_code(404);
                (new HomeController())->notFound();
                break;
        }
    }
}
