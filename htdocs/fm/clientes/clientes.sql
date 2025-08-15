
-- =========================================================================
--            ACTUALIZA TABLA DE DIRECCIONES CON RUT DEL CLIENTE
-- =========================================================================

update direcciones di, clientes cl SET di.rut=cl.nif
where cl.codcliente=di.codcliente


