<?php
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("../funciones/trae_parametros.php");
	include ("Numbers/Words.php");	

	$tamanoletra=param( 'letraboleta', 'valor' );
	if ( $tamanoletra=='' ) {
		$tamanoletra=8;			
	}		
	
	$bordetablas=0;
	
	$FilasDetalleFactura=param( 'FilasDetalleFactura', 'valor' );
	if ( $FilasDetalleFactura=='' ) {
		$FilasDetalleFactura=15;			
	}		
	
	//======================================
	//   	SE BUSCA PARAMETROS
	//======================================
	$busqueda =" SELECT * FROM dibuja_factura Where doc='facturahtml'";

	$rs_comprobar=mysql_query($busqueda);
	$contador=0;
	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='alto_pag' ) { 
			$alto_pag = mysql_result($rs_comprobar,$contador,"x");			
		}	
		if ( $campo=='ancho_pag' ) { 
			$ancho_pag = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='linea1' ) { 
			$linea1 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='linea2' ) { 
			$linea2 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='linea4' ) { 
			$linea4 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='nfactura' ) { 
			$nfactura = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dia' ) { 
			$dia = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mes' ) { 
			$mes = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='ano' ) { 
			$ano = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp1' ) { 
			$camp1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp2' ) { 
			$camp2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp3' ) { 
			$camp3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='margeni' ) { 
			$margeni = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='cantidad' ) { 
			$cantidad = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='codigo' ) { 
			$codigo = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='descripcion' ) { 
			$descripcion = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='precio' ) { 
			$precio = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dcto' ) { 
			$dcto = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='total' ) { 
			$total = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='margend' ) { 
			$margend = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='campo1' ) { 
			$campo1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo2' ) { 
			$campo2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo3' ) { 
			$campo3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo4' ) { 
			$campo4 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo5' ) { 
			$campo5 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo6' ) { 
			$campo6 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo7' ) { 
			$campo7 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo8' ) { 
			$campo8 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo9' ) { 
			$campo9 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo10' ) { 
			$campo10 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo11' ) { 
			$campo11 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo12' ) { 
			$campo12 = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='margi' ) { 
			$margi = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='lineast1' ) { 
			$lineast1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dctotot' ) { 
			$dctotot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='subtt2' ) { 
			$subtt2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='ivatot' ) { 
			$ivatot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='tottot' ) { 
			$tottot = mysql_result($rs_comprobar,$contador,"x");			
		}		
	
		if ( $campo=='maritot' ) { 
			$maritot = mysql_result($rs_comprobar,$contador,"x");			
		}		
	
		if ( $campo=='margpali' ) { 
			$margpali = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='margpal2i' ) { 
			$margpal2i = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='altopal' ) { 
			$altopal = mysql_result($rs_comprobar,$contador,"y");			
		}		
		
		if ( $campo=='altopal2' ) { 
			$altopal2 = mysql_result($rs_comprobar,$contador,"y");			
		}	

		if ( $campo=='totpal1' ) { 
			$totpal1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal2' ) { 
			$totpal2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal3' ) { 
			$totpal3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal4' ) { 
			$totpal4 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal5' ) { 
			$totpal5 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal6' ) { 
			$totpal6 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal7' ) { 
			$totpal7 = mysql_result($rs_comprobar,$contador,"x");			
		}		

		if ( $campo=='altocabec1' ) { 
			$altocabec1 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec2' ) { 
			$altocabec2 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec3' ) { 
			$altocabec3 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec4' ) { 
			$altocabec4 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		
		if ( $campo=='maritot' ) { 
			$maritot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col2tot' ) { 
			$col2tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col3tot' ) { 
			$col3tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col4tot' ) { 
			$col4tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col5tot' ) { 
			$col5tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		$contador=$contador+1;
	}	

	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];

	if ( $codfactura < 0 ) {
		// SACA LA PRIMERA FACTURA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select * from facturas, clientes where facturas.codcliente=clientes.codcliente and facturas.borrado=0 ORDER by facturas.codfactura DESC";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$codfactura=$lafila["codfactura"];		
	} else {
		$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
	}

	if ( 0 < mysql_num_rows($resultado) ) {

		//======================================
		//   	SE GENERA NUMERO DE FACTURA
		//======================================
		$numera=$_GET["numera"];	
		$numera='SI';	
		$numerofactura=$lafila["numfacturaimpresa"];	
		$boleta=$lafila["boleta"];			
		
		if ( $numerofactura==0 and $numera=="SI" and $boleta==0 ) {
		
			$fechanum=date("Y-m-d");	
			$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
			$rs_numfac=mysql_query($query_numfac);
			$numerofactura=mysql_insert_id();	

			$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura', estado=4 WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);
			
			if ( $setnumfac==1 ) {
				$setnumfac=0;
				$sel_renum="UPDATE facturas SET numfacturaimpresa='$numeracionfactura' WHERE codfactura='$codfactura'";
				$rs_renum=mysql_query($sel_renum);

				$sel_renum="TRUNCATE numerofacturas";
				$rs_renum=mysql_query($sel_renum);

				$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('$numeracionfactura', '$fechanum', '$codfactura' )";					
				$rs_numfac=mysql_query($query_numfac);			
				
				$sel_renum="UPDATE parametros SET setnumfac=0 WHERE indice=1";
				$rs_renum=mysql_query($sel_renum);
				$numerofactura=$numeracionfactura;
			}
			
		}
		if ( $numerofactura==0 ) {  $numerofactura=''; } 
		
		//===========================================
		//      OBTIENE FECHA
		//===========================================	
		$fecha = implota($lafila["fecha"]);
		$dia1=substr($fecha,0,2);
		$mes1=substr($fecha,3,2);
		$mes1=mes($mes1);
		$ano1=substr($fecha,6,4);	

		//===========================================
		//      IMPRIME DIRECCION
		//===========================================	
		$codcliente=$lafila["codcliente"];
		$coddireccion=$lafila["coddir"];
		$girocliente=$lafila["girocliente"];			

		$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
		$rs_dir=mysql_query($sel_direccion);
		$direccion=mysql_result($rs_dir,0,"direccion");
		$provincia=mysql_result($rs_dir,0,"dircodprovincia");
		$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
		$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
		$dirtelefono=mysql_result($rs_dir,0,"dirtelefono");
		$dirmovil=mysql_result($rs_dir,0,"dirmovil");
		
		//===========================================
		//      IMPRIME FORMA DE PAGO
		//===========================================	
		$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
		$consulta="select * from formapago where codformapago='$codfpago'";
		$query2=mysql_query($consulta);
		$row2=mysql_fetch_array($query2);
	
	} else {
		echo "No existe la factura indicada ...";
	}

?>

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Factura <? echo $numerofactura; ?></title>
		<script language="javascript">
		
			function imprime() {
				window.print();
				//window.close();		 
			}
		
		</script>
		<style type="text/css">
			.texto{
				font:<? echo $tamanoletra ?>pt helvetica;
				margin-left:0px;				
				top:0px;
			}
		</style>		
	</head>

	<body onLoad="imprime()">

		<div id="pagina" style="position:relative; width:<? echo $ancho_pag; ?>px; height:<? echo $alto_pag; ?>px;"  >

			<!------------------------->
			<!-- NUMERO DE   FACTURA -->
			<!------------------------->
			<table border="<? echo $bordetablas;?>" class="texto"  id="cabecera">
				<col id="nfacturabb" valign="bottom" align="right" style="width: <? echo $nfactura;?>px;" />
				<tr id="linea1bb" valign="bottom" style="height: <? echo $linea1;?>px;" >
					<td valign="bottom" align="right" > <? echo $numerofactura; ?> </td>
					<td valign="bottom">&nbsp;</td>
					<td valign="bottom">&nbsp;</td>
				</tr>
			</table>
		
			<!------------------------->
			<!-- FECHA DE LA FACTURA -->
			<!------------------------->
			<table border="<? echo $bordetablas;?>" class="texto"  id="cabecera">
				<col id="diabb" valign="bottom" style="width: <? echo $dia;?>px;" />
				<col id="mesbb" valign="bottom" style="width: <? echo $mes;?>px;" />
				<col id="anobb" valign="bottom" style="width: <? echo $ano;?>px;" />
				<tr id="linea2bb" valign="bottom" style="height: <? echo $linea2;?>px;" >
					<td align="right" valign="bottom"><? echo $dia1; ?></td>
					<td align="right" valign="bottom"><? echo $mes1; ?></td>
					<td align="right" valign="bottom"><? echo $ano1; ?></td>
					<td valign="bottom">&nbsp; </td>
					<td valign="bottom">&nbsp; </td>
				</tr>
			</table>
					
			<!------------------------->
			<!-- CABECERA DE FACTURA -->
			<!------------------------->
			<table border="<? echo $bordetablas;?>" class="texto"  id="cabecera">
				<col id="margibb" valign="middle" style="width: <? echo $margi;?>px;" />
				<col id="camp1bb" valign="middle" style="width: <? echo $camp1;?>px;" />
				<col id="camp2bb" valign="middle" style="width: <? echo $camp2;?>px;" />
				<col id="camp3bb" valign="middle" style="width: <? echo $camp3;?>px;" />
				<tr id="altocabec1bb" valign="bottom" style="height: <? echo $altocabec1;?>px;" >
					<td>&nbsp;</td>			
					<td align="left" valign="bottom">
						 <? if ( $campo1==0 ) { echo '&nbsp;'; }
							if ( $campo1==1 ) { echo $lafila["nombre"]; }
							if ( $campo1==2 ) { echo $lafila["nif"]; }
							if ( $campo1==3 ) { echo strtoupper($direccion); }
							if ( $campo1==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo1==5 ) { echo strtoupper($provincia); }
							if ( $campo1==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo1==7 ) { echo strtoupper($girocliente); }
							if ( $campo1==8 ) { echo strtoupper($row2["nombrefp"]); } ?>
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo2==0 ) { echo '&nbsp;'; }
							if ( $campo2==1 ) { echo $lafila["nombre"]; }
							if ( $campo2==2 ) { echo $lafila["nif"]; }
							if ( $campo2==3 ) { echo strtoupper($direccion); }
							if ( $campo2==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo2==5 ) { echo strtoupper($provincia); }
							if ( $campo2==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo2==7 ) { echo strtoupper($girocliente); }
							if ( $campo2==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo3==0 ) { echo '&nbsp;'; }
							if ( $campo3==1 ) { echo $lafila["nombre"]; }
							if ( $campo3==2 ) { echo $lafila["nif"]; }
							if ( $campo3==3 ) { echo strtoupper($direccion); }
							if ( $campo3==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo3==5 ) { echo strtoupper($provincia); }
							if ( $campo3==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo3==7 ) { echo strtoupper($girocliente); }
							if ( $campo3==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td>&nbsp; </td>
				</tr>
					
				<tr id="altocabec2bb" valign="bottom" style="height: <? echo $altocabec2;?>px;" >
					<td>&nbsp;</td>			
					<td align="left" valign="bottom">
						 <? if ( $campo4==0 ) { echo '&nbsp;'; }
							if ( $campo4==1 ) { echo $lafila["nombre"]; }
							if ( $campo4==2 ) { echo $lafila["nif"]; }
							if ( $campo4==3 ) { echo strtoupper($direccion); }
							if ( $campo4==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo4==5 ) { echo strtoupper($provincia); }
							if ( $campo4==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo4==7 ) { echo strtoupper($girocliente); }
							if ( $campo4==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo5==0 ) { echo '&nbsp;'; }
							if ( $campo5==1 ) { echo $lafila["nombre"]; }
							if ( $campo5==2 ) { echo $lafila["nif"]; }
							if ( $campo5==3 ) { echo strtoupper($direccion); }
							if ( $campo5==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo5==5 ) { echo strtoupper($provincia); }
							if ( $campo5==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo5==7 ) { echo strtoupper($girocliente); }
							if ( $campo5==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo6==0 ) { echo '&nbsp;'; }
							if ( $campo6==1 ) { echo $lafila["nombre"]; }
							if ( $campo6==2 ) { echo $lafila["nif"]; }
							if ( $campo6==3 ) { echo strtoupper($direccion); }
							if ( $campo6==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo6==5 ) { echo strtoupper($provincia); }
							if ( $campo6==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo6==7 ) { echo strtoupper($girocliente); }
							if ( $campo6==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td>&nbsp; </td>
				</tr>

				<tr id="altocabec3bb" valign="bottom" style="height: <? echo $altocabec3;?>px;" >
					<td>&nbsp;</td>			
					<td align="left" valign="bottom">
						 <? if ( $campo7==0 ) { echo '&nbsp;'; }
							if ( $campo7==1 ) { echo $lafila["nombre"]; }
							if ( $campo7==2 ) { echo $lafila["nif"]; }
							if ( $campo7==3 ) { echo strtoupper($direccion); }
							if ( $campo7==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo7==5 ) { echo strtoupper($provincia); }
							if ( $campo7==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo7==7 ) { echo strtoupper($girocliente); }
							if ( $campo7==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo8==0 ) { echo '&nbsp;'; }
							if ( $campo8==1 ) { echo $lafila["nombre"]; }
							if ( $campo8==2 ) { echo $lafila["nif"]; }
							if ( $campo8==3 ) { echo strtoupper($direccion); }
							if ( $campo8==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo8==5 ) { echo strtoupper($provincia); }
							if ( $campo8==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo8==7 ) { echo strtoupper($girocliente); }
							if ( $campo8==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo9==0 ) { echo '&nbsp;'; }
							if ( $campo9==1 ) { echo $lafila["nombre"]; }
							if ( $campo9==2 ) { echo $lafila["nif"]; }
							if ( $campo9==3 ) { echo strtoupper($direccion); }
							if ( $campo9==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo9==5 ) { echo strtoupper($provincia); }
							if ( $campo9==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo9==7 ) { echo strtoupper($girocliente); }
							if ( $campo9==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td>&nbsp; </td>
				</tr>

				<tr id="altocabec4bb" valign="bottom" style="height: <? echo $altocabec4;?>px;" >
					<td>&nbsp;</td>			
					<td align="left" valign="bottom">
						 <? if ( $campo10==0 ) { echo '&nbsp;'; }
							if ( $campo10==1 ) { echo $lafila["nombre"]; }
							if ( $campo10==2 ) { echo $lafila["nif"]; }
							if ( $campo10==3 ) { echo strtoupper($direccion); }
							if ( $campo10==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo10==5 ) { echo strtoupper($provincia); }
							if ( $campo10==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo10==7 ) { echo strtoupper($girocliente); }
							if ( $campo10==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo11==0 ) { echo '&nbsp;'; }
							if ( $campo11==1 ) { echo $lafila["nombre"]; }
							if ( $campo11==2 ) { echo $lafila["nif"]; }
							if ( $campo11==3 ) { echo strtoupper($direccion); }
							if ( $campo11==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo11==5 ) { echo strtoupper($provincia); }
							if ( $campo11==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo11==7 ) { echo strtoupper($girocliente); }
							if ( $campo11==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td align="left" valign="bottom">
						 <? if ( $campo12==0 ) { echo '&nbsp;'; }
							if ( $campo12==1 ) { echo $lafila["nombre"]; }
							if ( $campo12==2 ) { echo $lafila["nif"]; }
							if ( $campo12==3 ) { echo strtoupper($direccion); }
							if ( $campo12==4 ) { echo strtoupper($dirlocalidad); }
							if ( $campo12==5 ) { echo strtoupper($provincia); }
							if ( $campo12==6 ) { echo strtoupper($dirtelefono); }
							if ( $campo12==7 ) { echo strtoupper($girocliente); }
							if ( $campo12==8 ) { echo strtoupper($row2["nombrefp"]); } ?>						
					</td>
					<td>&nbsp; </td>
				</tr>
					
			</table>		

			<!------------------------->
			<!-- LINEA 4             -->
			<!------------------------->
			<table border="<? echo $bordetablas;?>" class="texto"  id="tlinea4">
				<tr id="linea4bb" valign="bottom" style="height: <? echo $linea4;?>px;" >
					<td>&nbsp; </td>
					<td>&nbsp; </td>
					<td>&nbsp; </td>
				</tr>
			</table>	
		
			<table border="<? echo $bordetablas;?>" class="texto"  id="dos">
		
				<col id="margenibb" style="width: <? echo $margeni;?>px;" align="left" />
				<col id="cantidadbb" style="width: <? echo $cantidad;?>px;" align="left" />
				<col id="codigobb" style="width: <? echo $codigo;?>px;" align="left" />
				<col id="descripcionbb" style="width: <? echo $descripcion;?>px;" align="left" />
				<col id="preciobb" style="width: <? echo $precio;?>px;" align="right" />
				<col id="dctobb" style="width: <? echo $dcto;?>px;" align="right" />
				<col id="totalbb" style="width: <? echo $total;?>px;" align="right" />
				<col id="margendbb" style="width: <? echo $margend;?>px;" align="right" />
			  
				<?
				//===========================================
				//   IMPRIME EL DETALLE
				//===========================================
				$consulta2 = "Select * from factulinea where codfactura=$codfactura order by numlinea";
				$resultado2 = mysql_query($consulta2);
				
				$contador=0; $importe=0;
				
				while ( $contador < mysql_num_rows($resultado2) )
				{
					//===========================================
					//  IMPRIME CANTIDAD
					//===========================================		
					?> <tr> <?
					?> <td>&nbsp; </td> <?
					?> <td> <? echo mysql_result($resultado2,$contador,"cantidad"); ?> </td> <?
					
					//===========================================
					//  IMPRIME REFERENCIA
					//===========================================		
					$codarticulo=mysql_result($resultado2,$contador,"codigo");
					$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
					$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
					$rs_articulos=mysql_query($sel_articulos);
					$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
					$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 10);
					
					?> <td> <? echo strtoupper($referencia); ?> </td> <?

					//===========================================
					//  IMPRIME DESCRIPCION
					//===========================================		
					?> <td> <? echo strtoupper($acotado); ?> </td> <?
					
					//===========================================
					//  IMPRIME PRECIO
					//===========================================		
					$columna=$ancho_car*$precio_x;
					$ivai=$lafila["iva"];
					
					$psiniva=mysql_result($resultado2,$contador,"precio");	
					$largo=strlen($psiniva); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $psiniva=' '.$psiniva; }
				
					?> <td align="right"> <? echo number_format($psiniva,0,",","."); ?> </td> <?
					
					//===========================================
					//  IMPRIME DESCUENTO
					//===========================================		
					$columna=$ancho_car*$dctoitem_x;
					if (mysql_result($resultado2,$contador,"dcto")==0) {
						?> <td> <? echo "&nbsp;"; ?> </td> <? 
					} else { 
						?> <td align="right"> <? echo mysql_result($resultado2,$contador,"dcto") . " %"; ?> </td> <? 
					}
					
					//===========================================
					//  IMPRIME TOTAL
					//===========================================		
					$columna=$ancho_car*$totitem_x;
					$importefa=mysql_result($resultado2,$contador,"importe");
					?> <td align="right" > <? echo number_format($importefa,0,",","."); ?> </td> <?

					//vamos acumulando el importe
					$importe=$importe + mysql_result($resultado2,$contador,"importe");
					
					?> <td>&nbsp; </td> <?
					?> </tr> <?

					$contador++;
				}
			  
				while ( $contador<$FilasDetalleFactura ) { ?> 
					<tr>
						<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
					</tr> <?
					$contador++; 
				} 
				$contador=$contador+4; 
				
				$totasiniva=($importe*1)/(1+($ivai/100));	
				
				$dcto=$lafila["descuentototal"];
				if ( $totasiniva>0 ) {
					$porc_desc = ( $dcto * 100 ) / $totasiniva;
					$porc_desc = ( $dcto * 100 ) / $importe;
				} else {	
					$porc_desc = 0;
				}
				
				$subtot = (($importe-$dcto)*100)/119;
				
				$subtot2=$totasiniva-$dcto;	
				$ivai=$lafila["iva"];
				$impo=$subtot*($ivai/100);	
				$preciosiniva=number_format($preciosiniva,0,",",".");				
				
				//===========================================
				//      Calculamos de numero a palabras
				//===========================================
				$nw = new Numbers_Words();
		 
				if ( $ivai>0 ) {
					$palabras_salto=$nw->toWords(round($impo+$subtot,0), "es");
				} else {
					$palabras_salto=$nw->toWords(round($importe-$dcto,0), "es");
				}				
				
				$palabras_salto.=" pesos";
				$largopalabra=strlen($palabras_salto);
				if (strlen($palabras_salto)>50) {
					$YY=-1; $sigue=true; $puntero=0;
					while ($sigue and $YY<50) {

						$YY=strpos($palabras_salto," ",$YY+1);
						if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
					}
					$linea_palabras2=substr($palabras_salto,$puntero+1,$largopalabra);
					$palabras_salto=substr($palabras_salto,0,$puntero);
				} 
				?>
			  
			</table>
			  
			<table border="<? echo $bordetablas;?>" class="texto"  id="dos">
			  
				<col id="maritotbb" style="width: <? echo $maritot;?>px;" align="left" />
				<col id="col2totbb" style="width: <? echo $col2tot;?>px;" align="left" />
				<col id="col4totbb" style="width: <? echo $col4tot;?>px;" align="left" />
				<col id="col5totbb" style="width: <? echo $col5tot;?>px;" align="right" />
				<col id="colmargalt" style="width: 40px;" align="right" />
				<?
				//===========================================
				//      IMPRIME TOTAL DE LA FACTURA SIN IVA
				//===========================================
				$totasiniva=($importe*1)/(1+($ivai/100));	
				?> 
				<tr id="lineast1bb" valign="bottom" style="height: <? echo $lineast1;?>px;" >
					<td>&nbsp;</td>
					<td>
					 <? if ( $totpal1==0 ) { echo '&nbsp;'; }
						if ( $totpal1==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal1==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td>&nbsp;</td>
					<td align="right"><? 
						if ( $ivai>0 ) {
							echo number_format($importe,0,",","."); 
						}
					?></td>
					<td>&nbsp;</td>
				</tr> <?
			
				//===========================================
				//     IMPRIME % DESCUENTO y MONTO DCTO.
				//===========================================
				?> 
				<tr id="dctototbb" valign="bottom" style="height: <? echo $dctotot;?>px;" >
					<td>&nbsp;</td>
					<td>
					 <? if ( $totpal2==0 ) { echo '&nbsp;'; }
						if ( $totpal2==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal2==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td align="right"><? echo "DCTO ".number_format($porc_desc,0,",",".")."%" ?></td>
					<td align="right"><? echo number_format($dcto,0,",","."); ?></td>
					<td>&nbsp;</td>
				</tr> <?
	 
				//===========================================
				//      		IMPRIME NETO - DCTO
				//===========================================
				?> 
				<tr id="subtt2bb" valign="bottom" style="height: <? echo $subtt2;?>px;" >
					<td>&nbsp;</td>
					<td>
					 <? if ( $totpal3==0 ) { echo '&nbsp;'; }
						if ( $totpal3==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal3==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td align="right">&nbsp;</td>
					<td align="right"><? 
					if ( $ivai>0 ) {
						echo number_format($subtot,0,",","."); 
					}
					?></td>
					<td>&nbsp;</td>
				</tr> <?

				//===========================================
				//      		IMPRIME IVA 
				//===========================================
				?>
				<tr id="ivatotbb" valign="bottom" style="height: <? echo $ivatot;?>px;" >
					<td>&nbsp;</td>
					<td>
					 <? if ( $totpal4==0 ) { echo '&nbsp;'; }
						if ( $totpal4==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal4==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td align="right"><? 
						if ( $ivai>0 ) {
							echo 'IVA '.$lafila["iva"].'%';
						}
						?> </td>
					<td align="right"><? 
						if ( $ivai>0 ) {
							echo number_format($impo,0,",","."); 
						}
						?></td>
					<td>&nbsp;</td>
				</tr> <?

				//===========================================
				//               TOTAL FACTURA
				//===========================================
				?>
				<tr id="tottotbb" valign="bottom" style="height: <? echo $tottot;?>px;" >
					<td>&nbsp;</td>
					<td>
					 <? if ( $totpal5==0 ) { echo '&nbsp;'; }
						if ( $totpal5==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal5==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td align="right">&nbsp;</td>
					<td align="right"><? echo number_format($importe-$dcto,0,",","."); ?></td>
					<td>&nbsp;</td>
				</tr> 
			</table>

			<!------------------------->
			<!-- TOTAL EN PALABRAS   -->
			<!------------------------->
			<table border="<? echo $bordetablas;?>" class="texto"  id="dos">
				<col id="margpalibb" style="width: <? echo $margpali;?>px;" align="left" />
				<col id="colum2" align="left" />
				<col id="colum3" align="left" />
				<tr id="altopalbb" valign="bottom" style="height: <? echo $altopal;?>px;" >
					<td>&nbsp;</td>
					<td colspan="3">
					 <? if ( $totpal6==0 ) { echo '&nbsp;'; }
						if ( $totpal6==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal6==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td>&nbsp;</td>
				</tr> 			
			</table>
			
			<table border="<? echo $bordetablas;?>" class="texto"  id="dos">
				<col id="margpal2ibb" style="width: <? echo $margpal2i;?>px;" align="left" />
				<col id="columaa" align="left" />
				<col id="columbb" align="left" />
				<tr id="altopal2bb" valign="bottom" style="height: <? echo $altopal2;?>px;" >
					<td>&nbsp;</td>
					<td colspan="3">
					 <? if ( $totpal7==0 ) { echo '&nbsp;'; }
						if ( $totpal7==1 ) { echo "SON : ".strtoupper($palabras_salto); }
						if ( $totpal7==2 ) { echo strtoupper($linea_palabras2); } ?>					
					</td>
					<td>&nbsp;</td>
				</tr> 
			</table>
		</div>
	</body>
	
</html>

 