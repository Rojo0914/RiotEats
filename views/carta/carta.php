<section class="hero hero-compact position-relative d-flex align-items-end pb-4">
    <img class="bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover" src="<?= url ?>assets/img/Carta/Carta.webp" alt="Carta">
    <div class="container position-relative z-2 pb-2" style="max-width: 1080px;">
        <h1 class="display-4 fw-bold text-white m-0">Carta</h1>
    </div>
</section>

<section class="py-5" style="background: #1f1f1f url('<?= url ?>assets/img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-4" style="max-width: 1080px;">
        <h2 class="display-5 fw-bold text-white mb-5">Nuestras Secciones</h2>
        
        <!-- g-0 en horizontal para que las diagonales encajen pegadas entre sí y gy-5 para separar las filas -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-0 gy-4 gy-lg-5 px-2 px-lg-0">
            <?php foreach ($categorias as $categoria):
                $id = $categoria->getId();
                $nombre = $categoria->getNombre();
            ?>
                <div class="col carta-col-overlap">
                    <a class="tile tile-lg d-block position-relative w-100" href="<?= url ?>index.php?controller=producto&action=categoria&id=<?= $id ?>">
                        <img src="<?= url . htmlspecialchars($categoria->getImagen()) ?>"
                             alt="<?= htmlspecialchars($nombre) ?>" class="w-100 h-100 object-fit-cover">
                        <span><?= htmlspecialchars($nombre) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>