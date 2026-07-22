<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Cliente, Proveedor, Venta, Compra, Producto, Almacen, Lote,
                Caja, Pago, MetodoPago, Configuracion, UnidadMedida,
                Categoria, Marca, Kardex, Usuario, ProductoAlmacen};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /* ── helper ID incremental ─────────────────────────────── */
    private function nextId(string $model): string
    {
        return (string) ((int)($model::max('id') ?? 0) + 1);
    }

    /* ══════════════════════════════════════════════════════════
     *  AUTH
     * ══════════════════════════════════════════════════════════ */
    public function loginForm() { return view('admin.login'); }

    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);
        $u = Usuario::where('email',$request->email)->where('estado',1)->first();
        if ($u && $u->password === $request->password) {
            session(['usuario'=>$u,'user_email'=>$u->email]);
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['email'=>'Credenciales incorrectas.']);
    }

    public function logout() { session()->flush(); return redirect()->route('login'); }

    /* ══════════════════════════════════════════════════════════
     *  DASHBOARD
     * ══════════════════════════════════════════════════════════ */
    public function dashboard()
    {
        $totalProductos   = Producto::where('estado',1)->count();
        $totalCategorias  = Categoria::count();
        $totalProveedores = Proveedor::where('estado',1)->count();
        $totalUsuarios    = Usuario::where('estado',1)->count();
        $totalClientes    = Cliente::count();
        $totalVentas      = Venta::count();
        $totalCompras     = Compra::count();
        $stockBajo        = Producto::with('categoria')->where('estado',1)->get()
                            ->filter(fn($p)=>$p->stock_total<=$p->stock_minimo)->take(5);
        $ultimosMovimientos = Kardex::with('producto')->orderBy('fecha','desc')->take(8)->get();
        $stockPorCategoria  = Categoria::withCount('productos')->orderBy('productos_count','desc')->get();
        return view('admin.dashboard', compact(
            'totalProductos','totalCategorias','totalProveedores','totalUsuarios',
            'totalClientes','totalVentas','totalCompras',
            'stockBajo','ultimosMovimientos','stockPorCategoria'));
    }

    /* ══════════════════════════════════════════════════════════
     *  USUARIOS
     * ══════════════════════════════════════════════════════════ */
    public function users()
    {
        $usuarios = Usuario::orderBy('name')->get();
        return view('admin.users', compact('usuarios'));
    }

    public function usersStore(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:4',
            'rol'      => 'required|in:admin,vendedor,almacen',
        ]);
        Usuario::create([
            'id'       => $this->nextId(Usuario::class),
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'rol'      => $request->rol,
            'estado'   => 1,
        ]);
        return back()->with('success','Usuario creado correctamente.');
    }

    public function usersUpdate(Request $request, $id)
    {
        $u = Usuario::findOrFail($id);
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,'.$id,
            'rol'   => 'required|in:admin,vendedor,almacen',
        ]);
        $data = ['name'=>$request->name,'email'=>$request->email,'rol'=>$request->rol,'estado'=>$request->estado??1];
        if ($request->filled('password')) $data['password'] = $request->password;
        $u->update($data);
        return back()->with('success','Usuario actualizado.');
    }

    public function usersDestroy($id)
    {
        Usuario::findOrFail($id)->delete();
        return back()->with('success','Usuario eliminado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  PRODUCTOS
     * ══════════════════════════════════════════════════════════ */
    public function productos()
    {
        $productos  = Producto::with(['categoria','marca'])->where('estado',1)->get();
        $categorias = Categoria::all();
        $marcas     = Marca::all();
        $unidades   = UnidadMedida::all();
        return view('admin.productos', compact('productos','categorias','marcas','unidades'));
    }

    public function productosStore(Request $request)
    {
        $request->validate([
            'codigo_sku'   => 'required|unique:productos,codigo_sku',
            'nombre'       => 'required|string|max:150',
            'precio_compra'=> 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
        ]);
        $data = $request->only(['codigo_sku','nombre','descripcion','categoria_id','marca_id',
                                'unidad_medida_id','precio_compra','precio_venta','stock_minimo']);
        $data['id']     = $this->nextId(Producto::class);
        $data['estado'] = 1;
        Producto::create($data);
        return back()->with('success','Producto creado correctamente.');
    }

    public function productosUpdate(Request $request, $id)
    {
        $p = Producto::findOrFail($id);
        $request->validate([
            'codigo_sku'   => 'required|unique:productos,codigo_sku,'.$id,
            'nombre'       => 'required|string|max:150',
            'precio_compra'=> 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
        ]);
        $p->update($request->only(['codigo_sku','nombre','descripcion','categoria_id','marca_id',
                                   'unidad_medida_id','precio_compra','precio_venta','stock_minimo','estado']));
        return back()->with('success','Producto actualizado.');
    }

    public function productosDestroy($id)
    {
        $p = Producto::findOrFail($id);
        if ($p->imagen_url && Storage::disk('public')->exists($p->imagen_url))
            Storage::disk('public')->delete($p->imagen_url);
        $p->update(['estado'=>0]);
        return back()->with('success','Producto desactivado.');
    }

    public function productoImagen(Request $request, $id)
    {
        $request->validate(['imagen'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $p = Producto::findOrFail($id);
        if ($p->imagen_url && Storage::disk('public')->exists($p->imagen_url))
            Storage::disk('public')->delete($p->imagen_url);
        $p->update(['imagen_url' => $request->file('imagen')->store('productos','public')]);
        return back()->with('success','Imagen actualizada.');
    }

    public function productoImagenDelete($id)
    {
        $p = Producto::findOrFail($id);
        if ($p->imagen_url && Storage::disk('public')->exists($p->imagen_url))
            Storage::disk('public')->delete($p->imagen_url);
        $p->update(['imagen_url'=>null]);
        return back()->with('success','Imagen eliminada.');
    }

    /* ══════════════════════════════════════════════════════════
     *  CATEGORÍAS
     * ══════════════════════════════════════════════════════════ */
    public function categorias()
    {
        $categorias = Categoria::withCount('productos')->get();
        return view('admin.categorias', compact('categorias'));
    }

    public function categoriasStore(Request $request)
    {
        $request->validate(['nombre'=>'required|string|max:100']);
        Categoria::create(['id'=>$this->nextId(Categoria::class),'nombre'=>$request->nombre,'descripcion'=>$request->descripcion]);
        return back()->with('success','Categoría creada.');
    }

    public function categoriasUpdate(Request $request, $id)
    {
        Categoria::findOrFail($id)->update(['nombre'=>$request->nombre,'descripcion'=>$request->descripcion]);
        return back()->with('success','Categoría actualizada.');
    }

    public function categoriasDestroy($id)
    {
        $c = Categoria::findOrFail($id);
        if ($c->productos()->count()) return back()->with('error','No se puede eliminar: tiene productos asociados.');
        $c->delete();
        return back()->with('success','Categoría eliminada.');
    }

    /* ══════════════════════════════════════════════════════════
     *  PROVEEDORES
     * ══════════════════════════════════════════════════════════ */
    public function proveedores()
    {
        $proveedores = Proveedor::orderBy('razon_social')->get();
        return view('admin.proveedores', compact('proveedores'));
    }

    public function proveedoresStore(Request $request)
    {
        $request->validate([
            'numero_documento' => 'required|unique:proveedores,numero_documento',
            'razon_social'     => 'required|string|max:150',
        ]);
        Proveedor::create(array_merge(
            $request->only(['tipo_documento','numero_documento','razon_social','direccion','telefono','email']),
            ['id'=>$this->nextId(Proveedor::class),'estado'=>1]
        ));
        return back()->with('success','Proveedor creado.');
    }

    public function proveedoresUpdate(Request $request, $id)
    {
        $p = Proveedor::findOrFail($id);
        $request->validate(['numero_documento'=>'required|unique:proveedores,numero_documento,'.$id,'razon_social'=>'required']);
        $p->update($request->only(['tipo_documento','numero_documento','razon_social','direccion','telefono','email','estado']));
        return back()->with('success','Proveedor actualizado.');
    }

    public function proveedoresDestroy($id)
    {
        Proveedor::findOrFail($id)->update(['estado'=>0]);
        return back()->with('success','Proveedor desactivado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  CLIENTES
     * ══════════════════════════════════════════════════════════ */
    public function clientes()
    {
        $clientes = Cliente::orderBy('nombre_razon_social')->get();
        return view('admin.clientes', compact('clientes'));
    }

    public function clientesStore(Request $request)
    {
        $request->validate([
            'numero_documento'   => 'required|unique:clientes,numero_documento',
            'nombre_razon_social'=> 'required|string|max:150',
        ]);
        Cliente::create(array_merge(
            $request->only(['tipo_documento','numero_documento','nombre_razon_social','direccion','telefono','email']),
            ['id'=>$this->nextId(Cliente::class)]
        ));
        return back()->with('success','Cliente creado.');
    }

    public function clientesUpdate(Request $request, $id)
    {
        $c = Cliente::findOrFail($id);
        $request->validate(['numero_documento'=>'required|unique:clientes,numero_documento,'.$id,'nombre_razon_social'=>'required']);
        $c->update($request->only(['tipo_documento','numero_documento','nombre_razon_social','direccion','telefono','email']));
        return back()->with('success','Cliente actualizado.');
    }

    public function clientesDestroy($id)
    {
        $c = Cliente::findOrFail($id);
        if ($c->ventas()->count()) return back()->with('error','No se puede eliminar: tiene ventas asociadas.');
        $c->delete();
        return back()->with('success','Cliente eliminado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  ALMACENES
     * ══════════════════════════════════════════════════════════ */
    public function almacenes()
    {
        $almacenes = Almacen::orderBy('nombre')->get();
        return view('admin.almacenes', compact('almacenes'));
    }

    public function almacenesStore(Request $request)
    {
        $request->validate(['nombre'=>'required|string|max:100']);
        Almacen::create(['id'=>$this->nextId(Almacen::class),'nombre'=>$request->nombre,'direccion'=>$request->direccion,'estado'=>1]);
        return back()->with('success','Almacén creado.');
    }

    public function almacenesUpdate(Request $request, $id)
    {
        Almacen::findOrFail($id)->update(['nombre'=>$request->nombre,'direccion'=>$request->direccion,'estado'=>$request->estado??1]);
        return back()->with('success','Almacén actualizado.');
    }

    public function almacenesDestroy($id)
    {
        Almacen::findOrFail($id)->update(['estado'=>0]);
        return back()->with('success','Almacén desactivado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  LOTES
     * ══════════════════════════════════════════════════════════ */
    public function lotes()
    {
        $lotes    = Lote::with('producto')->orderBy('fecha_vencimiento')->get();
        $productos = Producto::where('estado',1)->orderBy('nombre')->get();
        return view('admin.lotes', compact('lotes','productos'));
    }

    public function lotesStore(Request $request)
    {
        $request->validate([
            'producto_id'      => 'required',
            'codigo_lote'      => 'required|string|max:50',
            'fecha_vencimiento'=> 'required|date',
            'stock_inicial'    => 'required|integer|min:1',
        ]);
        Lote::create(array_merge(
            $request->only(['producto_id','codigo_lote','fecha_fabricacion','fecha_vencimiento','stock_inicial']),
            ['id'=>$this->nextId(Lote::class),'stock_actual'=>$request->stock_inicial,'estado'=>1]
        ));
        return back()->with('success','Lote creado.');
    }

    public function lotesUpdate(Request $request, $id)
    {
        Lote::findOrFail($id)->update($request->only(['codigo_lote','fecha_fabricacion','fecha_vencimiento','stock_actual','estado']));
        return back()->with('success','Lote actualizado.');
    }

    public function lotesDestroy($id)
    {
        Lote::findOrFail($id)->update(['estado'=>0]);
        return back()->with('success','Lote desactivado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  VENTAS
     * ══════════════════════════════════════════════════════════ */
    public function ventas()
    {
        $ventas = Venta::with(['cliente','usuario'])->orderBy('fecha_venta','desc')->get();
        return view('admin.ventas', compact('ventas'));
    }

    public function ventaShow($id)
    {
        $venta = Venta::with(['cliente','usuario','detalles.producto','pagos.metodoPago'])->findOrFail($id);
        return view('admin.venta_show', compact('venta'));
    }

    /* ══════════════════════════════════════════════════════════
     *  COMPRAS
     * ══════════════════════════════════════════════════════════ */
    public function compras()
    {
        $compras = Compra::with(['proveedor','usuario'])->orderBy('fecha_compra','desc')->get();
        return view('admin.compras', compact('compras'));
    }

    public function compraShow($id)
    {
        $compra = Compra::with(['proveedor','usuario','detalles.producto'])->findOrFail($id);
        return view('admin.compra_show', compact('compra'));
    }

    /* ══════════════════════════════════════════════════════════
     *  CAJAS
     * ══════════════════════════════════════════════════════════ */
    public function cajas()
    {
        $cajas = Caja::with('usuario')->orderBy('fecha_apertura','desc')->get();
        return view('admin.cajas', compact('cajas'));
    }

    public function cajaTurno()
    {
        $usuario     = session('usuario');
        $cajaAbierta = Caja::where('usuario_id',(string)$usuario->id)->where('estado','Abierta')->first();
        $pagos = collect(); $ventas = collect(); $resumen = collect(); $totalCaja = 0;
        $historial = Caja::where('usuario_id',(string)$usuario->id)->orderByDesc('fecha_apertura')->take(5)->get();
        if ($cajaAbierta) {
            $pagos   = Pago::with(['venta.cliente','metodoPago'])->where('caja_id',$cajaAbierta->id)->orderByDesc('created_at')->get();
            $ventas  = Venta::with('cliente')->where('usuario_id',(string)$usuario->id)->whereDate('fecha_venta',today())->orderByDesc('fecha_venta')->get();
            $resumen = $pagos->groupBy(fn($p)=>$p->metodoPago->nombre??'Sin método')->map(fn($g)=>$g->sum('monto'));
            $totalCaja = $cajaAbierta->monto_apertura + $pagos->sum('monto');
        }
        return view('admin.caja_turno', compact('cajaAbierta','pagos','ventas','resumen','totalCaja','historial'));
    }

    public function cajaAbrir(Request $request)
    {
        $usuario = session('usuario');
        if (Caja::where('usuario_id',(string)$usuario->id)->where('estado','Abierta')->exists())
            return back()->with('error','Ya tienes una caja abierta.');
        $request->validate(['monto_apertura'=>'required|numeric|min:0']);
        Caja::create(['id'=>$this->nextId(Caja::class),'usuario_id'=>(string)$usuario->id,
                      'monto_apertura'=>$request->monto_apertura,'fecha_apertura'=>now(),'estado'=>'Abierta']);
        return redirect()->route('admin.cajas.turno')->with('success','Caja abierta correctamente.');
    }

    public function cajaCerrar(Request $request)
    {
        $usuario = session('usuario');
        $caja = Caja::where('usuario_id',(string)$usuario->id)->where('estado','Abierta')->firstOrFail();
        $request->validate(['monto_cierre'=>'required|numeric|min:0']);
        $caja->update(['monto_cierre'=>$request->monto_cierre,'fecha_cierre'=>now(),'estado'=>'Cerrada']);
        return redirect()->route('admin.cajas.turno')->with('success','Caja cerrada correctamente.');
    }

    /* ══════════════════════════════════════════════════════════
     *  KARDEX
     * ══════════════════════════════════════════════════════════ */
    public function kardex(Request $request)
    {
        $query = Kardex::with(['producto','almacen'])->orderBy('fecha', $request->get('orden','desc'));

        if ($request->filled('producto_id')) $query->where('producto_id', $request->producto_id);
        if ($request->filled('tipo'))        $query->where('tipo_movimiento', $request->tipo);
        if ($request->filled('almacen_id'))  $query->where('almacen_id', $request->almacen_id);
        if ($request->filled('fecha_desde')) $query->whereDate('fecha', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $query->whereDate('fecha', '<=', $request->fecha_hasta);

        $porPagina   = in_array($request->get('por_pagina'), [20,50,100,999]) ? (int)$request->por_pagina : 20;
        $movimientos = $porPagina === 999 ? $query->paginate(9999) : $query->paginate($porPagina);
        $productos   = Producto::where('estado',1)->orderBy('nombre')->get();
        $almacenes   = Almacen::where('estado',1)->get();
        return view('admin.kardex', compact('movimientos','productos','almacenes'));
    }

    public function kardexStore(Request $request)
    {
        $request->validate([
            'producto_id'    => 'required',
            'almacen_id'     => 'required',
            'tipo_movimiento'=> 'required|in:entrada,salida,ajuste,transferencia',
            'cantidad'       => 'required|integer|min:1',
            'motivo'         => 'required|string|max:255',
        ]);

        $usuario = session('usuario');

        // Calcular saldo actual
        $ultimo = Kardex::where('producto_id',$request->producto_id)
                        ->where('almacen_id',$request->almacen_id)
                        ->orderByDesc('fecha')->first();
        $saldoAnterior = $ultimo ? $ultimo->saldo_actual : 0;
        $saldo = in_array($request->tipo_movimiento,['entrada'])
                 ? $saldoAnterior + $request->cantidad
                 : $saldoAnterior - $request->cantidad;

        Kardex::create([
            'id'             => $this->nextId(Kardex::class),
            'producto_id'    => $request->producto_id,
            'almacen_id'     => $request->almacen_id,
            'usuario_id'     => (string)$usuario->id,
            'tipo_movimiento'=> $request->tipo_movimiento,
            'cantidad'       => $request->cantidad,
            'saldo_actual'   => max(0, $saldo),
            'motivo'         => $request->motivo,
            'fecha'          => now(),
        ]);

        // Actualizar stock en producto_almacen si existe
        ProductoAlmacen::updateOrCreate(
            ['producto_id'=>$request->producto_id,'almacen_id'=>$request->almacen_id],
            ['stock' => max(0, $saldo)]
        );

        return back()->with('success','Movimiento registrado en Kardex.');
    }

    public function kardexDestroy($id)
    {
        Kardex::findOrFail($id)->delete();
        return back()->with('success','Movimiento eliminado.');
    }

    /* ══════════════════════════════════════════════════════════
     *  REPORTES
     * ══════════════════════════════════════════════════════════ */
    public function reports()
    {
        $productosStockBajo = Producto::with(['categoria','marca'])->where('estado',1)->get()
            ->filter(fn($p)=>$p->stock_total<=$p->stock_minimo)->values();
        $movimientos       = Kardex::with('producto')->orderBy('fecha','desc')->take(20)->get();
        $resumenCategorias = Categoria::withCount('productos')->get();
        return view('admin.reports', compact('productosStockBajo','movimientos','resumenCategorias'));
    }

    /* ══════════════════════════════════════════════════════════
     *  CONFIGURACIÓN
     * ══════════════════════════════════════════════════════════ */
    public function configuracion()
    {
        $config      = Configuracion::first();
        $metodosPago = MetodoPago::where('estado',1)->get();
        $unidades    = UnidadMedida::all();
        $marcas      = Marca::all();
        return view('admin.configuracion', compact('config','metodosPago','unidades','marcas'));
    }

    public function configuracionSave(Request $request)
    {
        $request->validate(['nombre_empresa'=>'required|string|max:200','moneda'=>'required|string|max:10','impuesto'=>'required|numeric|min:0|max:100']);
        $config = Configuracion::firstOrNew([]);
        $config->fill($request->only(['nombre_empresa','moneda','impuesto']));
        if ($request->hasFile('logo'))
            $config->logo_path = $request->file('logo')->store('logos','public');
        $config->save();
        return back()->with('success','Configuración guardada correctamente.');
    }
}
