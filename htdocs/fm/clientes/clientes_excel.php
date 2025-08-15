<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Clientes.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
 	
	include ("../conectar.php");

	$arut=$_GET["arut"];
	$nombre=$_GET["nombre"];
	$cboPais=$_GET["cboPais"];
	$cbocat=$_GET["cbocat"];
	
	$where="1=1";
	if ($cbocat <> 0) { $where.=" AND clientes.codcategoria='$cbocat'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($arut <> "") { $where.=" AND clientes.nif like '%".$arut."%'"; }
	if ($cboPais <> 0) { $where.=" AND clientes.codpais='$cboPais'"; }	
	
	$busqueda =" SELECT clientes.*, tarifas.tarifa as tarifa, paises.nombrepais as nombrepais ";
	$busqueda.=" FROM clientes ";
	$busqueda.=" LEFT join paises ON clientes.codpais=paises.codpais ";
	$busqueda.=" LEFT join tarifas ON clientes.codtarifa=tarifas.codtarifa ";
	$busqueda.=" WHERE clientes.borrado=0 AND ".$where;
	$busqueda.=" ORDER BY nombre ASC ";	
?>
<html>
	<head>
		<title>Clientes</title>
	    <style type="text/css"> </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" >		
				<td width="22%" bgcolor="#FFCC6F" font color="#000000" >CODIGO CLIENTE</td>
				<td width="22%" bgcolor="#FFCC6F" font color="#000000" >CODIGO DIRECCION</td>
				<td width="22%" bgcolor="#FFCC6F" font color="#000000" >CLIENTE</td>
				<td width="10%" bgcolor="#FFCC6F" font color="#000000" >RUT</td>						
				<td width="10%" bgcolor="#FFCC6F" font color="#000000" >CATEGORIA</td>						
				<td width="08%" bgcolor="#FFCC6F" font color="#000000" >PAIS</td>
				<td width="10%" bgcolor="#FFCC6F" font color="#000000" >TELEFONO</td>
				<td width="15%" bgcolor="#FFCC6F" font color="#000000" >CONTACTO</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >DCTO</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >TARIFA</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >DIRECCION</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >CELULAR</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >CORREO</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >WEB</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >GIRO</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >CIUDAD</td>
				<td width="05%" bgcolor="#FFCC6F" font color="#000000" >COMUNA</td>
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
				$contador=0;
			 while ($contador < mysql_num_rows($res_resultado)) {

				$codcat=mysql_result($res_resultado,$contador,"codcategoria");
				$nomcat="Sin Categoria"; 
				if (  $codcat == 1 ) { $nomcat="Detalle"; } 
				if (  $codcat == 2 ) { $nomcat="Mayorista"; } 
				if (  $codcat == 3 ) { $nomcat="Catalogo"; } 
				
				//    BUSCA LA DIRECCION
				//==========================
				$codcliente=mysql_result($res_resultado,$contador,"codcliente");
				$busqueda =" SELECT * ";
				$busqueda.=" FROM direcciones ";
				$busqueda.=" WHERE codcliente=$codcliente AND borrado=0 ";
				$busqueda.=" ORDER BY coddireccion ASC ";	
				$res_resdir=mysql_query($busqueda);

				if ( 0 < mysql_num_rows($res_resdir)) {
					$ciudad=strtoupper(mysql_result($res_resdir,0,"dircodprovincia"));
					$comuna=strtoupper(mysql_result($res_resdir,0,"dirlocalidad"));
					$coddireccion=strtoupper(mysql_result($res_resdir,0,"coddireccion"));
				} else {
					$ciudad='';
					$comuna='';
					$coddireccion=0;
				}
				
				?>
				<tr>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"codcliente"))?></div></td>
					<td><div align="left"><? echo $coddireccion ?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nombre"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nif"))?></div></td>							
					<td><div align="left"><? echo strtoupper($nomcat)?></div></td>							
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"nombrepais"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"telefono"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"contacto"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"dctoc"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"tarifa"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"direccion"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"movil"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"email"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"web"))?></div></td>
					<td><div align="left"><? echo strtoupper(mysql_result($res_resultado,$contador,"girocliente"))?></div></td>
					<td><div align="left"><? echo $ciudad ?></div></td>
					<td><div align="left"><? echo $comuna ?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
