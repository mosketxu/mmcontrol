<div class="">
    <div class="py-0 space-y-2">
        <table width="90%" style="margin-top:10px; " cellspacing="0" cellpadding="2" class="mx-auto ">
            <tr>
                <td class="">ALBARÁN NÚM.: {{ $parcial->id }}</td>
                <td class="text-right"> Fecha: {{ date("d/m/Y", strtotime($parcial->fecha)) }}</td>
            </tr>
        </table>
        <div class="p-5 m-5 text-sm border ">
            {{-- 2-dic-2026 (Mireia): la dirección de ENTREGA va arriba, junto al cliente; antes solo se veía el domicilio fiscal del cliente
                 arriba y la entrega quedaba al final, y parecía que el albarán llevaba la dirección equivocada. --}}
            <table width="100%">
                <tr>
                    <td width="50%" style="vertical-align: top;">
                        <p class="font-bold">CLIENTE (datos fiscales)</p>
                        <p>{{ $entidad->entidad }}</p>
                        <p>Domicilio: {{ $entidad->direccion }}</p>
                        <p>Población: {{ $entidad->localidad }} ({{$entidad->cp  }})</p>
                        <p>Tel.: {{ $entidad->telefono }}</p>
                        <p>Persona de contacto: {{ optional($pedido->contacto)->entidad }}</p>
                    </td>
                    <td width="50%" style="vertical-align: top; border-left: 1px solid #9ca3af; padding-left: 10px;">
                        <p class="font-bold">DIRECCIÓN DE ENTREGA</p>
                        <p>{{ $parcial->destino }}</p>
                        @if($parcial->atencion)<p>Att.: {{ $parcial->atencion }}</p>@endif
                        <p>{{ $parcial->direccion }}</p>
                        <p>{{ $parcial->localidad }}{{ $parcial->cp ? ' ('.$parcial->cp.')' : '' }}</p>
                        @if($parcial->horario)<p>Horario: {{ $parcial->horario }}</p>@endif
                        @if(trim((string)$parcial->tfno)!=='')<p>Tfno.: {{ $parcial->tfno }}</p>@endif
                    </td>
                </tr>
            </table>
            @php $valorado = $valorado ?? true; @endphp
            {{-- Solo el albarán (esta entrega); el pedido no se muestra (5-nov-2026, petición de Mireia) --}}
            <table width=100% class="mt-20">
                <tr class="border-b-2">
                    <td width=52% class="font-bold " >Concepto</td>
                    <td  width=16% class="font-bold text-right" >Cantidad</td>
                    @if($valorado)
                    <td  width=16% class="font-bold text-right" >€/Ud</td>
                    <td  width=16% class="font-bold text-right" >Total</td>
                    @endif
                </tr>
                @foreach ($detalles as $detalle)
                <tr>
                    <td>{{ $detalle->concepto }}</td>
                    <td class="text-right">{{ $detalle->cantidad }}</td>
                    @if($valorado)
                    <td class="text-right"> {{ number_format(round($detalle->precio_ud,2),2) }}</td>
                    <td class="text-right">{{ number_format(round($detalle->total,2),2) }}</td>
                    @endif
                </tr>
                @endforeach
                @if($valorado)
                <tr class="border-t-2">
                    <td> </td>
                    <td class="text-right"></td>
                    <td class="italic font-bold text-right"> Total</td>
                    <td class="italic font-bold text-right">{{ number_format(round($detalles->sum('total'),2),2) }}</td>
                </tr>
                @endif
            </table>
            @if(trim((string)$parcial->observaciones)!=='')
            <div class="mt-12">
                <div class="ml-2">Observaciones de la entrega: {!! nl2br(e($parcial->observaciones)) !!}</div>
            </div>
            @endif
        </div>
        </div>


        <table width="90%" style="margin-top:10px; " cellspacing="0" cellpadding="2" class="mx-auto ">
            <tr>
                <td class=""></td>
                <td class="text-right"> HE RECIBIDO CONFORME  (fecha y Firma)</td>
            </tr>
        </table>
    </div>
</div>
