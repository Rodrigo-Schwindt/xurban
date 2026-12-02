<?php

namespace App\Http\Controllers\Novedades;

use App\Http\Controllers\Controller;
use App\Models\Novedades;
use Illuminate\Http\Request;

class NovedadesIndex extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $query = Novedades::whereSearch(['title', 'description'], $search)
            ->orderByOrden();

        $novedades = $query->paginate(12);

        if ($request->ajax()) {
            if ($novedades->currentPage() > $novedades->lastPage() && $novedades->lastPage() > 0) {
                $novedades = $query->paginate(12, ['*'], 'page', $novedades->lastPage());
            }

            $html = view('livewire.novedades.index', [
                'novedades' => $novedades,
                'search'    => $search,
            ])->render();

            $htmlSection = $this->extractAjaxSection($html);

            return response()->json([
                'html'  => $htmlSection,
                'total' => $novedades->total(),
                'pages' => $novedades->lastPage(),
            ]);
        }

        return view('livewire.novedades.index', compact('novedades', 'search'));
    }

    protected function extractAjaxSection(string $html): string
    {
        $startDiv = strpos($html, '<div id="ajax-wrapper">');
        if ($startDiv === false) {
            return '';
        }

        $startContent = strpos($html, '>', $startDiv);
        if ($startContent === false) {
            return '';
        }
        $startContent++;

        $endMarker = strpos($html, '<!-- END_AJAX_WRAPPER -->', $startContent);
        if ($endMarker === false) {
            return '';
        }

        return substr($html, $startContent, $endMarker - $startContent);
    }

    public function delete(Request $request, $id)
    {
        $nov = Novedades::find($id);

        if (!$nov) {
            return response()->json(['error' => 'No encontrada'], 404);
        }

        $nov->delete();

        return response()->json(['success' => 'Novedad eliminada']);
    }

    public function toggleDestacado(Request $request, $id)
    {
        $nov = Novedades::find($id);

        if (!$nov) {
            return response()->json(['error' => 'No encontrada'], 404);
        }

        $nov->destacado = !$nov->destacado;
        $nov->save();

        return response()->json(['success' => 'Estado actualizado']);
    }
}
