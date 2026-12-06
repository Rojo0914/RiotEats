<section class="hero hero-compact position-relative d-flex align-items-end pb-4">
    <img class="bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover" 
         src="<?= url . htmlspecialchars($categoria->getImagen()) ?>" 
         alt="<?= htmlspecialchars($categoria->getNombre()) ?>">
    <div class="container position-relative z-2 pb-2">
        <h1 class="display-4 fw-bold text-white m-0"><?= htmlspecialchars($categoria->getNombre()) ?></h1>
    </div>
</section>

<section class="py-5" style="background: #1f1f1f url('<?= url ?>assets/img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-4">
        <h2 class="display-5 fw-bold text-white mb-5"><?= htmlspecialchars($categoria->getNombre()) ?></h2>

        <!-- g-0 en horizontal + carta-col-overlap para que encajen pegadas en diagonal -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-0 gy-4 px-2 px-lg-0">
            <?php foreach ($productos as$producto): ?>
                <div class="col carta-col-overlap">
                    <a class="tile tile-sm d-block position-relative w-100" href="<?= url ?>index.php?controller=producto&action=detalle&id=<?= $producto->getId() ?>">
                        <img src="<?= url . htmlspecialchars($producto->getImagen()) ?>" 
                             alt="<?= htmlspecialchars($producto->getNombre()) ?>" class="w-100 h-100 object-fit-cover">
                        <span><?= htmlspecialchars($producto->getNombre()) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>