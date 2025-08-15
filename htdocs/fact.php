<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid mt-5">
        <!-- Cliente Section -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Información del Cliente</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="clienteNombre">Nombre</label>
                            <input type="text" class="form-control" id="clienteNombre" placeholder="Nombre del Cliente">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="clienteRUT">RUT</label>
                            <input type="text" class="form-control" id="clienteRUT" placeholder="RUT del Cliente">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="clienteDireccion">Dirección</label>
                            <input type="text" class="form-control" id="clienteDireccion" placeholder="Dirección del Cliente">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="clienteComuna">Comuna</label>
                            <input type="text" class="form-control" id="clienteComuna" placeholder="Comuna del Cliente">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Productos Section -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4>Lista de Productos</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="productoNombre">Producto</label>
                            <input type="text" class="form-control" id="productoNombre" placeholder="Nombre del Producto">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="productoCantidad">Cantidad</label>
                            <input type="number" class="form-control" id="productoCantidad" placeholder="Cantidad">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="productoPrecio">Precio</label>
                            <input type="number" class="form-control" id="productoPrecio" placeholder="Precio">
                        </div>
                    </div>
                    <button type="button" class="btn btn-success">Agregar Producto</button>
                </form>
            </div>
        </div>

        <!-- Productos Seleccionados Section -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h4>Productos Seleccionados</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se agregarán los productos seleccionados -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total de la Factura Section -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <h4>Total de la Factura</h4>
            </div>
            <div class="card-body">
                <h5>Total: $<span id="totalFactura">0.00</span></h5>
                <button type="button" class="btn btn-primary">Generar Factura</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>