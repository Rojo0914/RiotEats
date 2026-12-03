<section class="admin-section" id="adminApp" data-base-url="<?= url ?>">
    <div class="admin-container">
        <div class="admin-header">
            <h2>Panel de Administración</h2>
            <p class="admin-subtitle">Gestión dinámica de productos y pedidos de clientes</p>
        </div>

        <div id="adminAlert" class="admin-alert" style="display:none;"></div>

        <!-- Pestañas de navegación -->
        <div class="admin-tabs">
            <button type="button" class="admin-tab active" data-tab="tab-productos">Gestión de Productos</button>
            <button type="button" class="admin-tab" data-tab="tab-pedidos">Pedidos por Usuario</button>
        </div>

        <!-- ==================== TAB 1: PRODUCTOS ==================== -->
        <div id="tab-productos" class="admin-tab-content active">
            <div class="admin-card">
                <h3 id="formProductoTitulo">Nuevo Producto</h3>
                <form id="formProducto" class="admin-form">
                    <input type="hidden" id="prodId" value="">

                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="prodNombre">Nombre *</label>
                            <input type="text" id="prodNombre" required placeholder="Ej: Hamburguesa Baron">
                        </div>

                        <div class="admin-field">
                            <label for="prodCategoria">Categoría *</label>
                            <select id="prodCategoria" required>
                                <option value="">Cargando categorías...</option>
                            </select>
                        </div>

                        <div class="admin-field">
                            <label for="prodPrecio">Precio (€) *</label>
                            <input type="number" id="prodPrecio" step="0.01" min="0.10" required placeholder="12.50">
                        </div>

                        <div class="admin-field">
                            <label for="prodImagen">Ruta de imagen</label>
                            <input type="text" id="prodImagen" placeholder="img/Hamburguesas/ejemplo.png">
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="prodDescripcion">Descripción / Ingredientes</label>
                        <textarea id="prodDescripcion" rows="2" placeholder="Carne madurada, queso cheddar, salsa especial..."></textarea>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="auth-btn" id="btnGuardarProducto">Crear Producto</button>
                        <button type="button" class="admin-btn-sec" id="btnCancelarEdicion" style="display:none;">Cancelar edición</button>
                    </div>
                </form>
            </div>

            <div class="admin-card">
                <div class="admin-table-top">
                    <h3>Listado de Productos (<span id="contadorProductos">0</span>)</h3>
                    <input type="text" id="buscadorProductos" class="admin-search" placeholder="Buscar producto por nombre...">
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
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
                            <tr><td colspan="6" style="text-align:center;">Cargando productos...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: PEDIDOS ==================== -->
        <div id="tab-pedidos" class="admin-tab-content" style="display:none;">
            <div class="admin-card">
                <div class="admin-table-top">
                    <h3>Pedidos Realizados (<span id="contadorPedidos">0</span>)</h3>
                    <div class="admin-filter-box">
                        <label for="filtroUsuarioPedidos">Filtrar por usuario:</label>
                        <select id="filtroUsuarioPedidos">
                            <option value="0">Todos los usuarios</option>
                        </select>
                    </div>
                </div>

                <div id="listaPedidosAdmin" class="pedidos-lista">
                    <p style="text-align:center; color:#aaa;">Cargando pedidos...</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?= url ?>assets/js/vistasAdministrador.js?v=1.1"></script>