
select cl.nombre as cliente, cl.nif as rut, cl.direccion, di.direccion, di.dirlocalidad, cl.telefono, cl.email, f.numfacturaimpresa as factura, f.totalfactura, f.descuentototal, f.fecha, ar.referencia as codigo, fl.cantidad, fl.precio, fl.importe from facturas f
left join factulinea fl on f.codfactura=fl.codfactura
left join articulos ar on fl.codigo=ar.codarticulo
left join clientes cl on cl.codcliente=f.codcliente
left join direcciones di on di.coddireccion=f.coddir
where f.borrado=0 
order by f.fecha desc, f.codfactura desc






select f.codcliente, f.codpedido, f.fecha, fl.codigo, ar.referencia, fl.cantidad, fl.precio, fl.importe from pedidos f
left join pedidolinea fl on f.codpedido=fl.codpedido
left join articulos ar on fl.codigo=ar.codarticulo
where f.borrado=0 and f.codcliente=1 and fl.codigo=35
order by f.fecha desc, f.codpedido desc



