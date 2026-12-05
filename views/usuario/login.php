<section class="riot-page-top pb-5 min-vh-100 d-flex align-items-center" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="riot-auth-card rounded-3 p-4 p-sm-5 shadow-lg">
                    <h2 class="h2 fw-bold text-white mb-2">Iniciar Sesión</h2>
                    <p class="text-secondary mb-4">Accede a tu cuenta de Riot Eats</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger py-2 px-3 small mb-4">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="?controller=usuario&action=doLogin" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label text-light fw-semibold small">Correo electrónico</label>
                            <input type="email" id="email" name="email" class="form-control riot-input" placeholder="ejemplo@rioteats.local" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label text-light fw-semibold small">Contraseña</label>
                            <input type="password" id="password" name="password" class="form-control riot-input" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="riot-btn w-100 py-3 fs-6">Entrar</button>
                    </form>

                    <p class="text-center text-secondary small mt-4 mb-0">
                        ¿Aún no tienes cuenta? <a href="?controller=usuario&action=register" class="text-danger fw-bold text-decoration-none">Regístrate aquí</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>