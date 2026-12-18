@php
    $especificacionesCliente = !empty($cliente_id) ? \App\Models\Entidad::whereKey($cliente_id)->value('especificaciones') : null;
    $espLineas = filled($especificacionesCliente) ? substr_count(trim($especificacionesCliente), "\n") + 1 : 0;
    $espLargo = $espLineas > 3 || mb_strlen((string) $especificacionesCliente) > 300;
@endphp
@if(filled($especificacionesCliente) && !Auth::user()->hasRole('Cliente'))
<div class="mx-2 mt-1" x-data="{ abierto: {{ $espLargo ? 'false' : 'true' }} }">
    <div class="px-3 py-2 text-xs text-yellow-900 bg-yellow-50 border border-yellow-300 rounded-md">
        <div class="flex items-center">
            <span class="font-semibold">{{ __('Especificaciones cliente') }}@if($espLargo) <span class="font-normal">({{ $espLineas }} {{ $espLineas == 1 ? 'línea' : 'líneas' }})</span>@endif</span>
            <button type="button" class="ml-3 underline" x-on:click="abierto = !abierto" x-text="abierto ? 'Ocultar ▲' : 'Ver ▼'">{{ $espLargo ? 'Ver ▼' : 'Ocultar ▲' }}</button>
        </div>
        <div class="mt-1" x-show="abierto" @if($espLargo) style="display:none" @endif><span style="white-space:pre-line">{{ $especificacionesCliente }}</span></div>
    </div>
</div>
@endif
