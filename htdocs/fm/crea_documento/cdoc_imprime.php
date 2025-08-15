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
		if ( $tabla=='guias' ) {
			$result=param( 'facturahtml', 'estado' );
			if ( $result==false ) {
				$nombreprog='../fpdf/imprime_guia_despacho_html';			
			} else {
				$nombreprog='../fpdf/imprime_guia_despacho_pdf';			
			}
		}		
		if ( $tabla=='ncred' ) {
			$result=param( 'notacredhtml', 'estado' );
			if ( $result==false ) {
				$nombreprog='../fpdf/imprime_nota_credito_html';			
			} else {
				$nombreprog='../fpdf/imprime_nota_credito_pdf';			
			}
		}	

		?>
		<script language="javascript">
			nombrescript="<?echo $nombreprog;?>";
			window.open( nombrescript+".php?idtabla=<?echo $idtabla;?>&coddoc=<?echo $registro;?>&numera=SI" );
		</script>
		<?	
	}	
?>
<html>
	<head></head>
	<body></body>
</html>
