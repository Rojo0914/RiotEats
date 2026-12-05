<footer class="riot-footer text-white pt-5 pb-4 px-3 px-lg-5 mt-auto">
    <div class="container-fluid">
        <div class="row align-items-center gy-4 text-center text-lg-start">
            <!-- Columna 1: Logo -->
            <div class="col-12 col-lg-2 d-flex justify-content-center justify-content-lg-start">
                <img class="riot-footer-logo" src="<?= url ?>assets/img/Logo/Logo-blanco.svg" alt="Riot Eats">
            </div>

            <!-- Columna 2: Enlaces legales -->
            <div class="col-12 col-lg-7">
                <nav class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 gap-lg-4">
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=prensa">PRENSA</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=seguridad">SEGURIDAD</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=legal">LEGAL</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=privacidad">AVISO DE PRIVACIDAD</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=terminos">TERMINOS DE SERVICIO</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=asistencia">ASISTENCIA AL CLIENTE</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=verificar">VERIFICAR EN LÍNEA</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=accesibilidad">ACCESIBILIDAD</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=informes">INFORMES ANUALES</a>
                    <a class="riot-footer-link" href="<?= url ?>index.php?controller=info&action=pacto">PACTO DE LA CLIENTELA</a>
                </nav>
            </div>

            <!-- Columna 3: Redes sociales -->
            <div class="col-12 col-lg-3">
                <div class="d-flex justify-content-center justify-content-lg-end gap-3 riot-social">
                    <a href="https://x.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/X.svg" alt="X" width="20" height="20">
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/Instagram.svg" alt="Instagram" width="20" height="20">
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/TikTok.svg" alt="Tik Tok" width="20" height="20">
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/Linkedin.svg" alt="LinkedIn" width="20" height="20">
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/Facebook.svg" alt="Facebook" width="20" height="20">
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer">
                        <img src="<?= url ?>assets/img/svg/YouTube.svg" alt="YouTube" width="20" height="20">
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-secondary opacity-25 my-4">

        <div class="text-center text-lg-start">
            <small class="fw-bold">
                <a href="#" id="btn-cookies" class="text-white text-decoration-underline">Preferencias de cookies</a> | 
                <span class="fw-normal opacity-75">© 2026 Riot Eats, Inc. Todos los derechos reservados.</span>
            </small>
        </div>
    </div>
</footer>

<script>
document.getElementById("btn-cookies")?.addEventListener("click", (e) => {
    e.preventDefault();
    alert("Preferencias de cookies: Riot Eats únicamente utiliza cookies técnicas de sesión necesarias para mantener tu carrito y tu inicio de sesión activos.");
});
</script>