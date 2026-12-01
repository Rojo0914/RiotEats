<section class="pedidos-section">
    <div class="pedidos-container">
        <div class="pedidos-header">
            <h2>Mis Pedidos</h2>
            <p class="pedidos-subtitle">Historial de compras realizadas con tu cuenta</p>
        </div>

        <?php if (!empty($exito)): ?>
            <div class="auth-success"><?= htmlspecialchars($exito) ?></div>
        <?php endif; ?>

        <?php if (empty($pedidos)): ?>
            <div class="pedidos-vacio">
                <p>Todavía no has realizado ningún pedido.</p>
                <a href="<?= url ?>index.php?controller=categoria&action=index" class="auth-btn" style="display:inline-block; text-decoration:none; padding: 12px 26px;">
                    Ir a la Carta
                </a>
            </div>
        <?php else: ?>
            <div class="pedidos-lista">
                <?php foreach ($pedidos as $pedido): ?>
                    <article class="pedido-card">
                        <div class="pedido-card-top">
                            <div>
                                <span class="pedido-id">Pedido #<?= (int) $pedido['id'] ?></span>
                                <span class="pedido-fecha">
                                    <?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?>
                                </span>
                            </div>

                            <div class="pedido-meta">
                                <span class="pedido-estado estado-<?= htmlspecialchars($pedido['estado']) ?>">
                                    <?= ucfirst(htmlspecialchars($pedido['estado'])) ?>
                                </span>
                                <span class="pedido-total">
                                    <?= number_format((float) $pedido['total'], 2, '.', '') ?> €
                                </span>
                            </div>
                        </div>

                        <div class="pedido-productos">
                            <?php foreach ($pedido['detalles'] as $det): ?>
                                <div class="pedido-linea">
                                    <div class="pedido-linea-main">
                                        <span>
                                            <strong><?= (int) $det['cantidad'] ?>×</strong>
                                            <?= htmlspecialchars($det['nombre_producto']) ?>
                                        </span>
                                        <span><?= number_format((float) $det['subtotal'], 2, '.', '') ?> €</span>
                                    </div>

                                    <?php if (!empty($det['extras'])): ?>
                                        <ul class="pedido-linea-extras">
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