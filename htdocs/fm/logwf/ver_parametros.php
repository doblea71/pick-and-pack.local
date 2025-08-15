<?php

	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php';
	
	$busqueda = " SELECT * FROM logwf_tmp ";
	$busqueda.= " ORDER BY logwf_tmp.id DESC ";
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(9);
		
	// Personalizando el título de los links
	$paging->linkTitulo('Página %1$s: Ver registros del %2$s al %3$s (Total: %4$s)');
								
	// Cambiando el texto hacia la primera y última páginas 
	$paging->mostrarPrimera("|<", true); 
	$paging->mostrarUltima(">|", true); 
								
	// Ejecutamos la paginación
	$paging->ejecutar();  
						
	//Devuelve el número total de páginas
	$num_paginas = $paging->numTotalPaginas();

	//Devuelve el número de página actual
	$pagina_actual = $paging->numEstaPagina();

	//Devuelve el número del primer elemento mostrado en la página actual
	$primer_elemento = $paging->numPrimerRegistro();

	//Devuelve el número del último elemento mostrado en la página actual
	$ultimo_elemento = $paging->numUltimoRegistro();

	//Devuelve el número total de registros
	$total_registros = $paging->numTotalRegistros();
	
	//Devuelve el número de registros mostrados en la página actual
	$num_registros_aqui = $paging->numRegistrosMostrados();				

?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>Información del Flujo</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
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

			function ver_para(iws, flujo, operweb)
			{
				//alert("Hola ........ "+iws+" "+flujo);
				miPopup = window.open("muestra_param.php?iws="+iws+"&flujo="+flujo+"&operweb="+operweb,"frame_lineas","width=700,height=80,scrollbars=yes");
			}			
			
			function inicio(nombreflu) {
				document.getElementById("titulobusqueda").innerHTML=nombreflu;				
			}			
		
		</script>
	</head>

	<body>
		<p>
		  <style type="text/css">	
		</style>
	</p>
		<p>&nbsp;</p>
        
       		<div id="wrapper">
      
			<div id="titulobusqueda" class="header">Información del Flujo</div>
        
				<div id="frmResultadoVTASM">
					<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
					   		<td width="7%">FLUJO</td>
							<td width="16%">Etapa INI</td>
							<td width="16%">ETAPA FIN</td>
							<td width="3%">ID WS</td>
							<td width="20%">DESCRIPCION WS</td>
							<td width="10%">MODULO</td>
							<td width="3%">OPE</td>
							<td width="20%">DESCRIPCION</td>
							<td width="5%"></td>                            							
					  </tr>
					</table>
				</div>       
        
			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
				<?php	
					
				$contador=0;
				while($datos = $paging->fetchResultado()) { 
				
					$idserweb=$datos['id_serweb'];	
					$modulou = " SELECT modulo FROM tabla_ws ";
					$modulou.= " WHERE id='$idserweb'";
					$rs_modu = mysql_query($modulou);
			
					if (mysql_num_rows($rs_modu)>0) {	
						$modulousa=mysql_result($rs_modu,0,modulo);
					} else {
						$modulousa="";
					}	
					
					$tipflujo=$datos['tipo'];	
					$idopersw=$datos['id_operweb'];	
					
					$modulou = " SELECT desc_ope_sw FROM flujo_ws ";
					$modulou.= " WHERE  flujo_act='$tipflujo' and id_sw='$idserweb' and id_ope_sw='$idopersw' ";
					$rs_modu = mysql_query($modulou);
			
					if (mysql_num_rows($rs_modu)>0) {	
						$descopesw=mysql_result($rs_modu,0,desc_ope_sw);
					} else {
						$descopesw="";
					}						
				
					$nomfluj = " SELECT descflu FROM tipo_flujo ";
					$nomfluj.= " WHERE  codflu='$tipflujo' ";
					$rs_modu = mysql_query($nomfluj);
			
					if (mysql_num_rows($rs_modu)>0) {	
						$nombreflu=mysql_result($rs_modu,0,descflu);
					} else {
						$nombreflu="";
					}				
				
					if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="7%"><div align="left"><? echo $datos['tipo']?></div></td>
						<td width="16%"><div align="left"><? echo $datos['etapa_ini']?></div></td>							
						<td width="16%"><div align="left"><? echo $datos['etapa_fin']?></div></td>							
						<td width="3%"><div align="left"><? echo $datos['id_serweb']?></div></td>							
						<td width="20%"><div align="left"><? echo $datos['des_serweb']?></div></td>							
						<td width="10%"><div align="left"><? echo $modulousa?></div></td>							
						<td width="3%"><div align="left"><? echo $datos['id_operweb']?></div></td>							
						<td width="20%"><div align="left"><? echo $descopesw?></div></td>	
						<td width="5%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_para('<?php echo $datos['id_serweb']?>','<?php echo $datos['tipo']?>','<?php echo $datos['id_operweb']?>')" title="Visualizar Parámetros"></a></div></td>
					</tr>				
					<?php $contador++;
				} ?>
				
				<script language="javascript">
					document.getElementById("titulobusqueda").innerHTML='<?php echo "INFORMACIÓN FLUJO ".$nombreflu." - ".$tipflujo ?>';
				</script>				
			</table>
		</div>
		
		<div class="navigation" >
			<?php echo $paging->fetchNavegacion(); ?>
		</div>		

 		<div id="lineaResultado"  class="aspectomarco" >
			<iframe id="frame_lineas" name="frame_lineas" width="100%" height="420" frameborder="0">
				<ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
			</iframe><br>
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>
		</div>		
		
	</div>
</body>
</html>