<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	include ("../conectar.php");	
	
	$codflujo=$_GET["codflujo"];
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Ver Diagrama de Flujo</title>
		<script language="javascript">
		
		function verdatos() {
			miPopup = window.open("ver_parametros.php?flujo=<? echo $flujo?>&sentencia=<? echo $sentencia?>","miwin","width=500,height=500,scrollbars=yes");
		}		
		
		function asocia_diagrama() {
			var flujoa=document.getElementById("flujoa").value;	
			miPopup = window.open("asociadiagrama.php?flujoa=" + flujoa,"frame_datos","width=700,height=80,scrollbars=yes");
		}		

		</script>
	</head>

	<body>
		<style type="text/css">	</style>
		<table width="100%" height="503" border="0">
			<tr>
				<td height="481">
					<img id='imagen' src='Graphviz2263/bin/ejemplo4.png' border="1" onClick="verdatos()" onMouseOver="this.style.cursor='pointer'" >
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
							?>
							<option value="<?php echo mysql_result($res_pais,$contador,"codflu")?>" <?php if (mysql_result($res_pais,$contador,"codflu")==$codflujo) { echo selected; } ?> ><?php echo $nomflu; ?></option>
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