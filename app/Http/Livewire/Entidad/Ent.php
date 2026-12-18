<?php

namespace App\Http\Livewire\Entidad;

use App\Models\{CuentaBancaria, Entidad, EntidadContacto, EntidadTipo,  MetodoPago,Pais,Provincia, Responsable};
// use Illuminate\Support\Carbon;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;



class Ent extends Component
{
    public $entidad;
    public $contacto;
    public $entidadtipo;
    public $fechacli;
    public $fechaIni;
    public $contactoId;
    public $departamento;
    public $comentario;

    protected function rules(){
        return [
            'entidad.id'=>'nullable',
            'entidad.entidad'=>'required',
            'entidad.entidadtipo_id'=>'required',
            'entidad.responsable'=>'nullable',
            'entidad.nif'=>'nullable',
            'entidad.direccion'=>'nullable',
            'entidad.cp'=>'nullable|max:10',
            'entidad.localidad'=>'nullable',
            'entidad.provincia_id'=>'nullable',
            'entidad.pais_id'=>'nullable',
            'entidad.tfno'=>'nullable',
            'entidad.emailgral'=>'nullable',
            'entidad.emailadm'=>'nullable',
            'entidad.emailaux'=>'nullable',
            'entidad.web'=>'nullable',
            'entidad.banco1'=>'nullable',
            'entidad.banco2'=>'nullable',
            'entidad.iban1'=>'nullable',
            'entidad.iban2'=>'nullable',
            'entidad.cuenta_bancaria_id'=>'nullable',
            'entidad.metodopago_id'=>'nullable',
            'entidad.metodopago'=>'nullable',
            'entidad.diavencimiento'=>'numeric|nullable',
            'entidad.vencimientofechafactura'=>'nullable',
            'entidad.credito'=>'nullable',
            'entidad.importecredito'=>'numeric|nullable',
            'entidad.empresacredito'=>'nullable',
            'entidad.vigenciacredito'=>'nullable',
            'entidad.observaciones'=>'nullable',
            'entidad.especificaciones'=>'nullable',
            'fechaIni'=>'nullable|date',
        ];
    }

    public function messages(){
        return [
            'entidad.entidad.required' => 'El nombre de la entidad es necesario',
            'entidad.entidadtipo_id.required' => 'El tipo es necesario',
            'entidad.cuentactblepro.numeric' => 'La cuenta contable del proveedor debe ser numérica',
            'entidad.cuentactblecli.numeric' => 'La cuenta contable del cliente debe ser numérica',
            'entidad.cp.max' => 'El código postal debe ser inferior a 8 caracteres',
            'entidad.diafactura.diavencimiento' => 'El dia de vencimiento debe ser numérico',
        ];
    }

    public function mount(Entidad $entidad, Entidad $contacto,$entidadtipoId){
        $this->entidad=$entidad;
        $this->contacto=$contacto;

        $this->fechacli=$this->entidad->created_at;
        $this->fechaIni=$this->entidad->fecha_ini ? Carbon::parse($this->entidad->fecha_ini)->format('Y-m-d') : now()->format('Y-m-d');
        $this->entidad->entidadtipo_id=$entidadtipoId;
        $this->entidadtipo=EntidadTipo::find($entidadtipoId);
        if(!$this->entidad->id && !$this->entidad->cuenta_bancaria_id){
            $this->entidad->cuenta_bancaria_id=CuentaBancaria::where('es_defecto',true)->value('id');
        }
    }

    public function render(){
        if (!$this->entidad->estado) $this->entidad->estado=0;
        $entidad=$this->entidad;
        $contacto=$this->contacto;
        $this->contactoId=$contacto->id;
        $tiposentidad=EntidadTipo::orderby('id')->get();

        $responsables=Responsable::where('activo','1')->get();
        $metodopagos=MetodoPago::all();
        $provincias=Provincia::orderBy('provincia')->get();
        $paises=Pais::all();
        $cuentasbancarias=CuentaBancaria::orderBy('id')->get();
        return view('livewire.entidad.ent',compact('responsables','metodopagos','provincias','paises','tiposentidad','cuentasbancarias'));
    }

    public function save(){
        $this->validate();
        if($this->entidad->id){
            $i=$this->entidad->id;
            $this->validate([
                'entidad.entidad'=>[
                    'required',
                    Rule::unique('entidades','entidad')->ignore($this->entidad->id)],
                'entidad.nif'=>[
                    'nullable',
                    Rule::unique('entidades','nif')->ignore($this->entidad->id)],
                ]
            );
            $mensaje="Proveedor actualizado satisfactoriamente";
        }else{
            $this->validate([
                'entidad.entidad'=>'required|unique:entidades,entidad',
                'entidad.nif'=>'nullable|unique:entidades,nif',
                'entidad.cuentactblepro'=>'nullable|numeric|unique:entidades,cuentactblepro',
                'entidad.cuentactblecli'=>'nullable|numeric|unique:entidades,cuentactblecli',
                ]
            );
            $i=$this->entidad->id;
            $mensaje="Proveedor creado satisfactoriamente";
        }

        $ent=Entidad::updateOrCreate([
            'id'=>$i
            ],
            [
            'entidad'=>$this->entidad->entidad,
            'entidadtipo_id'=>$this->entidad->entidadtipo_id,
            'fecha_ini'=>$this->fechaIni ?: now()->format('Y-m-d'),
            'responsable'=>$this->entidad->responsable,
            'nif'=>$this->entidad->nif,
            'direccion'=>$this->entidad->direccion,
            'cp'=>$this->entidad->cp,
            'localidad'=>$this->entidad->localidad,
            'provincia_id'=>$this->entidad->provincia_id,
            'pais_id'=>$this->entidad->pais_id,
            'tfno'=>$this->entidad->tfno,
            'emailgral'=>$this->entidad->emailgral,
            'emailadm'=>$this->entidad->emailadm,
            'emailaux'=>$this->entidad->emailaux,
            'web'=>$this->entidad->web,
            'banco1'=>$this->entidad->banco1,
            'banco2'=>$this->entidad->banco2,
            'iban1'=>$this->entidad->iban1,
            'iban2'=>$this->entidad->iban2,
            'cuenta_bancaria_id'=>$this->entidad->cuenta_bancaria_id,
            'metodopago_id'=>$this->entidad->metodopago_id,
            'metodopago'=>$this->entidad->metodopago,
            'diavencimiento'=>$this->entidad->diavencimiento,
            'vencimientofechafactura'=>$this->entidad->vencimientofechafactura,
            'credito'=>$this->entidad->credito,
            'empresacredito'=>$this->entidad->empresacredito,
            'importecredito'=>$this->entidad->importecredito,
            'vigenciacredito'=>$this->entidad->vigenciacredito,
            'observaciones'=>$this->entidad->observaciones,
            'especificaciones'=>$this->entidad->especificaciones,
            ]
        );

        if(!$this->entidad->id){
            $this->entidad->id=$ent->id;
        }
        $this->entidad=$ent->fresh();
        $this->fechaIni=$this->entidad->fecha_ini ? Carbon::parse($this->entidad->fecha_ini)->format('Y-m-d') : '';

        if($this->contactoId){
            EntidadContacto::create([
                 'contacto_id'=>$this->entidad->id,
                 'entidad_id'=>$this->contactoId,
                 'departamento'=>$this->departamento,
                 'comentarios'=>$this->comentario,
            ]);
            $this->dispatchBrowserEvent('notify', 'Contacto añadido con éxito');
        }

        $this->emitSelf('notify-saved');
        $this->dispatchBrowserEvent('notify', $mensaje);
    }
}
