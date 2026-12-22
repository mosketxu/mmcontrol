<?php

namespace App\Http\Controllers;

use App\Exports\PedidosExport;
use App\Models\Entidad;
use App\Models\Idioma;
use App\Models\Laminado;
use App\Models\Mes;
use App\Models\Pedido;
use App\Models\PedidoparcialDetalle;
use App\Models\PedidoParcial;
use App\Models\PedidoProducto;
use App\Models\Responsable;
use App\Models\UserEmpresa;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class PedidoController extends Controller
{

    public function __construct(){
        $this->middleware('can:pedido.index')->only('index');;
        $this->middleware('can:pedido.edit')->only('nuevo','editar','update','parcial','albaranEmail');
    }

    public function tipo($tipo,$ruta,Request $request ){

        $search=$request->search;
        $filtroreferencia=$request->filtroreferencia;
        $filtroisbn=$request->filtroisbn;
        $filtroalbaran=trim((string)$request->filtroalbaran); // nº de albarán: localiza su pedido (ignora estado y fechas)
        $filtroresponsable=$request->filtroresponsable == '0' ? '' : $request->filtroresponsable;
        $filtrocliente=$request->filtrocliente;
        $filtroidioma=$request->filtroidioma;
        $filtroproveedor=$request->filtroproveedor;
        $filtrolaminado=$request->filtrolaminado;

        if($request->filtroestado==''){$filtroestado='0';}
        elseif($request->filtroestado == '3'){$filtroestado='';}
        else{$filtroestado=$request->filtroestado;}

        $filtroestado=$request->filtroestado == '' ? '0' : $request->filtroestado;
        $filtrofacturado=$request->filtrofacturado;
        $filtroarchivos=$request->filtroarchivos;
        $filtromaqueta=$request->filtromaqueta;
        $filtroplotter=$request->filtroplotter;
        $filtroentrega=$request->filtroentrega;
        $filtrolaminado=$request->filtrolaminado;
        $filtroanyo=$request->filtroanyo;
        $filtromes=$request->filtromes;

        $entidades=Entidad::orderBy('entidad')->get();
        $clientes=$entidades->whereIn('entidadtipo_id',['1','2']);
        $proveedores=$entidades->whereIn('entidadtipo_id',['2','3']);
        $meses=Mes::orderBy('id')->get();
        $responsables=Responsable::where('activo','1')->get();
        $laminados=Laminado::get();
        $idiomas=Idioma::orderBy('nombre')->get();
        // Opciones del combo «Albarán» (nº de albarán · pedido · cliente)
        $albaranes=\DB::table('pedido_parciales')
            ->join('pedidos','pedido_parciales.pedido_id','=','pedidos.id')
            ->join('entidades','pedidos.cliente_id','=','entidades.id')
            ->where('pedidos.tipo',$tipo)
            ->orderByDesc('pedido_parciales.id')
            ->get(['pedido_parciales.id','pedidos.id as pedido','entidades.entidad'])
            ->map(fn($a)=>['id'=>(string)$a->id,'label'=>$a->id.' · pedido '.$a->pedido.' · '.$a->entidad])->values();

        $pedidos= Pedido::query()
            ->with('cliente','proveedor','laminado')
            ->join('entidades','pedidos.cliente_id','=','entidades.id')
            ->leftjoin('pedido_productos','pedido_productos.pedido_id','=','pedidos.id')
            ->leftjoin('productos','pedido_productos.producto_id','=','productos.id')
            ->leftjoin('laminados','pedidos.laminado_id','=','laminados.id')
            ->select('entidades.entidad as cli', 'entidades.nif','entidades.emailadm','productos.isbn as isbn','productos.referencia as ref','pedidos.*','laminados.name',)
            ->where('pedidos.tipo',$tipo)
            ->search('pedidos.id',$search)
            ->when($filtroreferencia != '', function ($query) use ($filtroreferencia, $tipo) {
                if ($tipo == 1) {
                    $query->where('productos.referencia', 'like', '%' . $filtroreferencia . '%');
                } else {
                    $query->where('pedidos.descripcion', 'like', '%' . $filtroreferencia . '%');
                }
            })
            ->when($filtroisbn!='', function ($query) use($filtroisbn) {$query->where('productos.isbn','like','%'.$filtroisbn.'%');})
            ->when($filtroresponsable!='', function ($query) use($filtroresponsable){$query->where('pedidos.responsable','like','%'.$filtroresponsable.'%');})
            ->when($filtrocliente!='', function ($query) use($filtrocliente) {$query->where('pedidos.cliente_id',$filtrocliente);})
            ->when($filtroidioma!='', function ($query) use($filtroidioma) {$query->where('pedidos.idioma_id',$filtroidioma);})
            ->when($filtroproveedor!='', function ($query) use($filtroproveedor) {$query->where('pedidos.proveedor_id',$filtroproveedor);})
            ->when($filtroalbaran!='', function ($query) use($filtroalbaran) {
                $query->whereExists(function($q) use($filtroalbaran){
                    $q->select(\DB::raw(1))->from('pedido_parciales')
                      ->whereColumn('pedido_parciales.pedido_id','pedidos.id')
                      ->where('pedido_parciales.id',(int)$filtroalbaran);
                });
            })
            ->when($filtroestado!='' && $filtroestado!='3' && $filtroalbaran=='', function ($query) use($filtroestado) {$query->where('pedidos.estado',$filtroestado);})
            ->when($filtrofacturado!='', function ($query) use($filtrofacturado) {$query->where('pedidos.facturado',$filtrofacturado);})
            ->when($filtroarchivos!='', function ($query) use($filtroarchivos) {$query->where('pedidos.ctrarchivos',$filtroarchivos);})
            ->when($filtromaqueta!='', function ($query) use($filtromaqueta) {$query->where('pedidos.ctrmaqueta',$filtromaqueta);})
            ->when($filtroplotter!='', function ($query) use($filtroplotter) {$query->where('pedidos.ctrplotter',$filtroplotter);})
            ->when($filtroentrega!='', function ($query) use($filtroentrega) {$query->where('pedidos.ctrentrega',$filtroentrega);})
            // ->when($filtrolaminadoplastico!='', function ($query) use($filtrolaminadoplastico) {$query->where('pedidos.laminadoplastico',$filtrolaminadoplastico);})
            ->when($filtrolaminado!='', function ($query) use($filtrolaminado) {$query->where('pedidos.laminado_id',$filtrolaminado);})
            ->when($filtroalbaran=='',fn($q)=>$q->searchYear('fechapedido',$filtroanyo)->searchMes('fechapedido',$filtromes))
            ->orderBy('pedidos.estado','asc')
            ->orderBy('entidades.entidad','asc')
            ->orderBy('pedidos.fechaentrega','asc')
            ->orderBy('pedidos.id','desc')
            ->groupBy('pedidos.id')
            ->paginate(30);

        return view('pedidos.index',compact(['tipo','ruta','entidades','clientes','proveedores','meses','responsables','pedidos','laminados','idiomas',
        'search','filtroalbaran','albaranes','filtroreferencia','filtroisbn','filtroresponsable','filtrocliente','filtroidioma','filtroproveedor','filtroestado','filtrolaminado','filtrofacturado','filtroarchivos','filtromaqueta','filtroplotter','filtroentrega','filtroanyo','filtromes']));
    }

    public function stock($tipo,$ruta){
        $titulo="Stock y consumos";

        return view('pedidos.stock', compact('tipo','ruta','titulo'));
    }

    public function nuevo($tipo,$ruta){
        $titulo=$tipo=='1' ? 'Nuevo Pedido Editorial' : 'Nuevo Pedido Packaging/Propios';
        return view('pedidos.create',compact('tipo','ruta','titulo'));
    }

    public function ficha($pedId,$tipo){
        $pdf = new Dompdf();
        $pedido=Pedido::with('cliente', 'idioma')->find($pedId);
        $pdf = \PDF::loadView('pedidos.fichapdf', compact('pedido'));
        $pdf->setPaper('a4','portrait');
        return $pdf->stream('ficha.pdf'); //asi lo muestra por pantalla
    }

    // ?v=1 (por defecto) albarán valorado; ?v=0 sin valorar (sin precios ni importes).
    public function albaran(Request $request,$pedidoid,$ruta,$parcialid){
        $valorado=$request->query('v','1')!=='0';
        return $this->albaranPdf($parcialid,$valorado)->stream('albaran'.($valorado ? '' : '-sin-valorar').'.pdf'); //asi lo muestra por pantalla
    }

    // PDF del albarán (también lo usa el envío por email).
    public function albaranPdf($parcialid,$valorado=true){
        $parcial=PedidoParcial::find($parcialid);
        $pedido=Pedido::find($parcial->pedido_id);
        $entidad=Entidad::find($pedido->cliente_id);
        $detalles=PedidoparcialDetalle::where('parcial_id',$parcialid)->get();
        $pedidoproductos=PedidoProducto::with('producto')->where('pedido_id',$pedido->id)->orderBy('orden')->orderBy('id')->get();
        // Albarán valorado: la línea sin precio propio toma el del pedido (misma referencia; o la única línea del pedido).
        // Solo para mostrar: no se guarda nada en las líneas del albarán.
        if($valorado){
            foreach($detalles as $d){
                if((float)$d->precio_ud>0) continue;
                $precio=$parcial->precioDelPedido($d->concepto);
                if($precio>0){
                    $d->precio_ud=$precio;
                    $d->total=round($d->cantidad*$precio,2);
                }
            }
        }
        $pdf = \PDF::loadView('pedidos.albaranpdf', compact('pedido','parcial','entidad','detalles','valorado','pedidoproductos'));
        $pdf->setPaper('a4','portrait');
        return $pdf;
    }

    public function entrada($pedidoid,$tipo,$ruta){

        $pdf = new Dompdf();

        $p=Pedido::find($pedidoid);
        app()->setLocale(strtolower($p->idioma?->nombre ?? 'es'));

        $pedido = Pedido::with(['cliente','contacto','idioma','distribuciones','subpedidos','tareas','laminado','caja',])->find($pedidoid);
        // Especificaciones cliente (ficha del cliente) también en el PDF de la entrada de pedido (petición de Marta 22-dic-2026).
        // Son notas internas: a un usuario con rol Cliente no se le muestran.
        $especificacionesCliente = (auth()->user()?->hasRole('Cliente')) ? null : $pedido?->cliente?->especificaciones;

        if($tipo=='1'){
            // Editorial: un único producto por pedido.
            $vista='pedidos.fichaentradaeditorialpdf';
            $productos = PedidoProducto::with('producto')->where('pedido_id',$pedidoid)->first()?->producto;
            $pdf = \PDF::loadView($vista, compact('pedido','productos','especificacionesCliente'));
        }else{
            // Packaging/Propios: varias líneas de producto, cada una con su propia cantidad.
            $vista='pedidos.fichaentradaotrospdf';
            $pedidoproductos = PedidoProducto::with('producto')->where('pedido_id',$pedidoid)->get();
            $pdf = \PDF::loadView($vista, compact('pedido','pedidoproductos','especificacionesCliente'));
        }

        $pdf->setPaper('a4','portrait');
        return $pdf->stream('pedido.pdf'); //asi lo muestra por pantalla
    }

    public function editar(Pedido $pedido,$ruta){
        $tipo=$pedido->tipo;
        $titulo=$tipo=='1' ? 'Pedido Editorial' : 'Pedido Packaging/Propio';
        return view('pedidos.edit',compact('pedido','tipo','ruta','titulo'));
    }

    public function parciales(Pedido $pedido, $ruta){
        return view('pedidos.parciales',compact('pedido','ruta'));
    }

    public function parcial(Pedido $pedido, $ruta,$parcialid){
        $tipo=$pedido->tipo;
        return view('pedidos.parcial',compact('pedido','ruta','parcialid','tipo'));
    }

    public function albaranEmail(Pedido $pedido, $ruta,$parcialid){
        abort_if(Auth::user()->hasRole('Cliente'),403);
        abort_unless(PedidoParcial::where('id',$parcialid)->where('pedido_id',$pedido->id)->exists(),404);
        return view('pedidos.albaranemail',compact('pedido','ruta','parcialid'));
    }

    public function archivos(Pedido $pedido, $ruta){
        return view('pedidos.archivos',compact('pedido','ruta'));
    }

    public function subpedidos(Pedido $pedido, $ruta){
        return view('pedidos.subpedidos',compact('pedido','ruta'));
    }

    public function tareas(Pedido $pedido, $ruta){
        return view('pedidos.tareas',compact('pedido','ruta'));
    }

    public function incidencias(Pedido $pedido, $ruta){
        return view('pedidos.incidencias',compact('pedido','ruta'));
    }

    public function retrasos(Pedido $pedido, $ruta){
        return view('pedidos.retrasos',compact('pedido','ruta'));
    }

    public function distribuciones(Pedido $pedido, $ruta){
        return view('pedidos.distribuciones',compact('pedido','ruta'));
    }

   public function export(\Illuminate\Http\Request $request,$tipo){
        // Los filtros llegan en la query string (los mismos nombres que en la lista); vacío = sin filtrar
        $search=(string) $request->query('search','');
        $filtroreferencia=(string) $request->query('filtroreferencia','');
        $filtroisbn=(string) $request->query('filtroisbn','');
        $filtroresponsable=(string) $request->query('filtroresponsable','');
        $filtrocliente=(string) $request->query('filtrocliente','');
        $filtroproveedor=(string) $request->query('filtroproveedor','');
        $filtrolaminado=(string) $request->query('filtrolaminado','');
        $filtroanyo=(string) $request->query('filtroanyo','');
        $filtromes=(string) $request->query('filtromes','');
        $filtroestado=(string) $request->query('filtroestado','');
        $filtrofacturado=(string) $request->query('filtrofacturado','');

        if($tipo=='1')
            $pedidos= Pedido::query()
                ->leftjoin('entidades as clientes','pedidos.cliente_id','=','clientes.id')
                ->leftjoin('pedido_productos','pedido_productos.pedido_id','=','pedidos.id')
                ->leftjoin('productos','pedido_productos.producto_id','=','productos.id')
                ->leftjoin('idiomas','pedidos.idioma_id','=','idiomas.id')
                ->leftjoin('entidades as imprenta','pedidos.proveedor_id','=','imprenta.id')
                ->leftjoin('laminados','pedidos.laminado_id','=','laminados.id')
                ->select('clientes.id as entidadId','clientes.entidad as cliente',
                'pedidos.id','pedidos.descripcion','pedidos.responsable','imprenta.entidad as imprenta',
                'pedidos.facturadopor','idiomas.nombre as idioma',
                'pedidos.fechapedido','pedidos.fechaarchivos','pedidos.fechamaqueta','pedidos.ctrarchivos','pedidos.ctrmaqueta','pedidos.fechaplotter','pedidos.ctrplotter','pedidos.fechaentrega','pedidos.ctrentrega',
                'productos.isbn','productos.referencia',
                'pedidos.tiradaprevista','pedidos.tiradareal','pedidos.estado','pedidos.facturado',
                'laminados.name as laminado',
                'pedidos.consumo','pedidos.unidad_consumo',
                'pedidos.otros',
                )
                ->where('pedidos.tipo',$tipo)
                ->search('pedidos.id',$search)
                ->when($filtroreferencia!='', function ($query) use($filtroreferencia){
                    $query->where('productos.referencia','like','%'.$filtroreferencia.'%');
                })
                ->when($filtroisbn!='', function ($query) use($filtroisbn){
                    $query->where('productos.isbn','like','%'.$filtroisbn.'%');
                })
                ->when($filtroresponsable!='', function ($query) use($filtroresponsable){
                    $query->where('pedidos.responsable','like','%'.$filtroresponsable.'%');
                })
                ->when($filtrocliente!='', function ($query) use($filtrocliente){
                    $query->where('pedidos.cliente_id',$filtrocliente);
                    })
                ->when($filtroproveedor!='', function ($query) use($filtroproveedor){
                    $query->where('pedidos.proveedor_id',$filtroproveedor);
                    })
                ->when($filtrolaminado!='', function ($query) use($filtrolaminado){
                    $query->where('pedidos.laminado_id',$filtrolaminado);
                    })
                ->when($filtroestado!='' && $filtroestado!='3', function ($query) use($filtroestado){
                    $query->where('pedidos.estado',$filtroestado);
                })
                ->when($filtrofacturado!='', function ($query) use($filtrofacturado){
                    $query->where('pedidos.facturado',$filtrofacturado);
                })
                ->searchYear('fechapedido',$filtroanyo)
                ->searchMes('fechapedido',$filtromes)
                ->orderBy('pedidos.fechapedido','desc')
                ->orderBy('pedidos.id','desc')
                ->groupBy('pedidos.id')
                ->get();
        else
            $pedidos= Pedido::query()
                ->leftjoin('entidades','pedidos.cliente_id','=','entidades.id')
                ->leftjoin('pedido_productos','pedido_productos.pedido_id','=','pedidos.id')
                ->leftjoin('productos','pedido_productos.producto_id','=','productos.id')
                ->leftjoin('idiomas','pedidos.idioma_id','=','idiomas.id')
                ->select('entidades.id as entidadId','entidades.entidad',
                'pedidos.id','pedidos.descripcion','pedidos.responsable','pedidos.facturadopor','idiomas.nombre as idioma',
                'pedidos.fechapedido','pedidos.fechaarchivos','pedidos.fechamaqueta','pedidos.ctrarchivos','pedidos.ctrmaqueta','pedidos.fechaplotter','pedidos.ctrplotter','pedidos.fechaentrega','pedidos.ctrentrega','pedidos.tiradaprevista','pedidos.tiradareal',
                'productos.isbn','productos.referencia',
                'pedidos.estado','pedidos.facturado','otros',
                )
                ->where('pedidos.tipo',$tipo)
                ->search('pedidos.id',$search)
                ->when($filtroreferencia!='', function ($query) use($filtroreferencia){
                    $query->where('productos.referencia','like','%'.$filtroreferencia.'%');
                })
                ->when($filtroisbn!='', function ($query) use($filtroisbn){
                    $query->where('productos.isbn','like','%'.$filtroisbn.'%');
                })
                ->when($filtroresponsable!='', function ($query) use($filtroresponsable){
                    $query->where('pedidos.responsable','like','%'.$filtroresponsable.'%');
                })
                ->when($filtrocliente!='', function ($query) use($filtrocliente){
                    $query->where('pedidos.cliente_id',$filtrocliente);
                    })
                ->when($filtroproveedor!='', function ($query) use($filtroproveedor){
                    $query->where('pedidos.proveedor_id',$filtroproveedor);
                    })
                ->when($filtroestado!='' && $filtroestado!='3', function ($query) use($filtroestado){
                    $query->where('pedidos.estado',$filtroestado);
                })
                ->when($filtrofacturado!='', function ($query) use($filtrofacturado){
                    $query->where('pedidos.facturado',$filtrofacturado);
                })
                ->searchYear('fechapedido',$filtroanyo)
                ->searchMes('fechapedido',$filtromes)
                ->orderBy('pedidos.fechapedido','desc')
                ->orderBy('pedidos.id','desc')
                ->groupBy('pedidos.id')
                ->get();

        if(Auth::user()->hasRole('Cliente')){
            $empresascliente=UserEmpresa::where('user_id',Auth::user()->id)->pluck('entidad_id');
            $pedidos=$pedidos->whereIn('entidadId',$empresascliente);
        }

        return Excel::download(new PedidosExport($pedidos,$tipo), 'pedidos.xlsx');
    }
}
