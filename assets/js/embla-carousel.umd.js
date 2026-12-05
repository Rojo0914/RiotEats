document.addEventListener('DOMContentLoaded', () => {
  const viewportNode = document.querySelector('.cocktail-viewport');
  if (!viewportNode) return;

  // Inicializamos Embla apuntando a tus clases
  const emblaApi = EmblaCarousel(viewportNode, {
    loop: true,
    align: 'center',
    skipSnaps: false
  });

  // Ajustes de intensidad del efecto (basados en el comportamiento original)
  const TWEEN_FACTOR_SCALE = 0.12;      // Cuánto se encogen las tarjetas laterales
  const TWEEN_FACTOR_TRANSLATE_Y = 1.2; // Cuánto bajan en %
  let tweenNodes = [];

  // Guardamos los contenedores internos (.cocktail-card-inner)
  const setTweenNodes = () => {
    tweenNodes = emblaApi.slideNodes().map((slideNode) => {
      return slideNode.querySelector('.cocktail-card-inner');
    });
  };

  // Calculamos y aplicamos las transformaciones en tiempo real
  const applyTweenEffects = () => {
    const engine = emblaApi.internalEngine();
    const scrollProgress = emblaApi.scrollProgress();
    const slidesInView = emblaApi.slidesInView();

    emblaApi.scrollSnapList().forEach((scrollSnap, snapIndex) => {
      let diffToTarget = scrollSnap - scrollProgress;
      const slidesInSnap = engine.slideRegistry[snapIndex];

      slidesInSnap.forEach((slideIndex) => {
        if (!slidesInView.includes(slideIndex)) return;

        // Ajuste para el bucle infinito (loop: true)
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

        // Distancia absoluta respecto al centro (0 = centro exacto)
        const distance = Math.abs(diffToTarget);
        
        // Cálculos de escala y posición Y
        const scale = Math.max(0.88, 1 - distance * TWEEN_FACTOR_SCALE);
        const translateY = Math.min(2, distance * TWEEN_FACTOR_TRANSLATE_Y);
        
        // Pequeño desplazamiento horizontal hacia el centro si no es la tarjeta activa
        const translateX = diffToTarget !== 0 ? (diffToTarget > 0 ? -0.5 : 0.5) : 0;

        const tweenNode = tweenNodes[slideIndex];
        if (tweenNode) {
          tweenNode.style.transform = `scale(${scale.toFixed(4)}) translateY(${translateY.toFixed(4)}%) translateX(${translateX}rem)`;
        }
      });
    });
  };

  // Ejecutamos al iniciar, al hacer scroll y al redimensionar pantalla
  setTweenNodes();
  applyTweenEffects();

  emblaApi
    .on('reInit', setTweenNodes)
    .on('reInit', applyTweenEffects)
    .on('scroll', applyTweenEffects)
    .on('slideFocus', applyTweenEffects);
});