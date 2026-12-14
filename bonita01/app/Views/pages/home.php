<?php
/**
 * Vista Principal: Inicio (Home) - Bonita Shop
 */
$productCardPartial = dirname(__DIR__) . '/partials/product-card.php';
?>

<!-- 1. Hero Principal -->
<section class="hero-section" aria-label="Bienvenida a Bonita Shop">
    <div class="container hero-grid">
        <div class="hero-model-wrap">
            <img
                src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=800&q=85"
                alt="Maquillaje y cuidado facial luminoso en Bonita Shop"
                width="520"
                height="390"
            >
        </div>

        <div class="hero-content">
            <h1 class="hero-title">
                Productos de Belleza y Cursos Profesionales
                <span class="hero-script">para ti <i class="bi bi-heart hero-heart-icon" aria-hidden="true"></i></span>
            </h1>
            <p class="hero-subtitle">
                Maquillaje, limpieza facial, sérums, depilación en cera, cuidado corporal, capilar y formación certificada.
            </p>
            <div class="hero-actions">
                <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-primary">
                    <span>Ver productos</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                <a href="<?= e(url('?page=cursos')) ?>" class="btn btn-outline">
                    <i class="bi bi-mortarboard"></i>
                    <span>Explorar cursos</span>
                </a>
            </div>
        </div>

        <div class="hero-products-wrap">
            <img
                src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=85"
                alt="Selección de cosméticos, brochas y cuidado de la piel"
                width="520"
                height="390"
            >
        </div>
    </div>
</section>

<!-- 2. Acceso Rápido a Categorías -->
<section class="section-sm" aria-label="Categorías principales">
    <div class="container">
        <div class="quick-categories-grid">
            <?php foreach ($quickCategories as $cat): ?>
                <?php
                    $catHref = !empty($cat['is_course_link']) || $cat['slug'] === 'cursos'
                        ? url('?page=cursos')
                        : url('?page=catalogo&categoria=' . urlencode($cat['slug']));
                ?>
                <a href="<?= e($catHref) ?>" class="quick-cat-card">
                    <span class="quick-cat-icon" aria-hidden="true">
                        <i class="<?= e($cat['icon']) ?>"></i>
                    </span>
                    <span class="quick-cat-name"><?= e($cat['short_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Productos Destacados -->
<section class="section" aria-labelledby="heading-destacados">
    <div class="container">
        <div class="section-header">
            <div class="section-title-group">
                <h2 class="section-title" id="heading-destacados">Productos Destacados</h2>
            </div>
            <a href="<?= e(url('?page=catalogo')) ?>" class="section-link">
                <span>Ver todos</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="products-grid-6">
            <?php foreach ($featuredProducts as $product): ?>
                <?php require $productCardPartial; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Banner de Cursos de Belleza -->
<section class="section-sm" aria-labelledby="heading-cursos-home">
    <div class="container">
        <div class="courses-promo-box">
            <div class="courses-promo-left">
                <div>
                    <h2 class="courses-promo-title" id="heading-cursos-home">Cursos de Belleza</h2>
                    <p class="courses-promo-sub">Capacítate y emprende con práctica real y certificación.</p>
                    <a href="<?= e(url('?page=cursos')) ?>" class="btn btn-primary">
                        <span>Ver cursos</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="courses-promo-photo">
                    <img
                        src="<?= e(url('public/images/extension-pestanas.jpg')) ?>"
                        alt="Curso profesional de Extensión de Pestañas"
                        loading="lazy"
                    >
                </div>
            </div>

            <div class="courses-mini-grid">
                <?php foreach ($courses as $course): ?>
                    <a href="<?= e(url('?page=cursos&curso=' . urlencode($course['slug']))) ?>" class="course-mini-card">
                        <i class="<?= e($course['icon']) ?>" aria-hidden="true"></i>
                        <span><?= e($course['short_name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 5. Ofertas Especiales -->
<section class="section" aria-labelledby="heading-ofertas-home">
    <div class="container">
        <div class="section-header">
            <div class="section-title-group">
                <h2 class="section-title" id="heading-ofertas-home">Ofertas Imperdibles</h2>
                <p class="section-subtitle">Descuentos seleccionados en skincare, depilación, kits y cuidado capilar.</p>
            </div>
            <a href="<?= e(url('?page=ofertas')) ?>" class="section-link">
                <span>Ver todas las ofertas</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="products-grid-4">
            <?php foreach ($offerProducts as $product): ?>
                <?php require $productCardPartial; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Novedades Recientes -->
<section class="section" style="padding-top: 0.5rem;" aria-labelledby="heading-novedades-home">
    <div class="container">
        <div class="section-header">
            <div class="section-title-group">
                <h2 class="section-title" id="heading-novedades-home">Novedades</h2>
                <p class="section-subtitle">Últimos ingresos para renovar tu rutina facial, corporal y de maquillaje.</p>
            </div>
            <a href="<?= e(url('?page=novedades')) ?>" class="section-link">
                <span>Ver novedades</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="products-grid-4">
            <?php foreach ($newProducts as $product): ?>
                <?php require $productCardPartial; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
