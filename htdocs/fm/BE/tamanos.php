<?php 
	include ("../conectar.php"); 
		
	$consulta = " SELECT * FROM dispositivos WHERE predeterminado=1 ";
			
	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
		$ancho_boton_n=mysql_result($rs_tabla,0,"ancho_boton_n");
		$alto_boton_n=mysql_result($rs_tabla,0,"alto_boton_n");				
		$tamano_letra_boton_n=mysql_result($rs_tabla,0,"tamano_letra_boton_n");				
		$ancho_boton=mysql_result($rs_tabla,0,"ancho_boton");				
		$alto_boton=mysql_result($rs_tabla,0,"alto_boton");				
		$tamano_letra_boton=mysql_result($rs_tabla,0,"tamano_letra_boton");				
		$tamano_letra_tabla=mysql_result($rs_tabla,0,"tamano_letra_tabla");				
		$ancho_icono=mysql_result($rs_tabla,0,"ancho_icono");				
		$alto_icono=mysql_result($rs_tabla,0,"alto_icono");		
		
	} else {
		$tamano_letra_boton_n=30;
		$ancho_boton_n=75;
		$alto_boton_n=70;
		$ancho_boton=70;
		$alto_boton=70;
		$tamano_letra_boton=30;
		$tamano_letra_tabla=45;
		$ancho_icono=40;
		$alto_icono=40;
	}	
?>
