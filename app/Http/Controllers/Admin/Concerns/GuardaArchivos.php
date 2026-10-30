<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Sube / reemplaza / quita un archivo de un campo del modelo (checkbox "remove_{campo}" para quitar) */
trait GuardaArchivos
{
    protected function guardarArchivo(Request $request, Model $model, string $campo, string $carpeta): void
    {
        if (! $request->hasFile($campo) && ! $request->boolean("remove_{$campo}")) {
            return;
        }

        if ($model->{$campo}) {
            Storage::disk('public')->delete($model->{$campo});
        }

        $model->{$campo} = $request->hasFile($campo)
            ? $request->file($campo)->store($carpeta, 'public')
            : null;
    }

    protected function borrarArchivos(Model $model, array $campos): void
    {
        Storage::disk('public')->delete(array_values(array_filter(array_map(fn ($c) => $model->{$c}, $campos))));
    }
}
