<!-- 1. HERO SUPERIOR -->
<section class="home-hero position-relative w-100" style="background: url('<?= url ?>assets/img/Carta/Tabla-Pizarra.webp') center/cover no-repeat;">
    <div class="home-hero-overlay w-100 h-100"></div>
</section>

<!-- 2. SECCIÓN PROMOCIONES -->
<section class="home-promociones py-5" id="promociones">
    <div class="container py-lg-3">
        <div class="row g-4 g-lg-5 align-items-end">
            <!-- Columna izquierda: Título, subtítulo y primer pack destacado -->
            <div class="col-12 col-lg-6">
                <h2 class="home-section-title mb-3">Promociones</h2>
                <p class="promo-subtitle mb-4">Mira nuestras mejores promociones //<br>para comer solo o acompañado</p>

                <?php if (!empty($packs)):
                    $packDestacado = $packs[0]; ?>
                    <a href="<?= url ?>index.php?controller=producto&action=detalle&id=<?= $packDestacado->getId() ?>" class="promo-featured-card d-block rounded-3 overflow-hidden">
                        <img src="<?= url . htmlspecialchars($packDestacado->getImagen()) ?>"
                             alt="<?= htmlspecialchars($packDestacado->getNombre()) ?>" class="w-100 object-fit-cover">
                    </a>
                <?php endif; ?>
            </div>

            <!-- Columna derecha: Los otros 4 packs apilados -->
            <div class="col-12 col-lg-6 d-flex flex-column gap-3">
                <?php
                $otrosPacks = array_slice($packs, 1, 4);
                foreach ($otrosPacks as $pack): ?>
                    <a href="<?= url ?>index.php?controller=producto&action=detalle&id=<?= $pack->getId() ?>" class="promo-mini-card d-flex justify-content-between align-items-center rounded-3 overflow-hidden text-decoration-none">
                        <div class="px-3 px-sm-4 py-2 overflow-hidden">
                            <h3 class="fs-6 fw-bold text-white mb-1 text-truncate"><?= htmlspecialchars($pack->getNombre()) ?> //</h3>
                            <span class="small text-secondary d-block text-truncate"><?= htmlspecialchars($pack->getDescripcion() ?? 'Combo especial') ?></span>
                        </div>
                        <div class="promo-mini-img flex-shrink-0 h-100">
                            <img src="<?= url . htmlspecialchars($pack->getImagen()) ?>"
                                 alt="<?= htmlspecialchars($pack->getNombre()) ?>" class="w-100 h-100 object-fit-cover">
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- BLOQUE UNIFICADO CON FONDO SOMBRA.SVG (ESTILO RIOT GAMES) -->
<div class="riot-sombra-bg" style="background: #1a1a1a url('<?= url ?>assets/img/svg/Sombra.svg') center/cover no-repeat;">
    
    <!-- 3. SECCIÓN COCKTAIL (CARRUSEL VERTICAL EN DIAGONAL ESTILO RIOT GAMES) -->
    <section class="py-5 overflow-hidden">
        <div class="container mb-3">
            <h2 class="home-section-title m-0">Cocktail</h2>
        </div>

        <div class="cocktail-viewport w-100 py-4">
            <div class="cocktail-track d-flex align-items-center">
                <?php if (!empty($cock)):
                    // Duplicamos elementos para asegurar bucle infinito fluido sin huecos laterales
                    $cockItems = $cock;
                    while (count($cockItems) < 10) {
                        $cockItems = array_merge($cockItems, $cock);
                    }
                    foreach ($cockItems as $bebida): ?>
                        <!-- col-8 en móvil (430px) | col-sm-5 en tablet | col-lg-3 en 1080px -->
                        <a href="<?= url ?>index.php?controller=producto&action=detalle&id=<?= $bebida->getId() ?>" class="cocktail-slide flex-shrink-0 col-8 col-sm-5 col-lg-3 px-2 text-decoration-none">
                            <div class="cocktail-card-inner riot-diagonal-card position-relative w-100">
                                <img src="<?= url . htmlspecialchars($bebida->getImagen()) ?>"
                                     alt="<?= htmlspecialchars($bebida->getNombre()) ?>" class="w-100 h-100 object-fit-cover">
                                <div class="cocktail-card-gradient position-absolute top-0 start-0 w-100 h-100"></div>
                                <span class="cocktail-name position-absolute bottom-0 start-0 end-0 pb-3 px-2 text-center text-white fw-bold text-uppercase">
                                    <?= htmlspecialchars($bebida->getNombre()) ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 4. SECCIÓN CONOCE MÁS (4 TARJETAS ANCHAS EN DIAGONAL) -->
    <section class="pt-2 pb-5">
        <div class="container pb-lg-4">
            <h2 class="home-section-title mb-4">Conoce más</h2>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                <div class="col">
                    <a href="<?= url ?>index.php?controller=producto&action=categoria&id=3" class="conoce-diagonal-card d-block position-relative overflow-hidden text-decoration-none">
                        <img src="<?= url ?>assets/img/Carta/Productos/Hamburguesa-Sola/noxus.webp" alt="Hamburguesas" class="w-100 h-100 object-fit-cover">
                        <div class="categoria-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <span class="position-absolute top-50 start-50 translate-middle z-2 text-white fw-bold fs-6 text-uppercase text-center w-75">Hamburguesas</span>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= url ?>index.php?controller=producto&action=categoria&id=2" class="conoce-diagonal-card d-block position-relative overflow-hidden text-decoration-none">
                        <img src="<?= url ?>assets/img/Carta/Productos/Complementos/tequenos.webp" alt="Complementos" class="w-100 h-100 object-fit-cover">
                        <div class="categoria-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <span class="position-absolute top-50 start-50 translate-middle z-2 text-white fw-bold fs-6 text-uppercase text-center w-75">Complementos</span>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= url ?>index.php?controller=producto&action=categoria&id=4" class="conoce-diagonal-card d-block position-relative overflow-hidden text-decoration-none">
                        <img src="<?= url ?>assets/img/Carta/Productos/Postres/crepe.webp" alt="Postres" class="w-100 h-100 object-fit-cover">
                        <div class="categoria-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <span class="position-absolute top-50 start-50 translate-middle z-2 text-white fw-bold fs-6 text-uppercase text-center w-75">Postres</span>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= url ?>index.php?controller=producto&action=categoria&id=5" class="conoce-diagonal-card d-block position-relative overflow-hidden text-decoration-none">
                        <img src="<?= url ?>assets/img/Carta/Productos/Bebidas/monster.webp" alt="Bebidas" class="w-100 h-100 object-fit-cover">
                        <div class="categoria-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <span class="position-absolute top-50 start-50 translate-middle z-2 text-white fw-bold fs-6 text-uppercase text-center w-75">Bebidas</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- 5. BANNER ¡BUSCAMOS GENTE! -->
<section class="home-buscamos overflow-hidden">
    <div class="container-fluid p-0">
        <div class="row g-0 align-items-stretch">
            <div class="col-12 col-lg-7 buscamos-left d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="py-3" style="max-width: 420px;">
                    <h2 class="fw-bolder text-dark mb-3" style="font-size: 2.2rem;">¡Buscamos gente!</h2>
                    <p class="fw-semibold text-dark-emphasis mb-4 lh-base">Uníos a Riot Eats para afilar vuestro cuchillo y crear recetas experiencias para los clientes.</p>
                    <a href="<?= url ?>index.php?controller=contacto&action=index" class="riot-btn d-inline-block text-decoration-none px-5">¡Solicitar!</a>
                </div>
            </div>
            <div class="col-12 col-lg-5 buscamos-right">
                <img src="<?= url ?>assets/img/Contacto/Gong.webp" alt="Te esperamos en Riot Eats" class="w-100 h-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<!-- SCRIPTS DEL CARRUSEL -->
<script src="https://unpkg.com/embla-carousel/embla-carousel.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const viewportNode = document.querySelector('.cocktail-viewport');
    if (!viewportNode) return;

    const emblaApi = EmblaCarousel(viewportNode, {
        loop: true,
        align: 'center',
        skipSnaps: false
    });

    const TWEEN_FACTOR_SCALE = 0.28;
    let tweenNodes = [];

    const setTweenNodes = () => {
        tweenNodes = emblaApi.slideNodes().map((slideNode) => {
            return slideNode.querySelector('.cocktail-card-inner');
        });
    };

    const applyTweenEffects = () => {
        const engine = emblaApi.internalEngine();
        const scrollProgress = emblaApi.scrollProgress();
        const slidesInView = emblaApi.slidesInView();

        emblaApi.scrollSnapList().forEach((scrollSnap, snapIndex) => {
            let diffToTarget = scrollSnap - scrollProgress;
            const slidesInSnap = engine.slideRegistry[snapIndex];

            slidesInSnap.forEach((slideIndex) => {
                if (!slidesInView.includes(slideIndex)) return;

                if (engine.options.loop) {
                    engine.slideLooper.loopPoints.forEach((loopItem) => {
                        const target = loopItem.target();
                        if (slideIndex === loopItem.index && target !== 0) {
                            const sign = Math.sign(target);
                            if (sign === -1) diffToTarget = scrollSnap - (1 + scrollProgress);
                            if (sign === 1) diffToTarget = scrollSnap + (1 - scrollProgress);
                        }
                    });
                }

                const tweenValue = 1 - Math.abs(diffToTarget * TWEEN_FACTOR_SCALE);
                const scale = Math.max(0.86, Math.min(1.06, tweenValue));

                const tweenNode = tweenNodes[slideIndex];
                if (tweenNode) {
                    tweenNode.style.transform = `scale(${scale.toFixed(4)})`;
                }
            });
        });
    };

    // Evita que al arrastrar con el ratón se abra el enlace por accidente
    let isDragging = false;
    emblaApi.on('pointerDown', () => { isDragging = false; });
    emblaApi.on('scroll', () => { isDragging = true; });
    viewportNode.addEventListener('click', (e) => {
        if (isDragging) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);

    setTweenNodes();
    applyTweenEffects();

    emblaApi
        .on('reInit', setTweenNodes)
        .on('reInit', applyTweenEffects)
        .on('scroll', applyTweenEffects)
        .on('slideFocus', applyTweenEffects);
});
</script>