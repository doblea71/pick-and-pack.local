<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php'; 	
	
	$cbocat=$_POST["cbocat"];
	$nombre=$_POST["nombre"];
	$arut=$_POST["arut"];
	$cboPais=$_POST["cboPais"];
	
	$where="1=1";
	if ($cbocat <> 0) { $where.=" AND clientes.codcategoria='$cbocat'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($arut <> "") { $where.=" AND clientes.nif like '%".$arut."%'"; }
	if ($cboPais <> 0) { $where.=" AND clientes.codpais='$cboPais'"; }	
	
	$busqueda =" SELECT * FROM clientes ";
	$busqueda.=" LEFT join paises ON clientes.codpais=paises.codpais ";
	$busqueda.=" LEFT join categorias ON clientes.codcategoria=categorias.codcategoria ";
	$busqueda.=" WHERE clientes.borrado=0 AND ".$where;
	$busqueda.=" ORDER BY nombre ASC ";	
		
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(10);
		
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
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function pon_prefijo(rutcliente,nombre,pais,codcliente) {
				parent.opener.document.formulario.codcliente.value=codcliente;
				parent.opener.document.formulario.arut.value=rutcliente;
				parent.opener.document.formulario.nombre.value=nombre;
				parent.opener.document.formulario.arut.focus();
				parent.opener.document.formulario.arut.select();
				parent.opener.document.getElementById("rut_cliente").value=rutcliente;				
				parent.opener.document.formulario_producto.submit();				
				parent.opener.validarcliente2(3);				
				parent.window.close();
			}
			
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
		<div id="tituloFormNWBM" class="header">
			<form id="form1" name="form1">
				<table class="fuente8" width="95%" cellspacing=0 cellpadding=3 border=0>
					<tr>
						<td width="45%"><div align="left">NOMBRE</div></td>
						<td width="15%"><div align="center"><?php echo $nombrerut; ?></div></td>
						<td width="15%"><div align="center">CATEGORIA</div></td>
						<td width="15%"><div align="center">PAIS</div></td>
						<td width="10%"><div align="center"></div></td>
					</tr>
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="45%"><div align="left"><? echo $datos['nombre']?></div></td>
							<td width="15%"><div align="center"><? echo $datos['nif']?></div></td>
							<td width="15%"><div align="center"><? echo $datos['nombrecategoria']?></div></td>
							<td width="15%"><div align="center"><? echo $datos['nombrepais']?></div></td>
							
							<td width="10%" align="center"><div align="center"><a href="javascript:pon_prefijo('<?php echo $datos['nif']?>','<?php echo $datos['nombre']?>','<?php echo $datos['nombrepais']?>','<?php echo $datos['codcliente']?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
						</tr>				
						<?php $contador++;
					} ?>
				</table>
				
				<?php echo "<br>"; ?>
				<div class="navigation" >
					<?php echo $paging->fetchNavegacion(); ?>
				</div>				
				
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
				<input type="hidden" id="accion" name="accion">
			</form>
		</div>
	</body>
</html>
