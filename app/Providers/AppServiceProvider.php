<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL; // <-- Importante importar la fachada URL

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fuerza a Laravel a generar todas las URLs con HTTPS en producción (o siempre)
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Paginado por defecto del admin (páginas controller-based).
        // Los componentes Livewire usan su propio tema y no se ven afectados.
        Paginator::defaultView('pagination::admin');
        Paginator::defaultSimpleView('pagination::admin');

        /*
         * Búsqueda por palabras para los listados del admin.
         * Cada palabra del término tiene que aparecer en alguna de las columnas, en cualquier orden:
         * "cilindrica 5/16" encuentra "TORN CAB CILINDRICA CON HEXAG EMB UNC 5/16 X 7/8".
         * Acepta columnas de relaciones con notación "relacion.columna" (ej. "cliente.nombre").
         */
        Builder::macro('whereSearch', function (array $columns, ?string $term) {
            /** @var Builder $this */
            $words = preg_split('/\s+/u', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY);

            foreach ($words as $word) {
                $like = '%' . addcslashes($word, '\\%_') . '%';

                $this->where(function (Builder $q) use ($columns, $like) {
                    foreach ($columns as $column) {
                        if (str_contains($column, '.')) {
                            [$relation, $field] = explode('.', $column, 2);
                            $q->orWhereHas($relation, fn (Builder $r) => $r->where($field, 'like', $like));
                        } else {
                            $q->orWhere($column, 'like', $like);
                        }
                    }
                });
            }

            return $this;
        });

        /*
         * Orden alfanumérico de los campos "orden" del admin.
         * Primero los valores numéricos por valor (1, 2, 10 — no 1, 10, 2), después el texto
         * alfabéticamente (aa, ab, bb, cc…) y al final los vacíos.
         * Funciona también sobre relaciones: $product->images()->orderByOrden().
         */
        Builder::macro('orderByOrden', function (string $column = 'orden', string $direction = 'asc') {
            /** @var Builder $this */
            $grammar = $this->getQuery()->getGrammar();
            $col = $grammar->wrap($this->qualifyColumn($column));
            $dir = strtolower($direction) === 'desc' ? 'desc' : 'asc';

            $esNumero = $this->getConnection()->getDriverName() === 'sqlite'
                ? "($col <> '' AND $col NOT GLOB '*[^0-9]*')"
                : "($col REGEXP '^[0-9]+$')";

            return $this
                ->orderByRaw("(NULLIF(TRIM($col), '') IS NULL) asc")
                ->orderByRaw("$esNumero desc")
                ->orderByRaw("CASE WHEN $esNumero THEN CAST($col AS " . ($this->getConnection()->getDriverName() === 'sqlite' ? 'INTEGER' : 'UNSIGNED') . ") END $dir")
                ->orderByRaw("TRIM($col) $dir");
        });
    }
}