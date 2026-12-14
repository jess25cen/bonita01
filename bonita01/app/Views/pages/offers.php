<?php
/**
 * Vista: Ofertas Especiales - Bonita Shop
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Ofertas</span>
        </nav>
        <h1 class="page-banner-title">Ofertas Especiales</h1>
        <p class="page-banner-desc">
            Aprovecha precios promocionales en productos seleccionados de cosmética, skincare, depilación en cera y combos profesionales.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Barra de Búsqueda Exclusiva de Ofertas -->
        <form action="<?= e(url('index.php')) ?>" method="GET" class="section-search-bar" autocomplete="off" data-section-search-form>
            <input type="hidden" name="page" value="ofertas">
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
                    data-live-filter-input="#offersProductsGrid"
                    data-live-count-target="#offersLiveCount"
                    data-live-empty-target="#offersLiveEmpty"
                    data-live-item-label="oferta"
                    placeholder="Buscar producto en ofertas por sus primeras letras..."
                    aria-label="Buscar producto en ofertas"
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
            <div class="filter-pills" role="navigation" aria-label="Filtrar ofertas por categoría" style="margin-bottom: 0;">
                <a href="<?= e(url('?page=ofertas')) ?>" class="filter-pill <?= empty($filters['categoria']) ? 'is-active' : '' ?>">
                    Todas las ofertas
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a
                        href="<?= e(url('?page=ofertas&categoria=' . urlencode($cat['slug']))) ?>"
                        class="filter-pill <?= ($filters['categoria'] ?? '') === $cat['slug'] ? 'is-active' : '' ?>"
                    >
                        <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <span class="catalog-count" id="offersLiveCount">
                Mostrando <strong><?= count($products) ?></strong> oferta<?= count($products) === 1 ? '' : 's' ?>
            </span>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="bi bi-tag"></i></span>
                <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">No encontramos ofertas con ese criterio</h2>
                <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.25rem;">
                    Revisa todas las promociones activas disponibles en Ofertas.
                </p>
                <a href="<?= e(url('?page=ofertas')) ?>" class="btn btn-primary">Ver todas las ofertas</a>
            </div>
        <?php else: ?>
            <div class="products-grid-4" id="offersProductsGrid">
                <?php foreach ($products as $product): ?>
                    <?php require $productCardPartial; ?>
                <?php endforeach; ?>
            </div>
            <div class="empty-state" id="offersLiveEmpty" style="display: none;">
                <span class="empty-state-icon"><i class="bi bi-tag"></i></span>
                <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Sin coincidencias en Ofertas</h2>
                <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.15rem;">
                    Ningún producto en oferta comienza con las letras ingresadas.
                </p>
                <button type="button" class="btn btn-primary" data-reset-live-search="#offersProductsGrid">Mostrar todas las ofertas</button>
            </div>
        <?php endif; ?>
    </div>
</section>
