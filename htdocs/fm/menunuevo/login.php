
<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Centramos verticalmente en el segundo cuarto superior */
        }
        .login-container {
            background-color: #fff;
            padding: 40px; /* Aumentamos el padding para que el formulario se vea más grande */
            border-radius: 15px; /* Aumentamos el borde redondeado */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Aumentamos el sombreado */
            width: 350px; /* Aumentamos el ancho del formulario */
            text-align: center;
            margin-top: 10vh; /* Posicionamos en el segundo cuarto superior de la pantalla */
        }
        .login-container h2 {
            margin-bottom: 30px;
            font-size: 24px; /* Aumentamos el tamaño del título */
        }
        .login-container label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 16px; /* Aumentamos el tamaño de las etiquetas */
        }
        .login-container input {
            display: block;
            width: 100%;
            padding: 12px; /* Aumentamos el padding de los inputs */
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px; /* Aumentamos el borde redondeado de los inputs */
            font-size: 16px; /* Aumentamos el tamaño del texto en los inputs */
        }
        .login-container button {
            width: 100%; /* Hacemos que el botón sea del mismo ancho que los inputs */
            padding: 12px; /* Aumentamos el tamaño del botón */
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px; /* Aumentamos el borde redondeado del botón */
            font-size: 18px; /* Aumentamos el tamaño del texto en el botón */
        }
        .login-container button:hover {
            background-color: #45a049;
        }
        .error {
            color: #ff3333;
            margin-bottom: 20px; /* Aumentamos el margen inferior del error */
            font-size: 16px; /* Aumentamos el tamaño del texto del error */
        }
    </style>
</head>
<body>
    <div class="login-container">
        <form action="login.php" method="POST">
            <h2>Ingresar a TuInventario360</h2>
            <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>
            <label for="username">Usuario:</label>
            <input type="text" name="username" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
