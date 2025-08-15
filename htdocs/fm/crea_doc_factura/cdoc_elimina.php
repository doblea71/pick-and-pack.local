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
		$a_cab="facturas";	
		$a_det="factulinea";	
		$a_cab_tmp="facturastmp";	
		$a_det_tmp="factulineatmp";	
		
		//==========================================
		//     VALIDA ESTADO DE LA FACTURA
		//==========================================
		$sel_alb="SELECT * FROM $a_cab WHERE codfactura=$registro";	
		$rs_tabla = mysql_query($sel_alb);
		if ( 0 < mysql_num_rows($rs_tabla)) {
			$estado=mysql_result($rs_tabla,0,"estado");
			$local=mysql_result($rs_tabla,0,"local");
			if ( $estado==0 ) { // No procesada
			
				$sel_loc="SELECT * FROM locales_usuarios WHERE usuario=$id_usuario";	
				$contador=0; $ok_local=false;
				$rs_loc = mysql_query($sel_loc);
				while ( $contador < mysql_num_rows($rs_loc)) {

					$local_usuario=mysql_result($rs_loc,$contador,"local");
					if ( $local==$local_usuario ) { $ok_local=true;  }
					$contador=$contador+1;
				
				}
			
				if ( $ok_local==true ) {
			
					$sel_alb=" UPDATE $a_cab SET borrado=1 WHERE codfactura=$registro ";	
					$rs_tabla = mysql_query($sel_alb);
					
					//=================================
					//     ACTUALIZA EL INVENTARIO
					//=================================
					$sel_lineas = "SELECT codigo, cantidad, bodega FROM $a_det WHERE codfactura=$registro order by numlinea";
					$rs_lineas = mysql_query($sel_lineas);

					$contador=0;
					while ($contador < mysql_num_rows($rs_lineas)) {
						$codigo=mysql_result($rs_lineas,$contador,"codigo");
						$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
						$bodega=mysql_result($rs_lineas,$contador,"bodega");

						cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
						
						$contador++;
					} 

					//=================================
					//     ACTUALIZA EL LIBRO DIARIO
					//=================================
					$sel_lineas = "DELETE FROM librodiario WHERE coddocumento=$registro ";
					$rs_lineas = mysql_query($sel_lineas);
					
					?><script language="javascript">
						//window.opener.buscar(); 
						alert ( "(Documento <? echo $registro; ?>) Fue eliminado correctamente..." );
						location.href='../../fm.php?p=<? echo $idtabla;?>';
					</script><?
				
				} else {
				
					?> <script language="javascript">
						alert ( " No puede eliminar un documento de otro local..." );
						location.href="../../fm.php?p=<? echo $idtabla;?>";
					</script> <?					
				
				}
			} else {
				if ( $estado==5 ) { // Procesada
					//==============================================
					//  Se recupera el Folio
					//==============================================
					$numfacturaimpresa=mysql_result($rs_tabla,0,"numfacturaimpresa");
					
					$query_recuperados = " INSERT INTO sii_folios_recuperados ( id, tipodte, folio, utilizado ) VALUES ( '', 33, $numfacturaimpresa, 0 ) ";
					$rs_recuperados=mysql_query($query_recuperados);
			
					$sel_alb="UPDATE $a_cab SET numfacturaimpresa=0, trackid='' , estado='0' WHERE codfactura=$registro ";	
					$rs_tabla = mysql_query($sel_alb);

					//=================================
					//     ACTUALIZA EL LIBRO DIARIO
					//=================================
					$sel_lineas = "DELETE FROM librodiario WHERE coddocumento=$registro ";
					$rs_lineas = mysql_query($sel_lineas);
					
					?><script language="javascript">
						alert ( "(Folio <? echo $numfacturaimpresa; ?>) fue recuperado correctamente..." );
						location.href='../../fm.php?p=<? echo $idtabla;?>';
					</script><?
			
				} else {
					?> <script language="javascript">
						alert ( "Puede eliminar documentos solamente en estado (0) No procesado ..." );
						location.href='../../fm.php?p=<? echo $idtabla;?>';
					</script> <?		
				}
			}
		} 
	}
?>
<html>
	<head></head>
	<body></body>
</html>
