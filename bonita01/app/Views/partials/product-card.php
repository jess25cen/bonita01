<?php
/**
 * Componente Reutilizable: Tarjeta de Producto ($product)
 */
$discountPercent = null;
if (!empty($product['old_price']) && $product['old_price'] > $product['price']) {
    $discountPercent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
}
$detailUrl = url('?page=producto&id=' . (int)$product['id']);
?>
<article
    class="product-card"
    data-product-id="<?= (int)$product['id'] ?>"
    data-search-item
    data-search-name="<?= e($product['name']) ?>"
>
    <div class="product-badges">
        <?php if ($discountPercent): ?>
            <span class="badge badge-offer">-<?= (int)$discountPercent ?>%</span>
        <?php endif; ?>
        <?php if (!empty($product['is_new'])): ?>
            <span class="badge badge-new">Nuevo</span>
        <?php endif; ?>
    </div>

    <button
        type="button"
        class="wishlist-btn"
        data-toggle-wishlist="<?= (int)$product['id'] ?>"
        aria-label="Guardar <?= e($product['name']) ?> en favoritos"
        title="Agregar a favoritos"
    >
        <i class="bi bi-heart"></i>
    </button>

    <a href="<?= e($detailUrl) ?>" class="product-thumb">
        <img
            src="<?= e($product['image']) ?>"
            alt="<?= e($product['name']) ?>"
            loading="lazy"
            width="320"
            height="320"
        >
    </a>

    <div class="product-body">
        <span class="product-category-label"><?= e($product['category_name']) ?></span>
        <h3 class="product-title">
            <a href="<?= e($detailUrl) ?>"><?= e($product['name']) ?></a>
        </h3>

        <div class="product-price-row">
            <span class="product-price"><?= e(formatPrice($product['price'])) ?></span>
            <?php if (!empty($product['old_price'])): ?>
                <span class="product-old-price"><?= e(formatPrice($product['old_price'])) ?></span>
            <?php endif; ?>
        </div>

        <button
            type="button"
            class="btn-add-cart"
            data-add-cart="<?= (int)$product['id'] ?>"
        >
            <i class="bi bi-cart-plus"></i>
            <span>Agregar</span>
        </button>
    </div>
</article>
