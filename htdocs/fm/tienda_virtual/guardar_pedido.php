<?
	session_start();
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 

	//  ====================================================
	// Se recupera usuario logueado y codigo del pedido
	//  ====================================================
	$codpedidotmp=$_POST['codpedidotmp'];
	$usuarioid=$_POST['usuarioid'];
	$arut=$_POST['arut'];
	$nombre=$_POST['nombre'];
	$correo=$_POST['correo'];
	$telefono=$_POST['telefono'];
	$direccion=$_POST['direccion'];
	$comuna=$_POST['comuna'];
	$ciudad=$_POST['ciudad'];
	$formapago=$_POST['formapago'];
	$username=$_POST['username'];
	$password=$_POST['password'];
	$repassword=$_POST['repassword'];
	$codcliente=$_POST['codcliente'];

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { 
        $cadena_busqueda=$_GET["cadena_busqueda"]; 
    }
	$codfacturatmp=$codpedidotmp;
	$codvendedor=1;
	$transportec=1;
	$formaopagoc=1;
	$descuentototal=0;
	$fecha=date("Y-m-d");
	$iva=$ivaimp;
	$observacion="Pedido On-Line";

	if ( $usuarioid == 0 ) {	
		//==================================================
		// SI ES UNA VISITA SE VALIDA QUE NO EXISTA COMO CLIENTE
		//==================================================
		
		$query_tmp="SELECT * FROM clientes WHERE ( email='$correo' OR nif='$arut' ) and borrado=0";
		$rs_tmp=mysql_query($query_tmp);
		if (0 < mysql_num_rows($rs_tmp)) {
		
			//==================================================
			// SI EXISTE EL CLIENTE, SE ACTUALIZA SU INFORMACIÓN
			//==================================================
			$codcliente=mysql_result($rs_tmp,0,"codcliente");
			$userj=mysql_result($rs_tmp,0,"userj");
			
			$query_operacion =" UPDATE clientes SET";
			$query_operacion.=" direccion='$direccion', ";
			$query_operacion.=" localidad='$comuna', ";
			$query_operacion.=" codprovincia='$ciudad' ";
			$query_operacion.=" WHERE codcliente='$codcliente'";					
			$rs_operacion=mysql_query($query_operacion);

			//========================
			// SE BUSCA LA DIRECCION
			//========================
			$query_tmpdr="SELECT * FROM direcciones WHERE codcliente='$codcliente' ";
			$rs_tmpdr=mysql_query($query_tmpdr);
			if (0 == mysql_num_rows($rs_tmpdr)) {
				//----------------------------------------------------------------------------------------------------------
				// Grabar la nueva direccion 
				//----------------------------------------------------------------------------------------------------------
				$query_operacion = " INSERT INTO direcciones ";
				$query_operacion.= " ( coddireccion, codcliente, direccion, dircodprovincia, dirlocalidad, ";
				$query_operacion.= "  dircodpostal, dirtelefono, dirmovil, diremail, borrado, dircodpais, codvendedorc ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', '$codcliente', '$direccion', '$ciudad', '$comuna', ";
				$query_operacion.= "  '', '$telefono', '$telefono', '$correo', 0, 1, 1 )";					
				$rs_operacion=mysql_query($query_operacion);
				$coddireccion=mysql_insert_id();
			} else {	
				$coddireccion=mysql_result($rs_tmpdr,0,"coddireccion");				
				//----------------------------------------------------------------------------------------------------------
				// Actualiza la direccion del cliente
				//----------------------------------------------------------------------------------------------------------
				$query_upddir = " UPDATE direcciones SET ";
				$query_upddir.= " direccion='$direccion', dircodprovincia='$ciudad', dirlocalidad='$comuna', ";
				$query_upddir.= " dirtelefono='$telefono', dirmovil='$telefono', diremail='$correo' ";
				$query_upddir.= " WHERE codcliente='$codcliente' ";
				$rs_opedir=mysql_query($query_upddir);
			}
		} else {
		
			//==================================================
			// SI NO EXISTE EL CLIENTE, SE REGISTRA 
			//==================================================
			$fecha=date("Y-m-d");
			$password=md5($password);
			$query="SELECT max(id)+1 as proximo from jos_users";
			$rs_fact=mysql_query($query);
			$secuencia=mysql_result($rs_fact,0,"proximo");
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_USERS
			//----------------------------------------------------------------------------------------------------------
			$inserta = " INSERT INTO jos_users (id,name,USERNAME,EMAIL,PASSWORD,USERTYPE,REGISTERDATE) ";
			$inserta.= " VALUES('$secuencia','$nombre','$username','$correo','$password','Registered','$fecha')";
			$rs_tmp=mysql_query($inserta); 
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_CORE_ACL_ARO
			//----------------------------------------------------------------------------------------------------------
			$inserta_aro = " INSERT INTO jos_core_acl_aro (id, SECTION_VALUE,VALUE,ORDER_VALUE,NAME,HIDDEN) ";
			$inserta_aro.= " VALUES ('','users','$secuencia',0,'$nombre',0)";
			$rs_aro=mysql_query($inserta_aro);
			$id_aro=mysql_insert_id();
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_CORE_ACL_ARO
			//----------------------------------------------------------------------------------------------------------
			$inserta_group = " INSERT INTO jos_core_acl_groups_aro_map (GROUP_ID,SECTION_VALUE,ARO_ID) ";
			$inserta_group.= " VALUES (18,'$secuencia',$id_aro)";
			$rs_group=mysql_query($inserta_group);

			//----------------------------------------------------------------------------------------------------------
			// Grabar en CLIENTE
			//----------------------------------------------------------------------------------------------------------
			$query_operacion =" INSERT INTO clientes ";
			$query_operacion.=" ( codcliente, nombre, nif, direccion, codprovincia, localidad, ";
			$query_operacion.=" telefono, email, borrado, notas, userj, CODFORMAPAGO, codpais ) ";
			$query_operacion.=" VALUES ";
			$query_operacion.=" ( '', '$nombre', '$arut', '$direccion', '$ciudad', '$comuna', ";
			$query_operacion.=" '$telefono', '$correo', '0', '$observacion', '$secuencia', '$formapago', 1 )";
			$rs_operacion=mysql_query($query_operacion);	
			$codcliente=mysql_insert_id();			

			//----------------------------------------------------------------------------------------------------------
			// Grabar la nueva direccion del cliente nuevo
			//----------------------------------------------------------------------------------------------------------
			$query_operacion = " INSERT INTO direcciones ";
			$query_operacion.= " ( coddireccion, codcliente, direccion, dircodprovincia, dirlocalidad, ";
			$query_operacion.= "  dircodpostal, dirtelefono, dirmovil, diremail, borrado, dircodpais, codvendedorc ) ";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', '$codcliente', '$direccion', '$ciudad', '$comuna', ";
			$query_operacion.= "  '', '$telefono', '$telefono', '$correo', 0, 1, 1 )";					
			$rs_operacion=mysql_query($query_operacion);
			$coddireccion=mysql_insert_id();	
		}	
	
	} else {
     	
		//  ==========================================================
		// 	SI NO ES VISITA SE ACTUALIZA LA INFORMACION EN BASE CLIENTES
		//  ==========================================================	
		$query_tmp="SELECT * FROM clientes WHERE ( email='$correo' OR nif='$arut' ) and borrado=0";
		$rs_tmp=mysql_query($query_tmp);
		if (0 < mysql_num_rows($rs_tmp)) {

			$codcliente=mysql_result($rs_tmp,0,"codcliente");	
			$userj=mysql_result($rs_tmp,0,"userj");			
			$query_operacion =" UPDATE clientes SET";
			$query_operacion.=" direccion='$direccion', ";
			$query_operacion.=" localidad='$comuna', ";
			$query_operacion.=" codprovincia='$ciudad', ";
			$query_operacion.=" telefono='$telefono', ";
			$query_operacion.=" email='$correo', ";
			$query_operacion.=" nombre='$nombre' ";
			$query_operacion.=" WHERE codcliente='$codcliente'";					
			$rs_operacion=mysql_query($query_operacion);

		} else {
		
			$query_operacion =" INSERT INTO clientes ";
			$query_operacion.=" ( codcliente, nombre, nif, direccion, codprovincia, localidad, ";
			$query_operacion.=" telefono, email, borrado, notas, codpais, userj ) ";
			$query_operacion.=" VALUES ";
			$query_operacion.=" ( '', '$nombre', '$arut', '$direccion', '$ciudad', '$comuna', ";
			$query_operacion.=" '$telefono', '$correo', '0', '$observacion', 1, '$usuarioid' )";
			$rs_operacion=mysql_query($query_operacion);	
			$codcliente=mysql_insert_id();			
		}
		
		//========================
		// SE BUSCA LA DIRECCION
		//========================
		$query_tmpdr="SELECT * FROM direcciones WHERE codcliente='$codcliente' ";
		$rs_tmpdr=mysql_query($query_tmpdr);
		if (0 == mysql_num_rows($rs_tmpdr)) {
			//----------------------------------------------------------------------------------------------------------
			// Grabar la nueva direccion 
			//----------------------------------------------------------------------------------------------------------
			$query_operacion = " INSERT INTO direcciones ";
			$query_operacion.= " ( coddireccion, codcliente, direccion, dircodprovincia, dirlocalidad, ";
			$query_operacion.= "  dircodpostal, dirtelefono, dirmovil, diremail, borrado, dircodpais, codvendedorc ) ";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', '$codcliente', '$direccion', '$ciudad', '$comuna', ";
			$query_operacion.= "  '', '$telefono', '$telefono', '$correo', 0, 1, 1 )";					
			$rs_operacion=mysql_query($query_operacion);
			$coddireccion=mysql_insert_id();			
		} else {
			$coddireccion=mysql_result($rs_tmpdr,0,"coddireccion");		
			//----------------------------------------------------------------------------------------------------------
			// Actualiza la direccion del cliente
			//----------------------------------------------------------------------------------------------------------
			$query_upddir = " UPDATE direcciones SET ";
			$query_upddir.= " direccion='$direccion', dircodprovincia='$ciudad', dirlocalidad='$comuna', ";
			$query_upddir.= " dirtelefono='$telefono', dirmovil='$telefono', diremail='$correo' ";
			$query_upddir.= " WHERE codcliente='$codcliente' ";
			$rs_opedir=mysql_query($query_upddir);
			
		}
		
		//  ==========================================================
		// 	SE ACTUALIZA LA INFORMACION EN BASE JOOMLA
		//  ==========================================================	
		$query_operacion =" UPDATE jos_users SET";
		$query_operacion.=" email='$correo', name='$nombre'";
		$query_operacion.=" WHERE id='$usuarioid'";					
		$rs_joomla=mysql_query($query_operacion);	
	}
	
	//================================
	//	SE GUARDA EL PEDIDO
	//================================	
	$query_operacion =" INSERT INTO pedidos ";
	$query_operacion.=" (observacion, codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado,";
	$query_operacion.=" codtransportef, codformapagof, descuentototal )";
	$query_operacion.=" VALUES ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor',";
	$query_operacion.=" '1', '0', '$transportec', '$formaopagoc', '$descuentototal' )";					
	$rs_pedidos=mysql_query($query_operacion);
	$codpedido=mysql_insert_id();

	$query_tmp="SELECT * FROM pedidoslineatmp WHERE codpedido='$codfacturatmp' ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	$baseimp=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$codigo=mysql_result($rs_tmp,$contador,"codigo");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");
		$dcto=mysql_result($rs_tmp,$contador,"dcto");
			
		$sel_insertar = " INSERT INTO pedidolinea (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ";
		$sel_insertar.= " ('$codpedido','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
		$rs_insertar=mysql_query($sel_insertar);

		$baseimp=$baseimp+$importe;		
		$contador++;
	}
	// CALCULO DE VALORES TOTALES
	$mondesc=($baseimp*(number_format($descuentototal,0,",",".")/100));
	$basedesc=$baseimp - $mondesc;
	$subtot=$baseimp-$mondesc;
	$baseiva=$subtot*(number_format($iva,0,",",".")/100);
	$preciotot=$subtot+$baseiva; 	

	$sel_act="UPDATE pedidos SET totalfactura='$preciotot' WHERE codpedido='$codpedido'";
	$rs_act=mysql_query($sel_act);
	
	if ($rs_operacion and $rs_insertar and $rs_act ) {

		$borra_pdtm="DELETE FROM pedidoslineatmp WHERE codpedido = '$codfacturatmp'";
		$rs_borra_2=mysql_query($borra_pdtm);
		if (!$rs_borra_2)	{
			?>
		    <script>
                alert (" ! Problemas al vaciar carro.... ! ");
            </script> 
            <?
		}

       	?>
		<script>
            alert ("El Pedido ha sido dado de alta correctamente ...");
			location.href="index.php";
        </script> 
        <?
	
	} else {
		?>
		<script>
            alert ("Problemas con la grabacion de las tablas ...");
        </script> 
        <?
	}	

?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>