<section class="riot-page-top pb-5 min-vh-100" id="adminApp" data-base-url="<?= url ?>" style="background: #1f1f1f url('<?= url ?>img/svg/Sombra.svg') center/cover no-repeat;">
    <div class="container py-lg-3">
        <div class="mb-4">
            <h1 class="display-4 fw-bold text-white mb-2">Panel de Administración</h1>
            <p class="text-secondary fs-6 m-0">Gestión dinámica de productos y pedidos de clientes</p>
        </div>

        <div id="adminAlert" class="alert alert-info py-2 px-3 mb-4" style="display:none;"></div>

        <!-- Pestañas de navegación -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <button type="button" class="admin-tab riot-btn active" data-tab="tab-productos">Gestión de Productos</button>
            <button type="button" class="admin-tab riot-btn-outline" data-tab="tab-pedidos">Pedidos por Usuario</button>
        </div>

        <!-- ==================== TAB 1: PRODUCTOS ==================== -->
        <div id="tab-productos" class="admin-tab-content active">
            <div id="cardEditarProducto" class="riot-auth-card rounded-3 p-4 p-lg-5 mb-4">
                <h2 class="h3 fw-bold text-white mb-4" id="formProductoTitulo">Nuevo Producto</h2>
                <form id="formProducto">
                    <input type="hidden" id="prodId" value="">

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="prodNombre" class="form-label text-light fw-semibold small">Nombre *</label>
                            <input type="text" id="prodNombre" class="form-control riot-input" required placeholder="Ej: Hamburguesa Baron">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="prodCategoria" class="form-label text-light fw-semibold small">Categoría *</label>
                            <select id="prodCategoria" class="form-select riot-input" required>
                                <option value="">Cargando categorías...</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="prodPrecio" class="form-label text-light fw-semibold small">Precio (€) *</label>
                            <input type="number" id="prodPrecio" class="form-control riot-input" step="0.01" min="0.10" required placeholder="12.50">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="prodImagen" class="form-label text-light fw-semibold small">Ruta de imagen</label>
                            <input type="text" id="prodImagen" class="form-control riot-input" placeholder="img/Hamburguesas/ejemplo.png">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="prodDescripcion" class="form-label text-light fw-semibold small">Descripción / Ingredientes</label>
                        <textarea id="prodDescripcion" class="form-control riot-input" rows="2" placeholder="Carne madurada, queso cheddar, salsa especial..."></textarea>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <button type="submit" class="riot-btn px-4" id="btnGuardarProducto">Crear Producto</button>
                        <button type="button" class="riot-btn-outline px-4" id="btnCancelarEdicion" style="display:none;">Cancelar edición</button>
                    </div>
                </form>
            </div>

            <div class="riot-panel-card rounded-3 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <h3 class="h4 fw-bold text-white m-0">Listado de Productos (<span id="contadorProductos">0</span>)</h3>
                    <input type="text" id="buscadorProductos" class="form-control riot-input" style="max-width: 300px;" placeholder="Buscar producto por nombre...">
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0 riot-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductosBody">
                            <tr><td colspan="6" class="text-center text-secondary py-4">Cargando productos...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: PEDIDOS ==================== -->
        <div id="tab-pedidos" class="admin-tab-content" style="display:none;">
            <div class="riot-panel-card rounded-3 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <h3 class="h4 fw-bold text-white m-0">Pedidos Realizados (<span id="contadorPedidos">0</span>)</h3>
                    <div class="d-flex align-items-center gap-2">
                        <label for="filtroUsuarioPedidos" class="text-secondary small text-nowrap">Filtrar por usuario:</label>
                        <select id="filtroUsuarioPedidos" class="form-select riot-input py-2">
                            <option value="0">Todos los usuarios</option>
                        </select>
                    </div>
                </div>

                <div id="listaPedidosAdmin" class="d-flex flex-column gap-3">
                    <p class="text-center text-secondary py-4 m-0">Cargando pedidos...</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?= url ?>assets/js/vistasAdministrador.js?v=11.0"></script>