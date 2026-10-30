<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardaArchivos;
use App\Http\Controllers\Controller;
use App\Models\Pagina;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Textos e imágenes de páginas institucionales (tabla paginas, una fila por slug) */
class PaginaController extends Controller
{
    use GuardaArchivos;

    public const PAGINAS = [
        'home'                   => 'Contenido de la home',
        'calidad'                => 'Calidad',
        'res-18-25'              => 'RES 18/25',
        'experiencia-de-usuario' => 'Experiencia de usuario',
    ];

    /** Íconos disponibles para las estadísticas de la home (public/img/icons) */
    public const ICONOS_STATS = [
        'experiencia'           => 'Medalla (experiencia)',
        'superficie-productiva' => 'Fábrica (superficie)',
        'fabricacion-seguridad' => 'Escudo (seguridad)',
    ];

    public function edit(string $slug)
    {
        abort_unless(isset(self::PAGINAS[$slug]), 404);

        return view('livewire.paginas.edit', [
            'slug'       => $slug,
            'titulo'     => self::PAGINAS[$slug],
            'pagina'     => Pagina::slug($slug),
            'categorias' => $slug === 'home' ? ProductCategory::visible()->roots()->ordered()->get() : collect(),
        ]);
    }

    public function update(Request $request, string $slug)
    {
        abort_unless(isset(self::PAGINAS[$slug]), 404);
        $pagina = Pagina::slug($slug);

        $slug === 'home' ? $this->guardarHome($request, $pagina) : $this->guardarSimple($request, $pagina, $slug);

        return redirect()->route('admin.paginas.edit', $slug)->with('success', 'Cambios guardados.');
    }

    private function guardarSimple(Request $request, Pagina $pagina, string $slug): void
    {
        $data = $request->validate([
            'titulo'        => 'nullable|string|max:255',
            'texto'         => 'nullable|string|max:20000',
            'imagen'        => 'nullable|image|max:5120',
            'video_url'     => 'nullable|url|max:500',
            'video_archivo' => 'nullable|file|mimes:mp4,webm|max:51200',
        ]);

        $pagina->titulo = $data['titulo'] ?? null;
        $pagina->texto = $data['texto'] ?? null;
        $this->guardarArchivo($request, $pagina, 'imagen', 'paginas');

        // RES 18/25: video como link de YouTube/Vimeo o archivo subido (uno pisa al otro)
        if ($slug === 'res-18-25') {
            $esArchivo = $pagina->video && ! preg_match('#^https?://#', $pagina->video);
            if ($request->hasFile('video_archivo') || $request->boolean('remove_video')) {
                if ($esArchivo) {
                    Storage::disk('public')->delete($pagina->video);
                }
                $pagina->video = $request->hasFile('video_archivo') ? $request->file('video_archivo')->store('paginas/videos', 'public') : null;
            } elseif (filled($data['video_url'] ?? null)) {
                if ($esArchivo) {
                    Storage::disk('public')->delete($pagina->video);
                }
                $pagina->video = $data['video_url'];
            } elseif (! $esArchivo) {
                $pagina->video = null;
            }
        }

        $pagina->save();
    }

    private function guardarHome(Request $request, Pagina $pagina): void
    {
        $data = $request->validate([
            'stats_titulo'           => 'nullable|string|max:255',
            'stats'                  => 'array|max:6',
            'stats.*.icono'          => ['nullable', Rule::in(array_keys(self::ICONOS_STATS))],
            'stats.*.destacado'      => 'nullable|string|max:80',
            'stats.*.texto'          => 'nullable|string|max:160',
            'categoria_destacada_id' => 'nullable|exists:product_categories,id',
            'distribuidores_titulo'  => 'nullable|string|max:255',
            'distribuidores_imagen'  => 'nullable|image|max:5120',
        ]);

        $extra = $pagina->extra ?? [];
        $extra['stats_titulo'] = $data['stats_titulo'] ?? null;
        $extra['stats'] = collect($data['stats'] ?? [])
            ->filter(fn ($s) => filled($s['destacado'] ?? null) || filled($s['texto'] ?? null))
            ->map(fn ($s) => ['icono' => $s['icono'] ?? 'experiencia', 'destacado' => $s['destacado'] ?? '', 'texto' => $s['texto'] ?? ''])
            ->values()
            ->all();
        $extra['categoria_destacada_id'] = $data['categoria_destacada_id'] ?? null;
        $extra['distribuidores_titulo'] = $data['distribuidores_titulo'] ?? null;

        if ($request->hasFile('distribuidores_imagen') || $request->boolean('remove_distribuidores_imagen')) {
            if (! empty($extra['distribuidores_imagen'])) {
                Storage::disk('public')->delete($extra['distribuidores_imagen']);
            }
            $extra['distribuidores_imagen'] = $request->hasFile('distribuidores_imagen')
                ? $request->file('distribuidores_imagen')->store('paginas', 'public')
                : null;
        }

        $pagina->extra = $extra;
        $pagina->save();
    }
}
