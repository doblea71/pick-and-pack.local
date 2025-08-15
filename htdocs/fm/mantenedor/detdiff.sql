


	 UPDATE captura AS c  ";
	 LEFT JOIN maestros AS m ON trim(c.sku) = trim(m.sku)  ";
	 SET c.categoria = m.categoria  ";
	 WHERE trim(c.sku)<>'' and trim(m.sku)<>'' ";	
	 $mysqli->query($zonas_sql);

	 UPDATE captura AS c  ";
	 LEFT JOIN teorico AS t ON trim(c.sku) = trim(t.sku)  ";
	 SET c.costo=t.costo, c.valor=c.cantidad*t.costo  ";
	 WHERE 1 ";
	 $mysqli->query($zonas_sql);

	 UPDATE teorico AS t  ";
	 LEFT JOIN maestros AS m ON trim(t.sku)=trim(m.sku)  ";
	 SET t.categoria = m.categoria  ";
	 WHERE 1 ";
	 $mysqli->query($zonas_sql);

	 SELECT c.categoria as Categoria, sum(t.cant) as Teoricoc, sum(c.cantidad) as Capturac,   
	        sum(t.valor) as Teoricov, sum(c.valor) as Capturav  
	 FROM captura AS c  
	 LEFT JOIN teorico AS t   
	 ON trim(c.sku) = trim(t.sku)  
	 WHERE c.categoria<>'' and t.categoria<>''   
	 GROUP BY c.categoria 
	 ORDER BY c.categoria ASC 
	
	
	 SELECT c.sku as cskau, sum(c.cantidad) as capturac, sum(t.cant) as teoricoc,   
	        sum(c.valor) as capturav, sum(t.valor) as teoricov   
	 FROM captura AS c  
	 LEFT JOIN teorico AS t   
	 ON trim(c.sku) = trim(t.sku)  
	 WHERE c.sku<>'' and t.sku<>''   
	 GROUP BY c.sku 
	 ORDER BY c.sku ASC 
	
	 SELECT c.sku as cskau, m.nombre, c.zona, sum(c.cantidad) as capturac, t.cant as teoricoc,   
	        sum(c.valor) as capturav, t.valor as teoricov   
	 FROM captura AS c  
	 LEFT JOIN teorico AS t ON trim(c.sku) = trim(t.sku)  
	 LEFT JOIN maestros AS m ON trim(c.sku) = trim(m.sku)  
	 WHERE c.sku<>'' and t.sku<>'' and c.sku='10251'  
	 GROUP BY c.sku, c.zona 
	 ORDER BY c.sku ASC 
	 
	 
	 SELECT i.id, i.codcliente, i.codlocal, c.nombre, l.nombrelocal FROM inventarios AS i  
	 LEFT JOIN clientes AS c ON i.codcliente = c.codcliente  
	 LEFT JOIN locales AS l ON i.codcliente = l.codcliente and i.codlocal = l.codlocal   
	 WHERE i.id=1;
	
	
	// ACTUALIZA LOS VALORES EN CAPTURA
	$zonas_sql = " SELECT c.categoria as Categoria, sum(t.cant) as Teoricoc, sum(c.cantidad) as Capturac, ";  
	$zonas_sql.= "        sum(t.valor) as Teoricov, sum(c.valor) as Capturav  ";
	$zonas_sql.= " FROM captura AS c  ";
	$zonas_sql.= " LEFT JOIN teorico AS t  "; 
	$zonas_sql.= " ON trim(c.sku) = trim(t.sku)  "; 
//	$zonas_sql.= " WHERE c.categoria<>'' and t.categoria<>'' and c.idinventario=$id_inventario ";  
	$zonas_sql.= " WHERE c.idinventario=$id_inventario ";  
	$zonas_sql.= " GROUP BY c.categoria ";
	$zonas_sql.= " ORDER BY c.categoria ASC ";
	$result_zonas = $mysqli->query($zonas_sql);
	
	
	 SELECT t.categoria as Categoria, sum(t.cant) as Teoricoc, sum(c.cantidad) as Capturac,   
	        sum(t.valor) as Teoricov, sum(c.valor) as Capturav  
	 FROM teorico AS t  
	 LEFT JOIN captura AS c   
	 ON trim(c.sku) = trim(t.sku)  
	 WHERE c.idinventario=2   
	 GROUP BY t.categoria 
	 ORDER BY t.categoria ASC 	
	
	
	$zonas_sql = " 	SELECT t.categoria AS Categoria,  ";
	$zonas_sql.= "		   SUM(t.cant) AS Teoricoc,  ";
	$zonas_sql.= "		   SUM(c.CapturaCantidad) AS Capturac,  ";
	$zonas_sql.= "		   SUM(t.valor) AS Teoricov,  ";
	$zonas_sql.= "		   SUM(c.valor) AS Capturav  ";
	$zonas_sql.= "	FROM teorico AS t  ";
	$zonas_sql.= "	LEFT JOIN (  ";
	$zonas_sql.= "		SELECT sku, SUM(cantidad) AS CapturaCantidad, SUM(valor) AS valor  ";
	$zonas_sql.= "		FROM captura as c ";
	$zonas_sql.= "		WHERE c.idinventario = 2 and c.idcliente = 4 and c.categoria<>'' ";
	$zonas_sql.= "		GROUP BY sku ";
	$zonas_sql.= "	) AS c ON TRIM(c.sku) = TRIM(t.sku) ";
	$zonas_sql.= "	WHERE t.idcliente = 4 and t.categoria<>'' ";
	$zonas_sql.= "	GROUP BY t.categoria ";
	$zonas_sql.= "	ORDER BY t.categoria ASC ";	
	
	
	