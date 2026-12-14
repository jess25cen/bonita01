<?php
/**
 * Vista: Página 404 - No encontrada
 */
?>
<section class="section">
    <div class="container">
        <div class="empty-state">
            <span class="empty-state-icon"><i class="bi bi-compass"></i></span>
            <h1 style="font-size: var(--text-xl); font-weight: 800; margin-bottom: 0.5rem;">La página que buscas no está disponible</h1>
            <p style="color: var(--color-text-secondary); font-size: var(--text-sm); margin-bottom: 1.5rem;">
                Puede que el enlace haya cambiado. Regresa al inicio o explora nuestro catálogo de belleza.
            </p>
            <div style="display: inline-flex; gap: 0.75rem; flex-wrap: wrap; justify-content: center;">
                <a href="<?= e(url('?page=inicio')) ?>" class="btn btn-primary">Ir al Inicio</a>
                <a href="<?= e(url('?page=catalogo')) ?>" class="btn btn-outline">Ver Catálogo</a>
            </div>
        </div>
    </div>
</section>
