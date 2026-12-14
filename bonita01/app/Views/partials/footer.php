<!-- Franja de Confianza y Beneficios -->
<section class="benefits-strip" aria-label="Beneficios de comprar en Bonita Shop">
    <div class="container benefits-grid">
        <div class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><i class="bi bi-truck"></i></span>
            <div>
                <div class="benefit-title">Envíos a todo el país</div>
                <div class="benefit-desc">Rápido y seguro a tu ciudad</div>
            </div>
        </div>

        <div class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <div>
                <div class="benefit-title">Compras seguras</div>
                <div class="benefit-desc">Tus datos y pedidos protegidos</div>
            </div>
        </div>

        <div class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><i class="bi bi-credit-card"></i></span>
            <div>
                <div class="benefit-title">Varios métodos de pago</div>
                <div class="benefit-desc">Transferencia, QR, tarjeta y efectivo</div>
            </div>
        </div>

        <div class="benefit-item">
            <span class="benefit-icon" aria-hidden="true"><i class="bi bi-headset"></i></span>
            <div>
                <div class="benefit-title">Atención personalizada</div>
                <div class="benefit-desc">Te asesoramos en cada compra</div>
            </div>
        </div>
    </div>
</section>

<!-- Pie de Página Principal -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="<?= e(url('?page=inicio')) ?>" class="brand-logo">
                    <span class="brand-mark" aria-hidden="true">
                        <i class="bi bi-flower1"></i>
                    </span>
                    <span class="brand-text">
                        <span class="brand-title">
                            <span class="brand-bonita">Bonita</span>
                            <span class="brand-shop">Shop</span>
                        </span>
                        <span class="brand-tagline"><?= e(APP_TAGLINE) ?></span>
                    </span>
                </a>
                <p>
                    Tu espacio de belleza y formación profesional en Paraguay. Productos seleccionados de maquillaje, cuidado facial, corporal, capilar y depilación, junto a cursos prácticos para emprender.
                </p>
                <div class="footer-socials">
                    <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="<?= e(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="<?= e(SOCIAL_TIKTOK) ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://wa.me/<?= e(STORE_WHATSAPP) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div>
                <h3 class="footer-heading">Tienda Online</h3>
                <ul class="footer-links">
                    <li><a href="<?= e(url('?page=inicio')) ?>">Inicio</a></li>
                    <li><a href="<?= e(url('?page=categorias')) ?>">Categorías</a></li>
                    <li><a href="<?= e(url('?page=catalogo')) ?>">Catálogo completo</a></li>
                    <li><a href="<?= e(url('?page=ofertas')) ?>">Ofertas especiales</a></li>
                    <li><a href="<?= e(url('?page=novedades')) ?>">Novedades</a></li>
                    <li><a href="<?= e(url('?page=carrito')) ?>">Carrito de compras</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Academia Bonita</h3>
                <ul class="footer-links">
                    <li><a href="<?= e(url('?page=cursos&curso=extension-de-pestanas')) ?>">Extensión de Pestañas</a></li>
                    <li><a href="<?= e(url('?page=cursos&curso=unas-soft-gel')) ?>">Uñas Soft Gel</a></li>
                    <li><a href="<?= e(url('?page=cursos&curso=cosmetria')) ?>">Cosmetría Facial</a></li>
                    <li><a href="<?= e(url('?page=cursos&curso=colorimetria-capilar')) ?>">Colorimetría de Cabellos</a></li>
                    <li><a href="<?= e(url('?page=cursos&curso=peluqueria-profesional')) ?>">Peluquería Integral</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Contacto & Atención</h3>
                <ul class="footer-contact-list">
                    <li>
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span><?= e(STORE_ADDRESS) ?></span>
                    </li>
                    <li>
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <span><?= e(STORE_PHONE) ?></span>
                    </li>
                    <li>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <span><?= e(STORE_EMAIL) ?></span>
                    </li>
                    <li>
                        <i class="bi bi-clock" aria-hidden="true"></i>
                        <span><?= e(STORE_HOURS) ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Todos los derechos reservados.</span>
            <span>Itauguá, Paraguay | Cosmética, Belleza y Formación Profesional</span>
        </div>
    </div>
</footer>
