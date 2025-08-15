<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");

	$uj=$_GET["uj"];
	if ( isset($uj) ) { 
		include ( "../usj.php" );
	}	
	
	$local=$_GET["local"];
	if ( !isset($local) or $local==0 ) {
		$local=$local_user;
	}	
	
	if ( $local=='' ) {
		?><script>
			location.href="../../logofm.php";
		</script><?php
	}	

	$query = " SELECT fecha, sum(total) as stotal FROM librodiario ";
	$query.= " WHERE ( tipodocumento=33 or tipodocumento=34 or tipodocumento=35 or tipodocumento=30 ) ";
	$query.= " AND local=$local GROUP by fecha order by fecha DESC ";
	$res = mysql_query($query);
	$numreg=mysql_num_rows($res);

	$arr = array();
	while($obj = mysql_fetch_object($res)){
	  $arr[] = $obj;
	}
	
	$doc ="";
	for ($i = sizeof($arr)-1; $i >= 0; $i--) {  
	  $Fecha = $arr[$i]->fecha; 
	  $Valor = $arr[$i]->stotal;
	  $doc.="".$Fecha.";".$Valor."\r\n";
	}

	$file=$dir."librodiario.cvs";
	$archivo=fopen($file,"w");
	fwrite($archivo,utf8_encode($doc));
	fclose($archivo);
?>

<html>
	<head>
		<title>Grafico de Ventas</title>

		<script language="javascript">
		
			function buscar() {
				local=document.getElementById("local").value;
				location.href = "../../fm.php?p=94&local="+local;
			}			
						
		</script>	

	</head>	
	<body>
		<div id="titulo1" align="center" >
    		<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
				<tr>
				  <td>&nbsp;</td>
				  <td align="center"><h1>Ventas diarias</h1></td>
				  <td>&nbsp;</td>
			  </tr>
				<tr>
				  <td width="31%">&nbsp;</td>
					<td width="39%" align="center">
                    
						<select id="local" class="cajaMediana" name="local" onchange="buscar();" >
						    <?php
								$busca_bodega = " SELECT * FROM locales_usuarios ";
								$busca_bodega.= " LEFT JOIN locales ON locales_usuarios.local=locales.codlocal ";
								$busca_bodega.= " WHERE locales_usuarios.usuario=$uj AND locales.borrado=0 ";
								$rs_bodega=mysql_query($busca_bodega);
								$contador_sel=0;
								while ( $contador_sel < mysql_num_rows($rs_bodega) ) {  ?>
									<option value="<?php echo mysql_result($rs_bodega,$contador_sel,"local"); ?>" <?php if ( mysql_result($rs_bodega,$contador_sel,"local")==$local ) { echo "selected"; } ?> ><?php echo "(".mysql_result($rs_bodega,$contador_sel,"local").") ".mysql_result($rs_bodega,$contador_sel,"nombre"); ?></option>
									<? $contador_sel++;
								} ?>
					      </select>
                    
                    </td>
					<td width="30%">&nbsp;</td>
				</tr>
			</table>
            
		</div>

		<script language="javascript" type="text/javascript" src="../../amline/swfobject.js"></script>
		
		<? if ( $numreg>0 ) { ?>
			<div id="flashcontent1" align="center">
				<strong>You need to upgrade your Flash Player</strong>
			</div>

			<script type="text/javascript">
				var so = new SWFObject("../../amline/amline.swf", "amline1", "750", "300", "8", "#FFFFFF");
				so.addVariable("path", "../../amline/");
				so.addVariable("settings_file", encodeURIComponent("librodiario.xml"));
				so.addVariable("data_file", encodeURIComponent("librodiario.cvs"));	
				so.write("flashcontent1"); 
			</script>
		<? } else { ?>
	
			<div id="flashcontent1" align="center">
				<BR>
				<BR>
				<BR>
				<? echo "NO HAY DATOS PARA GRAFICAR ... "; ?>
			
			</div>
		
		<? } ?>
		
	</body>
</html>



