<section class="auth-section">
    <div class="auth-card auth-card-wide">
        <h2>Mi Perfil</h2>
        <p class="auth-subtitle">Consulta y actualiza tus datos personales</p>

        <?php if (!empty($error)): ?>
            <div class="auth-alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($exito)): ?>
            <div class="auth-success"><?= htmlspecialchars($exito) ?></div>
        <?php endif; ?>

        <form action="?controller=usuario&action=actualizarPerfil" method="POST" class="auth-form">
            <div class="auth-row">
                <div class="auth-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario->getNombre()) ?>" required>
                </div>

                <div class="auth-group">
                    <label for="email">Correo electrónico *</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario->getEmail()) ?>" required>
                </div>
            </div>

            <div class="auth-row">
                <div class="auth-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>" placeholder="600 000 000">
                </div>

                <div class="auth-group">
                    <label for="fecha_nacimiento">Fecha de nacimiento *</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($usuario->getFechaNacimiento() ?? '') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="auth-group">
                <label for="direccion">Dirección de entrega</label>
                <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($usuario->getDireccion() ?? '') ?>" placeholder="Calle, número, código postal, ciudad">
            </div>

            <div class="auth-row">
                <div class="auth-group">
                    <label for="password">Nueva contraseña (vacío = no cambiar)</label>
                    <input type="password" id="password" name="password" placeholder="••••••••">
                </div>

                <div class="auth-group">
                    <label for="password2">Repetir nueva contraseña</label>
                    <input type="password" id="password2" name="password2" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="auth-btn">Guardar cambios</button>
        </form>
    </div>
</section>