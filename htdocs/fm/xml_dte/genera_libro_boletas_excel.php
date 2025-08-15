<?php 
	header('Content-type: text/html; charset=utf-8');
	include( "../conectar.php" ); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];		

	$con_lv_sii = " SELECT * FROM sii_envio_boletas WHERE id=$registro ";
	$res_con_lv_sii = mysql_query($con_lv_sii);
	if ( mysql_num_rows($res_con_lv_sii) > 0 ) {			
		$id_libro = mysql_result( $res_con_lv_sii, 0, "id" );
		$nombre_archivo = mysql_result( $res_con_lv_sii, 0, "nombre" );
		$nombre_archivo.= '_'.$id_libro.'.xls';
		
		$consulta = " SELECT * FROM librodiario WHERE id_libro=$id_libro and upper(tipo)='V' order by rutdoc asc";
		$rs_busqueda = mysql_query($consulta);
		if ( mysql_num_rows($rs_busqueda) > 0 ) {	
			header('Content-type: application/vnd.ms-excel');
			header("Content-Disposition: attachment; filename=".$nombre_archivo);
			header("Pragma: no-cache");
			header("Expires: 0");
		} else {
			?><script language="javascript">
				alert ( "Libro boletas no tiene movimientos..." );
				window.close();
			</script><?	
		}
	}
	
?>
<html>
	<head>
		<meta charset=utf-8">				
		<title><? echo $nombre_archivo; ?></title>
	    <style type="text/css"></style>
	</head>
	<body>		
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" > 
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">ID_LIBRO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">LOCAL</font></div></td>
				<td width="10%"><div align="center"><font color="#FFFFFF">FECHA</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">RUT</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">RAZON SOCIAL</font></div></td>
				<td width="10%"><div align="center"><font color="#FFFFFF">TIPO_DTE</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">FOLIO</font></div></td>
				<td width="20%"><div align="center"><font color="#FFFFFF">FORMA PAGO</font></div></td>
				<td width="20%"><div align="rigth" ><font color="#FFFFFF">TOTAL EXENTO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL NETO</font></div></td>							
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL IVA</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">CODIGO IVA NO RECUPERABLE</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">MONTO IVA NO RECUPERABLE</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">CODIGO IMPUESTO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TASA IMPUESTO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">MONTO IMPUESTO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL OPERACIONES IVA USO COMUN</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL IVA USO COMUN</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">FACTOR PROPORCIONABILIDAD</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL CREDITO IVA USO COMUN</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">IVA FUERA PLAZO</font></div></td>
			</tr>
			<? 					
			$contador=0;					   
			while ($contador < mysql_num_rows($rs_busqueda)) { 
				if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
				<tr bgcolor="<?php echo $fondolinea?>">
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"id_libro") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"local") ?></div></td>
					<td width="10%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"fecha")?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"rutdoc") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"rznsoc") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"tipodocumento") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"numdoc") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"codformapago") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"totalexento") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"totalneto") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"totaliva") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"total") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"CodIVANoRec") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"MntIVANoRec") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"CodImp") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"TasaImp") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"MntImp") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"TotOpIVAUsoComun") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"TotIVAUsoComun") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"FctProp") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"TotCredIVAUsoComun") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"ivafueraplazo") ?></div></td>
				</tr>
				<? $contador++;			
			}
			?>			
		</table>
	</body>
</html>
