<?php
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fechainicio=$_GET["fechainicio"];
	$minimo=$_GET["minimo"];
	$maximo=$_GET["maximo"];
	$neto=$_GET["neto"];
	$iva=$_GET["iva"];
	$total=$_GET["total"];
	$contado=$_GET["contado"];
	$tboletas=$_GET["tboletas"];
	$tfacturas=$_GET["tfacturas"];
	$tclientes=$_GET["tclientes"];
	$chen=$_GET["codigoc"];
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Documento sin titulo</title>
		<script language="javascript">
		function imprimir() {
			window.print();
			window.close();
		}
		</script>
	</head>

	<body onLoad="imprimir()">
		<style type="text/css"></style>
		<table width="50%" border="0">
			<tr>
				<td colspan="3"><span class="Estilo3">CIERRE DE CAJA AL:  <? echo implota($fechainicio) ?></span></td>
			</tr>
			<tr>
				<td colspan="3"><span class="Estilo3">PEDIDO: <? echo $minimo?> AL PEDIDO: <? echo $maximo?></span></td>
			</tr>
			<tr>
				<td colspan="3">===========================================</td>
			</tr>
			<tr>
			  <td><span class="Estilo3">NETO: </span></td>
			  <td>&nbsp;</td>
			  <td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($neto,0,",",".")?></span></td>
			</tr>
			<tr>
			  <td><span class="Estilo3">19% IVA:</span></td>
			  <td>&nbsp;</td>
			  <td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($iva,0,",",".")?></span></td>
			</tr>
			<tr>
			  <td><span class="Estilo3">TOTAL:</span></td>
			  <td>&nbsp;</td>
			  <td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($total,0,",",".")?></span></td>
			</tr>
			<tr>
				<td colspan="3"><span class="Estilo3"></span></td>
			</tr>			
			<tr>
				<td colspan="3">===========================================</td>
			</tr>
	
			<? 
				$sel_cobros = " SELECT sum(importe) as suma, cobros.codformapago, nombrefp ";
				$sel_cobros.= " FROM cobros ";
				$sel_cobros.= " LEFT JOIN formapago ON cobros.codformapago=formapago.codformapago";
				$sel_cobros.= " WHERE fechacobro='$fechainicio' ";
				$sel_cobros.= " GROUP BY cobros.codformapago ";
				$sel_cobros.= " ORDER BY cobros.codformapago ASC";
				$rs_cobros=mysql_query($sel_cobros);			
			
				$contador=0;
				while ( $contador < mysql_num_rows($rs_cobros) ) { 
					$suma=mysql_result($rs_cobros,$contador,"suma"); 
					$codformapago=mysql_result($rs_cobros,$contador,"codformapago"); 
					$nombrefp=mysql_result($rs_cobros,$contador,"nombrefp"); 
								
					if ( $codformapagop<>$codformapago ) { ?>
						<tr>
							<td><span class="Estilo3">Total <? echo $nombrefp ?></span></td>
							<td>&nbsp;</td>
							<td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($suma,0,",",".")?></span</td>
						</tr>
					<? }
					$contador=$contador+1;
				} ?>
			<tr>
				<td colspan="3">===========================================</td>
			</tr>			
			<tr>
				<td><span class="Estilo3">Total Boletas</span></td>
				<td>&nbsp;</td>
				<td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($tboletas,0,",",".")?></span></td>
			</tr>
			<tr>
				<td><span class="Estilo3">Total Facturas</span></td>
				<td>&nbsp;</td>
				<td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($tfacturas,0,",",".")?></span></td>
			</tr>		
			<? if ( $chen=="CHEN2010" ) { ?>
				<tr>
					<td><span class="Estilo3">Total Clientes</span></td>
					<td>&nbsp;</td>
					<td><span class="Estilo3"><? echo $simbolomoneda ?> <? echo number_format($tclientes,0,",",".")?></span></td>
				</tr>			
			<? } ?>
			<tr>
				<td colspan="3">===========================================</td>
			</tr>			

		</table>
	</body>
</html>