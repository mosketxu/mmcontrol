<?php

namespace Tests\Real;

use App\Models\{EntidadDestino, Pedido, PedidoDistribucion, PedidoParcial};
use Livewire\Livewire;

/** El destino elegido en la distribución rellena el albarán; con varios destinos se pregunta; los albaranes anteriores no cambian. */
class DestinoAlbaranTest extends RealTestCase
{
    private function pedidoLimpio(): array
    {
        $pedido = Pedido::whereNotNull('cliente_id')->whereHas('cliente')->latest('id')->firstOrFail();
        PedidoDistribucion::where('pedido_id', $pedido->id)->delete();
        $d = [];
        foreach (['PRUEBA Norte', 'PRUEBA Sur'] as $n) {
            $d[] = EntidadDestino::create(['entidad_id' => $pedido->cliente_id, 'destino' => $n, 'atencion' => "At $n", 'direccion' => "Calle $n 1",
                'localidad' => 'Mollet', 'cp' => '08100', 'horario' => '9-17', 'tfno' => '930000000', 'observaciones' => 'obs']);
        }
        return [$pedido, $d];
    }

    private function distribuir(Pedido $pedido, $destinoid): void
    {
        Livewire::test('pedido.pedido-distribucion', ['pedidoid' => $pedido->id, 'ruta' => 'i', 'tipo' => $pedido->tipo])
            ->set('distribucion', $destinoid)->set('valorcampo2', 100)->call('save')->assertHasNoErrors()->assertSet('distribucion', '');
    }

    private function crearAlbaran(Pedido $pedido): PedidoParcial
    {
        Livewire::test('pedido.pedido-parciales', ['pedidoid' => $pedido->id, 'ruta' => 'i', 'tipo' => $pedido->tipo])
            ->set('valorcampo3', 100)->call('save')->assertHasNoErrors();
        return PedidoParcial::where('pedido_id', $pedido->id)->latest('id')->firstOrFail();
    }

    private function ficha(Pedido $pedido, PedidoParcial $a)
    {
        return Livewire::test('pedido.pedido-parcial', ['pedidoid' => $pedido->id, 'ruta' => 'i', 'tipo' => $pedido->tipo, 'parcialid' => $a->id]);
    }

    public function test_un_destino_rellena_el_albaran(): void
    {
        [$pedido, $d] = $this->pedidoLimpio();
        $this->distribuir($pedido, $d[0]->id);
        $this->distribuir($pedido, $d[0]->id);
        $this->assertSame(2, PedidoDistribucion::where('pedido_id', $pedido->id)->where('entidad_destino_id', $d[0]->id)->count());

        $a = $this->crearAlbaran($pedido);
        foreach (['destino', 'atencion', 'direccion', 'localidad', 'cp', 'horario', 'tfno', 'observaciones'] as $c) {
            $this->assertSame($d[0]->$c, $a->$c, $c);
        }
        $this->ficha($pedido, $a)->assertDontSee('¿Para qué destino es este albarán?');
    }

    public function test_varios_destinos_pregunta_y_no_toca_los_anteriores(): void
    {
        [$pedido, $d] = $this->pedidoLimpio();
        $this->distribuir($pedido, $d[0]->id);
        $anterior = $this->crearAlbaran($pedido);
        $this->distribuir($pedido, $d[1]->id);

        $a = $this->crearAlbaran($pedido);
        $this->assertEmpty($a->destino);
        $this->ficha($pedido, $a)->assertSee('¿Para qué destino es este albarán?')->assertSee('PRUEBA Sur')
            ->call('elegirDestino', $d[1]->id)->assertDontSee('¿Para qué destino es este albarán?')
            ->set('parcial.direccion', 'A mano 5')->call('save');
        $this->assertSame('PRUEBA Sur', $a->fresh()->destino);
        $this->assertSame('A mano 5', $a->fresh()->direccion);
        $this->assertSame('PRUEBA Norte', $anterior->fresh()->destino);
    }

    public function test_sin_destino_o_mezclado_no_rellena_solo_y_se_puede_asignar_despues(): void
    {
        [$pedido, $d] = $this->pedidoLimpio();
        $this->distribuir($pedido, '');
        $a = $this->crearAlbaran($pedido);
        $this->assertEmpty($a->destino);
        $this->ficha($pedido, $a)->assertDontSee('¿Para qué destino es este albarán?');

        $this->distribuir($pedido, $d[0]->id);
        $this->assertEmpty($this->crearAlbaran($pedido)->destino, 'hay una distribución sin destino: se pregunta');

        $sin = PedidoDistribucion::where('pedido_id', $pedido->id)->whereNull('entidad_destino_id')->firstOrFail();
        Livewire::test('pedido.pedido-distribucion', ['pedidoid' => $pedido->id, 'ruta' => 'i', 'tipo' => $pedido->tipo])
            ->assertSee('Destino del albarán')->call('changeCampo', $sin->id, 'entidad_destino_id', $d[0]->id);
        $this->assertSame('PRUEBA Norte', $this->crearAlbaran($pedido)->destino);
    }

    public function test_no_admite_destinos_de_otro_cliente(): void
    {
        [$pedido, $d] = $this->pedidoLimpio();
        $ajeno = EntidadDestino::where('entidad_id', '!=', $pedido->cliente_id)->firstOrFail();
        $this->distribuir($pedido, $ajeno->id);
        $this->assertNull(PedidoDistribucion::where('pedido_id', $pedido->id)->firstOrFail()->entidad_destino_id);
    }
}
