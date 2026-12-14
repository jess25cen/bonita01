<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(APP_DESCRIPTION) ?>">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>

    <!-- Tipografías limpias y femeninas (Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@0,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Librería profesional de iconos vectoriales: Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Hojas de estilo modulares con variables :root personalizables -->
    <link rel="stylesheet" href="<?= e(url('public/css/variables.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('public/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('public/css/layout.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('public/css/components.css')) ?>">
</head>
<body>

    <?php require dirname(__DIR__) . '/partials/header.php'; ?>

    <main id="main-content">
        <?= $content ?>
    </main>

    <?php require dirname(__DIR__) . '/partials/footer.php'; ?>

    <!-- Modal Ligero: Mi Cuenta / Acceso Rápido Cliente -->
    <div class="modal-backdrop" id="accountModal" aria-hidden="true" role="dialog" aria-labelledby="accountModalTitle">
        <div class="modal-card">
            <button type="button" class="modal-close" data-close-account aria-label="Cerrar ventana">
                <i class="bi bi-x-lg"></i>
            </button>
            <div style="text-align: center; margin-bottom: 1.25rem;">
                <span class="brand-mark brand-mark-centered" aria-hidden="true">
                    <i class="bi bi-flower1"></i>
                </span>
                <h2 id="accountModalTitle" style="font-size: 1.25rem; font-weight: 800;">Bienvenida a Bonita Shop</h2>
                <p style="font-size: 0.875rem; color: var(--color-text-secondary); margin-top: 0.25rem;">
                    Tus favoritos y carrito se guardan automáticamente en este dispositivo.
                </p>
            </div>
            <form id="quickProfileForm" style="display: flex; flex-direction: column; gap: 0.9rem;">
                <div class="form-group">
                    <label class="form-label" for="clientNameInput">Tu nombre para pedidos rápidos</label>
                    <input type="text" id="clientNameInput" class="form-control" placeholder="Ej: Camila Benítez">
                </div>
                <div class="form-group">
                    <label class="form-label" for="clientCityInput">Ciudad de entrega</label>
                    <input type="text" id="clientCityInput" class="form-control" placeholder="Ej: Itauguá, Capiatá, Asunción...">
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="bi bi-check-circle"></i> Guardar mis datos
                </button>
            </form>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f2e5ea; display: flex; justify-content: space-between; font-size: 0.82rem;">
                <a href="<?= e(url('?page=favoritos')) ?>" style="color: var(--color-primary); font-weight: 700;">
                    <i class="bi bi-heart"></i> Ver mis favoritos
                </a>
                <a href="<?= e(url('?page=carrito')) ?>" style="color: var(--color-primary); font-weight: 700;">
                    <i class="bi bi-cart3"></i> Ir a mi carrito
                </a>
            </div>
        </div>
    </div>

    <!-- Notificación sutil -->
    <div class="toast-notification" id="appToast" role="status" aria-live="polite">
        <i class="bi bi-check-circle"></i>
        <span id="appToastMessage">Producto agregado al carrito</span>
    </div>

    <!-- Configuración segura para el cliente JS -->
    <script>
        window.BONITA_CONFIG = {
            baseUrl: <?= json_encode(url(''), JSON_UNESCAPED_UNICODE) ?>,
            currentPage: <?= json_encode($currentPage ?? 'inicio', JSON_UNESCAPED_UNICODE) ?>,
            whatsappNumber: <?= json_encode(STORE_WHATSAPP, JSON_UNESCAPED_UNICODE) ?>,
            currency: <?= json_encode(CURRENCY_SYMBOL, JSON_UNESCAPED_UNICODE) ?>,
            catalog: <?= json_encode(array_map(fn($p) => [
                'id'           => (int)$p['id'],
                'name'         => $p['name'],
                'price'        => (int)$p['price'],
                'old_price'    => $p['old_price'],
                'category'     => $p['category_name'],
                'categorySlug' => $p['category_slug'],
                'presentation' => $p['presentation'] ?? '',
                'image'        => $p['image'],
                'is_offer'     => !empty($p['is_offer']) && !empty($p['old_price']),
                'is_new'       => !empty($p['is_new']),
            ], $allProductsCatalog ?? []), JSON_UNESCAPED_UNICODE) ?>,
            courses: <?= json_encode(array_map(fn($c) => [
                'id'         => (int)$c['id'],
                'slug'       => $c['slug'],
                'name'       => $c['name'],
                'short_name' => $c['short_name'],
                'price'      => (int)$c['price'],
                'duration'   => $c['duration'],
                'image'      => $c['image'],
            ], $allCoursesCatalog ?? []), JSON_UNESCAPED_UNICODE) ?>
        };
    </script>
    <script src="<?= e(url('public/js/app.js')) ?>" defer></script>
</body>
</html>
