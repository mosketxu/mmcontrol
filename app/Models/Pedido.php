<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Carbon;

class Pedido extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable=['id','tipo','cliente_id','idioma_id','descripcion','responsable','presupuesto_id','pedidocliente','oferta_id','contacto_id',
        'proveedor_id','facturadopor','fechapedido','fechaarchivos','fechamaqueta','ctrarchivos','ctrmaqueta','fechaplotter','ctrplotter','fechaentrega','ctrentrega',
        'tiradaprevista','tiradareal','precio','preciototal','parcial','muestra','pruebacolor','laminadoplastico','laminado_id','consumo','unidad_consumo','estado','facturado','caja_id','etiqueta','uds_caja',
        'transporte','hayDistribuciones','hayFacturaciones','hayIncidencias','hayParciales','hayRetrasos','hayFacturacion','haySubpedidos','hayTareas','otros'];

    public function cliente(){return $this->belongsTo(Entidad::class,'cliente_id','id')->withDefault(['entidad'=>'-']);}
    public function idioma(){return $this->belongsTo(Idioma::class, 'idioma_id');}
    public function presupuesto(){return $this->belongsTo(Presupuesto::class,'presupuesto_id','id');}
    public function proveedor(){return $this->belongsTo(Entidad::class,'proveedor_id','id')->withDefault(['entidad'=>'-']);}
    public function contacto(){return $this->belongsTo(Entidad::class,'contacto_id','id')->withDefault(['entidad'=>'-']);}
    public function caja(){return $this->belongsTo(Caja::class,'caja_id','id')->withDefault(['caja'=>'']);}
    public function pedidoproductos(){return $this->hasMany(PedidoProducto::class,'pedido_id','id');}
    public function pedidoprocesos(){return $this->hasMany(PedidoProceso::class,'pedido_id','id');}
    public function subpedidos(){return $this->hasMany(PedidoSubpedido::class, 'pedido_id');}
    public function tareas(){return $this->hasMany(PedidoTarea::class, 'pedido_id');}

    public function parciales(){return $this->hasMany(PedidoParcial::class,'pedido_id','id');}
    public function archivos(){return $this->hasMany(PedidoArchivo::class,'pedido_id','id');}
    public function incidencias(){return $this->hasMany(PedidoIncidencia::class,'pedido_id','id');}
    public function retrasos(){return $this->hasMany(PedidoRetraso::class,'pedido_id','id');}
    public function distribuciones(){return $this->hasMany(PedidoDistribucion::class,'pedido_id','id');}

    // Destinos del cliente elegidos en las distribuciones del pedido (sin repetir).
    public function destinosDeDistribucion(){
        return EntidadDestino::where('entidad_id',$this->cliente_id)
            ->whereIn('id',$this->distribuciones()->whereNotNull('entidad_destino_id')->pluck('entidad_destino_id'))
            ->orderBy('destino')->get();
    }

    // El destino del albarán cuando no hay duda: todas las distribuciones del pedido apuntan al mismo. Si no, null (se pregunta).
    public function destinoUnicoDeDistribucion(){
        $destinos=$this->destinosDeDistribucion();
        if($destinos->count()!==1) return null;
        $otras=$this->distribuciones()->where(fn($q)=>$q->whereNull('entidad_destino_id')->orWhere('entidad_destino_id','!=',$destinos[0]->id))->exists();
        return $otras ? null : $destinos[0];
    }
    public function facturadetalles(){return $this->hasMany(facturadetalle::class,'pedido_id','id');}
    public function laminado(){return $this->belongsTo(Laminado::class);}


    public function getStatusColorAttribute(){
        return [
            '0'=>['gray-200','En curso'],
            '1'=>['green-500','Finalizado'],
            '2'=>['red-500','Anulado']
        ][$this->estado] ?? ['gray-100',''];
    }

    public function getFacturadoColorAttribute(){
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-green-500','text-green-800'],
            '2'=>['text-blue-500','text-blue-800']
        ][$this->facturado] ?? ['text-gray-300',''];
    }

    public function getIncidenciasColorAttribute(){
        // $hay=$this->incidencias->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-red-500','text-red-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayIncidencias > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getRetrasosColorAttribute(){
        // $hay=$this->retrasos->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-red-500','text-red-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayRetrasos > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getParcialesColorAttribute(){
        // $hay=$this->parciales->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-pink-500','text-pink-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayParciales > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getDistribucionesColorAttribute(){
        // $hay=$this->parciales->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-orange-500','text-orange-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayDistribuciones > 0 ? "1" : "0"] ?? ['text-blue-500',''];
    }

    public function getArchivosColorAttribute(){
        // $hay=$this->archivos->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-green-500','text-green-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayArchivos > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getSubpedidosColorAttribute(){
        // $hay=$this->archivos->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-red-400','text-red-700'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->haySubpedidos > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getTareasColorAttribute(){
        // $hay=$this->archivos->count()> '0' ? '1' : '0';
        return [
            '0'=>['text-gray-300','text-gray-500'],
            '1'=>['text-green-500','text-green-800'],
        // ][$hay] ?? ['gray-500',''];
        ][(int) $this->hayTareas > 0 ? "1" : "0"] ?? ['text-gray-500',''];
    }

    public function getCtrlArchivosColorAttribute(){
        return [
            '0'=>['text-red-500','text-red-500'],
            '1'=>['text-green-500','text-green-800'],
        ][$this->ctrarchivos] ?? ['text-red-500','text-red-500'];
    }

    public function getCtrlMaquetaColorAttribute(){
        return [
            '0'=>['text-red-500','text-red-500'],
            '1'=>['text-green-500','text-green-800'],
        ][$this->ctrmaqueta] ?? ['text-red-500','text-red-500'];
    }

    public function getCtrlPlotterColorAttribute(){
        return [
            '0'=>['text-red-500','text-red-500'],
            '1'=>['text-green-500','text-green-800'],
        ][$this->ctrplotter] ?? ['text-red-500',''];
    }

    public function getCtrlEntregaColorAttribute(){
        return [
            '0'=>['text-red-500','text-red-500'],
            '1'=>['text-green-500','text-green-800'],
        ][$this->ctrentrega] ?? ['text-red-500',''];
    }

    public function getRutaficheroAttribute(){
        return $this->ruta.'/'.$this->fichero;
    }

    public function scopeImprimirpedido(){
        $pedido=Pedido::with('entidad')->find($this->id);
        $pdf = \PDF::loadView('pedido.pedidopdf', compact(['pedido']));
        Storage::put('public/'.$pedido->ruta.'/'.$pedido->fichero, $pdf->output());
        return $pdf->download($pedido->fichero);
    }

    public function getFPedidoAttribute(){
        if ($this->fechapedido) {
            return Carbon::parse($this->fechapedido)->format('d/m/y');
        } else {
            return '';
        }
    }

    public function getFPedido4Attribute(){
        if ($this->fechapedido) {
            return Carbon::parse($this->fechapedido)->format('d/m/Y');
        } else {
            return '';
        }
    }

    public function getFArchivosAttribute(){
        if ($this->fechaarchivos) {
            return Carbon::parse($this->fechaarchivos)->format('d/m/y');
        } else {
            return '';
        }
    }

    public function getFArchivos4Attribute(){
        if ($this->fechaarchivos) {
            return Carbon::parse($this->fechaarchivos)->format('d/m/Y');
        } else {
            return '';
        }
    }

    public function getFMaquetaAttribute(){
        if ($this->fechamaqueta) {
            return Carbon::parse($this->fechamaqueta)->format('d/m/y');
        } else {
            return '';
        }
    }

    public function getFMaqueta4Attribute(){
        if ($this->fechamaqueta) {
            return Carbon::parse($this->fechamaqueta)->format('d/m/Y');
        } else {
            return '';
        }
    }


    public function getFPlotterAttribute(){
        if ($this->fechaplotter) {
            return Carbon::parse($this->fechaplotter)->format('d/m/y');
        } else {
            return '';
        }
    }

    public function getFPlotter4Attribute(){
        if ($this->fechaplotter) {
            return Carbon::parse($this->fechaplotter)->format('d/m/Y');
        } else {
            return '';
        }
    }

    public function getFEntregaAttribute(){
        if ($this->fechaentrega) {
            return Carbon::parse($this->fechaentrega)->format('d/m/y');
        } else {
            return '';
        }
    }

    public function getFEntrega4Attribute(){
        if ($this->fechaentrega) {
            return Carbon::parse($this->fechaentrega)->format('d/m/Y');
        } else {
            return '';
        }
    }

    public function getStatusAttribute(){
        return [
            '0'=>['text-blue-500','Curso'],
            '1'=>['text-green-500','Fin.'],
            '2'=>['text-red-500','Canc.']
        ][$this->estado] ?? ['text-gray-100','-'];
    }

    public function getFactuAttribute(){
        return [
            '0'=>['text-red-500','No'],
            '1'=>['text-green-500','Sí.'],
            '2'=>['text-blue-500','Parcial'],
        ][$this->estado] ?? ['text-gray-100','-'];
    }

    public function scopeInYear($query, $year){
        return $query->whereBetween('fechapedido', [
            Carbon::create($year)->startOfYear(),
            Carbon::create($year)->endOfYear(),
        ]);
    }
}
