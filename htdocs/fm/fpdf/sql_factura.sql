SELECT fl.codigo, fl.codfamilia, fl.precio, sum(fl.importe) as importe, sum(fl.cantidad) as suma, fl.glosa, fl.dcto, substr(ar.referencia,1,6) as ref
FROM factulinea fl
LEFT JOIN articulos ar on fl.codigo=ar.codarticulo
WHERE fl.codfactura=33 
GROUP BY ref
ORDER BY fl.numlinea
