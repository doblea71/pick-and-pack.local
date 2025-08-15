<?php
include ("../conectar.php");

$nompais=$_POST["nompais"];
$nombremoneda=$_POST["nombremoneda"];
$cadena_busqueda=$_POST["cadena_busqueda"];

$where="1=1";
if ($nompais <> "") { $where.=" AND paises.nombrepais like '%".$nompais."%'"; }
if ($nombremoneda <> "") { $where.=" AND nombremoneda like '%".$nombremoneda."%'"; }

$where.=" ORDER BY monedas.nombremoneda ASC";
$query_busqueda="SELECT count(*) as filas FROM monedas, paises WHERE monedas.borrado=0 AND monedas.codpais=paises.codpais AND paises.borrado=0 AND ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Impuestos</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function ver_moneda(codmoneda) {
			parent.location.href="ver_moneda.php?codmoneda=" + codmoneda + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function modificar_moneda(codmoneda,codpais) {
			parent.location.href="modificar_moneda.php?codmoneda=" + codmoneda + "&codpais=" + codpais + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function eliminar_moneda(codmoneda) {
			parent.location.href="eliminar_moneda.php?codmoneda=" + codmoneda + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}

		function inicio() {
			var numfilas=document.getElementById("numfilas").value;
			var indi=parent.document.getElementById("iniciopagina").value;
			var contador=1;
			var indice=0;
			if (indi>numfilas) { 
				indi=1; 
			}
			parent.document.form_busqueda.filas.value=numfilas;
			parent.document.form_busqueda.paginas.innerHTML="";		
			while (contador<=numfilas) {
				texto=contador + "-" + parseInt(contador+9);
				if (indi==contador) {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
					parent.document.form_busqueda.paginas.options[indice].selected=true;
				} else {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
				}
				indice++;
				contador=contador+10;
			}
		}
		</script>
	</head>

	<body onload=inicio()>	
		<div id="pagina">
			<div id="zonaContenidoPP">
			<div align="center">
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM monedas, paises WHERE monedas.borrado=0 AND monedas.codpais=paises.codpais AND paises.borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
								<tr class="<?php echo $fondolinea?>">
								<td class="aCentro" width="5%"><? echo $contador+1;?></td>
								<td width="17%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombrepais")?></div></td>
								<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombremoneda")?></div></td>
								<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"cambio")?></div></td>
								<td width="16%"><div align="center"><? echo mysql_result($res_resultado,$contador,"fechacambio")?></div></td>
								<td width="14%"><div align="center"><? echo mysql_result($res_resultado,$contador,"simbolo")?></div></td>
								<td width="6%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_moneda(<?php echo mysql_result($res_resultado,$contador,"codmoneda")?>,<?php echo mysql_result($res_resultado,$contador,"codpais")?>)" title="Modificar"></a></div></td>
								<td width="6%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_moneda(<?php echo mysql_result($res_resultado,$contador,"codmoneda")?>)" title="Visualizar"></a></div></td>
								<td width="6%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_moneda(<?php echo mysql_result($res_resultado,$contador,"codmoneda")?>)" title="Eliminar"></a></div></td>
								</tr>
							<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table class="fuente8" width="85%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" class="mensaje"><?php echo "No hay ning&uacute;na moneda que cumpla con los criterios de b&uacute;squeda";?></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
