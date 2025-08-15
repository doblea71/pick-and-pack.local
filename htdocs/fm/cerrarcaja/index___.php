<?php

	include ("../conectar.php");

	$uj=$_GET["uj"];
	if ( isset($uj) ) { 
		include ( "../usj.php" );
	}	
	
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }

	if ($cadena_busqueda<>"") {
		$fechainicio=$array_cadena_busqueda[1];
	} else {
		$fechainicio="";
	}
	$hoy=date("d/m/Y");
	
	$llena_caja = " TRUNCATE TABLE cajadiaria ";
	$rs_caja=mysql_query($llena_caja);

	$llena_caja = " INSERT INTO cajadiaria ( id, documento, mediopago, nombremp, total ) "; 
	$llena_caja.= " SELECT '', 'boletas', codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
	$llena_caja.= " FROM facturas f ";
	$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
	$llena_caja.= " WHERE boleta>0 AND estado>0 AND local>0";
	$llena_caja.= " group by codformapagof ";
	$rs_caja=mysql_query($llena_caja);
	
	$llena_caja = " INSERT INTO cajadiaria ( id, documento, mediopago, nombremp, total ) "; 
	$llena_caja.= " SELECT '', 'facturas', codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
	$llena_caja.= " FROM facturas f ";
	$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
	$llena_caja.= " WHERE numfacturaimpresa>0 AND estado>0 AND local>0";
	$llena_caja.= " group by codformapagof ";
	$rs_caja=mysql_query($llena_caja);
		
?>
<html>
	<head>
		<title>Cobros</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio() {
			document.getElementById("formulario").submit();
		}
		
		function buscar() {
			var cadena;
			cadena=hacer_cadena_busqueda();
			document.getElementById("cadena_busqueda").value=cadena;
			document.getElementById("formulario").submit();
		}
		
		function hacer_cadena_busqueda() {			
			var fechainicio=document.getElementById("fechainicio").value;
			var cadena="";
			cadena="~"+fechainicio+"~";
			return cadena;
			}
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">BUSCAR FECHA DE CIERRE DE CAJA</div>
					<div id="frmBusquedaCC">
						<form id="formulario" name="formulario" method="post" action="rejilla.php" target="frame_rejilla">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>					
								<tr>
									<td width="14%" height="60" align="left" valign="middle">Fecha de cierre</td>
									<td width="30%" align="left" valign="middle">
										<input readonly id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $hoy?>" >
										<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
										<script type="text/javascript">
											Calendar.setup(
											  {
												inputField : "fechainicio",
												ifFormat   : "%d/%m/%Y",
												button     : "Image1"
											  }
											);
										</script>	</td>
									<td width="16%"><input id="codigoc" type="text" class="cajaPequena" NAME="codigoc" maxlength="10" value="" ></td>
									<td width="16%">&nbsp;</td>
									<td width="24%" align="left" valign="middle">
                                    	<div id="botonBusquedaBC">
											<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
										</div>
                                    </td>
								</tr>
							</table>
							<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
						</form>
					</div>
					<div id="lineaResultado">
						<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="50%" align="left"></td>
								<td width="50%" align="right"></td>
							</tr>	
						</table>
					</div>
					<div id="cabeceraResultadoCC" class="header">DETALLES DE CIERRE DE CAJA</div>
					<br>
					<div id="lineaResultadoCC">
						<iframe width="99%" height="360" id="frame_rejilla" name="frame_rejilla" frameborder="0">
							<ilayer width="80%" height="360" id="frame_rejilla" name="frame_rejilla"></ilayer>
						</iframe>
					</div>
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>			
			</div>			
		</div>
	</body>
</html>
