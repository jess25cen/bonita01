<?php
/**
 * Vista: Cursos de Belleza Profesional - Bonita Shop Academia
 */
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Cursos de Belleza</span>
        </nav>
        <h1 class="page-banner-title">Academia de Cursos de Belleza</h1>
        <p class="page-banner-desc">
            Capacítate con grupos reducidos, práctica guiada paso a paso, materiales en aula y certificación para emprender tu propio negocio de belleza.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($enrollmentSuccess): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <span>¡Recibimos tu solicitud de inscripción! Nuestro equipo de Academia Bonita te contactará a la brevedad con las próximas fechas de inicio.</span>
            </div>
        <?php endif; ?>

        <?php if ($enrollmentError !== ''): ?>
            <div class="alert alert-error">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <span><?= e($enrollmentError) ?></span>
            </div>
        <?php endif; ?>

        <!-- Barra de Búsqueda Exclusiva de Cursos -->
        <form action="<?= e(url('index.php')) ?>" method="GET" class="section-search-bar" autocomplete="off" data-section-search-form>
            <input type="hidden" name="page" value="cursos">
            <div class="section-search-input-wrap">
                <i class="bi bi-search section-search-icon" aria-hidden="true"></i>
                <input
                    type="search"
                    name="q"
                    value="<?= e($searchQuery ?? '') ?>"
                    class="section-search-input"
                    data-live-filter-input="#coursesListContainer"
                    data-live-count-target="#coursesLiveCount"
                    data-live-empty-target="#coursesLiveEmpty"
                    data-live-item-label="curso"
                    placeholder="Buscar curso por sus primeras letras (ej: Extensión, Uñas, Cosmetría, Colorimetría, Peluquería)..."
                    aria-label="Buscar curso de belleza"
                >
                <button
                    type="button"
                    class="section-search-clear"
                    data-live-clear
                    aria-label="Limpiar búsqueda"
                    style="<?= !empty($searchQuery) ? 'display: inline-flex;' : 'display: none;' ?>"
                >
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <button type="submit" class="btn btn-primary section-search-btn">
                <i class="bi bi-search"></i>
                <span>Buscar</span>
            </button>
        </form>

        <div class="section-filter-meta" style="justify-content: flex-end; margin-top: -0.35rem;">
            <span class="catalog-count" id="coursesLiveCount">
                Mostrando <strong><?= count($courses) ?></strong> curso<?= count($courses) === 1 ? '' : 's' ?>
            </span>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="bi bi-mortarboard"></i></span>
                <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">No encontramos cursos con ese nombre</h2>
                <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.25rem;">
                    Revisa nuestra oferta académica completa de formación profesional.
                </p>
                <a href="<?= e(url('?page=cursos')) ?>" class="btn btn-primary">Ver todos los cursos</a>
            </div>
        <?php else: ?>
        <div class="courses-list" id="coursesListContainer">
            <?php foreach ($courses as $course): ?>
                <?php
                    $isHighlighted = !empty($selectedCourse) && $selectedCourse['slug'] === $course['slug'];
                    $waCourseMsg = rawurlencode('Hola Bonita Shop! Me gustaría recibir información sobre fechas e inscripción para el curso de ' . $course['name'] . '.');
                ?>
                <article
                    id="<?= e($course['slug']) ?>"
                    class="course-full-card"
                    data-search-item
                    data-search-name="<?= e($course['name']) ?>"
                    data-search-alt="<?= e($course['short_name']) ?>"
                    style="<?= $isHighlighted ? 'border: 2px solid var(--color-primary); box-shadow: var(--shadow-md);' : '' ?>"
                >
                    <div class="course-full-media">
                        <img src="<?= e($course['image']) ?>" alt="<?= e($course['name']) ?>" loading="lazy">
                    </div>

                    <div class="course-full-body">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
                            <h2 style="font-size: var(--text-xl); font-weight: 800; display: flex; align-items: center; gap: 0.55rem;">
                                <i class="<?= e($course['icon']) ?> icon-primary" aria-hidden="true"></i>
                                <span><?= e($course['name']) ?></span>
                            </h2>
                            <span class="badge badge-category"><i class="bi bi-award" aria-hidden="true"></i> <?= e($course['certificate']) ?></span>
                        </div>

                        <div class="course-meta-pills">
                            <span class="course-meta-pill">
                                <i class="bi bi-geo-alt"></i> <?= e($course['modality']) ?>
                            </span>
                            <span class="course-meta-pill">
                                <i class="bi bi-clock"></i> <?= e($course['duration']) ?>
                            </span>
                            <span class="course-meta-pill">
                                <i class="bi bi-calendar3"></i> <?= e($course['schedule']) ?>
                            </span>
                        </div>

                        <p style="color: var(--color-text-secondary); font-size: var(--text-base);">
                            <?= e($course['description']) ?>
                        </p>

                        <?php if (!empty($course['topics'])): ?>
                            <div>
                                <h3 style="font-size: var(--text-xs); text-transform: uppercase; letter-spacing: 0.06em; color: var(--color-text-muted); margin-bottom: 0.45rem;">
                                    Lo que aprenderás:
                                </h3>
                                <ul class="course-topics-grid">
                                    <?php foreach ($course['topics'] as $topic): ?>
                                        <li>
                                            <i class="bi bi-check-circle" aria-hidden="true"></i>
                                            <span><?= e($topic) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($course['includes_kit'])): ?>
                            <div style="font-size: var(--text-xs); color: var(--color-primary-dark); background-color: var(--color-pink-blush); padding: 0.5rem 0.85rem; border-radius: var(--radius-xs); font-weight: 600;">
                                <i class="bi bi-gift"></i> <?= e($course['includes_kit']) ?>
                            </div>
                        <?php endif; ?>

                        <div class="course-full-footer">
                            <div>
                                <span class="course-price-label">Inversión total del curso</span>
                                <span class="course-price-value"><?= e(formatPrice($course['price'])) ?></span>
                            </div>

                            <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                                <a
                                    href="#formulario-inscripcion"
                                    class="btn btn-primary"
                                    data-select-course="<?= e($course['name']) ?>"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Reservar mi cupo</span>
                                </a>
                                <a
                                    href="https://wa.me/<?= e(STORE_WHATSAPP) ?>?text=<?= e($waCourseMsg) ?>"
                                    target="_blank"
                                    rel="noopener"
                                    class="btn btn-outline"
                                >
                                    <i class="bi bi-whatsapp icon-whatsapp" aria-hidden="true"></i>
                                    <span>Consultar por WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="empty-state" id="coursesLiveEmpty" style="display: none;">
            <span class="empty-state-icon"><i class="bi bi-mortarboard"></i></span>
            <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.4rem;">Sin coincidencias en Cursos</h2>
            <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.15rem;">
                Ningún curso de nuestra academia comienza con las letras ingresadas.
            </p>
            <button type="button" class="btn btn-primary" data-reset-live-search="#coursesListContainer">Mostrar todos los cursos</button>
        </div>
        <?php endif; ?>

        <!-- Formulario de Preinscripción / Reserva de Cupo -->
        <div class="enrollment-box" id="formulario-inscripcion">
            <div class="section-header" style="margin-bottom: 1.25rem;">
                <div class="section-title-group">
                    <h2 class="section-title">Solicitar Inscripción o Programa</h2>
                    <p class="section-subtitle">Completa tus datos y te enviaremos el calendario de inicio y facilidades de pago.</p>
                </div>
            </div>

            <form action="<?= e(url('index.php/')) ?>" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                <input type="hidden" name="course_enrollment" value="1">

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="enrollName">Nombre y apellido *</label>
                        <input type="text" id="enrollName" name="name" class="form-control" required placeholder="Tu nombre completo">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="enrollPhone">Celular / WhatsApp *</label>
                        <input type="tel" id="enrollPhone" name="phone" class="form-control" required placeholder="Ej: 0981 000 000">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="enrollCourseSelect">Curso de interés *</label>
                        <select id="enrollCourseSelect" name="course_name" class="form-control" required>
                            <?php foreach (($allCourses ?? $courses) as $c): ?>
                                <option
                                    value="<?= e($c['name']) ?>"
                                    <?= (!empty($selectedCourse) && $selectedCourse['slug'] === $c['slug']) ? 'selected' : '' ?>
                                >
                                    <?= e($c['name']) ?> — <?= e(formatPrice($c['price'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="enrollEmail">Correo electrónico (opcional)</label>
                        <input type="email" id="enrollEmail" name="email" class="form-control" placeholder="tucorreo@ejemplo.com">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="enrollNotes">Consulta adicional o disponibilidad horaria</label>
                    <textarea id="enrollNotes" name="notes" class="form-control" style="min-height: 85px;" placeholder="¿Tienes experiencia previa o prefieres algún turno en especial?"></textarea>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i>
                        <span>Enviar solicitud de cupo</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
