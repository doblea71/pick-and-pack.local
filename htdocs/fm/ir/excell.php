<?php

 	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Productos_Xianzhu.xls");
	header('Content-type: text/html; charset=utf-8');
	header("Pragma: no-cache");
	header("Expires: 0");

	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	
	$conn_excel = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );

	$inicio=$_GET["inicio"];
	$finalc=$_GET["finalc"];

	$busqueda =" SELECT ub.descripcion as nombodega, ir.zona, ir.sku, ir.cantidad, ";
	$busqueda.=" ir.nom_sku, ir.codigobarra, ca.vencimiento as vencimiento";
	$busqueda.=" FROM inventario_random ir ";
	$busqueda.=" LEFT JOIN ubicaciones ub ON upper(ir.zona) = upper(ub.nombre) ";
	$busqueda.=" LEFT JOIN captura ca ON upper(ir.zona) = upper(ca.zona) and upper(ir.sku) = upper(ca.sku) ";
    $busqueda.=" WHERE ir.cantidad>=$inicio AND ir.cantidad<=$finalc ";
	$busqueda.=" ORDER BY ir.sku, ir.cantidad DESC ";
	
	/*
		SELECT ub.descripcion as nombodega, ir.zona, ir.sku, sum(ir.cantidad) as cantidad, 
		ir.nom_sku, ir.codigobarra, ca.vencimiento, ca. 
		FROM inventario_random ir 
		LEFT JOIN ubicaciones ub ON upper(ir.zona) = upper(ub.nombre) 
		LEFT JOIN captura ca ON upper(ir.zona) = upper(ca.zona) and upper(ir.sku) = upper(ca.sku)
		WHERE cantidad>=2 AND cantidad<=2 
		GROUP BY zona, SKU ORDER BY cantidad DE	
		
	SELECT ub.descripcion as nombodega, ir.zona, ir.sku, sum(ir.cantidad) as cantidad, 
	ir.nom_sku, ir.codigobarra, ca.vencimiento as vencimiento
	FROM inventario_random ir 
	LEFT JOIN ubicaciones ub ON upper(ir.zona) = upper(ub.nombre) 
	LEFT JOIN captura ca ON upper(ir.zona) = upper(ca.zona) and upper(ir.sku) = upper(ca.sku) 
    WHERE ir.cantidad>=1 AND ir.cantidad<=1
	GROUP BY ir.zona, SKU  
	ORDER BY `ca`.`vencimiento` DESC

		
	
	*/
	
	
	//echo $busqueda;

?>
<html>
	<head>
		<title>Articulos</title>
		<meta charset=utf-8">				
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="11%"><div align="left" class="Estilo1">SKU</div></td>
				<td width="20%"><div align="left" class="Estilo1">CANTIDAD</div></td>
				<td width="5%"><div align="center" class="Estilo1">DESCRIPCION</div></td>
<!--			<td width="5%"><div align="center" class="Estilo1">CODIGO BARRA</div></td>   -->
				<td width="18%"><div align="left" class="Estilo1">BODEGA</div></td>							
				<td width="20%"><div align="left" class="Estilo1">ZONA</div></td>
				<td width="11%"><div align="left" class="Estilo1">VENCIMIENTO</div></td>
			</tr>
			<?php	
				$rs_excel = $conn_excel->query($busqueda);
				while ( $datos_loc = $rs_excel->fetch_assoc() ) {
				
			?>
				<tr>
					<td width="18%"><div align="left"><?php echo $datos_loc['sku'] ?></div></td>
					<td width="18%"><div align="left"><?php echo $datos_loc['cantidad'] ?></div></td>
					<td width="18%"><div align="left"><?php echo $datos_loc['nom_sku'] ?></div></td>
					<td width="18%"><div align="left"><?php echo $datos_loc['nombodega'] ?></div></td>
					<td width="18%"><div align="left"><?php echo $datos_loc['zona'] ?></div></td>
<!--				<td width="18%"><div align="left"><?php echo $datos_loc['codigobarra'] ?></div></td>   -->
					<td width="18%"><div align="left"><?php echo $datos_loc['vencimiento'] ?></div></td>
				</tr>
				<?php 
			} ?>			
		</table>
	</body>
</html>
