<?php

	$tipodoc=$_POST["tipodoc"];
	$fecha_ini=$_POST["fecha_ini"];
	$fecha_fin=$_POST["fecha_fin"];
	$totales=$_POST["totales"];
	$arut=$_POST["arut"];
	$rsocial=$_POST["rsocial"];	
	
	$fecha_ini = date_create($fecha_ini);
	$fecha_ini = date_format($fecha_ini, 'Y-m-d H:i:s');
	$fecha_fin = date_create($fecha_fin);
	$fecha_fin = date_format($fecha_fin, 'Y-m-d H:i:s');
	
	$fecha=date('Y-m-d_H-i-s');
	
 	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Consulta_cobranza_".$fecha.".xls");
	header('Content-type: text/html; charset=utf-8');
	header("Pragma: no-cache");
	header("Expires: 0");
	
	include ("../conectar.php");
	
	$busqueda =" SELECT ";
	$busqueda.=" ps.operacion, ps.rut_cliente as rut, ps.cod_vendedor, ";
	$busqueda.=" ps.nom_cliente as cliente, ";
    $busqueda.=" ps.num_factura as documento, ";
	$busqueda.=" ps.fecha_de_ingreso as fecha, ";
	$busqueda.=" ps.monto_doc_coniva as total_documento, ";
	$busqueda.=" sum(ps.monto_abono_coniva) as total_abonado, ";
    $busqueda.=" ps.monto_doc_coniva-sum(ps.monto_abono_coniva) as saldo_pendiente ";
    $busqueda.=" FROM pagos_saldos ps ";
    $busqueda.=" WHERE ";
	$busqueda.=" operacion <>'111' and ";
    $busqueda.=" fecha_de_ingreso>='$fecha_ini' and ";
    $busqueda.=" fecha_de_ingreso<='$fecha_fin' ";
	if ( $arut<>'' ) { $busqueda.=" and ps.rut_cliente='$arut' GROUP BY ps.num_factura "; }
	else { $busqueda.=" GROUP BY ps.rut_cliente, ps.num_factura "; }
    $busqueda.=" ORDER BY ps.num_factura DESC ";
	
?>
<html>
	<head>
		<title>Consulta de Cobranza</title>
		<meta charset=utf-8">				
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="18%"><div align="left" class="Estilo1">RUT</div></td>							
				<td width="20%"><div align="left" class="Estilo1">NOMBRE</div></td>
				<td width="20%"><div align="left" class="Estilo1">TELEFONO</div></td>
				<td width="20%"><div align="left" class="Estilo1">CELULAR</div></td>
				<td width="05%"><div align="left" class="Estilo1">MAIL</div></td>
				<td width="05%"><div align="left" class="Estilo1">DOCUMENTO</div></td>
				<td width="05%"><div align="left" class="Estilo1">NUMERO</div></td>
				<td width="11%"><div align="left" class="Estilo1">FECHA</div></td>
				<td width="11%"><div align="left" class="Estilo1">TOTAL DOCUMENTO</div></td>
				<td width="11%"><div align="left" class="Estilo1">TOTAL ABONADO</div></td>
				<td width="11%"><div align="left" class="Estilo1">SALDO PENDIENTE</div></td>
				<td width="11%"><div align="left" class="Estilo1">VENDEDOR</div></td>
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
			$contador=0;
			while ( $contador < mysql_num_rows($res_resultado) ) {
			 
				// Operacion=1 	 ; Inser de factura nueva
				// Operacion=2 	 ; Update de factura
				// Operacion=3	 ; Ingreso de un pago factura	
				// Operacion=4	 ; Update de un pago factura	
				// Estado_pago=0 ; Factura impaga
				// Estado_pago=1 ; Factura con algun abono
				// Estado_pago=2 ; Factura pagada
				// Operacion=11	 ; Inser de boleta nueva
				// Operacion=12	 ; Update de boleta
				// Operacion=13	 ; Ingreso de un pago boleta	
				// Operacion=14	 ; Update de un pago boleta	
				// Estado_pago=10 ; Boleta impaga
				// Estado_pago=11 ; Boleta con algun abono
				// Estado_pago=12 ; Boleta pagada			 
				
				$rut_cli=mysql_result($res_resultado,$contador,"rut");
				$busqueda_cl =" SELECT cl.telefono, cl.movil as celular, cl.email ";
				$busqueda_cl.=" FROM clientes cl ";
				$busqueda_cl.=" WHERE cl.nif='$rut_cli' ";
				$res_resultado_cl=mysql_query($busqueda_cl);				
				
				$cod_vendedor=mysql_result($res_resultado,$contador,"cod_vendedor");
				$busqueda_cl =" SELECT * FROM vendedores ve ";
				$busqueda_cl.=" WHERE ve.codvendedor=$cod_vendedor ";
				$res_resultado_ve=mysql_query($busqueda_cl);
			 
				$operacion=mysql_result($res_resultado,$contador,"operacion");	
				if ( $operacion==1 OR $operacion==2 OR $operacion==3 OR $operacion==4 ) { $documento_es='Factura'; }
				if ( $operacion==11 OR $operacion==12 OR $operacion==13 OR $operacion==14 ) { $documento_es='Boleta'; }
				if ( $operacion==112) { $documento_es='Nota de Credito'; }
				?>
				<tr>
					<td width="18%"><div align="left"><? echo $rut_cli ?></div></td>
					<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"cliente")?></div></td>	
					<td width="11%"><div align="left"><? echo mysql_result($res_resultado_cl,0,"telefono")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado_cl,0,"celular")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado_cl,0,"email")?></div></td>
					<td width="18%"><div align="left"><? echo $documento_es;?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"documento")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"fecha")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"total_documento")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"total_abonado")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"saldo_pendiente")?></div></td>
					<td width="18%"><div align="left"><? echo "($cod_vendedor) ".mysql_result($res_resultado_ve,0,"nombre")?></div></td>
				</tr>
				<? $contador++;
			} ?>
			
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
			</tr>
			<?
			$busqueda =" SELECT ";
			$busqueda.=" ps.operacion, ps.rut_cliente as rut, ps.cod_vendedor, ";
			$busqueda.=" ps.nom_cliente as cliente, ";
			$busqueda.=" ps.num_factura as documento, ";
			$busqueda.=" ps.num_ncred as notacredito, ";
			$busqueda.=" ps.fecha_de_ingreso as fecha, ";
			$busqueda.=" ps.monto_doc_coniva as total_documento, ";
			$busqueda.=" sum(ps.monto_abono_coniva) as total_abonado, ";
			$busqueda.=" ps.monto_doc_coniva-sum(ps.monto_abono_coniva) as saldo_pendiente ";
			$busqueda.=" FROM pagos_saldos ps ";
			$busqueda.=" WHERE ";
			$busqueda.=" operacion ='112' and ";
			$busqueda.=" fecha_de_ingreso>='$fecha_ini' and ";
			$busqueda.=" fecha_de_ingreso<='$fecha_fin' ";
			if ( $arut<>'' ) { $busqueda.=" and ps.rut_cliente='$arut' GROUP BY ps.num_factura "; }
			else { $busqueda.=" GROUP BY ps.rut_cliente, ps.num_factura "; }
			$busqueda.=" ORDER BY ps.num_factura DESC ";

			$res_resultado=mysql_query($busqueda);
			$contadornc=0;
			while ( $contadornc < mysql_num_rows($res_resultado) ) {
				
				$operacion=mysql_result($res_resultado,$contadornc,"operacion");	
				if ( $operacion==1 OR $operacion==2 OR $operacion==3 OR $operacion==4 ) { $documento_es='Factura'; }
				if ( $operacion==11 OR $operacion==12 OR $operacion==13 OR $operacion==14 ) { $documento_es='Boleta'; }
				if ( $operacion==112) { $documento_es='Nota de Credito'; }
				?>
				<tr>
					<td width="18%"><div align="left"><? echo $rut_cli ?></div></td>
					<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contadornc,"cliente")?></div></td>	
					<td width="11%"><div align="left"></div></td>
					<td width="18%"><div align="left"></div></td>
					<td width="18%"><div align="left"></div></td>
					<td width="18%"><div align="left"><? echo $documento_es;?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contadornc,"notacredito")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contadornc,"fecha")?></div></td>
					<td width="18%"><div align="left"><? echo "-".mysql_result($res_resultado,$contadornc,"total_documento")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contadornc,"total_abonado")?></div></td>
					<td width="18%"><div align="left"><? echo "0" ?></div></td>
					<td width="18%"><div align="left"></div></td>
				</tr>
				<? $contadornc++;	
				
			}
			
			?>			
		</table>
	</body>
</html>
