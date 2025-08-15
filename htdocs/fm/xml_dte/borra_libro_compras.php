<?php
	header('Content-Type: text/html; charset=UTF-8');

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	
	if (!isset($respuesta)) { $respuesta=0; }	

	if ( $respuesta==1 ) {

		$consulta_fac = "SELECT * from sii_envio_compras where id=$registro ";
		$result_con = mysql_query($consulta_fac);
		if ( mysql_num_rows($result_con) > 0 ) {			
			$estado = mysql_result( $result_con, 0, "estado" );
			$local_libro = mysql_result( $result_con, 0, "local_libro" );
			
			if ( $estado<>1 ) {
				$numerodelocal=param( 'numerodelocal', 'valor' );	
			
				if ( $local_libro>1 and $numerodelocal<>$local_libro ) {
					//=====================================================================================
					//                    ELIMINA REGISTROS DE SUCURSAL DEL LIBRO DIARIO 
					//=====================================================================================
					$consulta_fac = "DELETE FROM librodiario WHERE id_libro_local=$registro AND upper(tipo)='C' AND local=$local_libro";
					$resultado_fac = mysql_query($consulta_fac);
				} else {
					//=====================================================================================
					//                  		    ACTUALIZA ID_LIBRO EN 0
					//=====================================================================================
					$consulta_fac = "UPDATE librodiario SET id_libro=0 where id_libro=$registro AND upper(tipo)='C'";
					$resultado_fac = mysql_query($consulta_fac);
				}
				
				$consulta_fac = "DELETE from sii_envio_compras where id=$registro ";
				$result_delete = mysql_query($consulta_fac);
				
				if ( $result_delete==true ) {
					?><script>
						alert ( "El libro se ha borrado correctamente..." );
					</script><?				
				}
				
			} else {
				?><script>
					alert ( "No se puede eliminar libro aceptado por SII..." );
				</script><?				
			}
			
		}			
		$respuesta=-1;
	}

?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_libro ) {
			
				if ( estado_libro==0 ) {
					var r = confirm( "Favor confirme la eliminación del libro..." );
					if (r == true) { 
						location.href='borra_libro_compras.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_libro==-1 ) {
					window.close();
				}
				
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $respuesta ?>)" ></body>
</html>



