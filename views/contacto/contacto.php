<section class="riot-page-top pb-5 min-vh-100" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-3">
        <div class="mb-5">
            <h1 class="display-4 fw-bold text-white mb-2">Contáctanos</h1>
            <p class="text-secondary fs-6 m-0">¿Dudas con tu pedido, alérgenos o colaboraciones? Escríbenos y te respondemos al momento.</p>
        </div>

        <div class="row g-4 align-items-start">
            <!-- Columna izquierda: Información directa -->
            <aside class="col-12 col-lg-5 d-flex flex-column gap-3">
                <article class="riot-panel-card rounded-3 p-4">
                    <h2 class="h5 fw-bold text-white mb-3">Atención al Cliente</h2>
                    <p class="text-secondary mb-1"><strong class="text-light">Teléfono:</strong> 611 41 14 88</p>
                    <p class="text-secondary mb-1"><strong class="text-light">Email:</strong> soporte@rioteats.es</p>
                    <p class="text-secondary m-0"><strong class="text-light">Horario:</strong> Lunes a Domingo de 12:00 a 00:00 h</p>
                </article>

                <article class="riot-panel-card rounded-3 p-4">
                    <h2 class="h5 fw-bold text-white mb-3">Cocina Central & Local</h2>
                    <p class="text-secondary mb-1"><strong class="text-light">Dirección:</strong> Carrer de Pedro i Pons, 9, Les Corts</p>
                    <p class="text-secondary m-0"><strong class="text-light">Ciudad:</strong> 08034 Barcelona, España</p>
                </article>

                <article class="riot-panel-card rounded-3 p-4">
                    <h2 class="h5 fw-bold text-white mb-3">Prensa y Eventos</h2>
                    <p class="text-secondary m-0">Para patrocinios de torneos, creadores de contenido o medios: <strong class="text-light">prensa@rioteats.es</strong></p>
                </article>
            </aside>

            <!-- Columna derecha: Formulario -->
            <div class="col-12 col-lg-7">
                <div class="riot-auth-card rounded-3 p-4 p-sm-5">
                    <h2 class="h3 fw-bold text-white mb-4">Envíanos un mensaje</h2>

                    <?php if ($enviado): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 border-success text-success py-3 px-4 mb-4">
                            <strong>¡Mensaje enviado!</strong> Hemos recibido tu consulta correctamente. Nuestro equipo te responderá en breve a tu correo.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger py-3 px-4 mb-4">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errores as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= url ?>index.php?controller=contacto&action=index" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label text-light fw-semibold small">Nombre</label>
                            <input type="text" id="nombre" name="nombre" class="form-control riot-input" required
                                   placeholder="Tu nombre o invocador"
                                   value="<?= htmlspecialchars($nombre) ?>">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-light fw-semibold small">Correo electrónico</label>
                            <input type="email" id="email" name="email" class="form-control riot-input" required
                                   placeholder="tu@email.com"
                                   value="<?= htmlspecialchars($email) ?>">
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label text-light fw-semibold small">Motivo de contacto</label>
                            <select id="asunto" name="asunto" class="form-select riot-input" required>
                                <option value="" disabled <?= $asunto === '' ? 'selected' : '' ?>>Selecciona una opción...</option>
                                <option value="pedido" <?= $asunto === 'pedido' ? 'selected' : '' ?>>Incidencia con un pedido</option>
                                <option value="alergenos" <?= $asunto === 'alergenos' ? 'selected' : '' ?>>Consulta sobre ingredientes / alérgenos</option>
                                <option value="sugerencia" <?= $asunto === 'sugerencia' ? 'selected' : '' ?>>Sugerencia o valoración</option>
                                <option value="otro" <?= $asunto === 'otro' ? 'selected' : '' ?>>Otro motivo</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="mensaje" class="form-label text-light fw-semibold small">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" class="form-control riot-input" rows="5" required
                                      placeholder="Cuéntanos en qué podemos ayudarte..."><?= htmlspecialchars($mensaje) ?></textarea>
                        </div>

                        <button type="submit" class="riot-btn w-100 py-3 fs-6">/ Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>