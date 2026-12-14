<?php
/**
 * Vista: Contacto y Atención Personalizada - Bonita Shop
 */
?>
<section class="page-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="<?= e(url('?page=inicio')) ?>">Inicio</a>
            <i class="bi bi-chevron-right breadcrumb-sep" aria-hidden="true"></i>
            <span>Contacto</span>
        </nav>
        <h1 class="page-banner-title">Contáctanos</h1>
        <p class="page-banner-desc">
            ¿Necesitas asesoramiento para elegir tu tono de maquillaje, armar tu rutina facial o inscribirte a un curso? Estamos para ayudarte.
        </p>
    </div>
</section>

<section class="section">
    <div class="container contact-layout">
        <!-- Información de la Tienda -->
        <aside class="contact-info-card">
            <span class="badge badge-category" style="margin-bottom: 0.65rem;">Atención Directa</span>
            <h2 style="font-size: var(--text-xl); font-weight: 800;">Bonita Shop Paraguay</h2>
            <p style="font-size: var(--text-sm); color: var(--color-text-secondary); margin-top: 0.35rem;">
                Visítanos en nuestra tienda y academia en Itauguá o escríbenos para envíos rápidos a todo el territorio nacional.
            </p>

            <div class="contact-detail-list">
                <div class="contact-detail-item">
                    <span class="contact-detail-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <div>
                        <strong style="font-size: var(--text-sm); display: block;">Ubicación</strong>
                        <span style="font-size: var(--text-sm); color: var(--color-text-secondary);"><?= e(STORE_ADDRESS) ?></span>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <span class="contact-detail-icon"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                    <div>
                        <strong style="font-size: var(--text-sm); display: block;">WhatsApp & Ventas</strong>
                        <span style="font-size: var(--text-sm); color: var(--color-text-secondary);"><?= e(STORE_PHONE) ?></span>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <span class="contact-detail-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                    <div>
                        <strong style="font-size: var(--text-sm); display: block;">Correo Electrónico</strong>
                        <span style="font-size: var(--text-sm); color: var(--color-text-secondary);"><?= e(STORE_EMAIL) ?></span>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <span class="contact-detail-icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                    <div>
                        <strong style="font-size: var(--text-sm); display: block;">Horario de Atención</strong>
                        <span style="font-size: var(--text-sm); color: var(--color-text-secondary);"><?= e(STORE_HOURS) ?></span>
                    </div>
                </div>
            </div>

            <a
                href="https://wa.me/<?= e(STORE_WHATSAPP) ?>?text=<?= rawurlencode('Hola Bonita Shop! Quisiera recibir asesoramiento.') ?>"
                target="_blank"
                rel="noopener"
                class="btn btn-whatsapp btn-block"
            >
                <i class="bi bi-whatsapp"></i>
                <span>Chatear por WhatsApp ahora</span>
            </a>
        </aside>

        <!-- Formulario de Contacto -->
        <div class="contact-form-card">
            <h2 style="font-size: var(--text-lg); font-weight: 800; margin-bottom: 0.35rem;">Envíanos un mensaje</h2>
            <p style="font-size: var(--text-sm); color: var(--color-text-secondary); margin-bottom: 1.35rem;">
                Completa el formulario y te responderemos en el día.
            </p>

            <?php if ($formSuccess): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle" aria-hidden="true"></i>
                    <span>¡Gracias por escribirnos! Recibimos tu mensaje correctamente y te responderemos muy pronto.</span>
                </div>
            <?php endif; ?>

            <?php if ($formError !== ''): ?>
                <div class="alert alert-error">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    <span><?= e($formError) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('index.php/')) ?>" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                <input type="hidden" name="contact_form" value="1">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="contactName">Nombre completo *</label>
                        <input
                            type="text"
                            id="contactName"
                            name="name"
                            value="<?= e($oldInput['name'] ?? '') ?>"
                            class="form-control"
                            required
                            placeholder="Tu nombre y apellido"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contactPhone">Teléfono / WhatsApp *</label>
                        <input
                            type="tel"
                            id="contactPhone"
                            name="phone"
                            value="<?= e($oldInput['phone'] ?? '') ?>"
                            class="form-control"
                            required
                            placeholder="Ej: 0981 123 456"
                        >
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="contactEmail">Correo electrónico</label>
                        <input
                            type="email"
                            id="contactEmail"
                            name="email"
                            value="<?= e($oldInput['email'] ?? '') ?>"
                            class="form-control"
                            placeholder="tucorreo@ejemplo.com"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contactSubject">Motivo de consulta</label>
                        <select id="contactSubject" name="subject" class="form-control">
                            <?php
                                $subjects = [
                                    'Asesoramiento de productos',
                                    'Consulta sobre envíos o pedidos',
                                    'Información sobre Cursos de Belleza',
                                    'Ventas mayoristas para salones',
                                ];
                                $currentSubject = $oldInput['subject'] ?? '';
                            ?>
                            <?php foreach ($subjects as $subj): ?>
                                <option value="<?= e($subj) ?>" <?= $currentSubject === $subj ? 'selected' : '' ?>>
                                    <?= e($subj) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contactMessage">Tu mensaje *</label>
                    <textarea
                        id="contactMessage"
                        name="message"
                        class="form-control"
                        required
                        placeholder="Cuéntanos en qué podemos ayudarte..."
                    ><?= e($oldInput['message'] ?? '') ?></textarea>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i>
                        <span>Enviar mensaje</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
