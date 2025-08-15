<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	
	include ("../funciones/ean13.php");		

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$desde_compras=$_GET["desde_compras"];
	$cadena_busqueda=$_GET["cadena_busqueda"];	
	
	if ( $registro>0 ) {
	
		$query = "SELECT * FROM articulos WHERE codarticulo=$registro and borrado=0";
		$rs_query=mysql_query($query);
		$referencia=mysql_result($rs_query,0,"referencia");
		
		$accion="modificar";
		//$referencia=$_GET["referencia"];
		//$cadena_devuelta=$_GET["cadena_devuelta"];	
	
	} else {
	
		$accion="alta";
		if ( $desde_compras<>'' ) {
			$query = "SELECT * FROM proveedores WHERE nif='$desde_compras' and borrado=0";
			$rs_query=mysql_query($query);
			$AcboProveedores1=mysql_result($rs_query,0,"codproveedor");
		}

	}
		
	// Es una modificacion de producto 
	if ( $accion=="modificar" or $accion=="ver" ) {
		$query="SELECT * FROM articulos WHERE referencia='$referencia' and borrado=0";
		$rs_query=mysql_query($query);
		$Areferencia=mysql_result($rs_query,0,"referencia");
		$adescripcion_corta=mysql_result($rs_query,0,"descripcion_corta");
		$aobservaciones=trim(mysql_result($rs_query,0,"observaciones"));
		$AcboFamilias=mysql_result($rs_query,0,"codfamilia");
		$asubfamilias=mysql_result($rs_query,0,"codsubfamilia");				
		$AcboProveedores1=mysql_result($rs_query,0,"codproveedor1");
		$acboProveedores2=mysql_result($rs_query,0,"codproveedor2");	
		$cboUbicacion=mysql_result($rs_query,0,"codubicacion");
		$nstock=mysql_result($rs_query,0,"stock");
		$xllegar=mysql_result($rs_query,0,"xllegar");
		$nstock_minimo=mysql_result($rs_query,0,"stock_minimo");
		$aaviso_minimo=mysql_result($rs_query,0,"aviso_minimo");
		$fecha=mysql_result($rs_query,0,"fecha_alta");
		$fechacompra=mysql_result($rs_query,0,"fechacompra");
		$subfamilia3=mysql_result($rs_query,0,"subfamilia3");
		$calculo=mysql_result($rs_query,0,"calculo");
		
		$margen_detalle=mysql_result($rs_query,0,"margen_detalle");
		$margen_mayor=mysql_result($rs_query,0,"margen_mayor");
		$margen_embalaje=mysql_result($rs_query,0,"margen_embalaje");
		
		// Se formatea fecha para la presentación	
		if ($fecha<>"0000-00-00") { $fecha=implota($fecha); }		

		$acboEmbalaje=mysql_result($rs_query,0,"codembalaje");
		$nunidades_caja=mysql_result($rs_query,0,"unidades_caja");

		// Se formatean campos de valores monetarios	
		$Nprecio_compra=number_format(mysql_result($rs_query,0,"precio_compra"),0,',','');
		
		// PRECIOS AL DETALLE
		$qprecio_almacen=number_format(mysql_result($rs_query,0,"precio_almacen"),0,',','');
		$qprecio_tienda=number_format(mysql_result($rs_query,0,"precio_tienda"),2,'.','');
		
		// PRECIO AL POR MAYOR
		$qprecio_iva=number_format(mysql_result($rs_query,0,"precio_iva"),2,'.','');
		$qprecio_pvp=number_format(mysql_result($rs_query,0,"precio_pvp"),0,',','');
		
		// PRECIOS POR EMBALAJE
		$qprecio_cata=number_format(mysql_result($rs_query,0,"precio_catalogo"),2,'.','');
		$qprecio_cataiva=number_format(mysql_result($rs_query,0,"precio_cataiva"),0,',','');
		
		$Adescripcion=trim(mysql_result($rs_query,0,"descripcion"));
		$adatos=trim(mysql_result($rs_query,0,"datos_producto"));	
		$imagen=mysql_result($rs_query,0,"imagen");		
		$codarticulo=mysql_result($rs_query,0,"codarticulo");		
		$codigobarras=mysql_result($rs_query,0,"codigobarras");
		$AcboMoneda=mysql_result($rs_query,0,"codmonedaa");
		$fechallegada=mysql_result($rs_query,0,"fechallegada");	
		
		// IMPUESTO ADICIONAL
		$impuestoc=mysql_result($rs_query,0,"impuesto");	
		
		if ( $impuestoc>0 ) {
			$query_impto_adc="SELECT * FROM articulos_imptos where cod_sii=$impuestoc ";
			$res_imptos_adc=mysql_query($query_impto_adc);
			$pro_impto=mysql_result($res_imptos_adc,0,"porcentaje");
			$impto_adicio_emb=($qprecio_cata*$pro_impto)/100;
			$impto_adicio_may=($qprecio_iva*$pro_impto)/100;
			$impto_adicio_det=($qprecio_tienda*$pro_impto)/100;
		}
		
		$excento=mysql_result($rs_query,0,"excento");	

		// Se formatea fecha para la presentación	
		if ($fechallegada<>"0000-00-00") { $fechallegada=implota($fechallegada); }				
	
	} else { 
	
		// Es un Nuevo Producto 
		if (isset($cadena_devuelta)) {
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);
			$Areferencia=$array_cadena_busqueda[1];
			$adescripcion_corta=$array_cadena_busqueda[2];
			$aobservaciones=trim($array_cadena_busqueda[3]);
			$AcboFamilias=$array_cadena_busqueda[4];
			$asubfamilias=$array_cadena_busqueda[5];						
			$AcboProveedores1=$array_cadena_busqueda[6];
			$acboProveedores2=$array_cadena_busqueda[7];	
			$cboUbicacion=$array_cadena_busqueda[8];
			$nstock=$array_cadena_busqueda[9];
			$xllegar=$array_cadena_busqueda[10];
			$nstock_minimo=$array_cadena_busqueda[11];
			$aaviso_minimo=$array_cadena_busqueda[12];
			$fecha=$array_cadena_busqueda[13];
			$acboEmbalaje=$array_cadena_busqueda[14];
			$nunidades_caja=$array_cadena_busqueda[15];
			$Nprecio_compra=$array_cadena_busqueda[16];
			$qprecio_almacen=$array_cadena_busqueda[17];
			$qprecio_tienda=$array_cadena_busqueda[18];
			$qprecio_iva=$array_cadena_busqueda[19];
			$Adescripcion=trim($array_cadena_busqueda[20]);
			$adatos=trim($array_cadena_busqueda[21]);
			$imagen=$array_cadena_busqueda[22];
			$codigobarras=$array_cadena_busqueda[23];			
			$codarticulo=$array_cadena_busqueda[24];
			$AcboMoneda=$array_cadena_busqueda[25];	
			$fechallegada=$array_cadena_busqueda[26];				
			$fechacompra=$array_cadena_busqueda[27];
			$qprecio_pvp=$array_cadena_busqueda[28];
			$subfamilia3=$array_cadena_busqueda[29];

			$margen_detalle=$array_cadena_busqueda[30];
			$margen_mayor=$array_cadena_busqueda[31];
			$margen_embalaje=$array_cadena_busqueda[32];
			$excento=$array_cadena_busqueda[33];
			
	} else {
			$cadena_devuelta="";
			$Areferencia=""; $adescripcion_corta=""; $aobservaciones=""; $AcboFamilias=""; $asubfamilias=""; //$AcboProveedores1="";
			$acboProveedores2=""; $cboUbicacion=0; $nstock=""; $xllegar=0; $nstock_minimo=1; $aaviso_minimo=0; $fecha="";
			$acboEmbalaje=1; $nunidades_caja=1; 
			$Nprecio_compra=""; $qprecio_almacen=""; $qprecio_tienda=""; $qprecio_iva=""; $qprecio_pvp="";
			$Adescripcion=""; $adatos=""; $codarticulo="";	$imagen="nuevaimagen.jpg";	 
			$AcboMoneda=1; $fechallegada="0000-00-00"; $fechacompra="";
			$codigobarras="";$subfamilia3=0; $impuestoc=0; $calculo=0;
			
			$margen_detalle=30; $margen_mayor=20; $margen_embalaje=15;
			$excento=0;
			
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<meta charset=utf-8">				
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>		
		<script language="javascript">
		
		function cancelar() {
			desde_compras=document.getElementById("desde_compras").value;		
			
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			//location.href="index.php?cadena_busqueda=" + cadena_busqueda;
			if ( desde_compras=='' ) {	
				location.href="../../fm.php?p=<? echo $idtabla;?>&cadena_busqueda="+cadena_busqueda;
			} else {
				window.close();
			}	
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function limpiar() {
			document.getElementById("formulario").reset();
		}
		
		function validayenvia() {
			document.getElementById("AcboProveedores1").disabled=false;		
			document.getElementById("acboProveedores2").disabled=false;		
		
			var retorno=validar( document.getElementById("formulario"), true);		
		}

		function buscamonedas(accion) {
			// Se redirecciona a frame_datos para que no aparezca la ventana		
			var codproveedor=document.getElementById("AcboProveedores1").value;
			var codmoneda=document.getElementById("AcboMoneda").value;			
			miPopup = window.open("buscarmonedas.php?codproveedor="+codproveedor+"&codmoneda="+codmoneda+"&accion="+accion,"frame_datos","width=700,height=80,scrollbars=yes");			
		}		
		
		function actualizabarras() {
			var codb=document.getElementById("codigobarras").value;
			document.getElementById("imagencodigo").src="../barcode/barcode.php?encode=EAN-13&bdata="+codb+"&height=50&scale=2&bgcolor=%23FFFFEC&color=%23333366&type=jpg";
		}

		function abreVentana(){
			var codarticulo=document.getElementById("codarticulo").value;
			var imagen=document.getElementById("imagen").value;	
			var referencia=document.getElementById("Areferencia").value;				
			var accion=document.getElementById("accion").value;				
			var miPopup = window.open("agrega_imagen.php?codarticulo="+codarticulo+"&imagen="+imagen+"&referencia="+referencia+"&accion="+accion,"miwin","width=325,height=450,scrollbars=yes");
			miPopup.focus();
		}		

		function inicio( accion ) {
			desde_compras=document.getElementById("desde_compras").value;		
			if ( desde_compras!='' ) {
				document.getElementById("AcboProveedores1").disabled=true;		
				document.getElementById("acboProveedores2").disabled=true;		
			}
			
			// Elimina los espacios en blanco en los textareas
			document.getElementById("aobservaciones").value=trim(document.getElementById("aobservaciones").value);		
			document.getElementById("Adescripcion").value=trim(document.getElementById("Adescripcion").value);		
			document.getElementById("adatos").value=trim(document.getElementById("adatos").value);	
			actualizabarras();
			buscamonedas('m');
			if ( accion=="alta" ) {
				document.getElementById("Areferencia").focus();
			} 
			if ( accion=="modificar" ) {
				if ( document.getElementById("campo_excento").value==1 ) { 
					document.getElementById("excento").checked=true; 
				} else {
					document.getElementById("excento").checked=false; 
				}
				document.getElementById("adescripcion_corta").focus();
			} 
			if ( accion=="ver" ) {
				if ( document.getElementById("campo_excento").value==1 ) { 
					document.getElementById("excento").checked=true; 
				} else {
					document.getElementById("excento").checked=false; 
				}
				document.getElementById("AcboFamilias").disabled=true;				
				document.getElementById("asubfamilias").disabled=true;				
				document.getElementById("subfamilian3").disabled=true;		
				document.getElementById("AcboProveedores1").disabled=true;		
				document.getElementById("acboProveedores2").disabled=true;		
				document.getElementById("cboUbicacion").disabled=true;		
				document.getElementById("aaviso_minimo").disabled=true;		
				document.getElementById("acboEmbalaje").disabled=true;		
				document.getElementById("AcboMoneda").disabled=true;		
				
				document.getElementById("Areferencia").readOnly=true;	
				document.getElementById("adescripcion_corta").readOnly=true;	
				document.getElementById("aobservaciones").readOnly=true;	
				document.getElementById("nstock").readOnly=true;	
				document.getElementById("nstock_minimo").readOnly=true;	
				document.getElementById("xllegar").readOnly=true;	
				document.getElementById("fechallegada").readOnly=true;	
				document.getElementById("nunidades_caja").readOnly=true;	
				document.getElementById("Nprecio_compra").readOnly=true;	
				document.getElementById("fechacompra").readOnly=true;	
				document.getElementById("qprecio_tienda").readOnly=true;	
				document.getElementById("qprecio_almacen").readOnly=true;	
				document.getElementById("qprecio_iva").readOnly=true;	
				document.getElementById("qprecio_pvp").readOnly=true;	
				document.getElementById("qprecio_cata").readOnly=true;	
				document.getElementById("qprecio_cataiva").readOnly=true;	
				document.getElementById("Adescripcion").readOnly=true;	
				document.getElementById("adatos").readOnly=true;	
				document.getElementById("codigobarras").readOnly=true;	
				document.getElementById("fecha").readOnly=true;	
			} 
		}
		
		function actualizaiva(impuesto) {
			var ptienda=document.getElementById("qprecio_tienda").value;	
			var pneto=ptienda;	
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)+((ptienda*impuesto)/100)+((ptienda*impadic)/100);	
			document.getElementById("qprecio_almacen").value=redondear(ptienda, 0);		
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_det").value=redondear(pneto, 2);		
		}
		function actualizasiniva(impuesto) {
			var ptienda=document.getElementById("qprecio_almacen").value;	
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)/(1+(impuesto/100)+(impadic/100));	
			document.getElementById("qprecio_tienda").value=redondear(ptienda, 2);		
			
			var pneto=document.getElementById("qprecio_tienda").value;	
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_det").value=redondear(pneto, 2);		
		}
				
		function actualizaivamayor(impuesto) {
			var ptienda=document.getElementById("qprecio_iva").value;	
			var pneto=ptienda;	
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)+((ptienda*impuesto)/100)+((ptienda*impadic)/100);	
			document.getElementById("qprecio_pvp").value=redondear(ptienda, 0);		
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_may").value=redondear(pneto, 2);		
		}
		function actualizamayorsiniva(impuesto) {
			var ptienda=document.getElementById("qprecio_pvp").value;	
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)/(1+(impuesto/100)+(impadic/100));	
			document.getElementById("qprecio_iva").value=redondear(ptienda, 2);	

			var pneto=document.getElementById("qprecio_iva").value;	
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_may").value=redondear(pneto, 2);		
		}		
		
		function actualizacata(impuesto) {
			var ptienda=document.getElementById("qprecio_cata").value;	
			var pneto=ptienda;	
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)+((ptienda*impuesto)/100)+((ptienda*impadic)/100);	
			document.getElementById("qprecio_cataiva").value=redondear(ptienda, 0);		
			
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_emb").value=redondear(pneto, 2);		
		}
		function actualizacataiva(impuesto) {
			var ptienda=document.getElementById("qprecio_cataiva").value;
			var impadic=document.getElementById("pro_impto").value;	
			ptienda=(ptienda*1)/(1+(impuesto/100)+(impadic/100));	
			document.getElementById("qprecio_cata").value=redondear(ptienda, 2);	
			
			var pneto=document.getElementById("qprecio_cata").value;	
			pneto=(pneto*impadic)/100;	
			document.getElementById("impto_adicio_emb").value=redondear(pneto, 2);		
		}
	
		function redondear(cantidad, decimales) {
			var cantidad = parseFloat(cantidad);
			var decimales = parseFloat(decimales);
			//decimales = (!decimales ? 2 : decimales);
			return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);0
		} 		
		
		function buscastock() {
			var codarticulo=document.getElementById("codarticulo").value;
			var cboUbicacion=document.getElementById("cboUbicacion").value;
			miPopup = window.open("buscarstock.php?cboUbicacion="+cboUbicacion+"&codarticulo="+codarticulo,"frame_datos","width=700,height=80,scrollbars=yes");			
			//miPopup = window.open("buscarstock.php?cboUbicacion="+cboUbicacion+"&codarticulo="+codarticulo,"miwin","width=700,height=80,scrollbars=yes");			
		}		
		
		function buscasubfamilias() {
			var AcboFamilias=document.getElementById("AcboFamilias").value;
			miPopup = window.open("buscarsubfamiliasedit.php?codfamilia="+AcboFamilias,"frame_datos","width=700,height=80,scrollbars=yes");			
		}		
		
		function bsubfamilian3() {
			codsubfamilia=document.getElementById("asubfamilias").value;
			AcboFamilias=document.getElementById("AcboFamilias").value;
			miPopup = window.open("buscarsubfn3.php?codsubfamilia="+codsubfamilia+"&AcboFamilias="+AcboFamilias,"frame_datos","width=700,height=80,scrollbars=yes");			
		}			
		
		function valida_articulo(){
			var Areferencia=document.getElementById("Areferencia").value;
			if (Areferencia!="") {
				miPopup = window.open("comprobararticulo.php?Areferencia="+Areferencia,"frame_datos","width=700,height=80,scrollbars=yes");			
			}
		}		

		function cambia_impto(){
			var impuestoc=document.getElementById("impuestoc").value;
			miPopup = window.open("cambia_impuesto.php?impuestoc="+impuestoc,"frame_datos","width=10,height=80,scrollbars=yes");			
			//miPopup = window.open("cambia_impuesto.php?impuestoc="+impuestoc,"miwin","width=100,height=100,scrollbars=yes");			
		}		
		
		function calcula_pre_det(valoriva) {
			precio_compra=document.getElementById("Nprecio_compra").value;
			margen_detalle=document.getElementById("margen_detalle").value;
			qprecio_almacen = (precio_compra*1) + ( precio_compra * (margen_detalle/100) );
			qprecio_almacen = Math.round( qprecio_almacen );
			document.getElementById("qprecio_tienda").value = qprecio_almacen;
			
			actualizaiva(valoriva);
//			actualizaivamayor(valoriva);
//			actualizacata(valoriva);
		}		
		
		function calcula_pre_may(valoriva) {
			precio_compra=document.getElementById("Nprecio_compra").value;
			margen_mayor=document.getElementById("margen_mayor").value;
			qprecio_pvp = (precio_compra*1) + ( precio_compra * (margen_mayor/100) );
			qprecio_pvp = Math.round( qprecio_pvp );
			document.getElementById("qprecio_iva").value = qprecio_pvp;
			actualizaivamayor(valoriva);
		}		
		
		function calcula_pre_emb(valoriva) {
			precio_compra=document.getElementById("Nprecio_compra").value;
			margen_embalaje=document.getElementById("margen_embalaje").value;
			qprecio_cataiva = (precio_compra*1) + ( precio_compra * (margen_embalaje/100) );
			qprecio_cataiva = Math.round( qprecio_cataiva );
			document.getElementById("qprecio_cata").value = qprecio_cataiva;
			actualizacata(valoriva);
		}		
		
		function calcula_precios(valoriva) {
			precio_compra=document.getElementById("Nprecio_compra").value;

			margen_detalle=document.getElementById("margen_detalle").value;
			margen_mayor=document.getElementById("margen_mayor").value;
			margen_embalaje=document.getElementById("margen_embalaje").value;

			qprecio_almacen = (precio_compra*1) + ( precio_compra * (margen_detalle/100) );
			qprecio_pvp = (precio_compra*1) + ( precio_compra * (margen_mayor/100) );
			qprecio_cataiva = (precio_compra*1) + ( precio_compra * (margen_embalaje/100) );

			qprecio_almacen = Math.round( qprecio_almacen );
			qprecio_pvp = Math.round( qprecio_pvp );
			qprecio_cataiva = Math.round( qprecio_cataiva );
			
			// Precio detalle
			document.getElementById("qprecio_tienda").value = qprecio_almacen;
			// Precio mayor
			document.getElementById("qprecio_iva").value = qprecio_pvp;
			// Precio embalaje
			document.getElementById("qprecio_cata").value = qprecio_cataiva;
			
			actualizaiva(valoriva);
			actualizaivamayor(valoriva);
			actualizacata(valoriva);
		}		
		
		function valartpro(){
			var adescripcion_corta=document.getElementById("adescripcion_corta").value;
			if (adescripcion_corta!="") {
				miPopup = window.open("carticulopro.php?adescripcion_corta="+adescripcion_corta,"frame_datos","width=700,height=80,scrollbars=yes");			
			}
		}			

		function prod_excento() {
			if ( document.getElementById("excento").checked ) { 
				document.getElementById("campo_excento").value=1;
			} else {
				document.getElementById("campo_excento").value=0;
			}
		}	
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">NUEVO PRODUCTO</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR PRODUCTO</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guarda_prod_fm.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="18%" height="35" valign="middle">C&oacute;digo del Producto</td>
									<td width="3%">&nbsp;</td>
									<td width="33%">
										<input onKeyUp="valida_articulo();" name="Areferencia" id="Areferencia" <?php if($accion == "modificar") echo "readonly"?> value="<?php echo $Areferencia?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td align="left" valign="middle">&nbsp;</td>
									<td colspan="2" align="left" valign="bottom">&nbsp;</td>
								</tr>
								<tr>
									<td>Codigo Producto Proveedor</td>
									<td>&nbsp;</td>
									<td><input <?php if ($accion=="alta") { echo 'onkeyup="valartpro();"'; } ?> NAME="adescripcion_corta" id="adescripcion_corta" value="<?php echo $adescripcion_corta?>" type="text" class="cajaGrande"  maxlength="30" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="5%" align="left" valign="top">&nbsp;</td>
									<td width="10%" align="left" valign="middle">Fecha de alta :</td>
									<td width="31%" align="left" valign="middle"><input name="fecha" type="text" value='<?php echo date('d/m/Y');?>' class="cajaPequena" id="fecha" size="10" maxlength="10" readonly>
									<img src="../img/calendario.png" name="Image1" width="16" height="16" border="0" align="absmiddle" id="Image1" onMouseOver="this.style.cursor='pointer'" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
											}
										);
									</script>
									</td>
								</tr>
								<tr>
									<td width="18%">Codigo Original</td>
									<td>&nbsp;</td>
									<td>
										<textarea name="aobservaciones" cols="28" rows="2" id="aobservaciones" class="areaTexto" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<?php echo $aobservaciones?>
										</textarea>
									</td>
									<td width="5%" align="left" valign="middle">&nbsp;</td>
									<td align="left" valign="middle">&nbsp;</td>
									<td align="left" valign="middle"></td>
								</tr>						
								<?php
								$query_familias="SELECT * FROM familias WHERE borrado=0 ORDER BY codfamilia ASC";
								$res_familias=mysql_query($query_familias);
								$contador=0;
								if ($accion=="alta") { $AcboFamilias=mysql_result($res_familias,0,"codfamilia"); }	
								$query_familias="SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC";
								$res_familias=mysql_query($query_familias);						
								?>
								<tr>
									<td width="18%">Familia</td>
									<td>&nbsp;</td>
									<td><select id="AcboFamilias" name="AcboFamilias" class="cajaGrande" onChange="buscasubfamilias()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una Familia</option>
											<?php
												while ($contador < mysql_num_rows($res_familias)) { ?>
													<option value="<?php echo mysql_result($res_familias,$contador,"codfamilia")?>" <?php if(mysql_result($res_familias,$contador,"codfamilia") == $AcboFamilias) echo "selected"; ?> ><?php echo mysql_result($res_familias,$contador,"nombre")?></option>
													<? $contador++;
												} ?>				
										</select>
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a> 
									</td>
									<td width="5%" align="left" valign="top">&nbsp;</td>
									<td colspan="2" rowspan="8" align="left" valign="bottom"><img id="fotoproducto" src="../fotos/<? echo $imagen?>" width="210" height="200px" border="1"></td>
								</tr>
								<tr>
									<td width="18%">Sub Familia</td>
									<td>&nbsp;</td>
									<td><select id="asubfamilias" name="asubfamilias" class="cajaGrande" onChange="bsubfamilian3()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una Sub familia</option>
											<?php
											if ($AcboFamilias>0) {
												$query_familias="SELECT * FROM subfamilias WHERE codfamilia='$AcboFamilias' AND borrado=0";
												$res_subfamilias=mysql_query($query_familias);
												$contador=0;									
												while ($contador < mysql_num_rows($res_subfamilias)) { ?>
													<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>" <?php if ( mysql_result($res_subfamilias,$contador,"codsubfamilia")==$asubfamilias) echo selected?> > <?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
													<? $contador++;
												} 
											}?>		
										</select>
									</td>
									<td width="5%" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>Sub Familia N3</td>
								  <td>&nbsp;</td>
								  <td><select id="subfamilian3" name="subfamilian3" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								    <option value="0">Seleccione una Sub familia</option>
								    <?php
											if ( $AcboFamilias>0 && $asubfamilias>0 ) {
												$query_familias="SELECT * FROM familia_n3 WHERE  codfamilia=$AcboFamilias AND codsubfamilia=$asubfamilias AND borrado=0";
												$res_subfamilias=mysql_query($query_familias);
												$contador=0;									
												while ($contador < mysql_num_rows($res_subfamilias)) { ?>
								    <option value="<?php echo mysql_result($res_subfamilias,$contador,"cod_familia_n3")?>" <?php if ( mysql_result($res_subfamilias,$contador,"cod_familia_n3")==$subfamilia3) echo selected?> > <?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
								    <? $contador++;
												} 
											}?>
							      </select></td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
									<td>Proveedor 1</td>
									<?php
									$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY codproveedor ASC";
									$res_proveedores=mysql_query($query_proveedores);
									$contador=0;
									if ($accion=="alta") { 
										//$AcboProveedores1=mysql_result($res_proveedores,0,"codproveedor"); 
										//$acboProveedores2=mysql_result($res_proveedores,0,"codproveedor");
									}
									$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
									$res_proveedores=mysql_query($query_proveedores);						
									?>									
									<td>&nbsp;</td>
									<td><select onChange="buscamonedas('p')" id="AcboProveedores1" name="AcboProveedores1" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione Proveedor 1</option>
											<?php
												while ($contador < mysql_num_rows($res_proveedores)) { ?>
													<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" <?php if(mysql_result($res_proveedores,$contador,"codproveedor") == $AcboProveedores1) echo "selected"; ?> ><?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
													<? $contador++;
												} ?>				
										</select>
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td width="5%" align="left" valign="top">&nbsp;</td>
								</tr>
								<?php $contador=0; ?>
								<tr>
									<td>Proveedor 2</td>
									<td>&nbsp;</td>
									<td><select id="acboProveedores2" name="acboProveedores2" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione Proveedor 2</option>
											<?php
												while ($contador < mysql_num_rows($res_proveedores)) { ?>
													<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" <?php if(mysql_result($res_proveedores,$contador,"codproveedor") == $acboProveedores2) echo "selected"; ?> ><?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
													<? $contador++;
												} ?>				
										</select>
									</td>
									<td width="5%" align="left" valign="middle">&nbsp;</td>
								</tr>						
								<?php
								$query_ubicacion="SELECT codubicacion,nombre FROM ubicaciones WHERE borrado=0 ORDER BY codubicacion ASC";
								$res_ubicacion=mysql_query($query_ubicacion);
								if ($accion=="alta") { $cboUbicacion=mysql_result($res_ubicacion,0,"codubicacion"); }
								$query_ubicacion="SELECT codubicacion,nombre FROM ubicaciones WHERE borrado=0 ORDER BY nombre ASC";
								$res_ubicacion=mysql_query($query_ubicacion);						
								?>
								<tr>
									<td>Ubicaci&oacute;n</td>
									<td>&nbsp;</td>
									<td><select id="cboUbicacion" name="cboUbicacion" onChange="buscastock()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<?php
											$contador=0;
											while ( $contador < mysql_num_rows($res_ubicacion) ) { ?>
													<option value="<?php echo mysql_result($res_ubicacion,$contador,"codubicacion")?>"  <?php if(mysql_result($res_ubicacion,$contador,"codubicacion") == '$cboUbicacion') { echo 'selected'; } ?>  ><?php echo mysql_result($res_ubicacion,$contador,"nombre")?></option>
													<? $contador++;
											} ?>				
										</select>
									</td>
									<td width="5%" align="left" valign="bottom">&nbsp;</td>
								</tr>
								<tr>
									<?php
									$nstock=0;
									if ($accion<>"alta") {
										/*
										SELECT codproducto, stock_productos.codubicacion, sum(cantidad) as cant, ubicaciones.nombre
										FROM stock_productos
										LEFT JOIN ubicaciones ON stock_productos.codubicacion=ubicaciones.codubicacion
										WHERE stock_productos.codproducto=$codarticulo 
										GROUP BY codproducto										
										*/
										$stock_ubicacion =" SELECT stock_productos.codproducto, stock_productos.codubicacion, sum(cantidad) as cant, ubicaciones.nombre";
										$stock_ubicacion.=" FROM stock_productos";
										$stock_ubicacion.=" LEFT JOIN ubicaciones ON stock_productos.codubicacion=ubicaciones.codubicacion";
										$stock_ubicacion.=" WHERE stock_productos.codproducto='$codarticulo' ";
										$stock_ubicacion.=" GROUP BY codproducto";
										$res_stock=mysql_query($stock_ubicacion);
										if ( 0 < mysql_num_rows($res_stock)) { 
											$nstock=mysql_result($res_stock,0,"cant");
										}
									}	
									?>						
									<td>Unidades en Stock</td>
									<td>&nbsp;</td>
									<td><input NAME="nstock" value="<?php echo $nstock?>" type="text" class="cajaGrande" id="nstock" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
									<td>Stock M&iacute;nimo</td>
									<td>&nbsp;</td>
									<td>
										<input NAME="nstock_minimo" value="<?php echo $nstock_minimo?>" type="text" class="cajaGrande" id="nstock_minimo" size="8" maxlength="8" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="bottom">&nbsp;</td>
								</tr>
								<tr>
									<td>COMBO DE PRODUCTOS</td>
									<td>&nbsp;</td>
									<td>
										<select name="xllegar" id="xllegar" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0" <?php if( $xllegar == 0 ) echo "selected"; ?> >0</option>
											<option value="1" <?php if( $xllegar == 1 ) echo "selected"; ?> >1</option>
										</select>
									</td>
									<td align="left" valign="bottom">&nbsp;</td>
									<td colspan="2" align="left" valign="bottom">
										<? if ( $accion!="ver" ) { ?>
											<img src="../img/Cambiarimagen.jpg" alt="Cargar Imagen" width="210" height="25" border="1" onClick="abreVentana()" onMouseOver="style.cursor=cursor">
										<? } ?>
									</td>
								</tr>
								<tr>
									<td>Fecha llegada estimada</td>
									<td>&nbsp;</td>
									<td valign="middle"><input NAME="fechallegada" type="text" value='<?php echo $fechallegada;?>' class="cajaPequena" id="fechallegada" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image2" width="16" height="16" border="0" align="absmiddle" id="Image2" onMouseOver="this.style.cursor='pointer'" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fechallegada",
											ifFormat   : "%d/%m/%Y",
											button     : "Image2"
											}
										);
									</script></td>
									<td align="left" valign="top">&nbsp;</td>
									<td colspan="2" align="left" valign="top">&nbsp;</td>
								</tr>						
								<tr>
									<td>Aviso Stock m&iacute;nimo</td>
									<td>&nbsp;</td>
									<td>
										<select name="aaviso_minimo" id="aaviso_minimo" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0" <?php if( $aaviso_minimo == 0 ) echo "selected"; ?> >NO</option>
											<option value="1" <?php if( $aaviso_minimo == 1 ) echo "selected"; ?> >SI</option>
										</select>
									</td>
									<td align="left" valign="bottom">&nbsp;</td>
									<td colspan="2" align="left" valign="bottom">
										<input name="codigobarras" type="text" id="codigobarras" size="15" maxlength="13" value="<?php echo $codigobarras?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
								</tr>
								<?php
									$query_embalaje="SELECT codembalaje,nombre FROM embalajes WHERE borrado=0 ORDER BY nombre ASC";
									$res_embalaje=mysql_query($query_embalaje);
									$contador=0;
								?>
								<tr>
									<td>Unidades de medida</td>
									<td>&nbsp;</td>
									<td>
										<select id="acboEmbalaje" name="acboEmbalaje" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una unidad</option>
											<?php
											while ($contador < mysql_num_rows($res_embalaje)) { ?>
												<option value="<?php echo mysql_result($res_embalaje,$contador,"codembalaje")?>" <?php if(mysql_result($res_embalaje,$contador,"codembalaje") == $acboEmbalaje) echo "selected"; ?> ><?php echo mysql_result($res_embalaje,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
									<td align="left" valign="top">&nbsp;</td>
									<td colspan="2" align="left" valign="bottom">Codigo de Barras (EAN-13):</td>
								</tr>
								<tr>
									<td>Unidades por Embalaje</td>
									<td>&nbsp;</td>
									<td><input NAME="nunidades_caja" type="text" value="<?php echo $nunidades_caja?>" class="cajaGrande" id="nunidades_caja" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td align="left" valign="top">&nbsp;</td>
									<td colspan="2" rowspan="3" align="left" valign="top"><img id="imagencodigo" src="<?php echo '../barcode/barcode.php?encode=EAN-13&bdata='.$codigobarras.'&height=50&scale=2&bgcolor=%23FFFFEC&color=%23333366&type=jpg'?>" ></td>
								</tr>
								<tr>
									<td>Moneda última compra</td>
									<td>&nbsp;</td>
									<td>
										<select NAME="AcboMoneda" onChange="buscamonedas('m')" id="AcboMoneda" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione la Moneda de Origen</option>
											<?php  
											$query_monedas="SELECT * FROM monedas WHERE borrado=0 ORDER BY codmoneda ASC";
											$res_monedas=mysql_query($query_monedas);
											if ($accion=="alta") { $AcboMoneda=mysql_result($res_monedas,0,"codmoneda"); }								
											$query_monedas="SELECT * FROM monedas WHERE borrado=0 ORDER BY nombremoneda ASC";
											$res_monedas=mysql_query($query_monedas);									
											$contador=0;
											while ($contador < mysql_num_rows($res_monedas)) { ?>
												<option value="<?php echo mysql_result($res_monedas,$contador,"codmoneda")?>" <?php if(mysql_result($res_monedas,$contador,"codmoneda") == $AcboMoneda) echo "selected"; ?> ><?php echo mysql_result($res_monedas,$contador,"nombremoneda") ?></option>
												<? $contador++;
											} ?>	
										</select>
									</td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>						
								
								<tr>
									<td>Precio última compra (Neto)</td>
									<td align="right" valign="middle">
										<input readonly name="monedacompra" type="text" value="<?php echo $monedacompra?>" id="monedacompra" size="2" maxlength="2" >
									</td>
									<td valign="middle">
										<input NAME="Nprecio_compra" onKeyUp="calcula_precios(<?php echo $ivaimp ?>);" type="text" value="<?php echo $Nprecio_compra?>" class="cajaPequena" id="Nprecio_compra" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
										Fecha de compra 
										<input NAME="fechacompra" type="text" value='<?php echo implota($fechacompra);?>' class="cajaPequena" id="fechacompra" size="10" maxlength="10" readonly>
									</td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>Impuesto adicional</td>
								  <td align="right">&nbsp;</td>
								  <td>
										<?php
											$query_embalaje="SELECT * FROM articulos_imptos ORDER BY referencia ASC";
											$res_imptos=mysql_query($query_embalaje);
											$contador=0; $nomimpto=''; $pro_impto=0;
										?>
										<select OnChange="cambia_impto();" id="impuestoc" name="impuestoc" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione Impuesto</option>
											<?php
											while ($contador < mysql_num_rows($res_imptos)) { ?>
												<option value="<?php echo mysql_result($res_imptos,$contador,"cod_sii")?>" <?php if(mysql_result($res_imptos,$contador,"cod_sii") == $impuestoc) { echo "selected"; $nomimpto=mysql_result($res_imptos,$contador,"referencia"); $pro_impto=mysql_result($res_imptos,$contador,"porcentaje"); } ?> ><?php echo "(".mysql_result($res_imptos,$contador,"referencia").") - ".mysql_result($res_imptos,$contador,"descripcion")." - (%".mysql_result($res_imptos,$contador,"porcentaje").")"?></option>
												<? $contador++;
											} ?>				
										</select>
								  </td>
								  <td colspan="3" rowspan="13" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td>Producto excento de IVA</td>
									<td align="right">&nbsp;</td>
									<td align="left" valign="middle">
										<input type="checkbox" OnChange="prod_excento();" name="excento" id="excento">
									</td>
								</tr>
								<tr>
									<td>Precio al detalle</td>
									<td align="right"><?php echo $simbolomoneda ?></td>
									<td colspan="3" >
										<input onKeyUp="actualizaiva(<?php echo $ivaimp ?>)" NAME="qprecio_tienda" type="text" value="<?php echo $qprecio_tienda?>"  class="cajaPequena" id="qprecio_tienda" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<?php echo $ivaimp ?> % IVA
										<input onKeyUp="actualizasiniva(<?php echo $ivaimp ?>)" NAME="qprecio_almacen" type="text" value="<?php echo $qprecio_almacen?>"  class="cajaPequena" id="qprecio_almacen" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" > 

										% IMP.ADIC
										<input readonly name="impto_adicio_det" type="text" value="<?php echo $impto_adicio_det;?>"  class="cajaPequena" id="impto_adicio_det" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >

										% Margen 
									    <input onKeyUp="calcula_pre_det(<?php echo $ivaimp ?>);" NAME="margen_detalle" type="text" value="<?php echo $margen_detalle?>"  class="fuente8" id="margen_detalle" size="3" maxlength="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>	
								</tr>
								<tr>
									<td>Precio al Mayor</td>
									<td align="right"><?php echo $simbolomoneda ?></td>
									<td colspan="3" >
										<input onKeyUp="actualizaivamayor(<?php echo $ivaimp ?>)" name="qprecio_iva" type="text" value="<?php echo $qprecio_iva?>" class="cajaPequena" id="qprecio_iva" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<?php echo $ivaimp ?> % IVA
										<input onKeyUp="actualizamayorsiniva(<?php echo $ivaimp ?>)" name="qprecio_pvp" type="text" value="<?php echo $qprecio_pvp?>"  class="cajaPequena" id="qprecio_pvp" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										
										% IMP.ADIC
										<input readonly name="impto_adicio_may" type="text" value="<?php echo $impto_adicio_may;?>"  class="cajaPequena" id="impto_adicio_may" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										
										% Margen
                                        <input onKeyUp="calcula_pre_may(<?php echo $ivaimp ?>);" NAME="margen_mayor" type="text" value="<?php echo $margen_mayor?>"  class="fuente8" id="margen_mayor" size="3" maxlength="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Precio por Embalaje</td>
									<td align="right"><?php echo $simbolomoneda ?></td>
									<td colspan="3" >
									<input onKeyUp="actualizacata(<?php echo $ivaimp ?>)" name="qprecio_cata" type="text" value="<?php echo $qprecio_cata?>" class="cajaPequena" id="qprecio_cata" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									  <?php echo $ivaimp ?> % IVA
									  <input onKeyUp="actualizacataiva(<?php echo $ivaimp ?>)" name="qprecio_cataiva" type="text" value="<?php echo $qprecio_cataiva?>"  class="cajaPequena" id="qprecio_cataiva" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									  
									  % IMP.ADIC
									  <input readonly name="impto_adicio_emb" type="text" value="<?php echo $impto_adicio_emb;?>"  class="cajaPequena" id="impto_adicio_emb" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									  
									  % Margen
                                      <input onKeyUp="calcula_pre_emb(<?php echo $ivaimp ?>);" NAME="margen_embalaje" type="text" value="<?php echo $margen_embalaje?>"  class="fuente8" id="margen_embalaje" size="3" maxlength="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td valign="top">Descripci&oacute;n :</td>
									<td>&nbsp;</td>
									<td rowspan="3" valign="bottom">
										<textarea name="Adescripcion" cols="28" rows="4" id="Adescripcion" class="areaTexto" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<?php echo $Adescripcion;?>
										</textarea>
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td valign="top">Datos del Producto :</td>
									<td>&nbsp;</td>
									<td rowspan="3" valign="bottom">
										<textarea name="adatos" cols="28" rows="4" id="adatos" class="areaTexto" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<?php echo $adatos?>
										</textarea>
									</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>Calculo de equivalencia (m2,Kg,etc)</td>
								  <td>&nbsp;</td>
								  <td><input NAME="calculo" value="<?php echo $calculo?>" type="number" class="cajaGrande" id="calculo" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td></td>
								  <td colspan="2" align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
									<td width="18%">&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td></td>
									<td colspan="2" align="left" valign="top">&nbsp;</td>
								</tr>
								<input NAME="codarticulo" type="hidden" id="codarticulo" value="<?php echo $codarticulo?>">						
								<input NAME="imagen" type="hidden" id="imagen" value="<?php echo $imagen?>">	
							</table>
						</div>
						<div id="botonBusqueda">
							<? if ( $accion!="ver" ) { ?>
								<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayenvia();" border="1" onMouseOver="style.cursor=cursor">
							<? } ?>
							<img src="../img/botonvolver.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $referencia ?>" type="hidden">
							<input id="desde_compras" name="desde_compras" value="<?php echo $desde_compras ?>" type="hidden">
							<input id="campo_excento" name="campo_excento" value="<?php echo $excento ?>" type="hidden">
							<input id="pro_impto" name="pro_impto" value="<?php echo $pro_impto ?>" type="hidden">
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
