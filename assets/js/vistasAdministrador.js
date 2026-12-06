class VistaAdministrador {
    constructor() {
        this.app = document.getElementById("adminApp");
        if (!this.app) return;

        this.baseUrl = this.app.dataset.baseUrl || "http://localhost/RiotEats/";
        this.productos = [];
        this.categorias = [];
        this.pedidos = [];
        this.usuarios = [];

        this.initTabs();
        this.initEventos();
        this.cargarDatosIniciales();
    }

    initTabs() {
        const tabs = document.querySelectorAll(".admin-tab");
        const contents = document.querySelectorAll(".admin-tab-content");

        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                tabs.forEach(t => {
                    t.classList.remove("active", "riot-btn");
                    t.classList.add("riot-btn-outline");
                });
                contents.forEach(c => {
                    c.classList.remove("active");
                    c.style.display = "none";
                });

                tab.classList.add("active", "riot-btn");
                tab.classList.remove("riot-btn-outline");

                const target = document.getElementById(tab.dataset.tab);
                if (target) {
                    target.classList.add("active");
                    target.style.display = "block";
                }
            });
        });
    }

    initEventos() {
        document.getElementById("formProducto").addEventListener("submit", (e) => {
            e.preventDefault();
            this.guardarProducto();
        });

        document.getElementById("btnCancelarEdicion").addEventListener("click", () => {
            this.resetFormularioProducto();
        });

        document.getElementById("buscadorProductos").addEventListener("input", () => {
            this.renderizarProductos();
        });

        document.getElementById("filtroUsuarioPedidos").addEventListener("change", () => {
            this.filtrarPedidosPorUsuario();
        });
    }

    async cargarDatosIniciales() {
        try {
            const res = await fetch(`${this.baseUrl}index.php?controller=admin&action=listarDatos`);
            const data = await res.json();

            if (!data.ok) {
                this.mostrarAlerta(data.error || "Error al cargar los datos.", "danger");
                return;
            }

            this.productos = data.productos || [];
            this.categorias = data.categorias || [];
            this.usuarios = data.usuarios || [];
            this.pedidos = data.pedidos || [];

            this.poblarSelectCategorias();
            this.poblarFiltroUsuarios();
            this.renderizarProductos();
            this.renderizarPedidos();
        } catch (err) {
            this.mostrarAlerta("Error de conexión con el servidor.", "danger");
        }
    }

    poblarSelectCategorias() {
        const select = document.getElementById("prodCategoria");
        select.innerHTML = `<option value="">Selecciona una categoría...</option>`;
        this.categorias.forEach(cat => {
            const opt = document.createElement("option");
            opt.value = cat.id;
            opt.textContent = cat.nombre;
            select.appendChild(opt);
        });
    }

    poblarFiltroUsuarios() {
        const select = document.getElementById("filtroUsuarioPedidos");
        select.innerHTML = `<option value="0">Todos los usuarios</option>`;
        this.usuarios.forEach(u => {
            const opt = document.createElement("option");
            opt.value = u.id;
            opt.textContent = `${u.nombre} (${u.email})`;
            select.appendChild(opt);
        });
    }

    renderizarProductos() {
        const tbody = document.getElementById("tablaProductosBody");
        const contador = document.getElementById("contadorProductos");
        const filtro = document.getElementById("buscadorProductos").value.toLowerCase().trim();

        const filtrados = this.productos.filter(p =>
            (p.nombre && p.nombre.toLowerCase().includes(filtro)) ||
            (p.descripcion && p.descripcion.toLowerCase().includes(filtro))
        );

        contador.textContent = filtrados.length;
        tbody.innerHTML = "";

        if (filtrados.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-secondary py-4">No se encontraron productos.</td></tr>`;
            return;
        }

        filtrados.forEach(prod => {
            const catObj = this.categorias.find(c => String(c.id) === String(prod.categoria_id));
            const nombreCategoria = catObj ? catObj.nombre : "—";
            const imgSrc = prod.imagen ? `${this.baseUrl}${prod.imagen}` : "";

            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td class="text-secondary fw-bold">#${prod.id}</td>
                <td>${imgSrc ? `<img src="${imgSrc}" alt="${this.escapeHtml(prod.nombre)}">` : "—"}</td>
                <td>
                    <div class="fw-bold text-white">${this.escapeHtml(prod.nombre)}</div>
                    <div class="small text-secondary">${this.escapeHtml(prod.descripcion || "")}</div>
                </td>
                <td class="text-light">${this.escapeHtml(nombreCategoria)}</td>
                <td class="fw-bold text-white">${parseFloat(prod.precio).toFixed(2)} €</td>
                <td>
                    <button type="button" class="btn-editar">Editar</button>
                    <button type="button" class="btn-eliminar">Eliminar</button>
                </td>
            `;

            tr.querySelector(".btn-editar").addEventListener("click", () => this.prepararEdicion(prod));
            tr.querySelector(".btn-eliminar").addEventListener("click", () => this.eliminarProducto(prod));

            tbody.appendChild(tr);
        });
    }

    renderizarPedidos() {
        const contenedor = document.getElementById("listaPedidosAdmin");
        const contador = document.getElementById("contadorPedidos");
        if (!contenedor || !contador) return;

        contador.textContent = this.pedidos.length;
        contenedor.innerHTML = "";

        if (this.pedidos.length === 0) {
            contenedor.innerHTML = `<p class="text-center text-secondary py-4 m-0">No hay pedidos registrados para este filtro.</p>`;
            return;
        }

        const estados = ["pendiente", "confirmado", "preparando", "enviado", "entregado", "cancelado"];

        this.pedidos.forEach(ped => {
            const detallesHtml = (ped.detalles || []).map(det => {
                const extrasHtml = (det.extras || []).length > 0
                    ? `<div class="small text-secondary ps-3">+ Extras: ${det.extras.map(e => `${this.escapeHtml(e.nombre_ingrediente)} (${parseFloat(e.precio_extra).toFixed(2)} €)`).join(", ")}</div>`
                    : "";
                return `
                    <li class="py-1 border-bottom border-secondary border-opacity-25">
                        <div class="d-flex justify-content-between">
                            <span class="text-white">${det.cantidad}x ${this.escapeHtml(det.nombre_producto)}</span>
                            <span class="text-light">${parseFloat(det.subtotal).toFixed(2)} €</span>
                        </div>
                        ${extrasHtml}
                    </li>
                `;
            }).join("");

            const opcionesEstado = estados.map(est =>
                `<option value="${est}" ${ped.estado === est ? "selected" : ""}>${est.toUpperCase()}</option>`
            ).join("");

            const card = document.createElement("div");
            card.className = "p-3 rounded-3 border border-secondary border-opacity-25";
            card.style.backgroundColor = "#141414";
            card.innerHTML = `
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <span class="fw-bold text-white me-2">Pedido #${ped.id}</span>
                        <span class="text-secondary small">${this.escapeHtml(ped.usuario_nombre)} (${this.escapeHtml(ped.usuario_email)})</span>
                        <div class="text-secondary small">${this.escapeHtml(ped.fecha_pedido)} · Ref: ${this.escapeHtml(ped.referencia_prueba || "—")}</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <select class="form-select form-select-sm riot-input select-estado-pedido" data-id="${ped.id}">
                            ${opcionesEstado}
                        </select>
                        <span class="fw-bold text-danger fs-5 text-nowrap">${parseFloat(ped.total).toFixed(2)} €</span>
                    </div>
                </div>
                <ul class="list-unstyled mb-0 mt-2">
                    ${detallesHtml}
                </ul>
            `;

            card.querySelector(".select-estado-pedido").addEventListener("change", (e) => {
                this.cambiarEstadoPedido(ped.id, e.target.value);
            });

            contenedor.appendChild(card);
        });
    }

    async cambiarEstadoPedido(pedidoId, nuevoEstado) {
        try {
            const res = await fetch(`${this.baseUrl}index.php?controller=admin&action=cambiarEstadoPedido`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ pedido_id: pedidoId, estado: nuevoEstado })
            });
            const data = await res.json();
            if (data.ok) {
                this.mostrarAlerta(data.mensaje, "success");
            } else {
                this.mostrarAlerta(data.error || "Error al cambiar el estado.", "danger");
            }
        } catch (err) {
            this.mostrarAlerta("Error de conexión al actualizar el estado.", "danger");
        }
    }

    mostrarAlerta(mensaje, tipo = "info") {
        const alerta = document.getElementById("adminAlert");
        if (!alerta) return;
        alerta.className = `alert alert-${tipo} py-2 px-3 mb-4`;
        alerta.textContent = mensaje;
        alerta.style.display = "block";
        clearTimeout(this.alertTimeout);
        this.alertTimeout = setTimeout(() => {
            alerta.style.display = "none";
        }, 4000);
    }

    prepararEdicion(prod) {
        document.getElementById("prodId").value = prod.id;
        document.getElementById("prodNombre").value = prod.nombre || "";
        document.getElementById("prodCategoria").value = prod.categoria_id || "";
        document.getElementById("prodPrecio").value = prod.precio || "";
        document.getElementById("prodImagen").value = prod.imagen || "";
        document.getElementById("prodDescripcion").value = prod.descripcion || "";

        document.getElementById("formProductoTitulo").textContent = `Editando Producto #${prod.id}`;
        document.getElementById("btnGuardarProducto").textContent = "Guardar Cambios";
        document.getElementById("btnCancelarEdicion").style.display = "inline-block";

        const cardFormulario = document.getElementById("cardEditarProducto");
        if (cardFormulario) {
            cardFormulario.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }

    resetFormularioProducto() {
        document.getElementById("formProducto").reset();
        document.getElementById("prodId").value = "";
        document.getElementById("formProductoTitulo").textContent = "Nuevo Producto";
        document.getElementById("btnGuardarProducto").textContent = "Crear Producto";
        document.getElementById("btnCancelarEdicion").style.display = "none";
    }

    async guardarProducto() {
        const id = document.getElementById("prodId").value.trim();
        const payload = {
            id: id !== "" ? parseInt(id, 10) : 0,
            nombre: document.getElementById("prodNombre").value.trim(),
            categoria_id: parseInt(document.getElementById("prodCategoria").value, 10),
            precio: parseFloat(document.getElementById("prodPrecio").value),
            imagen: document.getElementById("prodImagen").value.trim(),
            descripcion: document.getElementById("prodDescripcion").value.trim()
        };

        try {
            const res = await fetch(`${this.baseUrl}index.php?controller=admin&action=guardarProducto`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if (data.ok) {
                this.mostrarAlerta(data.mensaje, "success");
                this.productos = data.productos || this.productos;
                this.resetFormularioProducto();
                this.renderizarProductos();
            } else {
                this.mostrarAlerta(data.error || "No se pudo guardar el producto.", "danger");
            }
        } catch (err) {
            this.mostrarAlerta("Error de conexión al guardar el producto.", "danger");
        }
    }

    async eliminarProducto(prod) {
        if (!confirm(`¿Seguro que quieres eliminar "${prod.nombre}"?`)) return;

        try {
            const res = await fetch(`${this.baseUrl}index.php?controller=admin&action=eliminarProducto`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: prod.id })
            });
            const data = await res.json();

            if (data.ok) {
                this.mostrarAlerta(data.mensaje, "success");
                this.productos = data.productos || this.productos;
                if (String(document.getElementById("prodId").value) === String(prod.id)) {
                    this.resetFormularioProducto();
                }
                this.renderizarProductos();
            } else {
                this.mostrarAlerta(data.error || "Error al eliminar el producto.", "danger");
            }
        } catch (err) {
            this.mostrarAlerta("Error de conexión al eliminar.", "danger");
        }
    }

    async filtrarPedidosPorUsuario() {
        const usuarioId = document.getElementById("filtroUsuarioPedidos").value;

        try {
            const res = await fetch(`${this.baseUrl}index.php?controller=admin&action=filtrarPedidos&usuario_id=${encodeURIComponent(usuarioId)}`);
            const data = await res.json();

            if (data.ok) {
                this.pedidos = data.pedidos || [];
                this.renderizarPedidos();
            }
        } catch (err) {
            this.mostrarAlerta("Error al filtrar pedidos.", "danger");
        }
    }

    escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    new VistaAdministrador();
});