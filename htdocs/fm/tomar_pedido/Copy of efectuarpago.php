<html>
	<head>
		<title>Pago Mostrador Venta</title>
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script language="javascript">
			ventanaX = 650;
			ventanaY = 520; 
			self.resizeTo(ventanaX,ventanaY);

			function inicio() {
				document.getElementById("pagado").focus();
				document.getElementById("pagado").select();	
			}

			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
					
			function actualizarimporte() {
				var importe=document.getElementById("importe").value;
				var importevale=document.getElementById("importevale").value;
				if( importevale.search('[^0-9.]') == -1 ) 
					{
						var resta=parseFloat(importe-importevale);
						var valor=Math.round(resta*100)/100 ;
						document.getElementById("apagar").value=valor;
					} else {
						alert ("El importe del vale no es correcto.");
					}		
			}

			function getPago(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("pagado").value="";
					document.getElementById("referencia").focus();
				}
				else {
					codigo=document.getElementById("pagado").value;
					if (codigo.length>=15 || letra==13) {	
						actualizarimportedevolver();
						document.getElementById("formapago").focus();			
					}
				}	
			}

			function getNumDoc(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("numdocumento").value="";
					document.getElementById("numdocumento").focus();
				}
				else {
					codigo=document.getElementById("numdocumento").value;
					if (codigo.length>=15 || letra==13) {	
						mostrar_img();
						document.getElementById("formulario").submit();
					}
				}	
			}

			function sacadato()
			{
				document.getElementById("numdocumento").focus();
			}

			function actualizarimportedevolver() {
				var importe=document.getElementById("importe").value;
				var pagado=document.getElementById("pagado").value;
				if( pagado.search('[^0-9.]') == -1 ) 
					{
						var resta=parseFloat(pagado-importe);
						var valor=Math.round(resta*100)/100 ;
						document.getElementById("adevolver").value=valor;
					} else {
						alert ("El importe pagado no es correcto.");
					}		
			}

			function imprimir(codfactura) {
				var pagado=document.getElementById("pagado").value;
				var adevolver=document.getElementById("adevolver").value;
				location.href="../fpdf/imprimir_ticket_html.php?codfactura=" + codfactura + "&pagado=" + pagado + "&adevolver=" + adevolver;
			}

			function mostrar_img() 
			{ 
				document.getElementById("img").style.visibility="visible"; 
			} 

			function enviar() {
				document.getElementById("formulario").submit();
			}
		</script>
	</head>
	
	<?
		include ("../conectar.php"); 
		$codfactura=$_GET["codfactura"];
		$codcliente=$_GET["codcliente"];
		$importe=$_GET["importe"]; 

		$sel_clientes="SELECT nombre FROM clientes WHERE codcliente='$codcliente'";
		$rs_clientes=mysql_query($sel_clientes);
		$nombre_cliente=mysql_result($rs_clientes,0,"nombre");
	?>

	<body style="font-size:5em" onload=inicio()>
		<div id="wrapperpago">
				<div id="tituloForm2" class="headermostrador">PAGO POR CAJA</div>
				<div id="pagocaja" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="guardar_cobro.php" target="frame_datos">
							<table width="98%" cellspacing="0" cellpadding="2" border="0">
								<tr>
									<td width="25%">Numero de Factura </td>
									<td width="75%"><input NAME="codfactura" type="text" id="codfactura" size="15" maxlength="15" value="<? echo $codfactura?>" readonly="yes">						</tr>
								<tr>
									<td>Cliente</td>
									<td><input NAME="nombre_cliente" type="text" id="nombre_cliente" size="45" maxlength="45" value="<? echo $nombre_cliente?>" readonly></td>
								</tr>
								<tr>
									<td>Total</td>
									<td><? echo $codigomonedate?> <input NAME="importe" type="text" id="importe" size="10" maxlength="10" value="<? echo number_format($importe,0,",",".")?>" readonly></td>
								</tr>
								<tr>
									<td>A pagar</td>
									<td><? echo $codigomonedate?> <input NAME="apagar" type="text" id="apagar" size="10" maxlength="10" value="<? echo number_format($importe,0,",",".")?>" readonly></td>
								</tr>
								<tr>
									<td>Pagado</td>
									<td><? echo $codigomonedate?> <input NAME="pagado" value="<? echo number_format($importe,0,",",".")?>" type="text" id="pagado" size="10" maxlength="10" onKeyUp="getPago(event);" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<img src="../img/dinero.jpg" name="Image2" id="Image2" width="16" height="16" border="0" id="Image2" onMouseOver="this.style.cursor='pointer'" title="Pagado" onClick="actualizarimportedevolver()">
									</td>
								</tr>
								<tr>
									<td>A devolver</td>
									<td><? echo $codigomonedate?> <input NAME="adevolver" type="text" id="adevolver" size="10" maxlength="10" readonly></td>
								</tr>
								<?
								$query_fp="SELECT * FROM formapago WHERE borrado=0 ORDER BY nombrefp ASC";
								$res_fp=mysql_query($query_fp);
								$contador=0; ?>
								<tr>
									<td>Forma de pago</td>
									<td>
										<select id="formapago" name="formapago" onChange="sacadato();" >
											<?php
											while ($contador < mysql_num_rows($res_fp)) { 
												if (mysql_result($res_fp,$contador,"codformapago") ==1) { ?>
													<option value="<?php echo mysql_result($res_fp,$contador,"codformapago")?>" selected ><?php echo mysql_result($res_fp,$contador,"nombrefp")?></option> 
												<? } else { ?>
													<option value="<?php echo mysql_result($res_fp,$contador,"codformapago")?>"><?php echo mysql_result($res_fp,$contador,"nombrefp")?></option>
												<? }
												$contador++;
											} ?>				
										</select>
									</td>
								</tr>
								<tr>
									<td>N&uacute;mero Doc.</td>
									<td><input NAME="numdocumento" onKeyUp="getNumDoc(event);" type="text" id="numdocumento" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<? $hoy=date("d/m/Y"); ?>
								<tr>
									<td>Fecha de cobro</td>
									<td><input NAME="fechacobro" type="text" id="fechacobro" size="10" maxlength="10" value="<? echo $hoy?>" readonly> <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'">
									<script type="text/javascript">
												Calendar.setup(
												  {
												inputField : "fechacobro",
												ifFormat   : "%d/%m/%Y",
												button     : "Image1"
												  }
												);
									</script></td>
								</tr>
							</table>										
						 <div align="center">
							<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar(); mostrar_img()"  border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botonimprimirticket.jpg" width="122" height="22" onClick="imprimir(<? echo $codfactura?>)" border="1" onMouseOver="style.cursor=cursor" id="img" style = "visibility:hidden">
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close();" border="1" onMouseOver="style.cursor=cursor">
						 </div>
						 <input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">
						 <input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						 <input id="importe" name="importe" value="<? echo $importe?>" type="hidden">
					</form>
				</div>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
