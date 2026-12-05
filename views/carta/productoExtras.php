<section class="hero hero-detalle position-relative d-flex align-items-center py-5">
    <img class="bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover" 
         src="<?= url . htmlspecialchars($producto->getImagen()) ?>" 
         alt="<?= htmlspecialchars($producto->getNombre()) ?>">
    
    <div class="container position-relative z-2 pt-5 mt-5">
        <h1 class="display-4 fw-bold text-white mb-4"><?= htmlspecialchars($producto->getNombre()) ?></h1>
        <p class="desc text-white fw-bold mb-5" style="max-width: 480px;"><?= nl2br(htmlspecialchars($producto->getDescripcion())) ?></p>
        
        <div class="d-flex flex-wrap align-items-center gap-3 gap-lg-4">  
            <span class="riot-btn fs-4 px-4 py-2 d-inline-flex align-items-center justify-content-center" id="precio-total" data-base="<?= $producto->getPrecio() ?>" style="min-width: 210px; height: 55px;">
                / <?= number_format($producto->getPrecio(), 2) ?> €
            </span>
            
            <?php if (!empty($extras)): ?>
                <a href="#seccion-extras" class="riot-btn-outline text-decoration-none d-inline-flex align-items-center justify-content-center" style="min-width: 210px; height: 55px;">
                    / Añadir Extras
                </a>
            <?php endif; ?>

            <button type="submit" form="form-producto" class="riot-btn-outline d-inline-flex align-items-center justify-content-center" style="min-width: 210px; height: 55px;">
                / Añadir al Carrito
            </button>
        </div>
    </div>
</section>

<form id="form-producto" action="<?= url ?>index.php?controller=carrito&action=agregar" method="POST">
    <input type="hidden" name="producto_id" value="<?= $producto->getId() ?>">
    <input type="hidden" name="cantidad" value="1">
    
    <?php if (!empty($extras)): ?>
        <section id="seccion-extras" class="py-5" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
            <div class="container py-lg-4">
                <h2 class="display-5 fw-bold text-white mb-5">Añade tus extras</h2>
                
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-0 gy-4 px-2 px-lg-0">
                    <?php foreach ($extras as $extra): 
                        $idExtra     = $extra->id;
                        $precioExtra = $extra->precio_extra;
                    ?>
                        <div class="col carta-col-overlap">
                            <div class="tile tile-sm extra-card position-relative w-100" data-precio="<?= $precioExtra ?>">
                                <img src="<?= url . htmlspecialchars($extra->imagen) ?>" 
                                     alt="<?= htmlspecialchars($extra->nombre) ?>" class="w-100 h-100 object-fit-cover">
                                
                                <small class="extra-price">+ <?= number_format($precioExtra, 2) ?>€</small>
                                <span><?= htmlspecialchars($extra->nombre) ?></span>
                                
                                <div class="extra-controls">
                                    <button type="button" class="btn-qty minus" data-id="<?= $idExtra ?>" data-delta="-1">−</button>
                                    <strong id="qty-display-<?= $idExtra ?>">0</strong>
                                    <button type="button" class="btn-qty plus" data-id="<?= $idExtra ?>" data-delta="1">+</button>
                                    <input type="hidden" name="extras[<?= $idExtra ?>]" id="input-extra-<?= $idExtra ?>" value="0">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</form>

<script src="<?= url ?>assets/js/productoExtras.js?v=1.0"></script>