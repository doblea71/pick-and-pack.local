<?php 
	//   FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//   ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//===================================================================================================
	
	include ("../conectar.php");
?>
<html>
	<head>
		<link href="../estilos/estilosfacturasclientes.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">

			function CambiaColor(esto,fondo,texto)
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}
			function CambiaColor2(esto,texto)
			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}				

		</script>
	</head>
	<body>
	
		<div id="xdetalle" align="center">
		
		
		
			<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
				<tr class="cabeceraTabla">
					<td width="5%">ID WS</td>
					<td width="5%">OPE</td>
					<td width="20%">DESCRIPCION</td>
					<td width="15%">NOMBRE</td>
					<td width="5%">ID PARM</td>
					<td width="15%">DESCRIPCION</td>
					<td width="5%">E/S</td>
					<td width="15%">VALOR VARIABLE</td>
					<td width="15%">VALOR FIJO</td>	
				</tr>
			</table>
			<table class="fuente8" width="100%" cellspacing=1 cellpadding=3 border=1 ID="Table1">
			
			<?php
				$iws=$_GET["iws"];
				$flujo=$_GET["flujo"];
				$operweb=$_GET["operweb"];
			
				$busqueda = " SELECT * FROM flujo_ws ";
				$busqueda.= " WHERE flujo_act='$flujo' and id_sw='$iws' and id_ope_sw='$operweb' ";
				$busqueda.= " Order BY id_parametro_sw ASC ";			
	
				$rs_tabla = mysql_query($busqueda);

				if (mysql_num_rows($rs_tabla)>0) {		
				
					for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				
						$id=mysql_result($rs_tabla,$i,id); 
						$flujo_act=mysql_result($rs_tabla,$i,flujo_act); 
						$des_flujo_act=mysql_result($rs_tabla,$i,des_flujo_act); 
						$etapa_act=mysql_result($rs_tabla,$i,etapa_act); 
						$des_etapa_act=mysql_result($rs_tabla,$i,des_etapa_act); 
						$flujo_sig=mysql_result($rs_tabla,$i,flujo_sig); 
						$des_flujo_sig=mysql_result($rs_tabla,$i,des_flujo_sig); 
						$etapa_sig=mysql_result($rs_tabla,$i,etapa_sig); 
						$des_etapa_sig=mysql_result($rs_tabla,$i,des_etapa_sig); 
						$accion_ejecuta=mysql_result($rs_tabla,$i,accion_ejecuta); 
						$desc_accion_ejecuta=mysql_result($rs_tabla,$i,desc_accion_ejecuta); 
						$flujo_error=mysql_result($rs_tabla,$i,flujo_error); 
						$desc_flujo_error=mysql_result($rs_tabla,$i,desc_flujo_error); 
						$etapa_error=mysql_result($rs_tabla,$i,etapa_error); 
						$desc_etapa_error=mysql_result($rs_tabla,$i,desc_etapa_error); 
						$id_sw=mysql_result($rs_tabla,$i,id_sw); 
						$desc_sw=mysql_result($rs_tabla,$i,desc_sw); 
						$url_sw=mysql_result($rs_tabla,$i,url_sw); 
						$id_ope_sw=mysql_result($rs_tabla,$i,id_ope_sw); 
						$desc_ope_sw=mysql_result($rs_tabla,$i,desc_ope_sw); 
						$ope_sw=mysql_result($rs_tabla,$i,ope_sw); 
						$id_parametro_sw=mysql_result($rs_tabla,$i,id_parametro_sw); 
						$desc_parametro_sw=mysql_result($rs_tabla,$i,desc_parametro_sw); 
						$tipo_parametro_sw=mysql_result($rs_tabla,$i,tipo_parametro_sw); 
						$valor_variable=mysql_result($rs_tabla,$i,valor_variable); 
						$valor_fijo=mysql_result($rs_tabla,$i,valor_fijo); 
						$modulo=mysql_result($rs_tabla,$i,modulo);

						
				
						
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="5%"><div align="left"><? echo $id_sw?></div></td>	
							<td width="5%"><div align="left"><? echo $id_ope_sw?></div></td>	
							<td width="20%"><div align="left"><? echo $desc_ope_sw?></div></td>	
							<td width="15%"><div align="left"><? echo $ope_sw?></div></td>	
							<td width="5%"><div align="left"><? echo $id_parametro_sw?></div></td>	
							<td width="15%"><div align="left"><? echo $desc_parametro_sw?></div></td>	
							<td width="5%"><div align="left"><? echo $tipo_parametro_sw?></div></td>	
							<td width="15%"><div align="left"><? echo $valor_variable?></div></td>	
							<td width="15%"><div align="left"><? echo $valor_fijo?></div></td>	
						</tr>							
						<?php
					}
				}
			?>
			</table>
		</div>
	</body>	
</html>	
