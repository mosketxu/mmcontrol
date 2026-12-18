    <div class="">
    <div class="h-full p-1 mx-2">
        <div class="py-0 space-y-2">
            <div class="">
                @include('errores')
            </div>
            <div class="flex-col space-y-1 text-gray-500 border border-blue-300 rounded shadow-md">
                <form wire:submit.prevent="save" class="text-sm">
                    <div class="p-1 m-1 space-y-1">
                        {{-- Datos generales --}}
                        <div class="">
                            <div class="flex p-1 rounded-md bg-blue-50">
                                <h3 class="pl-1 font-semibold">Datos generales</h3>
                                <input  wire:model.defer="presupuestoid" type="hidden"/>
                                @if($tipo!='1')
                                <div class="w-32 ml-2"><x-combo wire:model.defer="tipo" :options="[['id'=>'2','label'=>'Packaging'],['id'=>'3','label'=>'Propios']]" /></div>
                                @endif
                            </div>
                            <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                                {{-- fecha --}}
                                <div class="w-full form-item">
                                    <div class="flex py-2">
                                        <x-jet-label for="fechapresupuesto">{{ __('Fecha presupuesto') }}</x-jet-label>
                                    </div>
                                    <input  wire:model.lazy="fechapresupuesto" type="date" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                    {{ $escliente }} {{$deshabilitado}}/>
                                </div>
                                {{-- Cliente --}}
                                <div class="w-full form-item">
                                    <div class="flex py-2">
                                        <x-jet-label for="cliente_id">{{ __('Cliente') }}</x-jet-label>
                                    </div>
                                    <x-combo wire:model="cliente_id" :options="($clientes ?? collect())->map(fn($cliente)=>['id'=>$cliente->id,'label'=>$cliente->entidad])->values()->all()" placeholder="-- Selecciona cliente --" :disabled="trim($escliente.$deshabilitado)!=''" class="w-full py-1 text-xs text-gray-600 border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                                </div>
                                {{-- contacto --}}
                                <div class="w-full form-item">
                                    <div class="flex py-2">
                                        <x-jet-label for="contacto_id">{{ __('Contacto') }}</x-jet-label>
                                    </div>
                                    <x-combo wire:model="contacto_id" :options="($contactos ?? collect())->map(fn($contacto)=>['id'=>$contacto->contacto_id,'label'=>$contacto->entidadcontacto->entidad ?? ($contacto->id.'-')])->values()->all()" placeholder="-- Selecciona contacto --" :disabled="trim($escliente.$deshabilitado)!=''" class="w-full py-1 text-xs text-gray-600 border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                                </div>
                                {{-- idioma --}}
                                <div class="w-full form-item">
                                    <div class="flex py-2">
                                        <x-jet-label for="idioma_id">{{ __('Idioma') }}</x-jet-label>
                                    </div>
                                    <x-combo wire:model="idioma_id" :options="collect($idiomas)->map(fn($idioma)=>['id'=>$idioma->id,'label'=>($idioma->nombre)])->values()->all()" :disabled="(bool) ($escliente ?: $deshabilitado)" placeholder="-- Selecciona idioma --"/>
                                </div>
                            </div>
                        @include('livewire._especificaciones-cliente')
                            <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                                {{-- producto ISBN --}}
                                <div class="w-full form-item">
                                    <div class="flex py-2">
                                        <x-jet-label>{{ __('Código / Título / Ref.') }}</x-jet-label>
                                    </div>
                                    <x-combo wire:model="productoeditorialid" :options="($productos ?? collect())->map(fn($p)=>['id'=>$p->id,'label'=>trim(($p->isbn_completo ?? '').' · '.($p->referencia ?? ''), ' ·')])->values()->all()" placeholder="-- Escribe código o título --" :disabled="trim($escliente.$deshabilitado)!=''" class="w-full py-1 text-sm text-gray-600 bg-white border-gray-300 rounded-md shadow-sm" />
                                </div>
                                {{-- producto titulo --}}
                                
                                {{-- Descripcion --}}
                                <div class="w-full form-item">
                                    <x-jet-label class="mt-2" for="descripcion">{{ __('Descripcion') }}</x-jet-label>
                                    <textarea wire:model.defer="descripcion" class="w-full text-xs border-gray-300 rounded-md" rows="1" {{ $escliente }} {{$deshabilitado}}> </textarea>
                                </div>
                            </div>
                        </div>
                        {{-- Detalle presupuesto --}}
                        <div class="space-y-0.5">
                            <div class="p-1 rounded-md bg-blue-50">
                                <h3 class="pl-1 font-semibold">Detalle</h3>
                                <input  wire:model.defer="presupuestoid" type="hidden"/>
                            </div>
                            <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                                {{-- Proveedor --}}
                                <div class="w-full form-item">
                                    <x-jet-label for="proveedor_id">{{ __('Proveedor') }}</x-jet-label>
                                    <x-combo wire:model="proveedor_id" :options="($proveedores ?? collect())->map(fn($proveedor)=>['id'=>$proveedor->id,'label'=>$proveedor->entidad])->values()->all()" placeholder="-- Selecciona proveedor --" :disabled="trim($escliente.$deshabilitado)!=''" class="w-full py-1 text-xs text-gray-600 border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                                </div>
                                {{-- Tirada --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="tirada">{{ __('Tirada') }}</x-jet-label>
                                        <input  wire:model.lazy="tirada" type="text" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        {{ $escliente }} {{$deshabilitado}}/>
                                    </div>
                                </div>
                                {{-- Precio ud --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="precio_ud">{{ __('Precio Ud.') }}</x-jet-label>
                                        <input  wire:model.lazy="precio_ud" type="number" step="any" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        {{ $escliente }} {{$deshabilitado}}/>
                                    </div>
                                </div>
                                {{-- Moneda --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="moneda">{{ __('Moneda') }}</x-jet-label>
                                        <x-combo wire:model.lazy="moneda" :options="[['id'=>'€','label'=>'€'],['id'=>'$','label'=>'$']]" />
                                    </div>
                                </div>
                                {{-- Precio tot --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="preciototal">{{ __('Precio Total') }}</x-jet-label>
                                        <input  wire:model.lazy="preciototal"  type="number" step="any" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm bg-blue-50 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        disabled/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col mx-2 space-y-0.5 md:space-y-0 md:flex-row md:space-x-2">
                            <div class="w-full form-item">
                                <div class="w-full mx-auto">
                                        <x-jet-label for="caja_id">{{ __('Caja') }}</x-jet-label>
                                        <x-combo wire:model="caja_id" :options="collect($cajas)->map(fn($caja)=>['id'=>$caja->id,'label'=>($caja->name)])->values()->all()" :disabled="(bool) ($escliente ?: $deshabilitado)" placeholder="--Selecciona Caja--"/>
                                    </div>
                                </div>
                                {{-- etiqueta --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="etiqueta">{{ __('Etiqueta') }}</x-jet-label>
                                        <input  wire:model.lazy="etiqueta" type="text" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        {{ $escliente }} {{$deshabilitado}}/>
                                    </div>
                                </div>
                                {{-- uds x caja --}}
                                <div class="w-full form-item">
                                    <div class="w-full form-item">
                                        <x-jet-label for="uds_caja">{{ __('Uds x Caja') }}</x-jet-label>
                                        <input  wire:model.lazy="uds_caja" type="number" class="w-full py-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                        {{ $escliente }} {{$deshabilitado}}/>
                                    </div>
                                </div>
                            </div>
                            {{-- Manipulacion    --}}
                            <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                                <div class="w-full form-item">
                                    <x-jet-label for="manipulacion">{{ __('Manipulación') }}</x-jet-label>
                                    <textarea wire:model.defer="manipulacion" class="w-full text-xs border-gray-300 rounded-md" rows="1" {{ $escliente }} {{$deshabilitado}}> </textarea>
                                </div>
                                <div class="w-full form-item">
                                    <x-jet-label for="transporte">{{ __('Distribución') }}</x-jet-label>
                                    <textarea wire:model.defer="transporte" class="w-full text-xs border-gray-300 rounded-md" rows="1" {{ $escliente }} {{$deshabilitado}}> </textarea>
                                </div>
                                <div class="w-full form-item">
                                    <x-jet-label for="especificacioneslogisticas">{{ __('Especificaciones Logísticas') }}</x-jet-label>
                                    <textarea wire:model.defer="especificacioneslogisticas" class="w-full text-xs border-gray-300 rounded-md" rows="1" {{ $escliente }} {{$deshabilitado}}> </textarea>
                                </div>
                            </div>
                            {{-- otros --}}
                            <div class="flex flex-col mx-2 space-y-0.5 md:space-y-0 md:flex-row md:space-x-2">
                                <div class="w-full form-item">
                                    <x-jet-label for="otros">{{ __('Otros') }}</x-jet-label>
                                    <textarea wire:model.defer="otros" class="w-full py-1 text-xs border-gray-300 rounded-md" rows="2" {{ $escliente }} {{$deshabilitado}}> </textarea>
                                </div>
                            </div>
                        </div>
                        {{-- control pedido --}}
                        <div class="">
                            <div class="p-1 rounded-md bg-blue-50">
                                <h3 class="pl-1 font-semibold">Control del pedido</h3>
                                <input  wire:model.defer="presupuestoid" type="hidden"/>
                            </div>
                            <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                                {{-- facturado Por --}}
                                <div class="w-2/12 form-item">
                                    <x-jet-label for="facturadopor">{{ pf(__('Facturado x')) }}</x-jet-label>
                                    <x-combo wire:model.lazy="facturadopor" :options="[['id'=>'1','label'=>'Milimetrica'],['id'=>'0','label'=>'Proveedor']]" placeholder="{{ pf('- ¿Quién factura? -') }}" :disabled="(bool) ($escliente ?: $deshabilitado)" />
                                </div>
                                {{-- responsable MM --}}
                                <div class="w-2/12 form-item">
                                    <x-jet-label for="responsable">{{ __('Responsable') }}</x-jet-label>
                                    <x-combo wire:model="responsable" :options="collect($responsables)->map(fn($responsable)=>['id'=>$responsable->responsable,'label'=>($responsable->responsable)])->values()->all()" :disabled="(bool) ($escliente ?: $deshabilitado)" placeholder="-- Selecciona el responsable --"/>
                                </div>
                                {{-- estado --}}
                                <div class="flex w-5/12 mx-auto ">
                                    <div class="w-3/12 mx-auto">
                                        <x-jet-label for="estado">{{ __('Estado') }}</x-jet-label>
                                        <x-combo wire:model.lazy="estado" :options="[['id'=>'0','label'=>'Enviado'],['id'=>'1','label'=>'Aceptado'],['id'=>'2','label'=>'Rechazado']]" :disabled="(bool) ($escliente ?: $deshabilitado)" />
                                    </div>
                                    <div class="w-2/12 mx-auto text-center">
                                        <x-jet-label for="okexterno">{{ __('OK Externo') }}</x-jet-label>
                                        <input type="checkbox" wire:model.lazy="okexterno"
                                        class="py-1 mx-auto text-xs text-blue-600 border-blue-300 rounded-sm shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </div>
                                    <div class="w-7/12 mx-auto text-center">
                                        <x-jet-label for="observacionesexterno">{{ __('Obs.Ext') }}</x-jet-label>
                                        <textarea wire:model.lazy="observacionesexterno" rows="3"
                                            style="resize:vertical" class="w-full py-1 mx-auto text-xs text-blue-600 border-blue-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"></textarea>
                                    </div>
                                </div>
                                {{-- es pedido o convertir a pedido --}}
                                <div class="w-3/12 text-center form-item">
                                    @if(!Auth::user()->hasRole('Cliente'))
                                        @if($espedido=='1')
                                        <div class="flex-none w-full md:flex">
                                            <div class="w-full form-item">
                                                <x-jet-label for="espedido">{{ __('Pedido') }}</x-jet-label>
                                                <a class="text-blue-700 underline" href="{{ route('pedido.editar',[$pedido,'i']) }}"  title="Pedido">{{ $pedido }}</a>
                                            </div>
                                            <div class=" form-item">
                                                <x-jet-label for="asignarpedido">{{ __('Asignar otro pedido') }}</x-jet-label>
                                                <x-combo wire:model.lazy="pedido" :options="collect($pedidos)->map(fn($p)=>['id'=>$p->id,'label'=>(string) $p->id])->values()->all()" placeholder="-- Selecciona un pedido --" />
                                            </div>
                                        </div>
                                        @else
                                            <button class="inline-flex items-center px-2 py-2 mt-2 text-sm font-semibold text-white transition bg-blue-600 border border-transparent rounded-md tracking-tigh hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25"
                                                wire:click.prevent="pedido( {{ $presupuestoid }} )"
                                                onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()">{{ __('Convertir en Pedido') }}
                                            </button>
                                        @endif
                                    @else
                                        @if($espedido=='1')
                                            <div class="flex-none w-full md:flex">
                                                <div class="w-full form-item">
                                                    <x-jet-label for="espedido">{{ __('Pedido') }}</x-jet-label>
                                                    <a class="text-blue-700 underline" href="{{ route('cliente.pedido.editar',[$pedido,'i']) }}"  title="Pedido">{{ $pedido }}</a>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-1 m-1 ">
                        <div class="flex flex-col mx-2 space-y-1 md:space-y-0 md:flex-row md:space-x-2">
                            <x-jet-button class="bg-blue-600">{{ __('Guardar') }}</x-jet-button>
                            {{-- <x-jet-secondary-button  onclick="history.back()">{{ __('Volver') }}</x-jet-secondary-button> --}}
                            @if(!Auth::user()->hasRole('Cliente'))
                                <x-jet-secondary-button  onclick="volverLista('{{route('presupuesto.tipo',[$tipo,'e'])}}')">{{ __('Volver') }}</x-jet-secondary-button>
                            @else
                                <x-jet-secondary-button  onclick="volverLista('{{route('cliente.presupuesto.tipo',[$tipo,'e'])}}')">{{ __('Volver') }}</x-jet-secondary-button>
                            @endif
                            @if($presupuestoid)
                                @if($escliente=='disabled' || $deshabilitado =='disabled')
                                    <x-icon.lock-a class="" wire:click.prevent="desbloquear()"  title="Bloqueado"/>
                                @else
                                    <x-icon.lock-open-a class="" wire:click.prevent="desbloquear()"  title="Desbloqueado"/>
                                @endif
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

