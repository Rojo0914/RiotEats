<section class="riot-page-top pb-5 min-vh-100" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-3">
        <div class="mb-5">
            <h1 class="display-4 fw-bold text-white mb-2"><?= htmlspecialchars($titulo) ?></h1>
            <p class="text-secondary fs-6 m-0"><?= htmlspecialchars($subtitulo) ?></p>
        </div>

        <div class="d-flex flex-column gap-3 mb-5">
            <?php foreach ($secciones as $sec): ?>
                <article class="riot-panel-card rounded-3 p-4">
                    <h2 class="h4 fw-bold text-white mb-2"><?= htmlspecialchars($sec['titulo']) ?></h2>
                    <p class="text-secondary lh-base m-0"><?= htmlspecialchars($sec['texto']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div>
            <a href="<?= url ?>index.php" class="riot-btn-outline d-inline-block text-decoration-none px-4">/ Volver al Inicio</a>
        </div>
    </div>
</section>