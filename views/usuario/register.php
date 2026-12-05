<section class="riot-page-top pb-5 min-vh-100 d-flex align-items-center" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="riot-auth-card rounded-3 p-4 p-sm-5 shadow-lg">
                    <h2 class="h2 fw-bold text-white mb-2">Crear Cuenta</h2>
                    <p class="text-secondary mb-4">Únete a Riot Eats y haz tu pedido</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger py-2 px-3 small mb-4">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="?controller=usuario&action=doRegister" method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="nombre" class="form-label text-light fw-semibold small">Nombre *</label>
                                <input type="text" id="nombre" name="nombre" class="form-control riot-input" placeholder="Tu nombre" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label text-light fw-semibold small">Correo electrónico *</label>
                                <input type="email" id="email" name="email" class="form-control riot-input" placeholder="tu@email.com" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="password" class="form-label text-light fw-semibold small">Contraseña *</label>
                                <input type="password" id="password" name="password" class="form-control riot-input" placeholder="••••••••" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="password2" class="form-label text-light fw-semibold small">Repetir contraseña *</label>
                                <input type="password" id="password2" name="password2" class="form-control riot-input" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="telefono" class="form-label text-light fw-semibold small">Teléfono</label>
                                <input type="text" id="telefono" name="telefono" class="form-control riot-input" placeholder="600 000 000">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="fecha_nacimiento" class="form-label text-light fw-semibold small">Fecha de nacimiento *</label>
                                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control riot-input" max="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="direccion" class="form-label text-light fw-semibold small">Dirección de entrega</label>
                            <input type="text" id="direccion" name="direccion" class="form-control riot-input" placeholder="Calle, número, código postal, ciudad">
                        </div>

                        <button type="submit" class="riot-btn w-100 py-3 fs-6">Registrarse</button>
                    </form>

                    <p class="text-center text-secondary small mt-4 mb-0">
                        ¿Ya tienes cuenta? <a href="?controller=usuario&action=login" class="text-danger fw-bold text-decoration-none">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>