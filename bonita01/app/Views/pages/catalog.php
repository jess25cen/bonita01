<?php
/**
 * Vista: Catálogo de Productos con Filtros, Búsqueda y Ordenamiento
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <a href="<?= e(url('?page=catalogo')) ?>">Catálogo</a>
            <?php if (!empty($activeCategory)): ?>
                <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
                <span><?= e($activeCategory['name']) ?></span>
            <?php endif; ?>
        </nav>
        <h1 class="page-banner-title"><?= e($heading) ?></h1>
        <p class="page-banner-desc"><?= e($subheading) ?></p>
    </div>
</section>

<section class="section">
    <div class="container catalog-layout">
        <!-- Barra Lateral de Filtros -->
        <aside class="catalog-sidebar" aria-label="Filtros de productos">
            <div class="sidebar-block">
                <h2 class="sidebar-title">Categorías</h2>
                <ul class="sidebar-cat-list">
                    <li>
                        <a href="<?= e(url('?page=catalogo')) ?>" class="sidebar-cat-link <?= empty($filters['categoria']) ? 'is-active' : '' ?>">
                            <span>Todas las categorías</span>
                            <span class="sidebar-count"><?= array_sum($categoryCounts) ?></span>
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a
                                href="<?= e(url('?page=catalogo&categoria=' . urlencode($cat['slug']))) ?>"
                                class="sidebar-cat-link <?= ($filters['categoria'] ?? '') === $cat['slug'] ? 'is-active' : '' ?>"
                            >
                                <span><?= e($cat['name']) ?></span>
                                <span class="sidebar-count"><?= (int)($categoryCounts[$cat['slug']] ?? 0) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-block">
                <h2 class="sidebar-title">Filtrar por precio</h2>
                <form action="<?= e(url('index.php')) ?>" method="GET" style="display: flex; flex-direction: column; gap: 0.85rem;">
                    <input type="hidden" name="page" value="catalogo">
                    <?php if (!empty($filters['categoria'])): ?>
                        <input type="hidden" name="categoria" value="<?= e($filters['categoria']) ?>">
                    <?php endif; ?>
                    <?php if (!empty($filters['q'])): ?>
                        <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label" for="sidebarMaxPrice">Precio máximo (Gs.)</label>
                        <select id="sidebarMaxPrice" name="max_price" class="form-control">
                            <option value="">Sin límite</option>
                            <option value="100000" <?= ($filters['max_price'] ?? '') === '100000' ? 'selected' : '' ?>>Hasta Gs. 100.000</option>
                            <option value="150000" <?= ($filters['max_price'] ?? '') === '150000' ? 'selected' : '' ?>>Hasta Gs. 150.000</option>
                            <option value="200000" <?= ($filters['max_price'] ?? '') === '200000' ? 'selected' : '' ?>>Hasta Gs. 200.000</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="bi bi-sliders"></i> Aplicar precio
                    </button>

                    <?php if (!empty($filters['categoria']) || !empty($filters['q']) || !empty($filters['max_price'])): ?>
                        <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-outline btn-block">
                            Ver todo el catálogo
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </aside>

        <!-- Contenido Principal del Catálogo -->
        <div>
            <!-- Barra de Búsqueda Exclusiva del Catálogo -->
            <form action="<?= e(url('index.php')) ?>" method="GET" class="section-search-bar" autocomplete="off" data-section-search-form>
                <input type="hidden" name="page" value="catalogo">
                <?php if (!empty($filters['categoria'])): ?>
                    <input type="hidden" name="categoria" value="<?= e($filters['categoria']) ?>">
                <?php endif; ?>
                <?php if (!empty($filters['max_price'])): ?>
                    <input type="hidden" name="max_price" value="<?= e($filters['max_price']) ?>">
                <?php endif; ?>

                <div class="section-search-input-wrap">
                    <i class="bi bi-search section-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        name="q"
                        value="<?= e($filters['q'] ?? '') ?>"
                        class="section-search-input"
                        data-live-filter-input="#catalogProductsGrid"
                        data-live-count-target="#catalogLiveCount"
                        data-live-empty-target="#catalogLiveEmpty"
                        placeholder="<?= !empty($activeCategory) ? 'Buscar en ' . e($activeCategory['name']) . ' por sus primeras letras...' : 'Buscar producto en el catálogo por sus primeras letras...' ?>"
                        aria-label="Buscar producto en el catálogo"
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

            <div class="catalog-toolbar">
                <div class="catalog-count" id="catalogLiveCount">
                    Mostrando <strong><?= count($products) ?></strong> producto<?= count($products) === 1 ? '' : 's' ?>
                    <?php if (!empty($filters['q'])): ?>
                        para <strong>"<?= e($filters['q']) ?>"</strong>
                    <?php endif; ?>
                </div>

                <form action="<?= e(url('index.php')) ?>" method="GET" class="catalog-sort-form">
                    <input type="hidden" name="page" value="catalogo">
                    <?php if (!empty($filters['categoria'])): ?>
                        <input type="hidden" name="categoria" value="<?= e($filters['categoria']) ?>">
                    <?php endif; ?>
                    <?php if (!empty($filters['q'])): ?>
                        <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                    <?php endif; ?>
                    <?php if (!empty($filters['max_price'])): ?>
                        <input type="hidden" name="max_price" value="<?= e($filters['max_price']) ?>">
                    <?php endif; ?>

                    <label for="sortOrderSelect" style="font-size: var(--text-sm); font-weight: 600;">Ordenar por:</label>
                    <select id="sortOrderSelect" name="orden" onchange="this.form.submit()">
                        <option value="destacados" <?= ($filters['orden'] ?? '') === 'destacados' ? 'selected' : '' ?>>Destacados</option>
                        <option value="precio_asc" <?= ($filters['orden'] ?? '') === 'precio_asc' ? 'selected' : '' ?>>Menor precio</option>
                        <option value="precio_desc" <?= ($filters['orden'] ?? '') === 'precio_desc' ? 'selected' : '' ?>>Mayor precio</option>
                        <option value="nuevos" <?= ($filters['orden'] ?? '') === 'nuevos' ? 'selected' : '' ?>>Más recientes</option>
                        <option value="nombre_asc" <?= ($filters['orden'] ?? '') === 'nombre_asc' ? 'selected' : '' ?>>Nombre (A - Z)</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-search"></i></span>
                    <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">No encontramos productos con esos filtros</h2>
                    <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.25rem;">
                        Prueba buscando con las primeras letras del nombre del producto o explora el catálogo completo.
                    </p>
                    <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-primary">Ver todos los productos</a>
                </div>
            <?php else: ?>
                <div class="products-grid-3" id="catalogProductsGrid">
                    <?php foreach ($products as $product): ?>
                        <?php require $productCardPartial; ?>
                    <?php endforeach; ?>
                </div>
                <div class="empty-state" id="catalogLiveEmpty" style="display: none;">
                    <span class="empty-state-icon"><i class="bi bi-search"></i></span>
                    <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Sin coincidencias en este catálogo</h2>
                    <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.15rem;">
                        Ningún producto de esta vista comienza con las letras ingresadas.
                    </p>
                    <button type="button" class="btn btn-primary" data-reset-live-search="#catalogProductsGrid">Mostrar todos</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
