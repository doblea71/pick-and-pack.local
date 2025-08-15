<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
 	include ("../conectar.php"); 
	include ("../funciones/graba_stock.php");		
	include ("../funciones/trae_parametros.php");		

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	
	$sel_tab="SELECT * FROM mantenedor WHERE id=$idtabla";	
	$rs_tab = mysql_query($sel_tab);
	if ( 0 < mysql_num_rows($rs_tab)) {
	
		$tabla=mysql_result($rs_tab,0,"tabla");
	
		if ( $tabla=='guias' ) {
			$a_cab="guias";	
			$a_det="guias_linea";	
			$a_cab_tmp="guias_tmp";	
			$a_det_tmp="guias_lineatmp";
		}		
		if ( $tabla=='ncred' ) {
			$a_cab="ncred";	
			$a_det="ncred_linea";	
			$a_cab_tmp="ncred_tmp";	
			$a_det_tmp="ncred_lineatmp";
		}
	
		$sel_alb="SELECT * FROM $a_cab WHERE coddoc=$registro";	
		$rs_tabla = mysql_query($sel_alb);
		if ( 0 < mysql_num_rows($rs_tabla)) {
			$estado=mysql_result($rs_tabla,0,"estado");
			$local=mysql_result($rs_tabla,0,"local");
			if ( $estado==4 ) {
			
				$sel_loc="SELECT * FROM locales_usuarios WHERE usuario=$id_usuario";	
				$contador=0; $ok_local=false;
				$rs_loc = mysql_query($sel_loc);
				while ( $contador < mysql_num_rows($rs_loc)) {

					$local_usuario=mysql_result($rs_loc,$contador,"local");
					if ( $local==$local_usuario ) { $ok_local=true;  }
					$contador=$contador+1;
				
				}
			
				if ( $ok_local==true ) {
			
					//==========================================
					//     Cambia el estado del documento
					//==========================================
					$sel_alb=" UPDATE $a_cab SET estado=3 WHERE coddoc=$registro ";	
					$rs_tabla = mysql_query($sel_alb);

					//==========================================
					//     DEVUELVE LOS PRODUCTOS AL STOCK
					//==========================================
					$query="SELECT * FROM $a_det WHERE coddoc=$registro ORDER BY numlinea ASC";
					$rs_tmp=mysql_query($query);
					$contador=0;
					while ($contador < mysql_num_rows($rs_tmp)) {
						$codigo=mysql_result($rs_tmp,$contador,"codigo");
						$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
						$bodega=mysql_result($rs_tmp,$contador,"bodega");

						if ( $tabla=='guias' ) {
							if ( 1==param( 'emiteguia', 'estado' ) ) {
								cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
							}
						}		
						if ( $tabla=='ncred' ) {
							if ( 1==param( 'notacredito', 'estado' ) ) {
								cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
							}			
						}
						
						$contador++;
					}				
					
					?> <script language="javascript">
						alert ("Documento: <? echo $registro; ?>, fue anulado exitosamente...");
						window.close();
					</script> <?		

				} else {
				
					?> <script language="javascript">
						alert ( " No puede anular un documento de otro local..." );
						window.close();
					</script> <?					
				
				}
			} else {
				?> <script language="javascript">
					alert ( "(Documento <? echo $registro; ?>) Se pueden anular solamente documentos en estado impreso..." );
					window.close();
				</script> <?		
			}
		} 
	} 
	
?> 
<html>
	<head></head>
	<body></body>
</html>
