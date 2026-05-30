<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Producto;
use App\Models\Cliente;

Route::options('/{any}', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
})->where('any', '.*');

/*
|--------------------------------------------------------------------------
| PRODUCTOS - ORM ELOQUENT
|--------------------------------------------------------------------------
*/

Route::get('/productos', function () {

    $productos = Producto::orderBy('id_producto')->get();

    return response()->json($productos)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
});

Route::post('/productos', function (Request $request) {

    $producto = Producto::create([
        'id_categoria' => $request->id_categoria ?? 1,
        'id_proveedor' => $request->id_proveedor ?? 1,
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion ?? 'Producto Celtics',
        'talla' => $request->talla ?? null,
        'color' => $request->color ?? null,
        'precio' => $request->precio,
        'costo' => $request->costo ?? 50,
        'stock' => $request->stock,
        'activo' => true
    ]);

    return response()->json([
        'mensaje' => 'Producto creado con ORM',
        'producto' => $producto
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::put('/productos/{id}', function (Request $request, $id) {

    $producto = Producto::findOrFail($id);

    $producto->update([
        'nombre' => $request->nombre,
        'precio' => $request->precio,
        'stock' => $request->stock
    ]);

    return response()->json([
        'mensaje' => 'Producto actualizado con ORM',
        'producto' => $producto
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::delete('/productos/{id}', function ($id) {

    $producto = Producto::findOrFail($id);

    $producto->delete();

    return response()->json([
        'mensaje' => 'Producto eliminado con ORM'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

/*
|--------------------------------------------------------------------------
| CLIENTES - ORM ELOQUENT
|--------------------------------------------------------------------------
*/

Route::get('/clientes', function () {

    $clientes = Cliente::orderBy('id_cliente')->get();

    return response()->json($clientes)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
});

Route::post('/clientes', function (Request $request) {

    $cliente = Cliente::create([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'email' => $request->email,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion
    ]);

    return response()->json([
        'mensaje' => 'Cliente creado con ORM',
        'cliente' => $cliente
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::put('/clientes/{id}', function (Request $request, $id) {

    $cliente = Cliente::findOrFail($id);

    $cliente->update([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'email' => $request->email,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion
    ]);

    return response()->json([
        'mensaje' => 'Cliente actualizado con ORM',
        'cliente' => $cliente
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::delete('/clientes/{id}', function ($id) {

    $cliente = Cliente::findOrFail($id);

    $cliente->delete();

    return response()->json([
        'mensaje' => 'Cliente eliminado con ORM'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

/*
|--------------------------------------------------------------------------
| STORED PROCEDURES
|--------------------------------------------------------------------------
*/

Route::post('/sp/clientes', function (Request $request) {

    DB::statement("
        CALL sp_crear_cliente(?, ?, ?, ?, ?)
    ", [
        $request->nombre,
        $request->apellido,
        $request->email,
        $request->telefono,
        $request->direccion
    ]);

    return response()->json([
        'mensaje' => 'Cliente creado con stored procedure'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::post('/sp/productos', function (Request $request) {

    DB::statement("
        CALL sp_crear_producto(?, ?, ?, ?, ?, ?, ?, ?, ?)
    ", [
        $request->id_categoria ?? 1,
        $request->id_proveedor ?? 1,
        $request->nombre,
        $request->descripcion ?? 'Producto Celtics',
        $request->talla ?? null,
        $request->color ?? null,
        $request->precio,
        $request->costo ?? 50,
        $request->stock
    ]);

    return response()->json([
        'mensaje' => 'Producto creado con stored procedure'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::post('/sp/stock', function (Request $request) {

    DB::statement("
        CALL sp_actualizar_stock(?, ?, ?)
    ", [
        $request->id_producto,
        $request->cantidad,
        $request->motivo
    ]);

    return response()->json([
        'mensaje' => 'Stock actualizado'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::get('/reportes/productos-mas-vendidos', function () {

    $reporte = DB::select("
        SELECT *
        FROM sp_reporte_productos_mas_vendidos()
    ");

    return response()->json($reporte)
        ->header('Access-Control-Allow-Origin', '*');
});

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN SIMPLE POR ROL
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {
    $usuario = DB::selectOne("
        SELECT id_usuario, nombre, email, rol
        FROM usuarios
        WHERE email = ?
        AND password = ?
    ", [
        $request->email,
        $request->password
    ]);

    if (!$usuario) {
        return response()->json([
            'error' => 'Credenciales incorrectas'
        ], 401)->header('Access-Control-Allow-Origin', '*');
    }

    return response()->json([
        'mensaje' => 'Login exitoso',
        'usuario' => $usuario
    ])->header('Access-Control-Allow-Origin', '*');
});

Route::post('/logout', function () {
    return response()->json([
        'mensaje' => 'Logout exitoso'
    ])->header('Access-Control-Allow-Origin', '*');
});

Route::post('/sp/ventas', function (Request $request) {
    $resultado = DB::selectOne("
        CALL sp_registrar_venta(?, ?, ?, ?, ?, NULL, NULL)
    ", [
        $request->id_cliente,
        $request->id_empleado,
        $request->id_producto,
        $request->cantidad,
        $request->metodo_pago
    ]);

    return response()->json([
        'mensaje' => 'Stored procedure ejecutado',
        'resultado' => $resultado
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::post('/login', function (Request $request) {
    $usuario = DB::selectOne("
        SELECT id_usuario, nombre, email, rol
        FROM usuarios
        WHERE email = ?
        AND password = ?
    ", [
        $request->email,
        $request->password
    ]);

    if (!$usuario) {
        return response()->json([
            'error' => 'Credenciales incorrectas'
        ], 401)
        ->header('Access-Control-Allow-Origin', '*');
    }

    return response()->json([
        'mensaje' => 'Login exitoso',
        'usuario' => $usuario
    ])
    ->header('Access-Control-Allow-Origin', '*');
});

Route::post('/logout', function () {
    return response()->json([
        'mensaje' => 'Logout exitoso'
    ])
    ->header('Access-Control-Allow-Origin', '*');
});