
SELECT a.referencia as codigo, a.descripcion, fl.precio, sum(fl.importe) as ventas, sum(fl.cantidad) as cantidad
FROM facturas f
LEFT JOIN factulinea fl ON f.codfactura=fl.codfactura 
LEFT JOIN articulos a ON fl.codigo=a.codarticulo
WHERE f.borrado=0 AND f.estado=1 AND f.fecha>='2012-11-27' AND f.fecha<='2012-11-27'
GROUP BY a.referencia
ORDER BY cantidad DESC
