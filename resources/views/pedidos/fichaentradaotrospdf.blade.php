<!doctype html>
   <html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <title>Pedido {{ $pedido->id }}</title>
        <link rel="stylesheet" href="{{ asset('css/app.css')}}">

        {{-- sobreescribo margenes de app.css --}}
        <style>
            @page {margin: 20px 0px 0px 0px;}
            .page-break {page-break-after: always;}
        </style>
    </head>
    <body>
        <!-- Define header and footer blocks before your content -->
        <header >
            <table width="90%" style="margin-top:0px; " class="mx-auto">
                <tr>
                    <td style="text-align: left"  width=50%>
                        {{-- <img src="{{asset('img/milimetricatexto.png')}}" class="mt-10" width="250px"> --}}
                        <img src="{{asset('img/milimetricatexto.png')}}" class="" width="200px">
                    </td>
                    <td style="text-align: right; font-size:0.8rem" width=50%>
                        <p>C/ del Joncar 19, planta 5 • 08005 Barcelona (España)</p>
                        <p><a href="www.milimetrica.es">www.milimetrica.es</a></p>
                        <p>Milimétrica Producciones, S.L. - NIF: B-63941835</p>
                    </td>
                </tr>
            </table>
        </header>
        <footer>
        </footer>

    <!-- Wrap the content of your PDF inside a main tag -->
        <main style=" margin-right: 10px; margin-top:20px">
            <div class="">
                <div class="py-0 space-y-2 text-sm">
                    <table width="80%" style="margin-top:10px; " cellspacing="0" cellpadding="0" class="mx-auto ">
                        <tr>
                            <td>{{ __('milimetrica_pdf.pedido') }}: {{ $pedido->id }} </td>
                            <td class="text-right">{{__('milimetrica_pdf.fecha')}}: {{ $pedido->fpedido4 }}</td>
                        </tr>
                    </table>

                    <table width="80%" style="margin-top:20px; " cellspacing="0" cellpadding="2" class="mx-auto ">
                        <tr class="">
                            <td width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B; border-style: solid; border-width: .6; border-color: gray"   >{{__('milimetrica_pdf.cliente')}}</td>
                            <td width=75% style="padding-left:10px; background-color: #EAF1DD;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                {{ $pedido->facturadopor=='1' ? 'Milimetrica' : $pedido->cliente->entidad }}
                            </td>
                        </tr>
                        <tr class="">
                            <td width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B; border-style: solid; border-width: .6; border-color: gray"   >{{__('milimetrica_pdf.num_pedido_cliente')}}</td>
                            <td width=75% style="padding-left:10px; background-color: #EAF1DD;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                {{ $pedido->pedidocliente }}
                            </td>
                        </tr>
                        <tr style="">
                            <td style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.descripcion')}}</td>
                            <td style="padding-left:10px; background-color: #EAF1DD;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                <p>{!! nl2br(e($pedido->descripcion)) !!}</p>
                            </td>
                        </tr>
                        <tr style="">
                            <td style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.tirada')}}</td>
                            <td style="padding-left:10px; background-color: #EAF1DD;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->tiradaprevista }}</td>
                        </tr>
                        {{-- 9-oct-2026 (petición del cliente): ocultados los campos entre «Tirada» y «Otros» (fecha archivos, fecha entrega,
                             prueba de color, laminado, caja, etiqueta y uds/caja; las distribuciones se volvieron a mostrar el 10-nov-2026). Para volver a mostrarlos, quitar el @if(false) y su @endif. --}}
                        @if(false)
                        <tr style="">
                        </tr>
                        <tr style="">
                            <td style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.fecha_archivos')}}</td>
                            <td style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->farchivos4 }}</td>
                        </tr>
                        <tr style="">
                            <td style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.fecha_entrega')}}</td>
                            <td style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->fentrega4 }}</td>
                        </tr>
                        <tr style="">
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.prueba_color')}}</td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->pruebacolor }}</td>
                        </tr>
                        <tr style="">
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.laminado')}}</td>
                            {{-- <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->laminadoplastico == '1' ? 'Sí' : 'No'  }}</td> --}}
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->laminado->name }}</td>
                        </tr>

                        <tr style="">
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.modelo_caja')}}</td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido ->caja->name ?? ''}}</td>
                        </tr>
                        <tr style="">
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.etiqueta')}}</td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido ->etiqueta}}</td>
                        </tr>
                        @if($pedido ->uds_caja>0)
                            <tr style="">
                                <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.uds_caja')}}</td>
                                <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">{{ $pedido->uds_caja }}</td>
                            </tr>
                        @endif

                        @endif
                        {{-- 10-nov-2026 (Mireia): las distribuciones vuelven a mostrarse en la ficha de entrada de pedido (siguen ocultos los demás campos) --}}
                        @foreach ($pedido->distribuciones as $distribucion )
                        <tr>
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.distribucion')}} {{ $loop->index +1 }}</td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                {{__('milimetrica_pdf.cantidad')}}: {{ $distribucion->cantidad }}
                                <p>{!! nl2br(e($distribucion->comentario)) !!}</p>
                            </td>
                        </tr>
                        @endforeach
                        <tr style="">
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.otros')}}</td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                <p>{!! nl2br(e($pedido->otros)) !!}</p>
                            </td>
                        </tr>
                    @if(filled($especificacionesCliente ?? null))
                        <tr>
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #FFE699;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.especificaciones_cliente')}}</td>
                            <td  width=75% style="padding-left:10px;background-color: #FFF2CC;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                <p>{!! nl2br(e($especificacionesCliente)) !!}</p>
                            </td>
                        </tr>
                    @endif
                    </table>
                    {{-- Productos --}}
                    @if($pedidoproductos->count()>0)
                    <div class="mx-20 mt-8 border ">
                        <table  width="100%" style="" cellspacing="0" cellpadding="2" class="mx-auto text-xs" >
                            <thead>
                                <tr >
                                    <td class="pl-2 bg-blue-300" style="background-color: #e0f3bc; font-weight:bold;" colspan="5"  >Productos:</td>
                                </tr>
                                <tr>
                                    <td class="pl-1 font-bold">Ref.</td>
                                    <td class="font-bold">Descripción</td>
                                    <td class="font-bold">Material</td>
                                    <td class="font-bold">Medidas</td>
                                    <td class="pr-2 font-bold text-right">Cantidad</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pedidoproductos as $pedidoproducto)
                                @php $producto = $pedidoproducto->producto; @endphp
                                <tr style="page-break-inside: avoid;">
                                    <td class="text-center">{{ $producto->referencia ?? '' }}</td>
                                    <td>{{ $producto->isbn ?? '' }}</td>
                                    <td>{{ $producto->material ?? '' }}</td>
                                    <td>{{ $producto->medidas ?? '' }}</td>
                                    <td style="text-align: right;" class="pr-2">{{ $pedidoproducto->tirada }} </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                    <table width="80%" style="margin-top:20px; " cellspacing="0" cellpadding="2" class="mx-auto ">
                        @foreach ($pedido->subpedidos as $subpedido )
                        <tr>
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">{{__('milimetrica_pdf.subpedido')}} {{ $loop->index +1 }}: </td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                <div class="">{{__('milimetrica_pdf.referencia')}}: {{$subpedido->referencia}}</div>
                                <div class="">{{__('milimetrica_pdf.uds')}}: {{$subpedido->unidades}}</div>
                                <div class="">{{__('milimetrica_pdf.otros')}}: {{$subpedido->otros}}</div>
                                <div class="">{{__('milimetrica_pdf.fecha_archivos')}}: {{$subpedido->fecha_archivos}}</div>
                                <div class="">{{__('milimetrica_pdf.fecha_plotters')}}: {{$subpedido->fecha_plotters}}</div>
                                <div class="">{{__('milimetrica_pdf.fecha_entrega')}}: {{$subpedido->fecha_entrega}}</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                    <table width="80%" style="margin-top:20px; " cellspacing="0" cellpadding="2" class="mx-auto ">
                        @foreach ($pedido->tareas as $tarea )
                        <tr>
                            <td  width=25% style="font-weight:bold; padding-left:3px;background-color: #C2D69B;border-style: solid; border-width: .6; border-color: gray">Tarea {{ $loop->index +1 }}: </td>
                            <td  width=75% style="padding-left:10px;background-color: white;border-style: solid; border-width: .6; border-color: gray" colspan="2">
                                <div class="">{{__('milimetrica_pdf.tarea')}}: {{$tarea->referencia}}</div>
                                <div class="">{{__('milimetrica_pdf.uds')}}: {{$tarea->unidades}}</div>
                                <div class="">{{__('milimetrica_pdf.otros')}}: {{$tarea->otros}}</div>
                                <div class="">{{__('milimetrica_pdf.fecha_inicio')}}: {{$tarea->fecha_inicio}}</div>
                                <div class="">{{__('milimetrica_pdf.fecha_fin')}}: {{$tarea->fecha_fin}}</div>
                                <div class="">{{__('milimetrica_pdf.asignado_a')}}: {{$tarea->asignado_a}}</div>
                                <div class="">{{__('milimetrica_pdf.estado')}}: {{$tarea->estadotext}}</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </main>
    </body>
</html>
