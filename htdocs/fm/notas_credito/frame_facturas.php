<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../funciones/fechas.php");		
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php'; 	
	
	$cboEstados=$_POST["cboEstados"];
	$numfactura=$_POST["numfactura"];
	$fechainicio=$_POST["fechainicio"];
	$fechafin=$_POST["fechafin"];
	$numfacturaimpresa=$_POST["numfacturaimpresa"];
	$cliente=$_POST["cliente"];
	
	$where="1=1";
	if ($numfactura <> "") { $where.=" AND codfactura='$numfactura'"; }
	if ($numfacturaimpresa <> "") { $where.=" AND numfacturaimpresa='$numfacturaimpresa'"; }	
	if ($cboEstados > "0") { $where.=" AND estado='$cboEstados'"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}	
	
	$where.=" ORDER BY fecha DESC, codfactura DESC";
	$consulta =" SELECT numfacturaimpresa, codfactura, clientes.nombre as nombre, clientes.nif as arut, facturas.fecha as fecha,totalfactura,estado";
	$consulta.=" FROM facturas";
	$consulta.=" LEFT JOIN clientes ON facturas.codcliente=clientes.codcliente";
	$consulta.=" WHERE facturas.borrado=0 AND facturas.numfacturaimpresa>0 AND nif='$cliente' AND ".$where;
		
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($consulta);
			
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
			function pon_prefijo(factura) {
				parent.opener.document.formulario_lineas.nfactura.value=factura;
				parent.opener.document.formulario_lineas.nfactura.focus();	
				parent.opener.document.formulario_lineas.nfactura.select();		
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
						<td width="6%">FOLIO</td>
						<td width="6%">FACTURA</td>		
						<td width="8%">FECHA</td>
						<td width="8%">ESTADO</td>
						<td width="30%">CLIENTE</td>
						<td width="8%"><?php echo $nombrerut; ?></td>
						<td width="8%">IMPORTE</td>
						<td width="12%">&nbsp;</td>
					</tr>
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
					
						$marcaestado=$datos['estado'];
						if ($marcaestado == 1) { $estado="Ingresada"; }
						if ($marcaestado == 2) { $estado="Pagada"; }
						if ($marcaestado == 3) { $estado="Anulada"; }
						if ($marcaestado == 4) { $estado="Impresa"; }						
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="6%"><div align="center"><? echo $datos['codfactura']?></div></td>
							<td width="6%"><div align="center"><? echo $datos['numfacturaimpresa']?></div></td>
							<td width="8%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
							<td width="8%"><div align="center" background="#FFD9B3"><? echo $estado?></div></td>
							<td width="30%"><div align="left"><? echo $datos['nombre']?></div></td>
							<td width="8%"><div align="left"><? echo $datos['arut']?></div></td>
							<td width="8%"><div align="center"><? echo number_format($datos['totalfactura'],0,",",".")?></div></td>
							<td width="12%" align="center"><div align="center"><a href="javascript:pon_prefijo(<?php echo $datos['numfacturaimpresa']?>)"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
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
