<header class="position-absolute top-0 start-0 w-100 z-3">
    <nav class="navbar navbar-expand-lg navbar-dark px-3 px-lg-4 py-2 riot-navbar">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand me-lg-4" href="<?= url ?>?controller=home&action=index">
                <img class="riot-logo" src="<?= url ?>assets/img/Logo/Logo-blanco.svg" alt="Riot Eats">
            </a>

            <!-- Botón hamburguesa para móvil (430x932) -->
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#riotNavbarContent" aria-controls="riotNavbarContent" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Contenido colapsable -->
            <div class="collapse navbar-collapse riot-nav-collapse p-3 p-lg-0 rounded-3 mt-2 mt-lg-0" id="riotNavbarContent">
                <!-- Enlaces principales -->
                <ul class="navbar-nav me-auto mb-3 mb-lg-0 gap-lg-4 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link text-white riot-nav-link" href="<?= url ?>?controller=categoria&action=index">Carta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white riot-nav-link" href="<?= url ?>index.php?controller=home&action=index#promociones">Promociones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white riot-nav-link" href="<?= url ?>index.php?controller=contacto&action=index">Contáctanos</a>
                    </li>
                </ul>

                <!-- Acciones derecha: Idioma, Carrito y Usuario -->
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <img src="<?= url ?>assets/img/svg/World.svg" alt="Idioma" width="24" height="24" class="riot-globe">

                    <a class="btn riot-btn riot-btn-sm d-inline-flex align-items-center justify-content-center gap-2" href="<?= url ?>?controller=carrito&action=index">
                        <img src="<?= url ?>assets/img/svg/Carrito.svg" alt="" width="22" height="22">
                        <span>Carrito</span>
                    </a>

                    <?php if (isset($_SESSION['usuario'])): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-light d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= url ?>assets/img/svg/Usuario.svg" alt="Perfil" width="20" height="20">
                                <span><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow-lg border-secondary">
                                <li><a class="dropdown-item" href="<?= url ?>?controller=usuario&action=perfil">Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="<?= url ?>?controller=pedido&action=misPedidos">Mis Pedidos</a></li>
                                <?php if ($_SESSION['usuario']['rol'] == 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?= url ?>?controller=admin&action=index">Panel Admin</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider border-secondary"></li>
                                <li><a class="dropdown-item text-danger fw-bold" href="<?= url ?>?controller=usuario&action=logout">Cerrar sesión</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= url ?>?controller=usuario&action=login" class="btn btn-outline-light d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2">
                            <img src="<?= url ?>assets/img/svg/Usuario.svg" alt="Iniciar sesión" width="20" height="20">
                            <span>Entrar</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>