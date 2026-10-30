<?php

namespace App\Http\Controllers\Novedades;

use App\Http\Controllers\Controller;
use App\Models\Novedades;
use App\Models\Pagina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NovedadesIndex extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        // El banner del blog vive en paginas (slug "blog"); en fatan era la primera novedad y se colaba en el listado
        $banner = (object) ['image_banner' => Pagina::slug('blog')->imagen];

        $query = Novedades::whereSearch(['title', 'description'], $search)
            ->orderBy('orden', 'asc');

        $novedades = $query->paginate(12);

        if ($request->ajax()) {
            if ($novedades->currentPage() > $novedades->lastPage() && $novedades->lastPage() > 0) {
                $novedades = $query->paginate(12, ['*'], 'page', $novedades->lastPage());
            }

            $html = view('livewire.novedades.index', [
                'banner'    => $banner,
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

        return view('livewire.novedades.index', compact('banner', 'novedades', 'search'));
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

    public function saveBanner(Request $request)
    {
        $request->validate([
            'image_banner' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);

        $pagina = Pagina::slug('blog');
        if ($pagina->imagen) {
            Storage::disk('public')->delete($pagina->imagen);
        }

        $pagina->imagen = $request->file('image_banner')->store('novedades/banners', 'public');
        $pagina->save();

        return response()->json([
            'success' => 'Banner actualizado',
            'url'     => Storage::url($pagina->imagen),
        ]);
    }

    public function removeBanner(Request $request)
    {
        $pagina = Pagina::slug('blog');

        if (! $pagina->imagen) {
            return response()->json(['error' => 'No hay banner'], 404);
        }

        Storage::disk('public')->delete($pagina->imagen);
        $pagina->imagen = null;
        $pagina->save();

        return response()->json([
            'success' => 'Banner eliminado',
        ]);
    }
}
