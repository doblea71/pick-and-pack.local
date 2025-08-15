<? 
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php"); 

	$numdoc=$_GET["numdoc"];
	$rutcli=$_GET["arut"];
	
	$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
	$query_tmp.=" FROM pagos_saldos";
	$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rutcli' ";
	$query_tmp.=" GROUP BY num_factura";
	$rs_tmp=mysql_query($query_tmp);
			
	if ( 0 < mysql_num_rows($rs_tmp) ) {
		$total_abonado=mysql_result($rs_tmp,0,"total_abonado");
		$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");
		?><script language="javascript">
			parent.document.getElementById("totalexento").value="<? echo $total_abonado?>";
			parent.document.getElementById("totaldoc").value="<? echo $monto_doc_coniva?>";
			parent.document.getElementById("totalneto").value="<? echo $monto_doc_coniva-$total_abonado?>";
			parent.document.getElementById("totaliva").focus();
			parent.document.getElementById("totaliva").select();
		</script><?	
	} else {
		$total_abonado=0;
		$monto_doc_coniva=0;
		?><script language="javascript">
			alert("No existen saldos pendientes para el documento y RUT ingresados...");
			parent.document.getElementById("totalexento").value="<? echo $total_abonado?>";
			parent.document.getElementById("totaldoc").value="<? echo $monto_doc_coniva?>";
			parent.document.getElementById("totalneto").value="<? echo $monto_doc_coniva-$total_abonado?>";
			parent.document.getElementById("numdoc").focus();
			parent.document.getElementById("numdoc").select();
		</script><?	
	} 
		
?>
	
