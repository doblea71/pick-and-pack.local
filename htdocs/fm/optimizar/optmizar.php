<?php
// MODULO OPTIMIZAR EL SISTEMA v1.0: DEPURACIÓN DE LA DB.<br />
// Versión 1.0

include ("../conectar.php"); 

// Tablas que serán afectadas por la depuración.
$sql_opt="OPTIMIZE TABLE `albalinea` , `albalineap` , `albalineaptmp` , `albalineatmp` , `albaranes` , `albaranesp` , `albaranesptmp` , `albaranestmp` , `articulos` , `artpro` , `clientes` , `cobros` , `embalajes` , `entidades` , `factulinea` , `factulineap` , `factulineaptmp` , `factulineatmp` , `facturas` , `facturasp` , `facturasptmp` , `facturastmp` , `familias` , `formapago` , `impuestos` , `librodiario` , `pagos` , `proveedores` , `provincias` , `tabbackup` , `ubicaciones` , `direcciones` , `vendedores` , `parametros` , `transporte`";
// Chequeo de la realización del proceso.
if(mysql_query($sql_opt,$conexion))
// Redireción en caso de confirmación de proceso.
{header("Location: index.php?mensaje=confirmar");}
else
// Redireción en caso de error.
{header("Location: index.php?mensaje=error");}
?>
