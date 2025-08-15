

DROP TABLE IF EXISTS respaldo_stock;
CREATE TABLE IF NOT EXISTS respaldo_stock AS ( 

	SELECT sp.id, sp.codproducto, sp.codubicacion, sp.cantidad,
		( select ar.referencia from articulos as ar where ar.codarticulo=sp.codproducto  ) as referencia, 
		( select ub.nombre from ubicaciones as ub where ub.codubicacion=sp.codubicacion ) as bodega
	FROM stock_productos sp 
	WHERE 1

)


DROP TABLE IF EXISTS respaldo_stock;
CREATE TABLE IF NOT EXISTS respaldo_stock AS ( 

	SELECT sp.codproducto, sp.codubicacion, sp.cantidad,
		( select ar.referencia from articulos as ar where ar.codarticulo=sp.codproducto  ) as referencia, 
		( select ub.nombre from ubicaciones as ub where ub.codubicacion=sp.codubicacion ) as bodega
	FROM stock_productos sp 
	WHERE 1

)


UPDATE stock_productos sp
	SET sp.cantidad = ( 
		select rs.cantidad from respaldo_stock as rs where rs.referencia=sp.referencia AND rs.codubicacion=sp.codubicacion 
	)  
WHERE 1

UPDATE stock_productos SET cantidad = 0 WHERE cantidad = NULL
