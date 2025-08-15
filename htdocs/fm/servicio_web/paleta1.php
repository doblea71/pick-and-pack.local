<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Punto de Venta - Minimalista y Clara</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Estilos personalizados -->
    <style>
        /* Fondo principal */
        body {
            background-color: #FFFFFF;
            color: #222222;
        }

        /* Contenedores */
        .container-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #E5E5E5;
        }

        /* Paleta Minimalista y Clara */
        .btn-primary { background-color: #34C759; border-color: #34C759; color: white; }
        .btn-secondary { background-color: #6C757D; border-color: #6C757D; color: white; }
        .btn-success { background-color: #28A745; border-color: #28A745; }
        .btn-danger { background-color: #DC3545; border-color: #DC3545; }

        /* Inputs y selects */
        .form-control, .form-select {
            background-color: #F8F9FA;
            color: #222222;
            border: 1px solid #888888;
        }

        /* Tablas */
        .table thead {
            background-color: #34C759;
            color: white;
        }

        /* Cards */
        .card {
            border: 1px solid #34C759;
        }

        /* Navbar */
        .navbar {
            background-color: #34C759 !important;
        }

        .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
        }

        /* Footer */
        footer {
            background-color: #6C757D;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Punto de Venta</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Productos</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Ventas</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- Formulario -->
    <div class="container-box">
        <h3>🔍 Búsqueda de Productos</h3>
        <form>
            <div class="mb-3">
                <label class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" placeholder="Ingrese el nombre">
            </div>
            <div class="mb-3">
                <label class="form-label">Categoría</label>
                <select class="form-select">
                    <option>Electrónica</option>
                    <option>Ropa</option>
                    <option>Hogar</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <button type="reset" class="btn btn-secondary">Limpiar</button>
        </form>
    </div>

    <!-- Tabla -->
    <div class="container-box">
        <h3>📦 Productos en Inventario</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Teclado Gamer</td>
                    <td>$45.000</td>
                    <td>15</td>
                    <td>
                        <button class="btn btn-success btn-sm">Editar</button>
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Mouse Inalámbrico</td>
                    <td>$20.000</td>
                    <td>30</td>
                    <td>
                        <button class="btn btn-success btn-sm">Editar</button>
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Cards -->
    <div class="container-box">
        <h3>⭐ Productos Destacados</h3>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Laptop Gamer</h5>
                        <p class="card-text">16GB RAM, RTX 3060, 1TB SSD</p>
                        <button class="btn btn-primary">Ver Detalles</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Monitor 27”</h5>
                        <p class="card-text">144Hz, Full HD, IPS</p>
                        <button class="btn btn-primary">Ver Detalles</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>Punto de Venta | Desarrollado por FactureMas</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
