<?php

namespace App\Livewire\Vistas\Novedades;

use App\Models\Novedades;
use App\Models\NovCategories;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class NovedadDetalle extends Component
{
    public Novedades $novedad;

    public function mount($id)
    {
        $this->novedad = Novedades::with('novcategories')->findOrFail($id);
    }

    public function render()
    {
        $relacionadas = Novedades::with('novcategories')
            ->where('id', '!=', $this->novedad->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('livewire.vistas.novedades.novedad-detalle', [
            'categories'   => NovCategories::withCount('novedades')->ordered()->get()->where('novedades_count', '>', 0),
            'relacionadas' => $relacionadas,
        ]);
    }
}
