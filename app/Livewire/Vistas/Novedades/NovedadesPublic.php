<?php

namespace App\Livewire\Vistas\Novedades;

use App\Models\Novedades;
use App\Models\NovCategories;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Blog (en el admin sigue llamándose "Novedades", igual que en fatan) */
#[Layout('layouts.public')]
class NovedadesPublic extends Component
{
    use WithPagination;

    #[Url(except: null)]
    public $category = null;

    public function setCategory(?int $id = null): void
    {
        $this->category = (int) $this->category === $id ? null : $id;
        $this->resetPage();
    }

    public function render()
    {
        // Fila de arriba: las destacadas (carrusel si son más de 3)
        $destacadas = Novedades::with('novcategories')
            ->where('destacado', true)
            ->when($this->category, fn ($q) => $q->inCategory($this->category))
            ->orderByOrden()
            ->orderByDesc('created_at')
            ->get();

        // Abajo, al lado del sidebar: todas, 2 por fila, de a 4 por página
        $novedades = Novedades::with('novcategories')
            ->when($this->category, fn ($q) => $q->inCategory($this->category))
            ->orderByDesc('created_at')
            ->paginate(4);

        return view('livewire.vistas.novedades.novedades-public', [
            'destacadas' => $destacadas,
            'novedades'  => $novedades,
            'categories' => NovCategories::withCount('novedades')->ordered()->get()->where('novedades_count', '>', 0),
        ])->title('Blog | X-Urban');
    }
}
