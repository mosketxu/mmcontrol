<!doctype html>
   <html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <title>Presupuesto {{ $presupuesto->id }}</title>
        <link rel="stylesheet" href="{{ asset('css/pdf.css')}}">
        <style>
            @page {margin: 20px 40px 20px 40px;}
        </style>
    </head>
    <body>
        <!-- Define header and footer blocks before your content -->
        <header>
        </header>
        <footer>
            <div>
                <div>
                </div>
            </div>
        </footer>

    <!-- Wrap the content of your PDF inside a main tag -->
        <main style=" margin-right: 10px; margin-top:0px">
            <table width="100%" style="margin-top:0px; " class="tablacentrada">
                <tr>
                    <td style="text-align: left; background-color: white" >
                        <img src="{{asset('img/milimetrica.png')}}" width="200px">
                    </td>
                    <td class="text-xs " style="text-align:right;color: #6b7280">
                        C/ del Joncar 19, planta 5 - 08005 Barcelona (España) <br>
                        <a href="http://www.milimetrica.es" class="colorazul">www.milimetrica.es</a> <br>
                        milimétrica producciones, s.l. – N.I.F. B-63.941.835
                    </td>
                </tr>
            </table>
            <table width="90%" style="margin-top:10px; " cellspacing="0" cellpadding="2" class="tablacentrada">
                <tr>
                    <td style="padding-left:3px;"  class="" > {{ __('milimetrica_pdf.presupuesto') }} <span style="font-weight:bold;">{{ $presupuesto->id }} </span></td>
                    <td style="text-align: right;"  class="" >Fecha: <span style="font-weight:bold;">{{ $presupuesto->fpresupuesto4}}</span></td>
                </tr>
                <tr>
                    <td>{{ __('milimetrica_pdf.solicitado_por') }}: <span style="font-weight:bold;">
                        {{ $presupuesto->facturadopor=='1' ? $presupuesto->responsable : $presupuesto->cliente->entidad }}
                    </span></td>
                </tr>
                <tr>
                    <td>{{ __('milimetrica_pdf.proveedor') }}: <span style="font-weight:bold;">{{ $presupuesto->proveedor->entidad}} </span></td>
                </tr>
            </table>

            {{-- Datos producto  --}}
            <div class="" style="margin-top:40px; ">
                <table width="80%" style="margin-top:10px; " cellspacing="0" cellpadding="2" class="tablacentrada">
                    <tr  >
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1" >{{ __('milimetrica_pdf.cliente') }} </td>
                        <td style="padding-left:3px; background-color: #E5DFEC;"  class="borde1" colspan="2">
                            {{ $presupuesto->facturadopor=='1' ? 'Milimetrica' : $presupuesto->cliente->entidad }}
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.titulo') }}</td>
                        <td style="padding-left:3px; background-color: #E5DFEC;"  class="borde1" colspan="2">{{ $producto->referencia }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.isbn_referencia') }}</td>
                        <td style="padding-left:3px;background-color: #E5DFEC;"  class="borde1" colspan="2">{{ $producto->isbn }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;" class="borde1">{{ __('milimetrica_pdf.tirada') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $presupuesto->tirada }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;" class="borde1">{{ __('milimetrica_pdf.formato') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $producto->formato }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.paginas') }}</td>
                        <td style=" padding-left:3px;" class="borde1" colspan="2">{{ $producto->paginas }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.tipo_impresion') }}</td>
                        <td style=" padding-left:3px;" class="borde1" colspan="2">{{ $producto->tipoimpresion }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.fsc') }}</td>
                        <td style=" padding-left:3px;" class="borde1" colspan="2">
                            <input type="checkbox" name="FSC" value="{{ $producto->FSC }}" {{ $producto->FSC=='1' ? 'checked' : ''  }} id="FSC">
                        </td>
                    </tr>
                    <tr style="">
                        <td width=30% style="padding-left:3px; background-color: #CCC0D9;"  class="bordeleft1"></td>
                        <td width=20% style="font-weight:bold; padding-left:3px; "  class="borde1" >{{ __('milimetrica_pdf.material') }}</td>
                        <td width=60% style="padding-left:3px; " class="borde1"> {{ $producto->materialinterior }}</td>
                    </tr>
                    <tr style="">
                        <td width=30% style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="bordeleft1">{{ __('milimetrica_pdf.interior') }}</td>
                        <td width=20% style="font-weight:bold; padding-left:3px;"  class="borde1" >{{ __('milimetrica_pdf.gramaje') }}</td>
                        <td width=60% style="padding-left:3px;"  class="borde1">{{ $producto->gramajeinterior }}</td>
                    </tr>
                    <tr style="">
                        <td width=30% style="padding-left:3px;background-color: #CCC0D9;"  class="bordeleft1 bordebottom1"></td>
                        <td width=20% style="font-weight:bold; padding-left:3px;"  class="borde1" >{{ __('milimetrica_pdf.tinta') }}</td>
                        <td width=60% style="padding-left:3px;" class="borde1"> {{ $producto->tintainterior }}</td>
                    </tr>
                    <tr style="">
                        <td width=30% style="padding-left:3px;background-color: #CCC0D9;"  class="bordeleft1"></td>
                        <td width=20% style="font-weight:bold; padding-left:3px;"  class="borde1" >{{ __('milimetrica_pdf.material') }}</td>
                        <td width=60% style="padding-left:3px;" class="borde1" >{{ $producto->materialcubierta }}</td>
                    </tr>
                    <tr style="">
                        <td width=30% style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="bordeleft1">{{ __('milimetrica_pdf.cubierta') }}</td>
                        <td width=20% style="font-weight:bold; padding-left:3px;"  class="borde1" >{{ __('milimetrica_pdf.gramaje') }}</td>
                        <td width=60% style="padding-left:3px;" class="borde1" >{{ $producto->gramajecubierta }}</td>
                    </tr>
                    <tr style="">
                        <td width=30% style="padding-left:3px;background-color: #CCC0D9;"  class="bordeleft1"></td>
                        <td width=20% style="font-weight:bold; padding-left:3px;"  class="borde1" >{{ __('milimetrica_pdf.tinta') }}</td>
                        <td width=60% style="padding-left:3px;" class="borde1">{{ $producto->tintacubierta }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.encuadernacion') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $producto->encuadernado }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.plastificado') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $producto->plastificado }}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.solapas') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <input type="checkbox" name="solapa" value="{{ $producto->solapa }}" {{ $producto->solapa=='1' ? 'checked' : ''  }} id="solapa">
                            {{ $producto->descripsolapa }}
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.guardas') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <input type="checkbox" name="guardas" value="{{ $producto->guardas }}" {{ $producto->guardas=='1' ? 'checked' : ''  }} id="guardas">
                            {{ $producto->descripguardas }}
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.novedad') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <input type="checkbox" name="novedad" value="{{ $producto->novedad }}" {{ $producto->novedad=='1' ? 'checked' : ''  }} id="novedad">
                            {{ $producto->descripnovedad }}
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.cd_dvd') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <input type="checkbox" name="cd" value="{{ $producto->cd }}" {{ $producto->cd=='1' ? 'checked' : ''  }} id="cd">
                            {{ $producto->descripcd }}
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.observaciones') }}:</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <p>{!! nl2br(e($producto->observaciones)) !!}</p>
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.modelo_caja') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $presupuesto->caja->name ?? ''}}</td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.etiqueta') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $presupuesto->etiqueta}}</td>
                    </tr>
                    @if($presupuesto->uds_caja>0)
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.uds_caja') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">{{ $presupuesto->uds_caja }}</td>
                    </tr>
                    @endif
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.manipulacion') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <p>{!! nl2br(e($presupuesto->manipulacion)) !!}</p>
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.distribucion') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <p>{!! nl2br(e($presupuesto->transporte)) !!}</p>
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.logistica') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <p>{!! nl2br(e($presupuesto->especificacioneslogisticas)) !!}</p>
                        </td>
                    </tr>
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #CCC0D9;"  class="borde1">{{ __('milimetrica_pdf.otros') }}</td>
                        <td style="padding-left:3px;" class="borde1" colspan="2">
                            <p>{!! nl2br(e($presupuesto->otros)) !!}</p>
                        </td>
                    </tr>
                    @if(filled($especificacionesCliente ?? null))
                    <tr style="">
                        <td style="font-weight:bold; padding-left:3px;background-color: #FFE699;"  class="borde1">{{ __('milimetrica_pdf.especificaciones_cliente') }}</td>
                        <td style="padding-left:3px;background-color: #FFF2CC;" class="borde1" colspan="2">{!! nl2br(e($especificacionesCliente)) !!}</td>
                    </tr>
                    @endif
                </table>
                {{-- @include('producto.ficha') --}}
            </div>
        </main>
    </body>
</html>
