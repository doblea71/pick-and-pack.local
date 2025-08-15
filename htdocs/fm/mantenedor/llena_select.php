<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php");
?>
<html>
	<head></head>
	<script language="javascript">

		function pon_prefijocli(codsubf, nombre_campo) {
			opener.document.getElementById(nombre_campo).length=0;
			arreglo=codsubf.split(";");
			opener.document.getElementById(nombre_campo).options[0]=new Option("SELECCIONE UN REGISTRO",0);
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById(nombre_campo).options[i+1]=new Option(codigos[1],codigos[0]);
			} 
			opener.document.getElementById(nombre_campo).options.length=i;
		}
		
		function limpiar(nombre_campo) {
			opener.document.getElementById(nombre_campo).length=0;
			opener.document.getElementById(nombre_campo).options[0]=new Option("SIN REGISTROS",0);
			opener.document.getElementById(nombre_campo).options.length=1;
		}	
	
	</script>
	<body>
		<?php 
		$campo=$_GET["campo"];
		$indice_padre=$_GET["indice_padre"];
		$hijo=$_GET["hijo"];
		$id_tabla=$_GET["idtabla"];

		$busqueda_param = " SELECT * ";
		$busqueda_param.= " FROM mantenedor ";
		$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
		$busqueda_param.= " LEFT JOIN man_botones ON mantenedor.id=man_botones.id_tabla";
		$busqueda_param.= " WHERE mantenedor.id=$id_tabla AND nombre_campo='$hijo' ";
		$rs_comprobar=mysql_query($busqueda_param);

		if ( 0===mysql_num_rows($rs_comprobar) ) { 
			exit;
		}	
		
		//=============================================================
		//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
		//=============================================================
		$sql_busqueda = "SELECT ";
		$tabla=mysql_result($rs_comprobar,0,"tabla");		
		if ( 0 < mysql_num_rows($rs_comprobar) ) { 

			$nombre_campo=mysql_result($rs_comprobar,0,"nombre_campo");	
			$sql_busqueda.= $nombre_campo.", ";

			$campo_descripcion=mysql_result($rs_comprobar,0,"campo_descripcion");	
			$sql_busqueda.= $campo_descripcion;

			$nombre_tabla=mysql_result($rs_comprobar,0,"nombre_tabla");	
			$sql_busqueda.= " FROM ".$nombre_tabla;

			$padre=mysql_result($rs_comprobar,0,"padre");	
			$sql_busqueda.= " WHERE ".$padre."=".$indice_padre;
		
			$rs_tabla = mysql_query($sql_busqueda);
			if (mysql_num_rows($rs_tabla)>0) {
			
				$codsubf="";
				for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
					$codsubf=$codsubf.mysql_result($rs_tabla,$i,$nombre_campo)."-".mysql_result($rs_tabla,$i,$campo_descripcion).";";
				}
				?><script language="javascript">
					pon_prefijocli('<?php echo $codsubf?>','<?php echo $hijo?>');
				</script><?php
			} else {
				?><script language="javascript">
					limpiar('<?php echo $hijo?>');
				</script><?php
			} 
			
		} else {
			?><script language="javascript">
				limpiar('<?php echo $hijo?>');
			</script><?php
		} ?>
		
	</body>
</html>
