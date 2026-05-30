-- =========================
-- PROYECTO 3 - STORED PROCEDURES
-- PostgreSQL
-- =========================

-- 1. Crear cliente
CREATE OR REPLACE PROCEDURE sp_crear_cliente(
    IN p_nombre VARCHAR,
    IN p_apellido VARCHAR,
    IN p_email VARCHAR,
    IN p_telefono VARCHAR,
    IN p_direccion VARCHAR
)
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO clientes(nombre, apellido, email, telefono, direccion)
    VALUES (p_nombre, p_apellido, p_email, p_telefono, p_direccion);
END;
$$;

-- 2. Crear producto
CREATE OR REPLACE PROCEDURE sp_crear_producto(
    IN p_id_categoria INT,
    IN p_id_proveedor INT,
    IN p_nombre VARCHAR,
    IN p_descripcion TEXT,
    IN p_talla VARCHAR,
    IN p_color VARCHAR,
    IN p_precio NUMERIC,
    IN p_costo NUMERIC,
    IN p_stock INT
)
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO productos(
        id_categoria, id_proveedor, nombre, descripcion,
        talla, color, precio, costo, stock
    )
    VALUES (
        p_id_categoria, p_id_proveedor, p_nombre, p_descripcion,
        p_talla, p_color, p_precio, p_costo, p_stock
    );
END;
$$;

-- 3. Actualizar stock
CREATE OR REPLACE PROCEDURE sp_actualizar_stock(
    IN p_id_producto INT,
    IN p_cantidad INT,
    IN p_motivo VARCHAR
)
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE productos
    SET stock = stock + p_cantidad
    WHERE id_producto = p_id_producto;

    INSERT INTO inventario_movimientos(
        id_producto, tipo_movimiento, cantidad, motivo
    )
    VALUES (
        p_id_producto,
        CASE 
            WHEN p_cantidad >= 0 THEN 'ENTRADA'
            ELSE 'SALIDA'
        END,
        ABS(p_cantidad),
        p_motivo
    );
END;
$$;

-- 4. Registrar venta con manejo de error
CREATE OR REPLACE PROCEDURE sp_registrar_venta(
    IN p_id_cliente INT,
    IN p_id_empleado INT,
    IN p_id_producto INT,
    IN p_cantidad INT,
    IN p_metodo_pago VARCHAR,
    OUT p_id_venta INT,
    OUT p_mensaje TEXT
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_precio NUMERIC(10,2);
    v_stock INT;
    v_subtotal NUMERIC(10,2);
    v_impuesto NUMERIC(10,2);
    v_total NUMERIC(10,2);
BEGIN
    SELECT precio, stock
    INTO v_precio, v_stock
    FROM productos
    WHERE id_producto = p_id_producto;

    IF v_precio IS NULL THEN
        RAISE EXCEPTION 'El producto no existe';
    END IF;

    IF v_stock < p_cantidad THEN
        RAISE EXCEPTION 'Stock insuficiente';
    END IF;

    v_subtotal := v_precio * p_cantidad;
    v_impuesto := v_subtotal * 0.12;
    v_total := v_subtotal + v_impuesto;

    INSERT INTO ventas(
        id_cliente, id_empleado, subtotal, impuesto, total, metodo_pago, estado
    )
    VALUES (
        p_id_cliente, p_id_empleado, v_subtotal, v_impuesto, v_total, p_metodo_pago, 'COMPLETADA'
    )
    RETURNING id_venta INTO p_id_venta;

    INSERT INTO detalle_ventas(
        id_venta, id_producto, cantidad, precio_unitario, subtotal
    )
    VALUES (
        p_id_venta, p_id_producto, p_cantidad, v_precio, v_subtotal
    );

    UPDATE productos
    SET stock = stock - p_cantidad
    WHERE id_producto = p_id_producto;

    INSERT INTO inventario_movimientos(
        id_producto, tipo_movimiento, cantidad, motivo
    )
    VALUES (
        p_id_producto, 'SALIDA', p_cantidad, 'Venta registrada por stored procedure'
    );

    p_mensaje := 'Venta registrada correctamente';

EXCEPTION
    WHEN OTHERS THEN
        p_id_venta := NULL;
        p_mensaje := SQLERRM;
END;
$$;

-- 5. Reporte productos más vendidos
CREATE OR REPLACE FUNCTION sp_reporte_productos_mas_vendidos()
RETURNS TABLE (
    producto VARCHAR,
    unidades_vendidas BIGINT,
    total_generado NUMERIC
)
LANGUAGE plpgsql
AS $$
BEGIN
    RETURN QUERY
    SELECT 
        p.nombre AS producto,
        SUM(dv.cantidad) AS unidades_vendidas,
        SUM(dv.subtotal) AS total_generado
    FROM detalle_ventas dv
    JOIN productos p ON dv.id_producto = p.id_producto
    GROUP BY p.nombre
    ORDER BY unidades_vendidas DESC;
END;
$$;