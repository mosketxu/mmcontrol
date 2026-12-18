@php $especificacionesCliente = !empty($cliente_id) ? \App\Models\Entidad::whereKey($cliente_id)->value('especificaciones') : null; @endphp
@if(filled($especificacionesCliente))
<div class="mx-2 mt-1">
    <div class="px-3 py-2 text-xs text-yellow-900 bg-yellow-50 border border-yellow-300 rounded-md">
        <span class="font-semibold">{{ __('Especificaciones cliente') }}:</span>
        <span class="whitespace-pre-line">{{ $especificacionesCliente }}</span>
    </div>
</div>
@endif
