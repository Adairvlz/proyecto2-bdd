-- =========================
-- PROYECTO 3 - ROLES DBMS
-- Credenciales: proy3 / secret
-- =========================

DO $$
BEGIN
    IF NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'proy3') THEN
        CREATE ROLE proy3 LOGIN PASSWORD 'secret';
    END IF;
END $$;

DROP ROLE IF EXISTS rol_admin;
DROP ROLE IF EXISTS rol_vendedor;
DROP ROLE IF EXISTS rol_bodega;
DROP ROLE IF EXISTS rol_reportes;
DROP ROLE IF EXISTS rol_cliente;

CREATE ROLE rol_admin;
CREATE ROLE rol_vendedor;
CREATE ROLE rol_bodega;
CREATE ROLE rol_reportes;
CREATE ROLE rol_cliente;

REVOKE ALL ON SCHEMA public FROM PUBLIC;
GRANT USAGE ON SCHEMA public TO rol_admin, rol_vendedor, rol_bodega, rol_reportes, rol_cliente;

-- ADMIN: todo
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO rol_admin;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO rol_admin;

-- VENDEDOR: productos, clientes, ventas
GRANT SELECT ON productos, categorias, proveedores TO rol_vendedor;
GRANT SELECT, INSERT, UPDATE ON clientes TO rol_vendedor;
GRANT SELECT, INSERT ON ventas, detalle_ventas TO rol_vendedor;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO rol_vendedor;

-- BODEGA: productos e inventario
GRANT SELECT, UPDATE ON productos TO rol_bodega;
GRANT SELECT, INSERT ON inventario_movimientos TO rol_bodega;
GRANT SELECT ON categorias, proveedores TO rol_bodega;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO rol_bodega;

-- REPORTES: solo lectura
GRANT SELECT ON productos, categorias, proveedores, clientes, empleados, ventas, detalle_ventas, inventario_movimientos TO rol_reportes;

-- CLIENTE: solo catálogo
GRANT SELECT ON productos, categorias TO rol_cliente;

-- Usuario principal del proyecto
GRANT rol_admin TO proy3;