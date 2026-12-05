<?php
// Variables que llegan desde carritoController::index(): $lineas y$total
?>
<section class="riot-page-top pb-5 min-vh-100" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-3">
        <h1 class="display-4 fw-bold text-white mb-5">Detalles del carrito</h1>

        <?php if (empty($lineas)): ?>
            <div class="bg-dark border border-secondary border-opacity-25 rounded-3 p-5 text-center">
                <p class="fs-5 text-secondary mb-4">Tu carrito está vacío.</p>
                <a class="riot-btn-outline d-inline-block text-decoration-none" href="<?= url ?>index.php?controller=categoria&action=index">/ Ver la carta</a>
            </div>
        <?php else: ?>
            <!-- LISTA DE PRODUCTOS EN EL CARRITO -->
            <div class="d-flex flex-column gap-4 mb-5">
                <?php foreach ($lineas as$linea): 
                    $producto =$linea['producto'];
                    $ingredientesBase = array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string)$producto->getDescripcion())));
                ?>
                    <article class="carrito-card rounded-3 overflow-hidden">
                        <div class="row g-0 align-items-center">
                            <!-- Información y botones -->
                            <div class="col-12 col-md-8 p-4">
                                <h2 class="h3 fw-bold text-white mb-3">
                                    <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ((int)$linea['cantidad'] > 1): ?>
                                        <span class="badge bg-danger ms-2 fs-6">×<?= (int)$linea['cantidad'] ?></span>
                                    <?php endif; ?>
                                </h2>

                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="riot-btn fs-6 px-4 py-2">
                                        / <?= number_format($linea['subtotal'], 2, '.', '') ?> €
                                    </span>

                                    <form action="<?= url ?>index.php?controller=carrito&action=quitar" method="POST" class="m-0">
                                        <input type="hidden" name="clave" value="<?= htmlspecialchars($linea['clave'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="riot-btn-outline py-2 px-4">/ Quitar del carrito</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Imagen del producto -->
                            <div class="col-12 col-md-4 carrito-card-img">
                                <?php if ($producto->getImagen()): ?>
                                    <img src="<?= url . htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>" 
                                         alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                                         class="w-100 h-100 object-fit-cover">
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- DESPLEGABLE RECOGIDO POR DEFECTO -->
                        <details class="carrito-detalles border-top border-secondary border-opacity-25">
                            <summary class="carrito-detalles-toggle px-4 py-3 d-flex justify-content-between align-items-center fw-bold text-white">
                                <span>Detalles</span>
                                <span class="flecha-cerrada">&gt;</span>
                                <span class="flecha-abierta">v</span>
                            </summary>

                            <div class="px-4 pb-4 pt-2 text-light">
                                <?php if (!empty($ingredientesBase)): ?>
                                    <ul class="mb-3 ps-3 text-secondary">
                                        <?php foreach ($ingredientesBase as$ing): ?>
                                            <li><?= htmlspecialchars($ing, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if (!empty($linea['extras'])): ?>
                                    <div class="pt-2 border-top border-secondary border-opacity-25">
                                        <h3 class="h6 fw-bold text-white mb-2">Tus extras</h3>
                                        <?php foreach ($linea['extras'] as $ext):$precioExtTotal = (float)$ext['precio'] * (int)$ext['cantidad'];
                                        ?>
                                            <div class="ticket-row d-flex align-items-baseline gap-2 mb-1">
                                                <span>
                                                    <?= (int)$ext['cantidad'] > 1 ? (int)$ext['cantidad'] . 'x ' : '' ?><?= htmlspecialchars($ext['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                                <span class="ticket-dots flex-grow-1"></span>
                                                <span class="fw-bold"><?= number_format($precioExtTotal, 2, '.', '') ?>€</span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- RESUMEN TOTAL A PAGAR -->
            <div class="carrito-resumen rounded-3 p-4 p-lg-5">
                <h2 class="h2 fw-bold text-white mb-4">Total a pagar</h2>

                <div class="d-flex flex-column gap-2 mb-4">
                    <?php foreach ($lineas as $linea):$producto = $linea['producto'];$resumenExtras = '';
                        if (!empty($linea['extras'])) {$nombresExt = [];
                            foreach ($linea['extras'] as$ext) {
                                $nombresExt[] = ($ext['cantidad'] > 1 ? $ext['cantidad'] . 'x ' : '') .$ext['nombre'];
                            }
                            $resumenExtras = ' (' . implode(', ', $nombresExt) . ')';
                        }
                    ?>
                        <div class="ticket-row d-flex align-items-baseline gap-2 fs-6">
                            <span>
                                <?= (int)$linea['cantidad'] ?> x <?= htmlspecialchars($producto->getNombre() .$resumenExtras, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="ticket-dots flex-grow-1"></span>
                            <span class="fw-bold"><?= number_format($linea['subtotal'], 2, '.', '') ?>€</span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr class="border-secondary opacity-50 my-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="display-5 fw-bold text-white">
                        <?= number_format($total, 2, '.', '') ?>€
                    </div>

                    <a href="<?= url ?>index.php?controller=carrito&action=pagar" class="riot-btn text-decoration-none fs-5 px-5 py-3">
                        / Pagar
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>