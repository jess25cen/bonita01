<?php
/**
 * Bonita Shop - Configuración General de la Aplicación
 */

// Detectar URL base automáticamente para XAMPP o servidor en producción (soporta PATH_INFO index.php/)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$rawScriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/bonita01/index.php');
$indexPhpPos = strpos($rawScriptName, '/index.php');
$scriptDir = $indexPhpPos !== false ? substr($rawScriptName, 0, $indexPhpPos) : dirname($rawScriptName);
$baseUrl = rtrim($scriptDir, '/');

define('APP_NAME', 'Bonita Shop');
define('APP_TAGLINE', 'COSMÉTICA | BELLEZA | CURSOS');
define('APP_DESCRIPTION', 'Tienda online de cosméticos, maquillaje, cuidado facial, corporal, capilar, depilación y academia de cursos profesionales de belleza en Itauguá, Paraguay.');
define('BASE_URL', $baseUrl);

// Datos de contacto y tienda
define('STORE_LOCATION', 'Itauguá, Paraguay');
define('STORE_ADDRESS', 'Ruta PY02 Km 30, Centro Comercial Bonita, Itauguá - Paraguay');
define('STORE_PHONE', '+595 981 456 789');
define('STORE_WHATSAPP', '595981456789');
define('STORE_EMAIL', 'hola@bonitashop.com.py');
define('STORE_HOURS', 'Lunes a Sábados de 08:30 a 19:00 hs');
define('CURRENCY_SYMBOL', 'Gs.');

// Redes sociales
define('SOCIAL_INSTAGRAM', 'https://instagram.com/');
define('SOCIAL_FACEBOOK', 'https://facebook.com/');
define('SOCIAL_TIKTOK', 'https://tiktok.com/');

/**
 * Polyfills ligeros para compatibilidad total entre PHP 7.4 y PHP 8.x
 */
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}

if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

/**
 * Formatea un monto numérico en Guaraníes (ej: Gs. 145.000)
 */
function formatPrice($amount): string
{
    return CURRENCY_SYMBOL . ' ' . number_format((float)$amount, 0, ',', '.');
}

/**
 * Genera una URL interna hacia una ruta o activo público
 */
function url(string $path = ''): string
{
    $prefix = BASE_URL !== '' ? BASE_URL : '';
    if ($path === '' || $path === '/') {
        return $prefix . '/';
    }
    if (str_starts_with($path, '?')) {
        return $prefix . '/index.php' . $path;
    }
    return $prefix . '/' . ltrim($path, '/');
}

/**
 * Escapa cadenas HTML de forma segura para prevenir XSS
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Normaliza texto para búsquedas sin tildes ni mayúsculas
 */
function normalizeSearchText(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $replacements = [
        'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a',
        'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
        'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o',
        'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
        'ñ' => 'n',
    ];
    $text = strtr($text, $replacements);
    $text = preg_replace('/\s+/', ' ', $text) ?? $text;
    return trim($text);
}

/**
 * Evalúa coincidencia exacta o por primeras letras sobre el nombre del producto/curso.
 * Retorna:
 *  3 = coincidencia exacta del nombre completo
 *  2 = el nombre comienza exactamente con las letras ingresadas
 *  1 = una palabra principal del nombre comienza con las letras ingresadas (2+ letras)
 *  0 = sin coincidencia (evita mezclar resultados por descripciones o letras sueltas internas)
 */
function matchTitleByPrefix(string $title, string $query): int
{
    $normTitle = normalizeSearchText($title);
    $normQuery = normalizeSearchText($query);

    if ($normQuery === '' || $normTitle === '') {
        return 0;
    }

    if ($normTitle === $normQuery) {
        return 3;
    }

    if (str_starts_with($normTitle, $normQuery)) {
        return 2;
    }

    // Con 1 sola letra, mostrar únicamente los que inician con esa letra para máxima precisión
    if (strlen($normQuery) < 2) {
        return 0;
    }

    // Si el usuario escribe dos o más palabras (ej: "soft gel", "vitamina c"), validar inicio de frase en límite de palabra
    if (str_contains($normQuery, ' ')) {
        return str_contains(' ' . $normTitle, ' ' . $normQuery) ? 1 : 0;
    }

    $stopWords = ['de', 'del', 'la', 'las', 'el', 'los', 'y', 'en', 'con', 'para', 'por', 'a', 'al'];
    $words = preg_split('/[\s\+\-\/&,\.]+/', $normTitle) ?: [];

    foreach ($words as $word) {
        if ($word === '' || in_array($word, $stopWords, true)) {
            continue;
        }
        if (str_starts_with($word, $normQuery)) {
            return 1;
        }
    }

    return 0;
}
