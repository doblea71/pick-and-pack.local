<?php

	include ("../navegador.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	//====================================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//====================================================================
	$parametro=$_GET["parametro"];	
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
	
	$hoy=date("Y-m-d"); 
	
	if ( $parametro=='I' ) {
	
		$busqueda =" select * from caja where fecha='$hoy' AND local=$local ORDER BY fecha DESC ";	
		$rs_totales = mysql_query($busqueda);	
		if ( 0 < mysql_num_rows($rs_totales) ) {
			$monto_inicio = mysql_result( $rs_totales, 0, "monto_inicio" );
			$monto_cierre = mysql_result( $rs_totales, 0, "monto_cierre" );
			$monto_deposito = mysql_result( $rs_totales, 0, "monto_deposito" );
		} else {
			$monto_inicio = 0;
			$monto_cierre = 0;
			$monto_deposito = 0;
		}

		$busqueda =" select * from caja where fecha<>'$hoy' AND local=$local ORDER BY fecha DESC ";	
		$rs_totales = mysql_query($busqueda);	
		if ( 0 < mysql_num_rows($rs_totales) ) {
			$cierre_anterior = mysql_result( $rs_totales, 0, "monto_cierre" );
			$deposito_anterior = mysql_result( $rs_totales, 0, "monto_deposito" );
			$fecha_anterior = mysql_result( $rs_totales, 0, "fecha" );
			if ( $monto_inicio==0 ) {
				$monto_inicio = $cierre_anterior;
			}	
		}
		
	}	
	if ( $parametro=='C' ) {
		$busqueda =" select * from caja where fecha='$hoy' AND local=$local ORDER BY fecha DESC ";	
		$rs_totales = mysql_query($busqueda);	
		$nosehainiciadodia=false;
		if ( 0 < mysql_num_rows($rs_totales) ) {
			$monto_inicio = mysql_result( $rs_totales, 0, "monto_inicio" );
			$monto_cierre = mysql_result( $rs_totales, 0, "monto_cierre" );
			$monto_deposito = mysql_result( $rs_totales, 0, "monto_deposito" );
			$modo = mysql_result( $rs_totales, 0, "modo" );			
		} else {
			$monto_inicio = 0;
			$monto_cierre = 0;
			$monto_deposito = 0;
			$nosehainiciadodia=true;
		}
		
		$busqueda =" select * from caja where fecha<>'$hoy' AND local=$local ORDER BY fecha DESC ";	
		$rs_totales = mysql_query($busqueda);	
		if ( 0 < mysql_num_rows($rs_totales) ) {
			$cierre_anterior = mysql_result( $rs_totales, 0, "monto_cierre" );
			$deposito_anterior = mysql_result( $rs_totales, 0, "monto_deposito" );
			$fecha_anterior = mysql_result( $rs_totales, 0, "fecha" );
			if ( $monto_inicio==0 ) {
				$monto_inicio = $cierre_anterior;
			}	
		}		
		
		//===================================================
		//	SE CALCULAN TOTALES DEL DIA
		//===================================================
		$busqueda =" select "; 
		$busqueda.=" f.fecha, ";
		$busqueda.=" fl.cantidad, ";
		$busqueda.=" a.referencia, ";
		$busqueda.=" a.descripcion, ";
		$busqueda.=" fl.precio, ";
		$busqueda.=" fl.importe, "; 
		$busqueda.=" fp.nombrefp, ";
		$busqueda.=" v.nombre, f.cuotas, ";
		$busqueda.=" f.codformapagof  ";
		$busqueda.=" from facturas f ";
		$busqueda.=" left join factulinea fl on f.codfactura=fl.codfactura ";
		$busqueda.=" left join articulos a on fl.codigo=a.codarticulo ";
		$busqueda.=" left join vendedores v on f.codvendedor=v.codvendedor ";
		$busqueda.=" left join formapago fp on f.codformapagof=fp.codformapago "; 
		$busqueda.=" WHERE fecha='$hoy' AND local=$local ";	
		$rs_totales = mysql_query($busqueda);

		$contador=0;
		$total_efectivo = 0; $total_cheques = 0; $total_tar_cred = 0;
		$total_tar_tien = 0; $total_tar_debi = 0; $total_cred = 0;
		while ($contador < mysql_num_rows($rs_totales)) {
			$codformapagof = mysql_result( $rs_totales, $contador, "codformapagof" );
			$importe = mysql_result( $rs_totales, $contador, "importe" );
				
			if ( $codformapagof==1 ) { $total_efectivo = $total_efectivo + $importe; }	
			if ( $codformapagof==2 ) { $total_cheques = $total_cheques + $importe; }	
			if ( $codformapagof==3 ) { $total_tar_cred = $total_tar_cred + $importe; }	
			if ( $codformapagof==4 ) { $total_tar_tien = $total_tar_tien + $importe; }	
			if ( $codformapagof==5 ) { $total_tar_debi = $total_tar_debi + $importe; }	
			if ( $codformapagof==99 ) { $total_cred = $total_cred + $importe; }	
				
			$contador++;
		}
		
		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=".$local." and f.codformapagof=1";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=".$local." and f.codformapagof=1";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_efectivo = mysql_result( $tot_efec, 0, "totalventas" ); }	
		
		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=$local AND f.codformapagof=2";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=$local AND f.codformapagof=2";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_cheques = mysql_result( $tot_efec, 0, "totalventas" ); }	

		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=$local AND f.codformapagof=3";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=$local AND f.codformapagof=3";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_tar_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	

		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=$local AND f.codformapagof=4";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=$local AND f.codformapagof=4";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_tar_tien = mysql_result( $tot_efec, 0, "totalventas" ); }	
			
		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=$local AND f.codformapagof=5";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=$local AND f.codformapagof=5";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_tar_debi = mysql_result( $tot_efec, 0, "totalventas" ); }	
		
		$busqueda_total =" select sum(f.totalfactura) as totalventas, fecha, local, codformapagof from facturas f ";
		//$busqueda_total.=" WHERE f.borrado=0 and f.estado=2 and fecha='$hoy' and local=$local AND f.codformapagof=6";	
		$busqueda_total.=" WHERE f.borrado=0 and fecha='$hoy' and local=$local AND f.codformapagof=6";	
		$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
		if ( $numreg > 0 ) { $total_cred = mysql_result( $tot_efec, 0, "totalventas" ); }	
		
		$totaltotal = $total_efectivo + $total_cheques + $total_tar_cred +
		$total_tar_tien + $total_tar_debi + $total_cred;
		
		if ( $modo=='A' or $monto_cierre==0 ) {
			$monto_deposito=0;
			$monto_cierre=$total_efectivo+$monto_inicio;
		}
	}		
	$monto_cierre = number_format($monto_cierre,0,",",".");
	$monto_deposito = number_format($monto_deposito,0,",",".");	
	$cierre_anterior = number_format($cierre_anterior,0,",",".");	
	$deposito_anterior = number_format($deposito_anterior,0,",",".");	
	
	if ( $nosehainiciadodia===true ) {
		?><script>
			alert("No puede cerra caja si no ha iniciado la caja para hoy <? echo $hoy ?> ...");
			location.href="../../logofm.php";
		</script><?	
	}
	
?>
<html>
	<head>
		<title>Cheques</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			function inicio(parametro) {
				if (parametro=='I') { 
					document.getElementById("inicio_caja").focus(); 
					document.getElementById("inicio_caja").select(); 
					document.getElementById("cierre_caja").readOnly=true;
					document.getElementById("efectivo_deposito").readOnly=true;
				}			
				if (parametro=='C') { 
					document.getElementById("efectivo_deposito").focus(); 
					document.getElementById("inicio_caja").readOnly=true;
					//document.getElementById("efectivo_deposito").readOnly=true;
				}			
			}			

			function excel() {
				var fpago=document.getElementById("fpago").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var vendedor=document.getElementById("vendedor").value;
				window.open("ventas.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&fpago="+fpago+"&vendedor="+vendedor);
			} 	
			
			function actualiza_cierre() {
				document.getElementById("cierre_caja").value=(document.getElementById("inicio_caja").value*1)+(document.getElementById("efectivo_encaja").value*1)-(document.getElementById("efectivo_deposito").value*1);
			} 			
			
			function graba_inicio(operacion){
				var inicio_caja2=document.getElementById("inicio_caja").value;
				var cierre_caja=document.getElementById("cierre_caja").value;
				var efectivo_deposito=document.getElementById("efectivo_deposito").value;
				var local=document.getElementById("local").value;
				miPopup = window.open("grabacaja.php?inicio_caja="+inicio_caja2+"&efectivo_deposito="+efectivo_deposito+"&cierre_caja="+cierre_caja+"&operacion="+operacion+"&local="+local,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function buscar() {
				local=document.getElementById("local").value;
				parametro=document.getElementById("parametro").value;
				if ( parametro=='I' ) { punt=96; } else { punt=95; }
				location.href = "../../fm.php?p="+punt+"&local="+local;
			}			
						
		</script>
	</head>
	<body onLoad="inicio('<? echo $parametro ?>')">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">
			<? if ( $parametro=='I' ) { echo "INICIO DE CAJA DIARIA - "."U:".$usuarionombre." G:".$grupo_nombre; } ?>
			<? if ( $parametro=='C' ) { echo "CIERRE DE CAJA DIARIA - "."U:".$usuarionombre." G:".$grupo_nombre; } ?>
			</div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
							<td width="2%">&nbsp;</td>
							<td width="21%">&nbsp;</td>
							<td width="11%">&nbsp;</td>
							<td width="1%">&nbsp;</td>
							<td width="20%">&nbsp;</td>
							<td width="11%">&nbsp;</td>
							<td width="13%">&nbsp;</td>
							<td width="9%">&nbsp;</td>
							<td width="10%">&nbsp;</td>
							<td width="2%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>FECHA CIERRE ANTERIOR</td>
							<td valign="middle"><input name="fecha_anterior" value="<? echo $fecha_anterior?>" type="text" class="cajaPequena" id="fecha_anterior" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';  maxlength="10" readonly="readonly" ></td>
							<td>&nbsp;</td>
							<td>EFECTIVO  DE INICIO CAJA</td>
							<td><input id="inicio_caja" type="text" value="<? echo $monto_inicio?>" class="cajaPequena" name="inicio_caja" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="13%">
							<? if ( $parametro=='I' ) { ?>
								<input type="button" id="actdevol" width="10" height="22" value="Inicio de Caja" onClick="graba_inicio('INICIO');" onMouseOver="style.cursor=cursor" /></td>
							<? } ?>
							<td width="9%">Fecha de Inicio</td>
						  <td width="10%"><input name="fecha" type="text" class="cajaPequena" id="fecha" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $hoy?>" maxlength="10" readonly="readonly" ></td>
										<td>&nbsp;</td>
						</tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>EFECTIVO CIERRE ANTERIOR</td>
						  <td valign="middle"><input name="cierre_anterior" type="text"  value="<? echo $cierre_anterior?>" class="cajaPequena" id="cierre_anterior" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" maxlength="10" readonly="readonly" ></td>
						  <td>&nbsp;</td>
						  <td>PAGOS EN EFECTIVO EN CAJA</td>
						  <td><input name="efectivo_encaja" type="text" class="cajaPequena" id="efectivo_encaja" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $total_efectivo?>" maxlength="10" readonly="readonly" ></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>EFECTIVO  DEPOSITO ANTERIOR</td>
						  <td valign="middle"><input name="deposito_anterior" value="<? echo $deposito_anterior?>" type="text" class="cajaPequena" id="deposito_anterior" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';  maxlength="10" readonly="readonly" ></td>
						  <td>&nbsp;</td>
						  <td>EFECTIVO  CIERRE DE CAJA</td>
						  <td><input name="cierre_caja" value="<? echo $monto_cierre?>" type="text" class="cajaPequena" id="cierre_caja" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" maxlength="10" readonly="readonly" ></td>
						  <td>
							<? if ( $parametro=='C' ) { ?>
								<input type="button" id="actdevol2" width="10" height="22" value="Cierre de Caja" onClick="graba_inicio('CIERRE');" onMouseOver="style.cursor=cursor" />
							<? } ?>
						  
                          </td>
						  <td>Local</td>
						  <td><select id="local" class="cajaMediana" name="local" onchange="buscar();" >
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
					      </select></td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td> EFECTIVO PARA DEPOSITO</td>
						  <td><input id="efectivo_deposito" value="<? echo $monto_deposito?>" onKeyUp="actualiza_cierre()" type="text" class="cajaPequena" name="efectivo_deposito" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>&nbsp;</td>
						  <td colspan="2">&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>						
					</table>
</div>
				<div id="botonBusqueda"></div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<input type="hidden" id="parametro" name="parametro" value="<?php echo $parametro ?>">
			</form>
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>
	</body>
</html>
