<?php

namespace App\Http\Livewire\Pedido;

use App\Models\Entidad;
use App\Models\EntidadDestino;
use App\Models\Pedido;
use App\Models\PedidoParcial as ModelsPedidoParcial;
use App\Models\PedidoparcialDetalle;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PedidoParcial extends Component
{
    public $pedido;
    public $destinocalculado;
    public $parcial;
    public $parcialdetalles;
    public $ruta;
    public $tipo;
    public $escliente='';
    // public $pedidoparcial;

    protected function rules(){
        return [
            'parcial.fecha'=>'date|required',
            'parcial.cantidad'=>'nullable|numeric',
            'parcial.importe'=>'nullable|numeric',
            'parcial.comentario'=>'nullable',
            'parcial.destino'=>'required',
            'parcial.atencion'=>'nullable',
            'parcial.direccion'=>'nullable',
            'parcial.localidad'=>'nullable',
            'parcial.cp'=>'nullable',
            'parcial.horario'=>'nullable',
            'parcial.tfno'=>'nullable',
            'parcial.observaciones'=>'nullable',
        ];
    }

    public function messages(){
        return [
            'parcial.fecha.required'=>'La Fecha es necesaria',
            'parcial.fecha.date'=>'La Fecha debe ser válida',
            'parcial.cantidad.numeric'=>'La Cantidad deber ser numérica',
            'parcial.importe.numeric'=>'El Importe deber ser numérico',
            'parcial.destino.required'=>'El destino es necesario',
        ];
    }
    public function mount($pedidoid,$ruta,$tipo,$parcialid){

        $this->pedido=Pedido::find($pedidoid);
        $this->parcial=ModelsPedidoParcial::find($parcialid);
        $this->ruta=$ruta;
        $this->tipo=$tipo;
        $this->escliente=Auth::user()->hasRole('Cliente')? 'disabled' : '';
    }

    public function render(){
        $entidad=Entidad::find($this->pedido->cliente_id);
        $destinos=EntidadDestino::where('entidad_id',$this->pedido->cliente_id)->get();
        // Solo se pregunta mientras el albarán no tiene destino.
        $porElegir=($this->parcial->destino || $this->escliente) ? collect() : $this->pedido->destinosDeDistribucion();
        return view('livewire.pedido.pedido-parcial',compact('entidad','destinos','porElegir'));
    }

    public function updatedDestinocalculado(){
        $this->parcial->copiarDestino(EntidadDestino::where('entidad_id',$this->pedido->cliente_id)->find($this->destinocalculado));
    }

    // Respuesta a «¿para qué destino es este albarán?»: rellena y guarda.
    public function elegirDestino($destinoid){
        $d=$this->pedido->destinosDeDistribucion()->firstWhere('id',(int)$destinoid);
        if(!$d || $this->escliente) return;
        $this->parcial->copiarDestino($d);
        $this->save();
    }

    public function save(){
        $parc = ModelsPedidoParcial::find($this->parcial->id);

        $parc->destino=$this->parcial->destino;
        $parc->atencion=$this->parcial->atencion;
        $parc->direccion=$this->parcial->direccion;
        $parc->localidad=$this->parcial->localidad;
        $parc->cp=$this->parcial->cp;
        $parc->horario=$this->parcial->horario;
        $parc->tfno=$this->parcial->tfno;
        $parc->observaciones=$this->parcial->observaciones;
        $parc->save();

        $this->dispatchBrowserEvent('notify', 'Guardado con éxito.');
    }
}
