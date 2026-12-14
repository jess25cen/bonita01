<?php
/**
 * Vista Parcial: Cabecera Superior y Barra de Navegación Rosa
 */
?>
<!-- Barra Superior Informativa -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-info">
            <span class="topbar-item">
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <span><?= e(STORE_LOCATION) ?></span>
            </span>
            <span class="topbar-item">
                <i class="bi bi-truck" aria-hidden="true"></i>
                <span>Envíos a todo el país</span>
            </span>
            <span class="topbar-item hide-mobile">
                <i class="bi bi-credit-card" aria-hidden="true"></i>
                <span>Pagá de forma segura</span>
            </span>
        </div>
        <div class="topbar-socials" aria-label="Redes sociales de Bonita Shop">
            <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                <i class="bi bi-instagram"></i>
            </a>
            <a href="<?= e(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="<?= e(SOCIAL_TIKTOK) ?>" target="_blank" rel="noopener" aria-label="TikTok">
                <i class="bi bi-tiktok"></i>
            </a>
        </div>
    </div>
</div>

<!-- Cabecera Principal -->
<header class="site-header">
    <div class="container header-main">
        <!-- Logotipo -->
        <a href="<?= e(url('?page=inicio')) ?>" class="brand-logo" aria-label="Bonita Shop - Ir al inicio">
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

        <!-- Acciones: Mi Cuenta, Favoritos, Carrito y Menú Móvil -->
        <div class="header-actions">
            <button type="button" class="header-action-btn" data-open-account aria-label="Mi cuenta">
                <i class="bi bi-person"></i>
                <span id="accountLabel">Mi cuenta</span>
            </button>

            <a href="<?= e(url('?page=favoritos')) ?>" class="header-action-btn" aria-label="Favoritos">
                <i class="bi bi-heart"></i>
                <span>Favoritos</span>
                <span class="action-badge" id="wishlistCountBadge" style="display: none;">0</span>
            </a>

            <a href="<?= e(url('?page=carrito')) ?>" class="header-action-btn" aria-label="Carrito de compras">
                <i class="bi bi-cart3"></i>
                <span>Carrito</span>
                <span class="action-badge" id="cartCountBadge">0</span>
            </a>

            <button type="button" class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Abrir menú de navegación" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>

    <!-- Barra de Navegación Principal -->
    <nav class="navbar" id="mainNavbar" aria-label="Navegación principal">
        <div class="container">
            <ul class="navbar-list">
                <li class="nav-item">
                    <a href="<?= e(url('?page=inicio')) ?>" class="nav-link <?= ($currentPage ?? '') === 'inicio' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-house-door" aria-hidden="true"></i> Inicio</span>
                    </a>
                </li>

                <li class="nav-item has-dropdown" id="navCategoriesItem">
                    <a href="<?= e(url('?page=categorias')) ?>" class="nav-link <?= ($currentPage ?? '') === 'categorias' ? 'is-active' : '' ?>" data-dropdown-toggle>
                        <span class="nav-link-label"><i class="bi bi-grid" aria-hidden="true"></i> Categorías</span>
                        <i class="bi bi-chevron-down nav-chevron" aria-hidden="true"></i>
                    </a>
                    <div class="nav-dropdown" role="menu">
                        <?php foreach (($globalCategories ?? []) as $navCat): ?>
                            <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($navCat['slug']))) ?>" class="nav-dropdown-link">
                                <i class="<?= e($navCat['icon']) ?>" aria-hidden="true"></i>
                                <span><?= e($navCat['name']) ?></span>
                            </a>
                        <?php endforeach; ?>
                        <div class="nav-dropdown-divider"></div>
                        <a href="<?= e(url('?page=categorias')) ?>" class="nav-dropdown-link nav-dropdown-link--all">
                            <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                            <span>Ver todas las categorías</span>
                        </a>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="<?= e(url('?page=catalogo')) ?>" class="nav-link <?= ($currentPage ?? '') === 'catalogo' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-bag" aria-hidden="true"></i> Catálogo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= e(url('?page=ofertas')) ?>" class="nav-link <?= ($currentPage ?? '') === 'ofertas' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-tag" aria-hidden="true"></i> Ofertas</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= e(url('?page=novedades')) ?>" class="nav-link <?= ($currentPage ?? '') === 'novedades' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-stars" aria-hidden="true"></i> Novedades</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= e(url('?page=cursos')) ?>" class="nav-link <?= ($currentPage ?? '') === 'cursos' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-mortarboard" aria-hidden="true"></i> Cursos</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= e(url('?page=contacto')) ?>" class="nav-link <?= ($currentPage ?? '') === 'contacto' ? 'is-active' : '' ?>">
                        <span class="nav-link-label"><i class="bi bi-envelope" aria-hidden="true"></i> Contacto</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>
