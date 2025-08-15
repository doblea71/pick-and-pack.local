<?
	//==========================================================================================
	//       RESPALDA LOS DATOS DE FM
	// =========================================================================================

	function respalda_datos($archivoarespaldar)
	{	
		$Serv='localhost';
		$Usua='root';
		$Pass='mp5252';
		$Base='joomla';

		$fecha=date("Y-m-d");

		$sistema="show variables where variable_name= 'basedir'";
		$rs_sistema=mysql_query($sistema);
		$DirBase=mysql_result($rs_sistema,0,"value");
		$primero=substr($DirBase,0,1);
		if ($primero=="/") {
			$DirBase="../bin/mysqldump";
		} else {
			$DirBase=$DirBase."bin\mysqldump";
		}
		
		$tablas =" articulos";
		$tablas.=" proveedores";
		$tablas.=" familias";
		$tablas.=" stock_productos";

		$tablas.=" parametros";
		$tablas.=" parametros_fm";

		$tablas.=" clientes";
		$tablas.=" direcciones";

		$tablas.=" mantenedor";
		$tablas.=" man_botones";
		$tablas.=" man_campos";
		
		//$tablas =" albalinea";
		//$tablas.=" albalineap";
		//$tablas.=" albaranes";
		//$tablas.=" albaranesp";
		//$tablas.=" artpro";
		//$tablas.=" categorias";
		//$tablas.=" cheques";
		//$tablas.=" cobros";
		//$tablas.=" dev_factulinea";
		//$tablas.=" dev_facturas";
		//$tablas.=" embalajes";
		//$tablas.=" entidades";
		//$tablas.=" eventlog";
		//$tablas.=" factulinea";
		//$tablas.=" factulineap";
		//$tablas.=" facturas";
		//$tablas.=" facturasp";
		//$tablas.=" formapago";
		//$tablas.=" impuestos";
		//$tablas.=" inventario";
		//$tablas.=" librodiario";
		//$tablas.=" monedas";
		//$tablas.=" multiplos";
		//$tablas.=" nc_factulinea";
		//$tablas.=" nc_facturas";
		//$tablas.=" numerofacturas";
		//$tablas.=" numeroguias";
		//$tablas.=" numeronotac";
		//$tablas.=" oc_albalineap";
		//$tablas.=" oc_albaranesp";
		//$tablas.=" pagos";
		//$tablas.=" paises";
		//$tablas.=" pedidolinea";
		//$tablas.=" pedidos";
		//$tablas.=" provincias";
		//$tablas.=" stock1";
		//$tablas.=" stock_productos";
		//$tablas.=" subfamilias";
		//$tablas.=" tabbackup";
		//$tablas.=" transporte";
		//$tablas.=" ubicaciones";
		//$tablas.=" vendedores";

		$resultado=true;	
		if (!file_exists($archivoarespaldar)){
			$executa = $DirBase.' --host='.$Serv.' --user='.$Usua.' --password='.$Pass.' --force --quick '.$Base.' --tables '.$tablas.' --result-file='.$archivoarespaldar;
			system($executa, $resultado);
			
			$archivo=substr($archivoarespaldar,0,strlen($archivoarespaldar)-4);
			$comprime = "funciones\\7za a -tzip $archivo $archivoarespaldar > copias\\salida";
			exec($comprime); 
			
			$comando='del C:\xampplite\htdocs\fm\copias\*.sql';
			exec($comando); 		
		} 		
		
		$file='copias/ok.txt';
		if (file_exists($file)) {
			unlink($file);
		}
		
		return $resultado;	
	}
?>
