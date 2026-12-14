<?php
/**
 * Vista: Categorías de Productos y Servicios - Bonita Shop
 */
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Categorías</span>
        </nav>
        <h1 class="page-banner-title">Nuestras Categorías</h1>
        <p class="page-banner-desc">
            Encuentra todo lo que necesitas organizado por especialidad: maquillaje, rutina facial, depilación profesional, cuidado corporal, capilar y academia.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="categories-showcase-grid">
            <?php foreach ($categories as $cat): ?>
                <?php $count = $categoryCounts[$cat['slug']] ?? 0; ?>
                <article class="category-showcase-card">
                    <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($cat['slug']))) ?>" class="category-showcase-img">
                        <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                    </a>
                    <div class="category-showcase-body">
                        <div class="category-showcase-top">
                            <h2 class="category-showcase-title">
                                <i class="<?= e($cat['icon']) ?>"></i>
                                <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($cat['slug']))) ?>">
                                    <?= e($cat['name']) ?>
                                </a>
                            </h2>
                            <span class="badge badge-category"><?= (int)$count ?> productos</span>
                        </div>
                        <p style="font-size: var(--text-sm); color: var(--color-text-secondary); margin-bottom: 0.75rem;">
                            <?= e($cat['description']) ?>
                        </p>
                        <div style="margin-top: auto;">
                            <a href="<?= e(url('?page=catalogo&categoria=' . urlencode($cat['slug']))) ?>" class="section-link" style="padding-bottom: 0;">
                                <span>Explorar categoría</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

            <!-- Tarjeta destacada de Academia / Cursos -->
            <article class="category-showcase-card" style="background-color: var(--color-pink-blush); border-color: var(--color-pink-border);">
                <a href="<?= e(url('?page=cursos')) ?>" class="category-showcase-img">
                    <img src="<?= e(url('public/images/extension-pestanas.jpg')) ?>" alt="Cursos de Belleza Bonita Shop" loading="lazy">
                </a>
                <div class="category-showcase-body">
                    <div class="category-showcase-top">
                        <h2 class="category-showcase-title">
                            <i class="bi bi-mortarboard" aria-hidden="true"></i>
                            <a href="<?= e(url('?page=cursos')) ?>">Cursos de Belleza</a>
                        </h2>
                        <span class="badge badge-offer"><?= (int)$coursesCount ?> cursos</span>
                    </div>
                    <p style="font-size: var(--text-sm); color: var(--color-text-secondary); margin-bottom: 0.75rem;">
                        Extensión de pestañas, uñas Soft Gel, cosmetría, colorimetría y peluquería con práctica real y certificado.
                    </p>
                    <div style="margin-top: auto;">
                        <a href="<?= e(url('?page=cursos')) ?>" class="section-link" style="padding-bottom: 0;">
                            <span>Ver programas y horarios</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
