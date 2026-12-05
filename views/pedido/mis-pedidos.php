<section class="riot-page-top pb-5 min-vh-100" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-3">
        <div class="mb-5">
            <h1 class="display-4 fw-bold text-white mb-2">Mis Pedidos</h1>
            <p class="text-secondary fs-6 m-0">Historial de compras realizadas con tu cuenta</p>
        </div>

        <?php if (!empty($exito)): ?>
            <div class="alert alert-success bg-success bg-opacity-10 border-success text-success py-3 px-4 mb-4">
                <?= htmlspecialchars($exito) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($pedidos)): ?>
            <div class="riot-panel-card rounded-3 p-5 text-center">
                <p class="fs-5 text-secondary mb-4">Todavía no has realizado ningún pedido.</p>
                <a href="<?= url ?>index.php?controller=categoria&action=index" class="riot-btn d-inline-block text-decoration-none px-5">
                    Ir a la Carta
                </a>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php foreach ($pedidos as $pedido): ?>
                    <article class="riot-panel-card rounded-3 p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom border-secondary border-opacity-25">
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <span class="h4 fw-bold text-white m-0">Pedido #<?= (int) $pedido['id'] ?></span>
                                <span class="text-secondary small">
                                    <?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?>
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <span class="badge rounded-pill px-3 py-2 text-uppercase estado-badge estado-<?= htmlspecialchars($pedido['estado']) ?>">
                                    <?= ucfirst(htmlspecialchars($pedido['estado'])) ?>
                                </span>
                                <span class="fs-4 fw-bold text-white">
                                    <?= number_format((float) $pedido['total'], 2, '.', '') ?> €
                                </span>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($pedido['detalles'] as $det): ?>
                                <div>
                                    <div class="d-flex justify-content-between align-items-baseline gap-2 text-light">
                                        <span>
                                            <strong class="text-danger"><?= (int) $det['cantidad'] ?>×</strong>
                                            <?= htmlspecialchars($det['nombre_producto']) ?>
                                        </span>
                                        <span class="ticket-dots flex-grow-1"></span>
                                        <span class="fw-bold"><?= number_format((float) $det['subtotal'], 2, '.', '') ?> €</span>
                                    </div>

                                    <?php if (!empty($det['extras'])): ?>
                                        <ul class="list-unstyled ps-4 mt-1 mb-0 small text-secondary">
                                            <?php foreach ($det['extras'] as $ext): ?>
                                                <li>
                                                    + <?= htmlspecialchars($ext['nombre_ingrediente']) ?>
                                                    <?php if ((float) $ext['precio_extra'] > 0): ?>
                                                        (<?= number_format((float) $ext['precio_extra'], 2, '.', '') ?> €)
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>