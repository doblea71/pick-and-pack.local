<?php 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];	
	$id_usuario=$_GET["id_usuario"];	
	
	$sel_tab="SELECT * FROM mantenedor WHERE id=$idtabla";	
	$rs_tab = mysql_query($sel_tab);
	if ( 0 < mysql_num_rows($rs_tab)) {
	
		$tabla=mysql_result($rs_tab,0,"tabla");
		if ( $tabla=='fact_prov' ) {
			$nombreprog='../fpdf/default_factura_compra';			
		}		
		if ( $tabla=='guias_prov' ) {
			$nombreprog='../fpdf/default_factura_compra';			
		}		

		?>
		<script language="javascript">
			nombrescript="<?echo $nombreprog;?>";
			window.open( nombrescript+".php?idtabla=<?echo $idtabla;?>&coddoc=<?echo $registro;?>" );
		</script>
		<?	
	}	
?>
<html>
	<head></head>
	<body></body>
</html>
