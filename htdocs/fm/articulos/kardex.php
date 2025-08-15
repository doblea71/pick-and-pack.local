

SELECT fa.fecha, 'V', fa.tipodte, fa.numfacturaimpresa as folio, fa.estado, cl.nombre, cl.nif, ar.referencia as codigo, ar.descripcion, fl.cantidad, sp.cantidad as stock
FROM facturas fa
LEFT join clientes cl ON cl.codcliente=fa.codcliente
LEFT join factulinea fl ON fa.codfactura=fl.codfactura
LEFT join articulos ar ON fl.codigo=ar.codarticulo
LEFT join stock_productos sp ON sp.codproducto=fl.codigo
WHERE 
fa.borrado=0 AND
ar.referencia='cajon'
ORDER BY fa.fecha DESC


SELECT fa.fecha, 'C', fa.tipodte, fa.numdocimpreso as folio, fa.estado, cl.nombre, cl.nif, ar.referencia as codigo, ar.descripcion, fl.cantidad, sp.cantidad as stock
FROM fact_prov fa
LEFT join proveedores cl ON cl.codproveedor=fa.codcliente
LEFT join fact_prov_linea fl ON fa.coddoc=fl.coddoc
LEFT join articulos ar ON fl.codigo=ar.codarticulo
LEFT join stock_productos sp ON sp.codproducto=fl.codigo
WHERE 
fa.borrado=0 AND
ar.referencia='cajon'
ORDER BY fa.fecha DESC



