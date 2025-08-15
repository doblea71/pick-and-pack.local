<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	include ("../conectar.php");	
	
	$nomflujo=trim($_GET["nomflujo"]);
	
	if (!file_exists('diagramas/'."$nomflujo".'.png')) {
		?>
		<script language="javascript">
			alert("No existe diagrama para el flujo <?php echo $nomflujo;?>....");
			window.close();
		</script>
		<?php
	}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Impresion de Boleta</title>
		<script language="javascript">
		</script>
	</head>

	<body>
		<style type="text/css">	</style>
		<table width="100%" height="503" border="0">
			<tr>
				<td height="481">
					<img id='imagen' src="<?php echo 'diagramas/'.$nomflujo.'.png';?>" border="1" onClick="verdatos()" >
				</td>
			</tr>
   			<tr>
				<td>
					<select id="flujoa" name="flujoa" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<option value="" >Seleccione un Flujo</option>
						<?php
						$query_pais="SELECT * FROM tipo_flujo ORDER BY descflu ASC";
						$res_pais=mysql_query($query_pais);					  
						$contador=0;								
						while ($contador < mysql_num_rows($res_pais)) { 
							$nomflu=mysql_result($res_pais,$contador,"descflu")."-".mysql_result($res_pais,$contador,"codflu");
							
							$nomflujoa=trim(mysql_result($res_pais,$contador,"codflu"));
							$archivoa='diagramas/'."$nomflujoa".'.png';
							if (file_exists($archivoa)) {
								$nomflu=$nomflu." *";
							} 
							
							?>
							<option value="<?php echo mysql_result($res_pais,$contador,"codflu")?>" <?php if (mysql_result($res_pais,$contador,"codflu")==$nomflujo) { echo selected; } ?> ><?php echo $nomflu; ?></option>
							<? $contador++;
						} ?>
					</select>               
					<input type="button" id="actaccion" width="50" height="22" value="Asocia Diagrama a Flujo" onClick="asocia_diagrama()" onMouseOver="style.cursor=cursor" /></td>
				</td>
			</tr>
   			<tr>
				<td></td>
			</tr>            
		</table>
	</body>
</html>