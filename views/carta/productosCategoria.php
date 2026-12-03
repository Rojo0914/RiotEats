<section class="hero">
    <img class="bg" 
         src="<?= url . htmlspecialchars($categoria->getImagen()) ?>" 
         alt="<?= htmlspecialchars($categoria->getNombre()) ?>">
    <h1><?= htmlspecialchars($categoria->getNombre()) ?></h1>
</section>

<section class="sect b pat">
    <h2><?= htmlspecialchars($categoria->getNombre()) ?></h2>

    <div class="tiles burgers">
        <?php foreach ($productos as $producto): ?>
            <a class="tile" href="<?= url ?>index.php?controller=producto&action=detalle&id=<?= $producto->getId() ?>">
                <img src="<?= url . htmlspecialchars($producto->getImagen()) ?>" 
                     alt="<?= htmlspecialchars($producto->getNombre()) ?>">
                <span><?= htmlspecialchars($producto->getNombre()) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>