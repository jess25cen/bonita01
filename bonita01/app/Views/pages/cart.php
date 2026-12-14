<?php
/**
 * Vista: Carrito de Compras y Confirmación de Pedido - Bonita Shop
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Carrito de Compras</span>
        </nav>
        <h1 class="page-banner-title">Tu Carrito de Compras</h1>
        <p class="page-banner-desc">
            Revisa tus productos seleccionados, ajusta las cantidades y confirma tu pedido de forma rápida y segura.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Estado carrito vacío -->
        <div class="empty-state" id="cartEmptyState" style="display: none;">
            <span class="empty-state-icon"><i class="bi bi-cart3"></i></span>
            <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Tu carrito aún está vacío</h2>
            <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.35rem;">
                Explora nuestras categorías de maquillaje, limpieza facial, sérums, depilación y cuidado capilar.
            </p>
            <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-primary">
                <i class="bi bi-bag" aria-hidden="true"></i> Explorar productos
            </a>
        </div>

        <!-- Contenido activo del carrito -->
        <div class="cart-layout" id="cartFilledLayout" style="display: none;">
            <div>
                <div class="cart-items-box">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 0.9rem; margin-bottom: 0.75rem; border-bottom: 1px solid #f0e1e7;">
                        <h2 style="font-size: var(--text-md); font-weight: 800;">Productos en tu bolsa</h2>
                        <button type="button" id="clearCartBtn" style="font-size: var(--text-xs); color: var(--color-text-muted); font-weight: 600;">
                            <i class="bi bi-trash3"></i> Vaciar carrito
                        </button>
                    </div>
                    <div id="cartItemsContainer"></div>
                </div>

                <div style="margin-top: 1rem;">
                    <a href="<?= e(url('?page=catalogo')) ?>" class="section-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Seguir comprando</span>
                    </a>
                </div>
            </div>

            <!-- Resumen y Datos de Envío -->
            <aside class="cart-summary-box" aria-label="Resumen del pedido">
                <h2 style="font-size: var(--text-md); font-weight: 800; margin-bottom: 1rem;">Resumen de Compra</h2>

                <div class="summary-row">
                    <span>Subtotal (<span id="summaryItemsCount">0</span> ítems)</span>
                    <strong id="summarySubtotal">Gs. 0</strong>
                </div>
                <div class="summary-row">
                    <span>Modalidad de entrega</span>
                    <span id="summaryShippingCost">A coordinar</span>
                </div>
                <div class="summary-row is-total">
                    <span>Total estimado</span>
                    <span id="summaryTotal">Gs. 0</span>
                </div>

                <form id="checkoutOrderForm" style="margin-top: 1.25rem; display: flex; flex-direction: column; gap: 0.85rem;">
                    <div class="form-group">
                        <label class="form-label" for="orderCustomerName">Tu nombre y apellido *</label>
                        <input type="text" id="orderCustomerName" class="form-control" required placeholder="Ej: Valeria Gómez">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="orderDeliveryType">Entrega *</label>
                        <select id="orderDeliveryType" class="form-control">
                            <option value="Delivery / Encomienda nacional">Envío a domicilio / Encomienda</option>
                            <option value="Retiro en tienda (Itauguá)">Retiro sin costo en tienda (Itauguá)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="orderCity">Ciudad / Dirección de referencia *</label>
                        <input type="text" id="orderCity" class="form-control" required placeholder="Ej: Itauguá Centro / Asunción">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="orderPaymentMethod">Método de pago preferido</label>
                        <select id="orderPaymentMethod" class="form-control">
                            <option value="Transferencia bancaria / Alias">Transferencia bancaria / Alias</option>
                            <option value="Pago QR / Tarjeta">Pago QR / Tarjeta</option>
                            <option value="Efectivo contra entrega">Efectivo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-whatsapp btn-block" style="margin-top: 0.35rem;">
                        <i class="bi bi-whatsapp"></i>
                        <span>Confirmar pedido por WhatsApp</span>
                    </button>
                </form>

                <p style="font-size: 0.75rem; color: var(--color-text-muted); text-align: center; margin-top: 0.85rem;">
                    <i class="bi bi-shield-lock"></i> Atención directa y confirmación inmediata de stock.
                </p>
            </aside>
        </div>

        <?php if (!empty($suggestedProducts)): ?>
            <div style="margin-top: 3rem;">
                <div class="section-header">
                    <div class="section-title-group">
                        <h2 class="section-title">Completa tu Rutina</h2>
                    </div>
                </div>
                <div class="products-grid-4">
                    <?php foreach ($suggestedProducts as $product): ?>
                        <?php require $productCardPartial; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
