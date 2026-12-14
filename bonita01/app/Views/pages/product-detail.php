<?php
/**
 * Vista: Detalle Individual de Producto - Bonita Shop
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
$discountPercent = null;
if (!empty($product['old_price']) && $product['old_price'] > $product['price']) {
    $discountPercent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
}
$waConsultText = rawurlencode('Hola Bonita Shop! Quisiera consultar disponibilidad del producto: ' . $product['name'] . ' (' . formatPrice($product['price']) . ').');
?>
<section class="page-banner" style="padding-block: 1.25rem;">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación" style="margin-bottom: 0;">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <a href="<?= e(url('?page=catalogo')) ?>">Catálogo</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($product['category_slug']))) ?>"><?= e($product['category_name']) ?></a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span><?= e($product['name']) ?></span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="product-detail-card">
            <div class="product-detail-media">
                <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
            </div>

            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
                    <span class="product-detail-brand"><?= e($product['brand']) ?></span>
                    <span class="badge badge-category"><?= e($product['category_name']) ?></span>
                    <?php if ($discountPercent): ?>
                        <span class="badge badge-offer">Ahorra <?= (int)$discountPercent ?>%</span>
                    <?php endif; ?>
                    <?php if (!empty($product['is_new'])): ?>
                        <span class="badge badge-new">Novedad</span>
                    <?php endif; ?>
                </div>

                <h1 class="product-detail-title"><?= e($product['name']) ?></h1>

                <?php if (!empty($product['presentation'])): ?>
                    <p style="font-size: var(--text-sm); color: var(--color-text-muted); margin-bottom: 0.85rem;">
                        <i class="bi bi-box-seam"></i> Presentación: <strong><?= e($product['presentation']) ?></strong>
                    </p>
                <?php endif; ?>

                <div class="product-detail-price-box">
                    <span class="product-detail-price"><?= e(formatPrice($product['price'])) ?></span>
                    <?php if (!empty($product['old_price'])): ?>
                        <span class="product-old-price" style="font-size: 1rem;"><?= e(formatPrice($product['old_price'])) ?></span>
                    <?php endif; ?>
                </div>

                <p class="product-detail-desc"><?= e($product['description']) ?></p>

                <?php if (!empty($product['benefits']) && is_array($product['benefits'])): ?>
                    <ul class="product-benefits-list">
                        <?php foreach ($product['benefits'] as $benefit): ?>
                            <li>
                                <i class="bi bi-check-circle" aria-hidden="true"></i>
                                <span><?= e($benefit) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="product-detail-actions">
                    <div class="qty-selector" aria-label="Cantidad">
                        <button type="button" data-qty-minus aria-label="Disminuir cantidad">
                            <i class="bi bi-dash" aria-hidden="true"></i>
                        </button>
                        <input type="number" id="detailQtyInput" value="1" min="1" max="20" aria-label="Cantidad de unidades">
                        <button type="button" data-qty-plus aria-label="Aumentar cantidad">
                            <i class="bi bi-plus" aria-hidden="true"></i>
                        </button>
                    </div>

                    <button
                        type="button"
                        class="btn btn-primary"
                        data-add-cart="<?= (int)$product['id'] ?>"
                        data-qty-source="#detailQtyInput"
                    >
                        <i class="bi bi-cart-plus"></i>
                        <span>Agregar al carrito</span>
                    </button>

                    <button
                        type="button"
                        class="btn btn-soft"
                        data-toggle-wishlist="<?= (int)$product['id'] ?>"
                        aria-label="Guardar en favoritos"
                    >
                        <i class="bi bi-heart"></i>
                        <span>Favorito</span>
                    </button>

                    <a
                        href="https://wa.me/<?= e(STORE_WHATSAPP) ?>?text=<?= e($waConsultText) ?>"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-outline"
                    >
                        <i class="bi bi-whatsapp icon-whatsapp" aria-hidden="true"></i>
                        <span>Consultar</span>
                    </a>
                </div>
            </div>
        </div>

        <?php if (!empty($relatedProducts)): ?>
            <div style="margin-top: 3rem;">
                <div class="section-header">
                    <div class="section-title-group">
                        <h2 class="section-title">Productos Relacionados</h2>
                    </div>
                    <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($product['category_slug']))) ?>" class="section-link">
                        <span>Ver categoría</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="products-grid-4">
                    <?php foreach ($relatedProducts as $relItem): ?>
                        <?php $product = $relItem; require $productCardPartial; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
