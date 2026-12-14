<?php
/**
 * Vista: Mis Productos Favoritos - Bonita Shop
 */
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Favoritos</span>
        </nav>
        <h1 class="page-banner-title">Mis Favoritos</h1>
        <p class="page-banner-desc">
            Tus productos guardados para tu próxima compra o rutina de cuidado personal.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="empty-state" id="favoritesEmptyState" style="display: none;">
            <span class="empty-state-icon"><i class="bi bi-heart"></i></span>
            <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Aún no tienes favoritos guardados</h2>
            <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.35rem;">
                Pulsa el ícono del corazón en cualquier producto para guardarlo en tu lista personal.
            </p>
            <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-primary">Explorar catálogo</a>
        </div>

        <div class="products-grid-4" id="favoritesGridContainer"></div>
    </div>
</section>
