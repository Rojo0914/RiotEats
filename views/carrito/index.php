<?php
// Variables que llegan desde carritoController::index(): $lineas y $total
?>
<section class="sect pat carrito-page">
    <div class="carrito-container">
        <h1 class="carrito-titulo">Detalles del carrito</h1>

        <?php if (empty($lineas)) { ?>
            <div class="carrito-vacio-box">
                <p class="vacio">Tu carrito está vacío.</p>
                <a class="btn o" href="<?= url ?>index.php?controller=categoria&action=index">/ Ver la carta</a>
            </div>
        <?php } else { ?>
            <div class="carrito-lista">
                <?php foreach ($lineas as $linea) { 
                    $producto = $linea['producto'];
                    $ingredientesBase = array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $producto->getDescripcion())));
                ?>
                    <article class="carrito-card">
                        <div class="carrito-card-top">
                            <div class="carrito-card-info">
                                <h2>
                                    <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ((int)$linea['cantidad'] > 1): ?>
                                        <span class="qty-badge">×<?= (int)$linea['cantidad'] ?></span>
                                    <?php endif; ?>
                                </h2>

                                <div class="carrito-card-actions">
                                    <span class="btn xl carrito-precio-btn">
                                        / <?= number_format($linea['subtotal'], 2, '.', '') ?> €
                                    </span>

                                    <form action="<?= url ?>index.php?controller=carrito&action=quitar" method="POST">
                                        <input type="hidden" name="clave" value="<?= htmlspecialchars($linea['clave'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn o carrito-quitar-btn">/ Quitar del carrito</button>
                                    </form>
                                </div>
                            </div>

                            <div class="carrito-card-img">
                                <?php if ($producto->getImagen()) { ?>
                                    <img src="<?= url . htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>" 
                                         alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>">
                                <?php } ?>
                            </div>
                        </div>

                        <!-- DESPLEGABLE RECOGIDO POR DEFECTO (sin atributo open) -->
                        <details class="carrito-detalles">
                            <summary class="carrito-detalles-toggle">
                                <span>Detalles</span>
                                <span class="flecha-cerrada">&gt;</span>
                                <span class="flecha-abierta">v</span>
                            </summary>

                            <div class="carrito-detalles-body">
                                <?php if (!empty($ingredientesBase)) { ?>
                                    <ul class="lista-base">
                                        <?php foreach ($ingredientesBase as $ing) { ?>
                                            <li><?= htmlspecialchars($ing, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>

                                <?php if (!empty($linea['extras'])) { ?>
                                    <div class="bloque-extras">
                                        <h3>Tus extras</h3>
                                        <?php foreach ($linea['extras'] as $ext) { 
                                            $precioExtTotal = (float)$ext['precio'] * (int)$ext['cantidad'];
                                        ?>
                                            <div class="ticket-row">
                                                <span class="ticket-label">
                                                    <?= (int)$ext['cantidad'] > 1 ? (int)$ext['cantidad'] . 'x ' : '' ?><?= htmlspecialchars($ext['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                                <span class="ticket-dots"></span>
                                                <span class="ticket-price"><?= number_format($precioExtTotal, 2, '.', '') ?>€</span>
                                            </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </details>
                    </article>
                <?php } ?>
            </div>

            <!-- RESUMEN TOTAL A PAGAR -->
            <div class="carrito-resumen">
                <h2>Total a pagar</h2>

                <div class="resumen-lineas">
                    <?php foreach ($lineas as $linea) { 
                        $producto = $linea['producto'];
                        $resumenExtras = '';
                        if (!empty($linea['extras'])) {
                            $nombresExt = [];
                            foreach ($linea['extras'] as $ext) {
                                $nombresExt[] = ($ext['cantidad'] > 1 ? $ext['cantidad'] . 'x ' : '') . $ext['nombre'];
                            }
                            $resumenExtras = ' (' . implode(', ', $nombresExt) . ')';
                        }
                    ?>
                        <div class="ticket-row resumen-item">
                            <span class="ticket-label">
                                <?= (int)$linea['cantidad'] ?> x <?= htmlspecialchars($producto->getNombre() . $resumenExtras, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="ticket-dots"></span>
                            <span class="ticket-price"><?= number_format($linea['subtotal'], 2, '.', '') ?>€</span>
                        </div>
                    <?php } ?>
                </div>

                <hr class="resumen-divider">

                <div class="resumen-total-final">
                    <?= number_format($total, 2, '.', '') ?>€
                </div>

                <div class="resumen-pagar-wrap">
                    <a href="<?= url ?>index.php?controller=carrito&action=pagar" class="btn o carrito-pagar-btn">
                        / Pagar
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</section>