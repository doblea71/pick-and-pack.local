<?php
include ("../conectar.php");
include ("../funciones/fechas.php");

$codcliente=$_POST["codcliente"];
$nombre=$_POST["nombre"];
$nombrevendedor=$_POST["nombrevendedor"];
$codprovincia=$_POST["cboProvincias"];
$cadena_busqueda=$_POST["cadena_busqueda"];

$where="1=1";
if ($codcliente <> "") { $where.=" AND clientes.codcliente='$codcliente'"; }
if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
if ($nombrevendedor <> "") { $where.=" AND vendedores.nombre like '%".$nombrevendedor."%'"; }
if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }

$where.=" ORDER BY clientes.nombre DESC";
$query_busqueda="SELECT count(*) as filas FROM clientes,vendedores,direcciones WHERE clientes.borrado=0 AND vendedores.borrado=0 AND direcciones.borrado=0 AND ".$where;

$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Clientes</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">

		function inicio() {
			var numfilas=document.getElementById("numfilas").value;
			var indi=parent.document.getElementById("iniciopagina").value;
			var contador=1;
			var indice=0;
			if (indi>numfilas) { 
				indi=1; 
			}
			parent.document.formulario.filas.value=numfilas;
			parent.document.formulario.paginas.innerHTML="";		
			while (contador<=numfilas) {
				texto=contador + "-" + parseInt(contador+9);
				if (indi==contador) {
					parent.document.formulario.paginas.options[indice]=new Option (texto,contador);
					parent.document.formulario.paginas.options[indice].selected=true;
				} else {
					parent.document.formulario.paginas.options[indice]=new Option (texto,contador);
				}
				indice++;
				contador=contador+10;
			}
		}
		</script>
	</head>

	<body onload=inicio()>	
		<div id="pagina">
			<div id="zonaContenidoAC">
			<div align="center">
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
			<form name="form1" id="form1">
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT DISTINCT clientes.codcliente,clientes.nombre,clientes.codvendedor,vendedores.nombre FROM clientes,vendedores,direcciones,provincias WHERE clientes.codvendedor=vendedores.codvendedor AND clientes.codcliente=direcciones.codcliente AND direcciones.dircodprovincia=provincias.codprovincia AND clientes.borrado=0 AND vendedores.borrado=0 AND direcciones.borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";						  
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   $marcaestado=0;						   
						   while ($contador < mysql_num_rows($res_resultado)) { 
								if ($contador % 2) { $fondolinea="itemParTabla"; }
								else { $fondolinea="itemImparTabla"; }?>
								<tr class="<?php echo $fondolinea?>">
								<td class="aCentro" width="10%"><input type="checkbox" name="checkbox_socio" id="checkbox_socio" value="<? echo mysql_result($res_resultado,$contador,"codcliente")?>" style="border:0"></td>
								<td class="aCentro" width="10%"><? echo $contador+1;?></td>
								<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.codcliente")?></div></td>
								<td width="25%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.nombre")?></div></td>
								<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.codvendedor")?></div></td>
								
										<?php ///****VENDEDOR****///
										$codvendedor=mysql_result($res_resultado,$contador,"clientes.codvendedor");
										if ($codvendedor<>0) {
										$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
										$res_vendedor=mysql_query($query_vendedor);
										$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
										} else {
											$nombrevendedor="Sin determinar";
										}
									    ?>
								
								<td width="25%"><div align="center"><? echo $nombrevendedor?></div></td>	
							
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" class="mensaje"><?php echo "No hay ning&uacute;n cliente que cumpla con los criterios de b&uacute;squeda";?></td>
					    </tr>
					</table>					
					<? } ?>	
					</form>				
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
