<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CRUD</title>

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>

<body class="bg-light">

<div class="d-flex">

  <!-- SIDEBAR -->
  <div class="bg-white border-end vh-100 p-3" style="width:220px; position:fixed;">
    <h5 class="fw-bold">CRUD PERSONA</h5>

    <hr>

    <button class="btn btn-primary w-100 text-start">
      Productos
    </button>
  </div>

  <!-- MAIN -->
  <div class="flex-grow-1" style="margin-left:220px;">

    <!-- TOPBAR -->
    <div class="bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0">
        <span class="text-muted">Módulos /</span> Productos
      </h6>

      <button class="btn btn-primary" onclick="abrirModalNuevo()">
        + Agregar
      </button>
    </div>

    <div class="p-4">

      <!-- PRODUCTOS -->
      <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between">
          <span>Lista de Productos</span>
          <span class="badge bg-secondary" id="count-productos">0 registros</span>
        </div>

        <div class="card-body p-0">
          <table class="table table-hover m-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>

            <tbody id="tbody-productos">
              <tr>
                <td colspan="5" class="text-center p-4">Cargando...</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>
</div>

<!-- MODAL PRODUCTO -->
<div class="modal fade" id="modal-producto">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 id="mp-title">Producto</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="mp-id">

        <input class="form-control mb-2" id="mp-nombre" placeholder="Nombre">
        <input class="form-control mb-2" id="mp-precio" type="number" placeholder="Precio">

        <select class="form-select" id="mp-estado">
          <option value="1">Activo</option>
          <option value="0">Inactivo</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary" onclick="guardarProducto()">Guardar</button>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const CTRL_P = '../controladores/ProductoController.php';

  // LISTAR PRODUCTOS
  async function listarProductos() {
    const res = await fetch(`${CTRL_P}?op=listar`);
    const data = await res.json();

    document.getElementById('count-productos').textContent =
      data.length + " registros";

    document.getElementById('tbody-productos').innerHTML =
      data.length ? data.map(p => `
        <tr>
          <td>${p.id}</td>
          <td>${p.nombre}</td>
          <td>S/ ${p.precio}</td>
          <td>${p.estado == 1 ? 'Activo' : 'Inactivo'}</td>
          <td>
            <button class="btn btn-sm btn-warning" onclick="editarProducto(${p.id})">Editar</button>
            <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${p.id})">Eliminar</button>
          </td>
        </tr>
      `).join('')
      :
      `<tr><td colspan="5" class="text-center p-4">Sin registros</td></tr>`;
  }

  // ABRIR MODAL NUEVO
  function abrirModalNuevo() {
    document.getElementById('mp-id').value = '';
    document.getElementById('mp-nombre').value = '';
    document.getElementById('mp-precio').value = '';
    document.getElementById('mp-estado').value = '1';

    new bootstrap.Modal(document.getElementById('modal-producto')).show();
  }

  // EDITAR
  async function editarProducto(id) {
    const res = await fetch(`${CTRL_P}?op=obtener&id=${id}`);
    const p = await res.json();

    document.getElementById('mp-id').value = p.id;
    document.getElementById('mp-nombre').value = p.nombre;
    document.getElementById('mp-precio').value = p.precio;
    document.getElementById('mp-estado').value = p.estado;

    new bootstrap.Modal(document.getElementById('modal-producto')).show();
  }

  // GUARDAR
  async function guardarProducto() {
    const id = document.getElementById('mp-id').value;
    const nombre = document.getElementById('mp-nombre').value.trim();
    const precio = document.getElementById('mp-precio').value;
    const estado = document.getElementById('mp-estado').value;

    const fd = new FormData();
    fd.append('nombre', nombre);
    fd.append('precio', precio);
    fd.append('estado', estado);

    const op = id ? 'actualizar' : 'guardar';
    if (id) fd.append('id', id);

    await fetch(`${CTRL_P}?op=${op}`, {
      method: 'POST',
      body: fd
    });

    bootstrap.Modal.getInstance(document.getElementById('modal-producto')).hide();
    listarProductos();
  }

  // ELIMINAR
  async function eliminarProducto(id) {
    if (!confirm('¿Eliminar este producto?')) return;

    const fd = new FormData();
    fd.append('id', id);

    await fetch(`${CTRL_P}?op=eliminar`, {
      method: 'POST',
      body: fd
    });

    listarProductos();
  }

  listarProductos();
</script>

</body>
</html>