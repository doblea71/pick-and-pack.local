<?php 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");		
	include ("../funciones/graba_stock.php");		

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	

	$sel_tab="SELECT * FROM mantenedor WHERE id=$idtabla";	
	$rs_tab = mysql_query($sel_tab);
	if ( 0 < mysql_num_rows($rs_tab)) {
	
		$tabla=mysql_result($rs_tab,0,"tabla");
	
		if ( $tabla=='fact_prov' ) {
			$a_cab="fact_prov";	
			$a_det="fact_prov_linea";	
			$a_cab_tmp="fact_prov_tmp";	
			$a_det_tmp="fact_prov_lineatmp";
		}			
		if ( $tabla=='guias_prov' ) {
			$a_cab="guias_prov";	
			$a_det="guias_linea_prov";	
			$a_cab_tmp="guias_tmp_prov";	
			$a_det_tmp="guias_lineatmp_prov";
		}		
		
		//==========================================
		//     VALIDA ESTADO DE LA FACTURA 
		//==========================================
		$sel_alb="SELECT * FROM $a_cab WHERE coddoc=$registro";	
		$rs_tabla = mysql_query($sel_alb);
		if ( 0 < mysql_num_rows($rs_tabla)) {
			$estado=mysql_result($rs_tabla,0,"estado");
			$local=mysql_result($rs_tabla,0,"local");
			if ( $estado==1 ) {
			
				$sel_loc="SELECT * FROM locales_usuarios WHERE usuario=$id_usuario";	
				$contador=0; $ok_local=false;
				$rs_loc = mysql_query($sel_loc);
				while ( $contador < mysql_num_rows($rs_loc)) {

					$local_usuario=mysql_result($rs_loc,$contador,"local");
					if ( $local==$local_usuario ) { $ok_local=true;  }
					$contador=$contador+1;
				
				}
			
				if ( $ok_local==true ) {
			
					$sel_alb=" UPDATE $a_cab SET borrado=1 WHERE coddoc=$registro ";	
					$rs_tabla = mysql_query($sel_alb);
							
					//=================================
					//     ACTUALIZA EL INVENTARIO
					//=================================
					$sel_lineas = "SELECT codigo, cantidad, bodega FROM $a_det WHERE coddoc=$registro order by numlinea";
					$rs_lineas = mysql_query($sel_lineas);

					$contador=0;
					while ($contador < mysql_num_rows($rs_lineas)) {
						$codigo=mysql_result($rs_lineas,$contador,"codigo");
						$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
						$bodega=mysql_result($rs_lineas,$contador,"bodega");

						if ( $tabla=='fact_prov' ) {
							cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
						}					
						if ( $tabla=='guias_prov' ) {
							cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
						}		
						
						$contador++;
					}

					?><script language="javascript">
						//window.opener.buscar(); 
						alert ( "(Documento <? echo $registro; ?>) Fue eliminado correctamente..." );
						location.href="../../man.php?p=<? echo $idtabla;?>";
					</script><?
						
				} else {
				
					?> <script language="javascript">
						alert ( " No puede eliminar un documento de otro local..." );
						location.href="../../man.php?p=<? echo $idtabla;?>";
					</script> <?					
				
				}
			} else {
				?> <script language="javascript">
					alert ( "(Documento <? echo $registro; ?>) Se pueden eliminar documentos en estado ingresado solamente..." );
					location.href="../../man.php?p=<? echo $idtabla;?>";
				</script> <?		
			}
		} 
		
	}
?>
<html>
	<head></head>
	<body></body>
</html>
