<?php 
	header('Content-type: text/html; charset=utf-8');
	//include ("../usuarioj.php");
	include ("tamanos.php"); 
	include ("../conectar.php"); 

	$codpedidotmp=$_GET["codpedidotmp"];
	$codcliente=$_GET["codcliente"];
	$parametro=$_GET["parametro"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];
	
	$colorfondo='black';
	$colorletras='white';		
	
	$nombre=strtoupper($_GET["nombre"]);
	$direccion=strtoupper($_GET["direccion"]);
	$fono=$_GET["fono"];
	$rut=$_GET["rut"];
	$giro=strtoupper($_GET["giro"]);
	$comuna=strtoupper($_GET["comuna"]);
	
	if ( $parametro=='GRABANUEVO' ) {
	
		//=======================
		//     BUSCA TRASNPORTE
		//=======================
		$query_operacion = " SELECT codtransporte FROM ";
		$query_operacion.= " transporte ";
		$query_operacion.= " WHERE borrado=0 ";
		$query_operacion.= " ORDER BY codtransporte ASC";
		$rs_operacion=mysql_query($query_operacion);	
		$codtransporte=mysql_result($rs_operacion,0,"codtransporte");	

		//=======================
		//     BUSCA CATEGORIA
		//=======================
		$query_operacion = " SELECT codcategoria FROM ";
		$query_operacion.= " categorias ";
		$query_operacion.= " WHERE borrado=0 ";
		$query_operacion.= " ORDER BY codcategoria ASC";
		$rs_operacion=mysql_query($query_operacion);	
		$codcategoria=mysql_result($rs_operacion,0,"codcategoria");	
		
		//=======================
		//     BUSCA VENDEDOR
		//=======================
		$query_operacion = " SELECT codvendedor FROM ";
		$query_operacion.= " vendedores ";
		$query_operacion.= " WHERE borrado=0 ";
		$query_operacion.= " ORDER BY codvendedor ASC";
		$rs_operacion=mysql_query($query_operacion);	
		$codvendedor=mysql_result($rs_operacion,0,"codvendedor");	
		
		//=======================
		//     BUSCA PAIS
		//=======================
		$query_operacion = " SELECT codpais FROM ";
		$query_operacion.= " paises ";
		$query_operacion.= " WHERE borrado=0 ";
		$query_operacion.= " ORDER BY codpais ASC";
		$rs_operacion=mysql_query($query_operacion);	
		$codpais=mysql_result($rs_operacion,0,"codpais");	
			
		//=======================
		//     BUSCA FORMAPAGO
		//=======================
		$query_operacion = " SELECT codformapago FROM ";
		$query_operacion.= " formapago ";
		$query_operacion.= " WHERE borrado=0 ";
		$query_operacion.= " ORDER BY codformapago ASC";
		$rs_operacion=mysql_query($query_operacion);	
		$codformapago=mysql_result($rs_operacion,0,"codformapago");	

		//=======================
		//     GRABA CLIENTE
		//=======================
		$query_operacion = " SELECT * FROM clientes ";
		$query_operacion.= " WHERE nif='$rut' AND borrado=0";					
		$rs_operacion=mysql_query($query_operacion);
		
		if ( 0 < mysql_num_rows($rs_operacion) ) {
		
			?><script>
				alert("Cliente ya existe ...");
				location.href="index.php?codpedidotmp=<? echo $codpedidotmp ?>&parametro=SI&user_id=<? echo $user_id ?>&local=<? echo $local ?>&impr=<? echo $impr ?>";
			</script><?				
			
		} else {
		
			$query_operacion = " INSERT INTO clientes ";
			$query_operacion.= " (codcliente, nombre, nif, girocliente, ";
			$query_operacion.= " borrado, codpais, codcategoria, codvendedor, ";
			$query_operacion.= " codtransporte, codformapago, notas, telefono, email )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$nombre', '$rut', '$giro', ";
			$query_operacion.= "  '0', '$codpais', '$codcategoria', '$codvendedor',";
			$query_operacion.= "   '$codtransporte', '$codformapago', 'Vitrina', '$fono', 'm@m.com' )";					
			$rs_operacion=mysql_query($query_operacion);
			$codcliente=mysql_insert_id($conexion);	
			
			$query_operacion = " INSERT INTO direcciones ";
			$query_operacion.= " ( coddireccion, codcliente, direccion, ";
			$query_operacion.= "  dirtelefono, ";
			$query_operacion.= "  borrado, dircodpais, dirlocalidad, diremail ) ";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', '$codcliente', '$direccion', ";
			$query_operacion.= "  '$fono', ";
			$query_operacion.= "  0, 1, '$comuna', 'mail@mail.com' )";	
			$rs_operacion=mysql_query($query_operacion);		
			
			$sel_clie = " UPDATE pedidostmp ";
			$sel_clie.= " SET observacion='$codcliente'";
			$sel_clie.= " Where codpedido='$codpedidotmp'";
			$rs_cli=mysql_query($sel_clie);		

			?><script>
				location.href="index.php?codpedidotmp=<? echo $codpedidotmp ?>&parametro=SI&user_id=<? echo $user_id ?>&local=<? echo $local ?>&impr=<? echo $impr ?>";
			</script><?				

		}	
	} 	
	
	if ($parametro=='ACEPTAR') {
	
		$sel_clie = " UPDATE pedidostmp SET observacion='$codcliente'";
		$sel_clie.= " Where codpedido='$codpedidotmp'";
		$rs_cli=mysql_query($sel_clie);		
		
		//               ACTUALIZA CLIENTE 
		//=======================================
		$sel_clie = " UPDATE clientes SET nombre='$nombre', ";
		$sel_clie.= " girocliente='$giro' ";
		$sel_clie.= " Where codcliente='$codcliente'";
		$rs_cli=mysql_query($sel_clie);		
		
		//               ACTUALIZA DIRECCION 
		//=======================================
		$sel_clie="SELECT coddireccion FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
		$rs_cli=mysql_query($sel_clie);		
		if ( 0 < mysql_num_rows($rs_cli) ) {		
			
			$coddireccion=mysql_result($rs_cli,0,"coddireccion");
			$sel_clie = " UPDATE direcciones ";
			$sel_clie.= " SET direccion='$direccion', ";
			$sel_clie.= " dirtelefono='$fono', ";
			$sel_clie.= " dirlocalidad='$comuna' ";
			$sel_clie.= " Where coddireccion='$coddireccion'";
			$rs_cli=mysql_query($sel_clie);		
		
		} else {
		
			$query_operacion = " INSERT INTO direcciones ";
			$query_operacion.= " ( coddireccion, codcliente, direccion, dirtelefono, borrado, dircodpais, dirlocalidad, diremail ) ";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', '$codcliente', '$direccion', '$fono', 0, 1, '$comuna', 'mail@mail.com' )";	
			$rs_operacion=mysql_query($query_operacion);		
		
		}
		?><script>
			location.href="index.php?codpedidotmp=<? echo $codpedidotmp ?>&parametro=SI&user_id=<? echo $user_id ?>&local=<? echo $local ?>&impr=<? echo $impr ?>";
		</script><?		
	} 
	
	if ($parametro=='INICIO')
	{
		if (isset($codcliente)) {
		
			$sel_clie="SELECT codcliente, nombre, nif, girocliente FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
			$rs_cli=mysql_query($sel_clie);		
					
		} else {
		
			$sel_clie="SELECT observacion FROM pedidostmp WHERE codpedido='$codpedidotmp'";
			$rs_ped=mysql_query($sel_clie);		
					
			$observacion=mysql_result($rs_ped,0,"observacion");
			
			if ( $observacion!='Pedido cliente...' ) {
				$codcliente=$observacion;
				$sel_clie="SELECT codcliente, nombre, nif, girocliente FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
				$rs_cli=mysql_query($sel_clie);		
			} else {
				$sel_clie="SELECT codcliente, nombre, nif, girocliente FROM clientes WHERE codcliente='$clientemostrador' AND borrado=0 order by nombre asc";
				$rs_cli=mysql_query($sel_clie);		
				
				$sel_upped = " UPDATE pedidostmp ";
				$sel_upped.= " SET observacion='$clientemostrador'";
				$sel_upped.= " Where codpedido='$codpedidotmp'";
				$rs_upped=mysql_query($sel_upped);	
			}
		}	
		
		$codcliente=mysql_result($rs_cli,0,"codcliente");
		$nombre=mysql_result($rs_cli,0,"nombre");
		$arut=mysql_result($rs_cli,0,"nif");
		$giro=mysql_result($rs_cli,0,"girocliente");
		
		$sel_dir="SELECT direccion, dirtelefono, dirlocalidad FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
		$rs_dir=mysql_query($sel_dir);		
					
		if ( 0<mysql_num_rows($rs_dir) ) {			
			$direccion=mysql_result($rs_dir,0,"direccion");
			$fono=mysql_result($rs_dir,0,"dirtelefono");
			$comuna=mysql_result($rs_dir,0,"dirlocalidad");
		} else {
			$direccion="Sin direccion";
			$fono="Sin telefono";
			$comuna="Sin comuna";
		}
	}

	if ($parametro=='BUSCA')
	{
		//=======================
		//     BUSCA CLIENTE
		//=======================
		$query_operacion = " SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";					
		$rs_operacion=mysql_query($query_operacion);
		
		if ( 0 < mysql_num_rows($rs_operacion) ) {
		
			$codcliente=mysql_result($rs_operacion,0,"codcliente");
			$nombre=mysql_result($rs_operacion,0,"nombre");
			$arut=mysql_result($rs_operacion,0,"nif");
			$giro=mysql_result($rs_operacion,0,"girocliente");
			
			$sel_dir="SELECT direccion, dirtelefono, dirlocalidad FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
			$rs_dir=mysql_query($sel_dir);		
						
			if ( 0<mysql_num_rows($rs_dir) ) {			
				$direccion=mysql_result($rs_dir,0,"direccion");
				$fono=mysql_result($rs_dir,0,"dirtelefono");
				$comuna=mysql_result($rs_dir,0,"dirlocalidad");
			} else {
				$direccion="Sin direccion";
				$fono="Sin telefono";
				$comuna="Sin comuna";
			}		
			$sel_clie = " UPDATE pedidostmp SET observacion='$codcliente'";
			$sel_clie.= " Where codpedido=$codpedidotmp";
			$rs_cli=mysql_query($sel_clie);		
		
		} else {
			$arut=$rut;	
			$parametro='NUEVO';	
		}

	}
?>
<html>
	<head>
		<title>Tomar Pedido</title>
		<meta charset=utf-8">		
		<meta name="viewport" content="width=device-width">			
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
		
			function volver()	{
				codpedidotmp=document.formulario.codpedidotmp.value;
				user_id=document.formulario.user_id.value;
				local=document.formulario.local.value;
				impr=document.formulario.impr.value;
				location.href="index.php?codpedidotmp="+codpedidotmp+"&parametro=SI"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}	

			function datosclien()	{
				codpedidotmp=document.formulario.codpedidotmp.value;
				codcliente=document.formulario.codcliente.value;
				local=document.formulario.local.value;
				user_id=document.formulario.user_id.value;
				impr=document.formulario.impr.value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&codcliente="+codcliente+"&parametro=INICIO"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
			
			function nuevocli()	{
				codpedidotmp=document.formulario.codpedidotmp.value;
				user_id=document.formulario.user_id.value;
				local=document.formulario.local.value;
				impr=document.formulario.impr.value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&parametro=NUEVO"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
			
			function grabacli()	{
				codpedidotmp=document.formulario.codpedidotmp.value;
				codcliente=document.formulario.codcliente.value;
				user_id=document.formulario.user_id.value;
				local=document.formulario.local.value;
				
				nombre=document.formulario.nombre.value;
				direccion=document.formulario.direccion.value;
				fono=document.formulario.fono.value;
				rut=document.formulario.arut.value;
				giro=document.formulario.giro.value;
				comuna=document.formulario.comuna.value;
				parametro=document.formulario.parametro.value;
				impr=document.formulario.impr.value;
				if (parametro=='NUEVO') { 
					parametro='GRABANUEVO'; 
				} else {
					parametro='ACEPTAR'; 
				}
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&comuna="+comuna+"&giro="+giro+"&rut="+rut+"&codcliente="+codcliente+"&parametro="+parametro+"&nombre="+nombre+"&direccion="+direccion+"&fono="+fono+"&user_id="+user_id+"&local="+local+"&impr="+impr;	
			}	

			function inicio() {
				document.formulario.arut.focus();		
			}		
			
			// Valida, formatea el RUT y busca cliente 
			function val_rut() {
				rr=document.getElementById("arut").value;			
				user_id=document.getElementById("user_id").value;			
				local=document.getElementById("local").value;			
				var resultado=Rutdv(rr);
				rutcondigito=document.getElementById("arut").value;			
				codpedidotmp=document.getElementById("codpedidotmp").value;
				impr=document.getElementById("impr").value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&parametro=BUSCA"+"&rut="+rutcondigito+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
				
		</script>
	</head>
	<body onload=inicio() style="background-color:<? echo $colorfondo;?>" >
		<div id="productos" class="aspectomarco" style="width:100%; height:1400px; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos">
				<form id="formulario" name="formulario" method="post" action="index.php" >				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
						<tr>
							<td colspan="3" align="left" ></td>
						</tr>
						<tr>
							<td colspan="3" align="left" ></td>
						</tr>
						<tr>
							<td colspan="3" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="nuevocli()" id="aceptacli2" width="15" height="22" value=" NUEVO " />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="volver()" id="buscjava" width="15" height="22" value=" VOLVER " />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="grabacli()" id="aceptacli" width="15" height="22" value=" ACEPTAR " />
								<? echo "(".$user_id.")" ?>
							</td>
							<td width="4%" align="left">&nbsp;</td>
							<td width="28%" align="left"></td>
						</tr>
						<tr >
							<td width="9%" height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >RUT</td>
							<td width="57%" align="left">
								<input onChange="val_rut()" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="arut" type="text" id="arut" size="21" maxlength="21"  onchange="val_rut();" value="<? echo $arut; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"> 
							</td>
							<td align="right">&nbsp;</td>
							<td align="left"></td>
						</tr>
						<tr>
							<td height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >NOM</td>
							<td align="left"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="nombre" type="text" id="nombre" size="21" maxlength="45" value="<? echo $nombre; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"> </td>
							<td align="right">&nbsp;</td>
							<td align="left"></td>
						</tr>
						<tr>
							<td height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >DIR</td>
							<td align="left"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="direccion" type="text" id="direccion" size="21" maxlength="50" value="<? echo $direccion; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
							<td align="right">&nbsp;</td>
							<td align="left"></td>
						</tr>
						<tr>
							<td height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >COM</td>
							<td align="left"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="comuna" type="text" id="comuna" size="21" maxlength="50" value="<? echo $comuna; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
							<td align="right">&nbsp;</td>
							<td align="left"></td>
						</tr>
						<tr>
						  <td height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >FON</td>
						  <td align="left"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="fono" type="text" id="fono" size="21" maxlength="35" value="<? echo $fono; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
						  <td align="right">&nbsp;</td>
						  <td align="left"></td>
			    </tr>
						<tr>
						  <td height="14" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >GIR</td>
						  <td align="left"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="giro" type="text" id="giro" size="21" maxlength="80" value="<? echo $giro; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
						  <td align="right">&nbsp;</td>
						  <td align="left"></td>
			    </tr>
						<tr>
						  <td height="14" align="left" >&nbsp;</td>
						  <td align="left">&nbsp;</td>
						  <td align="right">&nbsp;</td>
						  <td align="left"></td>
			    </tr>
										<tr>
						  <td height="14" colspan="2" align="left" >
						  </td>
						  <td align="right">&nbsp;</td>
						  <td align="left"></td>
						</tr>
				
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">
					<input id="codcliente" name="codcliente" value='<? echo $codcliente ?>' type="hidden">
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">
					<input id="impr" name="impr" value='<? echo $impr ?>' type="hidden">
				
				<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
	
				</table>
				
				</form>	
			</div>
		</div>                
	</body>
</html>