<?php
 
	include ("../conectar.php");
	/**
	 * @author Robespierre Moya M.
	 * @copyright 2010
	 * @date      05-Junio-2010
	 */
	$nombre    = $_POST['nombre2'];
	$correo    = $_POST['correo'];
	$username  = $_POST['username'];
	$password  = $_POST['password'];
	$formapago = $_POST['formapago'];
	$totalp    = $_POST['totalp']; 
	 
	 //
	$query="SELECT username as nombre from jos_users where username = '$username'";
	 //
	$rs_fact=mysql_query($query);
	if ( mysql_num_rows($rs_fact) == 0 ) {
		$fecha=date("Y-m-d");
		$password=md5 ($password);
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
		$inserta_cliente="INSERT INTO clientes (NOMBRE,CODFORMAPAGO,EMAIL,USERJ) VALUES ('$nombre',$formapago,'$correo','$secuencia')";
		$rs_cliente=mysql_query($inserta_cliente);
		$codcliente=mysql_insert_id();
		// Verificar que las grabaciones esten correctas
		if ($rs_tmp and $rs_aro and $rs_group and $rs_cliente) 
		{
		?>
		  <script>
				 alert(" Usted ha sido registrado satisfactoriamente");
				 location.href="confirma_pedido.php?nombre=<?echo $nombre?>&email=<?echo $correo?>&id=<?echo $secuencia?>&totalp=<?echo $totalp?>&codcliente=<?echo $codcliente?>"; 
			 </script>
			 <?
		  }   
		 }
		 else
		 {
			?>
			 <script>
				 alert("Lamentablemente, ese usuario ya esta registrado"); 
				 location.href="confirma_pedido.php";	
			 </script>
			<? 
		 }
		 exit(0);
?>