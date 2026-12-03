class vistaAdministrador {
    constructor() {
        this.productos = [];
        const app = document.getElementById("adminApp");
        this.baseUrl = app ? app.dataset.baseUrl : "http://localhost/RiotEats/";
        this.urlAdmin = this.baseUrl + "index.php?controller=admin";
    }

    iniciar() {
        this.activarPestanas();
        this.activarFormularios();
        this.cargarTodo();
    }

    apiAdmin(accion) {
        return this.urlAdmin + "&action=" + accion;
    }

    cargarTodo() {
        fetch(this.apiAdmin("listarDatos"))
            .then(r => r.json())
            .then(data => {
                if (!data.ok) return;

                this.productos = data.productos;
                this.pintarProductos(this.productos);
                this.pintarCategorias(data.categorias);
                this.pintarUsuarios(data.usuarios);
                this.pintarPedidos(data.pedidos);
            });
    }

    // 1. Tabla de productos (coincide con las 6 columnas de admin.php)
    pintarProductos(lista) {
        const tbody = document.getElementById("tablaProductosBody");
        const contador = document.getElementById("contadorProductos");
        if (contador) contador.textContent = lista.length;
        if (!tbody) return;

        tbody.innerHTML = "";

        if (lista.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No hay productos.</td></tr>';
            return;
        }

        lista.forEach(p => {
            const prod = new Producto(p);
            const tr = document.createElement("tr");

            tr.innerHTML = `
                <td>#${prod.id}</td>
                <td><img src="${this.baseUrl}${prod.imagen}" alt="${prod.nombre}" class="admin-thumb"></td>
                <td>
                    <strong>${prod.nombre}</strong>
                    <div class="admin-desc-mini">${prod.descripcion || ""}</div>
                </td>
                <td><span class="admin-badge">${prod.categoria_nombre}</span></td>
                <td><strong>${parseFloat(prod.precio).toFixed(2)} €</strong></td>
                <td class="admin-actions-cell"></td>
            `;

            const tdAcciones = tr.lastElementChild;

            const btnEditar = document.createElement("button");
            btnEditar.type = "button";
            btnEditar.textContent = "Editar";
            btnEditar.className = "admin-btn-edit";
            btnEditar.addEventListener("click", () => this.rellenarFormulario(prod));

            const btnEliminar = document.createElement("button");
            btnEliminar.type = "button";
            btnEliminar.textContent = "Eliminar";
            btnEliminar.className = "admin-btn-del";
            btnEliminar.addEventListener("click", () => this.borrarProducto(prod.id, prod.nombre));

            tdAcciones.append(btnEditar, btnEliminar);
            tbody.append(tr);
        });
    }

    pintarCategorias(categorias) {
        const select = document.getElementById("prodCategoria");
        if (!select) return;

        select.innerHTML = '<option value="">Selecciona categoría</option>';
        categorias.forEach(cat => {
            select.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
        });
    }

    pintarUsuarios(usuarios) {
        const select = document.getElementById("filtroUsuarioPedidos");
        if (!select) return;

        select.innerHTML = '<option value="0">Todos los usuarios</option>';
        usuarios.forEach(u => {
            select.innerHTML += `<option value="${u.id}">${u.nombre} (${u.email})</option>`;
        });
    }

    pintarPedidos(pedidos) {
        const caja = document.getElementById("listaPedidosAdmin");
        const contador = document.getElementById("contadorPedidos");
        if (contador) contador.textContent = pedidos.length;
        if (!caja) return;

        caja.innerHTML = "";

        if (pedidos.length === 0) {
            caja.innerHTML = "<p>No hay pedidos.</p>";
            return;
        }

        const estados = ["pendiente", "confirmado", "preparando", "entregado", "cancelado"];

        pedidos.forEach(ped => {
            const div = document.createElement("div");
            div.className = "pedido-card";

            let opciones = "";
            estados.forEach(est => {
                const sel = ped.estado === est ? "selected" : "";
                opciones += `<option value="${est}" ${sel}>${est}</option>`;
            });

            let lineas = "";
            ped.detalles.forEach(d => {
                lineas += `<p>${d.cantidad}x ${d.nombre_producto} - ${d.subtotal} €</p>`;
            });

            div.innerHTML = `
                <div class="pedido-card-top">
                    <div>
                        <strong>Pedido #${ped.id}</strong> (${ped.fecha_pedido})<br>
                        Cliente: ${ped.usuario_nombre} (${ped.usuario_email})
                    </div>
                    <div class="pedido-meta">
                        <select class="admin-estado-select">${opciones}</select>
                        <strong class="pedido-total">${ped.total} €</strong>
                    </div>
                </div>
                <div class="pedido-productos">${lineas}</div>
            `;

            const selectEstado = div.querySelector(".admin-estado-select");
            selectEstado.addEventListener("change", () => {
                this.cambiarEstadoPedido(ped.id, selectEstado.value);
            });

            caja.append(div);
        });
    }

    // 2. Pestañas (Productos / Pedidos)
    activarPestanas() {
        const tabs = document.querySelectorAll(".admin-tab");
        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                tabs.forEach(t => t.classList.remove("active"));
                document.querySelectorAll(".admin-tab-content").forEach(c => c.style.display = "none");

                tab.classList.add("active");
                document.getElementById(tab.dataset.tab).style.display = "block";
            });
        });
    }

    // 3. Rellenar y resetear formulario
    rellenarFormulario(prod) {
        document.getElementById("prodId").value = prod.id;
        document.getElementById("prodNombre").value = prod.nombre;
        document.getElementById("prodCategoria").value = prod.categoria_id;
        document.getElementById("prodPrecio").value = prod.precio;
        document.getElementById("prodImagen").value = prod.imagen;
        document.getElementById("prodDescripcion").value = prod.descripcion;

        document.getElementById("formProductoTitulo").textContent = "Editando Producto #" + prod.id;
        document.getElementById("btnGuardarProducto").textContent = "Guardar Cambios";
        document.getElementById("btnCancelarEdicion").style.display = "inline-block";
    }

    resetearFormulario() {
        document.getElementById("formProducto").reset();
        document.getElementById("prodId").value = "";
        document.getElementById("formProductoTitulo").textContent = "Nuevo Producto";
        document.getElementById("btnGuardarProducto").textContent = "Crear Producto";
        document.getElementById("btnCancelarEdicion").style.display = "none";
    }

    guardarProducto() {
        const datos = {
            id: document.getElementById("prodId").value,
            nombre: document.getElementById("prodNombre").value.trim(),
            categoria_id: document.getElementById("prodCategoria").value,
            precio: document.getElementById("prodPrecio").value,
            imagen: document.getElementById("prodImagen").value.trim(),
            descripcion: document.getElementById("prodDescripcion").value.trim()
        };

        fetch(this.apiAdmin("guardarProducto"), {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(datos)
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                this.productos = data.productos;
                this.pintarProductos(this.productos);
                this.resetearFormulario();
            } else {
                alert(data.error);
            }
        });
    }

    borrarProducto(id, nombre) {
        if (!confirm("¿Seguro que quieres eliminar " + nombre + "?")) return;

        fetch(this.apiAdmin("eliminarProducto"), {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                this.productos = data.productos;
                this.pintarProductos(this.productos);
            } else {
                alert(data.error);
            }
        });
    }

    cambiarEstadoPedido(pedidoId, nuevoEstado) {
        fetch(this.apiAdmin("cambiarEstadoPedido"), {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ pedido_id: pedidoId, estado: nuevoEstado })
        });
    }

    activarFormularios() {
        document.getElementById("formProducto").addEventListener("submit", e => {
            e.preventDefault();
            this.guardarProducto();
        });

        document.getElementById("btnCancelarEdicion").addEventListener("click", () => {
            this.resetearFormulario();
        });

        document.getElementById("buscadorProductos").addEventListener("input", e => {
            const texto = e.target.value.toLowerCase();
            const filtrados = this.productos.filter(p => p.nombre.toLowerCase().includes(texto));
            this.pintarProductos(filtrados);
        });

        document.getElementById("filtroUsuarioPedidos").addEventListener("change", e => {
            fetch(this.apiAdmin("filtrarPedidos") + "&usuario_id=" + e.target.value)
                .then(r => r.json())
                .then(data => {
                    if (data.ok) this.pintarPedidos(data.pedidos);
                });
        });
    }
}

class Producto {
    constructor(p) {
        this.id = p.id;
        this.nombre = p.nombre;
        this.descripcion = p.descripcion;
        this.imagen = p.imagen;
        this.precio = p.precio;
        this.activo = p.activo;
        this.categoria_id = p.categoria_id;
        this.categoria_nombre = p.categoria_nombre;
    }
}

const admin = new vistaAdministrador();
admin.iniciar();