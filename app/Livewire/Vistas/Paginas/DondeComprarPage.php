<?php

namespace App\Livewire\Vistas\Paginas;

use App\Models\Distribuidor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.public')]
class DondeComprarPage extends Component
{
    private const POR_PAGINA = 4;

    #[Url(as: 'q', except: '')]
    public $busqueda = '';

    public int $limite = self::POR_PAGINA;

    public function updatedBusqueda(): void
    {
        $this->limite = self::POR_PAGINA;
        $this->dispatch('distribuidores-filtrados', puntos: $this->puntos());
    }

    public function cargarMas(): void
    {
        $this->limite += self::POR_PAGINA;
    }

    private function query()
    {
        $q = trim($this->busqueda);

        return Distribuidor::visible()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('nombre', 'like', "%{$q}%")
                ->orWhere('direccion', 'like', "%{$q}%")
                ->orWhere('localidad', 'like', "%{$q}%")
                ->orWhere('provincia', 'like', "%{$q}%")))
            ->ordered();
    }

    /** Distribuidores con coordenadas para el mapa (todos los que matchean, no solo los listados) */
    public function puntos(): array
    {
        return $this->query()
            ->whereNotNull('lat')->whereNotNull('lng')
            ->get(['id', 'nombre', 'direccion', 'web', 'lat', 'lng'])
            ->map(fn ($d) => [
                'id' => $d->id, 'nombre' => $d->nombre, 'direccion' => $d->direccion,
                'web' => $d->web, 'web_url' => $d->web_url, 'lat' => $d->lat, 'lng' => $d->lng,
            ])
            ->all();
    }

    public function render()
    {
        $total = $this->query()->count();

        return view('livewire.vistas.paginas.donde-comprar', [
            'distribuidores' => $this->query()->limit($this->limite)->get(),
            'total'          => $total,
            'puntos'         => $this->puntos(),
        ])->title('Dónde comprar | X-Urban');
    }
}
