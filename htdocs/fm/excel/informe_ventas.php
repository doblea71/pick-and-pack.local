<?php
$hoy=date("Y/m/d");
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_informe_ventas.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");
include ("../funciones/fechas.php");

$codproveedor=$_GET["cboProveedores"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_GET["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$where="1=1";
if ($codproveedor > "0") { $where.=" AND (codproveedor1='$codproveedor')"; }
if (($fechainicio<>"") and ($fechafin<>"")) {
	$where.=" AND fecha between '".$fechainicio."' AND '".$fechafin."'";
} else {
	if ($fechainicio<>"") {
		$where.=" and fecha>='".$fechainicio."'";
	} else {
		if ($fechafin<>"") {
			$where.=" and fecha<='".$fechafin."'";
		}
	}
}

$where.=" ORDER BY articulos.codproveedor1 DESC , librodiario.fecha DESC , factulinea.codigo DESC";
$query_busqueda="SELECT count(*) as filas FROM librodiario,articulos,factulinea WHERE ".$where;

$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Clientes</title>
	    <style type="text/css">
<!--
.Estilo1 {
	color: #FFFFFF;
	font-weight: bold;
}

.Estilo3 {color: #FFFFFF}

.Estilo4 {
	color: #000000;
	font-weight: bold;
}
-->

        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="25%" font color="#FFFF66"><div align="center" class="Estilo1">PROVEEDOR <?echo $codproveedor?> <?echo $cadena_busqueda?></div></td>
			  <td width="15%"><div align="center" class="Estilo1">FECHA</div></td>
			  <td width="7%"><div align="center" class="Estilo1">CODIGO</div></td>							
			  <td width="30%"><div align="center" class="Estilo1">ARTICULO</div></td>
			  <td width="10%"><div align="center" class="Estilo1">CANTIDAD</div></td>
			  <td width="10%"><div align="center" class="Estilo1">MONTO</div></td>
			  <td width="13%"><div align="center" class="Estilo1">STOCK</div></td>
			</tr>

			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<?	if ($filas > 0) { ?>
						<? $sel_resultado="SELECT DATE_FORMAT(fecha, '%M') AS fecha_mes,
						DATE_FORMAT( fecha, '%Y' ) AS fecha_ano,
						factulinea.codigo,
						librodiario.fecha,
						factulinea.cantidad,
						factulinea.importe,
						articulos.codproveedor1,
						articulos.referencia,
						articulos.stock, 
						proveedores.nombre
						FROM librodiario, factulinea, articulos, proveedores WHERE librodiario.tipodocumento=2	AND librodiario.coddocumento = factulinea.codfactura AND articulos.codarticulo = factulinea.codigo
						AND articulos.codproveedor1 = proveedores.codproveedor	AND	".$where; 
						
							$res_resultado=mysql_query($sel_resultado);
							$contador=0;		
							$codprov=mysql_result($res_resultado,0,"articulos.codproveedor1");
							$codprod=mysql_result($res_resultado,0,"factulinea.codigo");
							$MM_FIRST=mysql_result($res_resultado,0,"fecha_mes");
							$YYYY_FIRST=mysql_result($res_resultado,0,"fecha_ano");
							$nomprov=mysql_result($res_resultado,0,"proveedores.nombre");
							$nomprod=mysql_result($res_resultado,0,"articulos.referencia");
							
							while ($contador < mysql_num_rows($res_resultado)) { 
								if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
									
								<?
								$codproveedor2=mysql_result($res_resultado,$contador,"articulos.codproveedor1");
								$cantidad_art=mysql_result($res_resultado,$contador,"factulinea.cantidad");
								$importe_art=mysql_result($res_resultado,$contador,"factulinea.importe");
								$codarticulo=mysql_result($res_resultado,$contador,"factulinea.codigo");
								$MM=mysql_result($res_resultado,$contador,"fecha_mes");
								$YYYY=mysql_result($res_resultado,$contador,"fecha_ano");
								$referencia=mysql_result($res_resultado,$contador,"articulos.referencia");
								$nombreprov=mysql_result($res_resultado,$contador,"proveedores.nombre");
								$stock=mysql_result($res_resultado,$contador,"articulos.stock");
								
						
								if (($codprod==$codarticulo) and ($codprov==$codproveedor2) and ($MM_FIRST==$MM) and ($YYYY_FIRST==$YYYY)){ 
								
									$sumaart=$sumaart+$cantidad_art;  
									$sumaimporte=$sumaimporte+$importe_art;
									$stockfinal=$stock;															
								?>
							<?	} else { ?>
									<tr bgcolor="#f5f5f5">
									<td width="25%"><div align="center"><? echo $nomprov?></div></td>
									<td width="15%"><div align="center"><? echo $MM_FIRST?>, <? echo $YYYY_FIRST?></div></td>
									<td width="7%"><div align="center"><? echo $codprod ?></div></td>								
									<td width="30%"><div align="center"><? echo $nomprod ?></div></td>	
									<td width="10%"><div align="center"><? echo $sumaart ?></div></td>
									<td width="10%"><div align="center"><? echo $sumaimporte ?></div></td>
									<td width="13%"><div align="center"><? echo $stockfinal ?></div></td>
									</tr>
									<?
									
									$sumaprov=$sumaprov+$sumaart;
									$totprov=$totprov+$sumaimporte;
																		
									if (!($codprov==$codproveedor2))
									{ 	
										?>	
										<tr bgcolor="#CCCCCC">						
										<td colspan="4" align="right" width="90%">Total articulos: </td>
										<td class="aCentro" width="18%"><? echo number_format($sumaprov,1,",",".")?></td>
										<td class="aCentro" width="18%"><? echo number_format($totprov,1,",",".")?></td>
										<td class="aCentro" width="10%"></td>									
										</tr>
									<? 
										$sumaprov=0;
										$totprov=0;
									} 	
									
									$sumaart=$cantidad_art;
									$sumaimporte=$importe_art;
									$codprod=$codarticulo;
									$codprov=$codproveedor2;
									$nomprov=$nombreprov;
									$nomprod=$referencia;
									$MM_FIRST=$MM;
									$YYYY_FIRST=$YYYY;
									$stockfinal=$stock;
								} ?>								
								</tr>
						<? $contador++;
						}
						$sumaprov=$sumaprov+$sumaart;
						$totprov=$totprov+$sumaimporte;
						
						?>
						<tr bgcolor="#f5f5f5">
						<td width="31%"><div align="center"><? echo $nomprov?></div></td>
						<td width="10%"><div align="center"><? echo $MM_FIRST?>, <? echo $YYYY_FIRST?></div></td>
						<td width="6%"><div align="center"><? echo $codprod ?></div></td>								
						<td width="32%"><div align="center"><? echo $referencia ?></div></td>	
						<td width="10%"><div align="center"><? echo $sumaart ?></div></td>
						<td width="10%"><div align="center"><? echo $sumaimporte ?></div></td>
						<td width="10%"><div align="center"><? echo $stockfinal ?></div></td>
						</tr>
						</tr>
						<tr bgcolor="#CCCCCC">	
						<td colspan="4" align="right" width="90%">Total articulos: </td>
						<td class="aCentro" width="18%"><? echo number_format($sumaprov,1,",",".")?></td>
						<td class="aCentro" width="18%"><? echo number_format($totprov,1,",",".")?></td>
						<td class="aCentro" width="10%"></td>						
						</tr>

					<?} else {?>
								
						</table>
					<table width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="6"><span class="Estilo3">No hay ning&uacute;n movimiento que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>	
					</form>				
			</div>
		  </div>			
		</div>
	</body>
</html>