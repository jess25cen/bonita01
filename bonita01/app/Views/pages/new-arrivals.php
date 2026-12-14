<?php
/**
 * Vista: Novedades y Nuevos Lanzamientos - Bonita Shop
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Novedades</span>
        </nav>
        <h1 class="page-banner-title">Novedades</h1>
        <p class="page-banner-desc">
            Descubre los últimos lanzamientos en maquillaje de larga duración, dermo-limpieza, sérums hidratantes y cuidado corporal.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Barra de Búsqueda Exclusiva de Novedades -->
        <form action="<?= e(url('index.php')) ?>" method="GET" class="section-search-bar" autocomplete="off" data-section-search-form>
            <input type="hidden" name="page" value="novedades">
            <?php if (!empty($filters['categoria'])): ?>
                <input type="hidden" name="categoria" value="<?= e($filters['categoria']) ?>">
            <?php endif; ?>

            <div class="section-search-input-wrap">
                <i class="bi bi-search section-search-icon" aria-hidden="true"></i>
                <input
                    type="search"
                    name="q"
                    value="<?= e($filters['q'] ?? '') ?>"
                    class="section-search-input"
                    data-live-filter-input="#newArrivalsGrid"
                    data-live-count-target="#newArrivalsLiveCount"
                    data-live-empty-target="#newArrivalsLiveEmpty"
                    data-live-item-label="novedad"
                    placeholder="Buscar producto en novedades por sus primeras letras..."
                    aria-label="Buscar producto en novedades"
                >
                <button
                    type="button"
                    class="section-search-clear"
                    data-live-clear
                    aria-label="Limpiar búsqueda"
                    style="<?= !empty($filters['q']) ? 'display: inline-flex;' : 'display: none;' ?>"
                >
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <button type="submit" class="btn btn-primary section-search-btn">
                <i class="bi bi-search"></i>
                <span>Buscar</span>
            </button>
        </form>

        <div class="section-filter-meta">
            <div class="filter-pills" role="navigation" aria-label="Filtrar novedades por categoría" style="margin-bottom: 0;">
                <a href="<?= e(url('?page=novedades')) ?>" class="filter-pill <?= empty($filters['categoria']) ? 'is-active' : '' ?>">
                    Todos los ingresos
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a
                        href="<?= e(url('?page=novedades&categoria=' . urlencode($cat['slug']))) ?>"
                        class="filter-pill <?= ($filters['categoria'] ?? '') === $cat['slug'] ? 'is-active' : '' ?>"
                    >
                        <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <span class="catalog-count" id="newArrivalsLiveCount">
                Mostrando <strong><?= count($products) ?></strong> novedad<?= count($products) === 1 ? '' : 'es' ?>
            </span>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="bi bi-stars"></i></span>
                <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">No encontramos novedades con ese criterio</h2>
                <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.25rem;">
                    Explora todos nuestros ingresos recientes disponibles en Novedades.
                </p>
                <a href="<?= e(url('?page=novedades')) ?>" class="btn btn-primary">Ver todas las novedades</a>
            </div>
        <?php else: ?>
            <div class="products-grid-4" id="newArrivalsGrid">
                <?php foreach ($products as $product): ?>
                    <?php require $productCardPartial; ?>
                <?php endforeach; ?>
            </div>
            <div class="empty-state" id="newArrivalsLiveEmpty" style="display: none;">
                <span class="empty-state-icon"><i class="bi bi-stars"></i></span>
                <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Sin coincidencias en Novedades</h2>
                <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.15rem;">
                    Ningún producto nuevo comienza con las letras ingresadas.
                </p>
                <button type="button" class="btn btn-primary" data-reset-live-search="#newArrivalsGrid">Mostrar todas las novedades</button>
            </div>
        <?php endif; ?>
    </div>
</section>
