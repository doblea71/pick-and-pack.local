<?php 

include ("tamanos.php"); 
include ("../funciones/trae_parametros.php");

header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$usuariotp = isset($_POST["usuariotp"]) ? $_POST["usuariotp"] : '';
$clave = isset($_POST["clave"]) ? $_POST["clave"] : '';
$parametro = isset($_POST["parametro"]) ? $_POST["parametro"] : '';

// Crear conexión segura con MySQLi
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error en la conexión: " . $mysqli->connect_error);
}

$loginventas = param('loginventas', 'estado');

if ($loginventas == 1) {
    $parametro = 'SINLOGIN';            
}       

if ($parametro == 'SINLOGIN') {
    $query_operacion = "SELECT id FROM jos_users WHERE username='supervisor'";
    $rs_operacion = $mysqli->query($query_operacion);
    
    if ($rs_operacion && $rs_operacion->num_rows > 0) {
        $row = $rs_operacion->fetch_assoc();
        $id_user = $row["id"];
        echo "<script>location.href='index.php?user_id={$id_user}';</script>";
    }
} 

if ($parametro == 'VALIDA') {
    $clave = md5($clave);
    
    $query_operacion = "SELECT id FROM jos_users WHERE username = ? AND password = ?";
    $stmt = $mysqli->prepare($query_operacion);
    $stmt->bind_param("ss", $usuariotp, $clave);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id_user);
        $stmt->fetch();
        echo "<script>location.href='index.php?user_id={$id_user}';</script>";
    } else {
        echo "<script>alert('Ingrese usuario y clave ...');</script>";
        $usuariotp = '';
        $clave = '';
    }
    
    $stmt->close();
}

$mysqli->close();
?>
<html>
<head>
    <title>Login</title>
    <link href="../estilos/tp.css" type="text/css" rel="stylesheet">
    <meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />
    <script>
        function inicio() {
            document.formulario.usuariotp.focus();            
        }        
        function busca_usuario() {
            document.getElementById("parametro").value = 'VALIDA';            
            document.formulario.submit();        
        }
    </script>
</head>
<body onload="inicio()">
    <div id="productos" class="aspectomarco" style="width:100%; height:300px">
        <div id="buscaproductos">
            <form id="formulario" name="formulario" method="post" action="login.php">
                <table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0>
                    <tr>
                        <td height="30" align="left">Usuario</td>            
                        <td align="right">
                            <input name="usuariotp" type="text" id="usuariotp" size="12" maxlength="12" value="<?php echo htmlspecialchars($usuariotp); ?>" onFocus="this.style.background='#FFD700';" onBlur="this.style.background='#FFFFFF';">
                        </td>
                    </tr>
                    <tr>
                        <td height="29" align="left">Clave</td>            
                        <td align="right">
                            <input name="clave" type="password" id="clave" size="12" maxlength="12" value="<?php echo htmlspecialchars($clave); ?>" onFocus="this.style.background='#FFD700';" onBlur="this.style.background='#FFFFFF';">
                        </td>
                    </tr>
                    <tr>
                        <td align="right">
                            <input type="button" onClick="busca_usuario()" value="------- INGRESAR-------" />
                        </td>
                    </tr>
                </table>
                <input id="parametro" name="parametro" value='<?php echo $parametro; ?>' type="hidden">
            </form>    
        </div>
    </div>                
</body>
</html>