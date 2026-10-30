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
        $novedades = Novedades::with('novcategories')
            ->when($this->category, fn ($q) => $q->inCategory($this->category))
            ->orderByDesc('created_at')
            ->paginate(7); // 3 en la primera fila + 2 por fila al lado del sidebar

        return view('livewire.vistas.novedades.novedades-public', [
            'novedades'  => $novedades,
            'categories' => NovCategories::withCount('novedades')->ordered()->get()->where('novedades_count', '>', 0),
        ])->title('Blog | X-Urban');
    }
}
