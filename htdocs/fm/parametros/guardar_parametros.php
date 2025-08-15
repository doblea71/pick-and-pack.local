<?php 
include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

$accion=$_POST["accion"];
if ($accion="alta") {

$numeronotac=valida_caracteres($_POST["Anumeronotac"]);
$numnota=valida_caracteres($_POST["Anumnota"]);

$numeroguia=valida_caracteres($_POST["Anumeroguia"]);
$inicionumeroguia=valida_caracteres($_POST["Anumguia"]);


$numeracion=valida_caracteres($_POST["Anumeracion"]);
$numfact=valida_caracteres($_POST["Anumfact"]);
$fondoguia=valida_caracteres($_POST["Afondoguia"]);
$ivaimponible=valida_caracteres($_POST["Aivaimp"]);
$filasdetallefactura=valida_caracteres($_POST["Afilasdetalle"]);
$simbolomoneda=valida_caracteres($_POST["Asimbolomoneda"]);
$ivacompra=valida_caracteres($_POST["Aivacompra"]);
$rutempresa=valida_caracteres($_POST["Arutempresa"]);
$codigomoneda=valida_caracteres($_POST["Acodigomoneda"]);
$fonos=valida_caracteres($_POST["Afono"]);
$imagenguia=valida_caracteres($_POST["Aimagenguia"]);
$comuna=valida_caracteres($_POST["Acomuna"]);
$nombremoneda=valida_caracteres($_POST["Anombremoneda"]);
$numerofiscal=valida_caracteres($_POST["Anumerofiscal"]);
$ciudadactual=valida_caracteres($_POST["Aciudad"]);
$nombreempresa=valida_caracteres($_POST["Anombreempresa"]);
$giro=valida_caracteres($_POST["Agiro"]);
$direccion=valida_caracteres($_POST["Adireccion"]);
$giro2=valida_caracteres($_POST["Agiro2"]);
$resolucionsii=valida_caracteres($_POST["Aresolucionsii"]);
$fondofac=valida_caracteres($_POST["Afondofacturaq"]);
$cprecios=valida_caracteres($_POST["cprecios"]);
$Avalrut=valida_caracteres($_POST["Avalrut"]);
$editprecio=valida_caracteres($_POST["editprecio"]);
$editdescuento=valida_caracteres($_POST["editdescuento"]);
$nombrerut=valida_caracteres($_POST["nombrerut"]);
$clientemostrador=valida_caracteres($_POST["clientemostrador"]);
$layoutfactura=valida_caracteres($_POST["layoutfactura"]);
$layoutnotac=valida_caracteres($_POST["layoutnotac"]);
$catcliente=$_POST["catcliente"];
$codformapago=$_POST["formapagoc"];

$query_actpar="UPDATE parametros SET layoutnotac='$layoutnotac', numeronotac='$numeronotac',
inicionumeronc='$numnota', numeracionfactura='$numeracion', setnumfac='$numfact', fondofac='$fondofac',
fondoguia='$fondoguia', imagenguia='$imagenguia', filasdetallefactura='$filasdetallefactura',
ivaimp='$ivaimponible', ivacompra='$ivacompra', nombremoneda='$nombremoneda', simbolomoneda='$simbolomoneda',
codigomoneda='$codigomoneda', nomempresa='$nombreempresa', giro='$giro', fonos='$fonos', direccion='$direccion',
comuna='$comuna', ciudadactual='$ciudadactual', numerofiscal='$numerofiscal', resolucionsii='$resolucionsii',
rutempresa='$rutempresa', giro2='$giro2', cprecios='$cprecios', Avalrut='$Avalrut' , editprecio='$editprecio',
editdescuento='$editdescuento', nombrerut='$nombrerut', clientemostrador='$clientemostrador',
layoutfactura='$layoutfactura', inicionumeroguia='$inicionumeroguia', numeroguia='$numeroguia', layoutguia='$layoutguia',
catxmayor='$catcliente', codformapago='$codformapago'";

$rs_queryactpar=mysql_query($query_actpar);

$query_mostrar="SELECT * FROM parametros";
$rs_mostrar=mysql_query($query_mostrar);
$numeronotac=mysql_result($rs_mostrar,0,"numeronotac");
$numnota=mysql_result($rs_mostrar,0,"inicionumeronc");
$numeracion=mysql_result($rs_mostrar,0,"numeracionfactura");
$numfact=mysql_result($rs_mostrar,0,"setnumfac");
$fondofac=mysql_result($rs_mostrar,0,"fondofac");
$fondoguia=mysql_result($rs_mostrar,0,"fondoguia");
$imagenguia=mysql_result($rs_mostrar,0,"imagenguia");
$filasdetallefactura=mysql_result($rs_mostrar,0,"filasdetallefactura");
$ivaimponible=mysql_result($rs_mostrar,0,"ivaimp");
$ivacompra=mysql_result($rs_mostrar,0,"ivacompra");
$nombremoneda=mysql_result($rs_mostrar,0,"nombremoneda");
$simbolomoneda=mysql_result($rs_mostrar,0,"simbolomoneda");
$codigomoneda=mysql_result($rs_mostrar,0,"codigomoneda");
$nombreempresa=mysql_result($rs_mostrar,0,"nomempresa");
$giro=mysql_result($rs_mostrar,0,"giro");
$fonos=mysql_result($rs_mostrar,0,"fonos");
$direccion=mysql_result($rs_mostrar,0,"direccion");
$comuna=mysql_result($rs_mostrar,0,"comuna");
$ciudadactual=mysql_result($rs_mostrar,0,"ciudadactual");
$numerofiscal=mysql_result($rs_mostrar,0,"numerofiscal");
$resolucionsii=mysql_result($rs_mostrar,0,"resolucionsii");
$rutempresa=mysql_result($rs_mostrar,0,"rutempresa");
$giro2=mysql_result($rs_mostrar,0,"giro2");
$cprecios=mysql_result($rs_mostrar,0,"cprecios");
$Avalrut=mysql_result($rs_mostrar,0,"Avalrut");
$editprecio=mysql_result($rs_mostrar,0,"editprecio");
$editdescuento=mysql_result($rs_mostrar,0,"editdescuento");
$nombrerut=mysql_result($rs_mostrar,0,"nombrerut");
$clientemostrador=mysql_result($rs_mostrar,0,"clientemostrador");
$layoutfactura=mysql_result($rs_mostrar,0,"layoutfactura");
$layoutnotac=mysql_result($rs_mostrar,0,"layoutnotac");
$numeroguia=mysql_result($rs_mostrar,0,"numeroguia");
$catcliente=mysql_result($rs_mostrar,0,"catxmayor");
$codformapago=mysql_result($rs_mostrar,0,"codformapago");

}

?>
<html>
	<head>
		<title>Parametros del sistema</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
		function cancelar() {
			location.href="index.php";
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function volver() {
			document.getElementById("formulario").submit();
		}
        
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">LOS PARAMETROS DEL SISTEMA FUERON GUARDADOS CORRECTAMENTE</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="parametros_sistema.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="16%">Num. Nota C.</td>
							<td width="30%"><? echo $numeronotac ?></td>
							<td width="18%">Set Num. Nota C.</td>
							<td width="30%"><? echo $numnota ?></td>
						</tr>
					
						<tr>
							<td width="16%">Num. Factura</td>
							<td width="30%"><? echo $numeracion ?></td>
							<td width="18%">Set Num. Factura</td>
							<td width="30%"><? echo $numfact ?></td>
						</tr>
						
						<tr>
							<td>Fondo Guia</td>
							<td><? echo $fondoguia ?></td>
							<td>Fondo Factura</td>
							<td><? echo $fondofac ?></td>
					    </tr>					
						
						<tr>
							<td>Iva Imponible</td>
							<td><? echo $ivaimponible ?> %</td>

							<td>Filas Det. Factura</td>
							<td><? echo $filasdetallefactura ?></td>
					    </tr>
						<tr>
							<td>Simb. Moneda</td>
							<td><? echo $simbolomoneda ?></td>
							<td>Iva Compra</td>
							<td><? echo $ivacompra ?> %</td>

					    </tr>
						<tr>
							<td>RUT Empresa</td>
							<td><? echo $rutempresa ?></td>
							<td>Cod. Moneda</td>
							<td><? echo $codigomoneda ?></td>
					    </tr>
						<tr>
							<td>Telefono</td>
							<td><? echo $fonos ?></td>
							<td>Imagen Guia</td>
							<td><? echo $imagenguia ?></td>
						</tr>
						<tr>
							<td>Comuna</td>
							<td><? echo $comuna ?></td>
							<td>Nombre Moneda</td>
							<td><? echo $nombremoneda ?></td>
					    </tr>
						<tr>
							<td>Num. Fiscal</td>
							<td><? echo $numerofiscal ?></td>
							<td>Ciudad</td>
							<td><? echo $ciudadactual ?></td>
					    </tr>
						<tr>
							<td>Empresa</td>
							<td><? echo $nombreempresa ?></td>
					    	<td>Layout Nota Credito</td>
							<td><? echo $layoutnotac ?></td>
					    </tr>
						<tr>
							<td>Giro</td>
							<td><? echo $giro ?></td>
							<td>Direccion</td>
							<td><? echo $direccion ?></td>
					    </tr>
						
						<tr>
							<td>Giro 2</td>
							<td><? echo $giro2 ?></td>
							<td>Resolucion SII</td>
							<td><? echo $resolucionsii ?></td>
					    </tr>
						
						<tr>
							<td>Calculo Automatico Precios</td>
							<td><? echo $cprecios ?></td>
							<td>Validacion del RUT</td>
							<td><? echo $Avalrut ?></td>
					    </tr>						

						<tr>
							<td>Editar Precios ?</td>
							<td><? echo $editprecio ?></td>
							<td>Editar Descuentos ?</td>
							<td><? echo $editdescuento ?></td>
					    </tr>					
						<?php
						if ($clientemostrador<>0 ) {
							$query_pais="SELECT * FROM clientes WHERE borrado=0 and codcliente='$clientemostrador'";
							$res_pais=mysql_query($query_pais);
							$nomclie=mysql_result($res_pais,$contador,"nombre");
						} else {
							$nomclie="Seleccione un Cliente";
						}
						?>
						<tr>
							<td>Nombre Codigo Cliente</td>
							<td><? echo $nombrerut ?></td>
							<td>Cliente Mostrador Default</td>							
							<td><? echo $nomclie ?></td>							
					    </tr>								
						<tr>
							<td>Layout Factura Venta</td>
							<td><? echo $layoutfactura ?></td>
					    </tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonvolver.jpg" width="85" height="22" onClick="volver()" border="1" onMouseOver="style.cursor=cursor">
					<input id="codpostal" type="hidden" class="cajaPequena" NAME="acodpostal" maxlength="5">
					<input NAME="alocalidad" type="hidden" class="cajaGrande" id="localidad" size="35" maxlength="35">
			  </div>
			  </form>
			  </div>
		  </div>
		</div>
	</body>
</html>
