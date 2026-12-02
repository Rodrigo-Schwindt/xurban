<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Contact;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        // Distribuidores (zona privada). estado: pendientes (sin aprobar / deshabilitados) | activos
        $estado = in_array($request->get('estado'), ['pendientes', 'activos'], true) ? $request->get('estado') : null;

        $query = Cliente::query()
            ->whereSearch(['nombre', 'usuario', 'email', 'cuit', 'cuil', 'telefono'], $request->get('search'))
            ->when($estado === 'pendientes', fn ($q) => $q->where('activo', false))
            ->when($estado === 'activos', fn ($q) => $q->where('activo', true));

        // Solo columnas conocidas: el valor viene de la URL y va directo al ORDER BY.
        $sortField     = in_array($request->get('sortField'), ['created_at', 'nombre', 'usuario', 'email', 'activo'], true)
            ? $request->get('sortField') : 'created_at';
        $sortDirection = $request->get('sortDirection') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortField, $sortDirection);

        $clientes = $query->paginate(10)->withQueryString();
        $conteos = ['todos' => Cliente::count(), 'pendientes' => Cliente::where('activo', false)->count(), 'activos' => Cliente::where('activo', true)->count()];

        if ($request->ajax()) {
            $html       = view('livewire.clientes.partials.table', compact('clientes'))->render();
            $pagination = view('livewire.clientes.partials.pagination', compact('clientes'))->render();

            return response()->json([
                'html'       => $html,
                'pagination' => $pagination,
            ]);
        }

        return view('livewire.clientes.index', compact('clientes', 'estado', 'conteos'));
    }

    public function create()
    {
        $categorias = ProductCategory::treeOptions();

        return view('livewire.clientes.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate(array_merge([
            'usuario'   => 'required|string|max:255|unique:clientes,usuario',
            'password'  => 'required|string|min:8|confirmed',
            'nombre'    => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:clientes,email',
            'cuil'      => 'nullable|string|max:255',
            'cuit'      => 'nullable|string|max:255',
            'condicion_iva'   => ['nullable', \Illuminate\Validation\Rule::in(Cliente::CONDICIONES_IVA)],
            'contacto_nombre' => 'nullable|string|max:255',
            'codigo_postal'   => 'nullable|string|max:12',
            'telefono'  => 'nullable|string|max:255',
            'domicilio' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'activo'    => 'required|boolean',
        ], $this->descuentoRules()));

        $cliente = Cliente::create([
            'usuario'    => $request->usuario,
            'password'   => Hash::make($request->password),
            'nombre'     => $request->nombre,
            'email'      => $request->email,
            'cuil'       => $request->cuil,
            'cuit'       => $request->cuit,
            'telefono'   => $request->telefono,
            'domicilio'  => $request->domicilio,
            'localidad'  => $request->localidad,
            'provincia'  => $request->provincia,
            'condicion_iva'   => $request->condicion_iva ?: null,
            'contacto_nombre' => $request->contacto_nombre ?: null,
            'codigo_postal'   => $request->codigo_postal ? strtoupper($request->codigo_postal) : null,
            'descuento'  => $request->descuento1 ?? 0,
            'descuento1' => $request->descuento1 ?? 0,
            'descuento2' => $request->descuento2 ?? 0,
            'descuento3' => $request->descuento3 ?? 0,
            'activo'     => $request->activo,
        ]);

        $this->syncCategoriaDescuentos($cliente, $request);

        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente');
    }

    public function edit(Cliente $cliente)
    {
        $cliente->load('categoriaDescuentos');
        $categorias = ProductCategory::treeOptions();

        return view('livewire.clientes.edit', compact('cliente', 'categorias'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $rules = array_merge([
            'usuario'   => 'required|string|max:255|unique:clientes,usuario,' . $cliente->id,
            'nombre'    => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:clientes,email,' . $cliente->id,
            'cuil'      => 'nullable|string|max:255',
            'cuit'      => 'nullable|string|max:255',
            'condicion_iva'   => ['nullable', \Illuminate\Validation\Rule::in(Cliente::CONDICIONES_IVA)],
            'contacto_nombre' => 'nullable|string|max:255',
            'codigo_postal'   => 'nullable|string|max:12',
            'telefono'  => 'nullable|string|max:255',
            'domicilio' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
        ], $this->descuentoRules());

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $request->validate($rules);

        $wasInactive   = ! $cliente->activo;
        $willBeActive  = $request->boolean('activo');

        $data = [
            'usuario'    => $request->usuario,
            'nombre'     => $request->nombre,
            'email'      => $request->email,
            'cuil'       => $request->cuil,
            'cuit'       => $request->cuit,
            'telefono'   => $request->telefono,
            'domicilio'  => $request->domicilio,
            'localidad'  => $request->localidad,
            'provincia'  => $request->provincia,
            'condicion_iva'   => $request->condicion_iva ?: null,
            'contacto_nombre' => $request->contacto_nombre ?: null,
            'codigo_postal'   => $request->codigo_postal ? strtoupper($request->codigo_postal) : null,
            'descuento'  => $request->descuento1 ?? 0,
            'descuento1' => $request->descuento1 ?? 0,
            'descuento2' => $request->descuento2 ?? 0,
            'descuento3' => $request->descuento3 ?? 0,
            'activo'     => $willBeActive,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $cliente->update($data);
        $this->syncCategoriaDescuentos($cliente, $request);

        if ($wasInactive && $willBeActive) {
            $this->notifyCuentaAprobada($cliente);
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado exitosamente');
    }

    /** Reglas de validación de los descuentos (generales + por categoría). */
    private function descuentoRules(): array
    {
        return [
            'descuento1' => 'nullable|numeric|min:0|max:100',
            'descuento2' => 'nullable|numeric|min:0|max:100',
            'descuento3' => 'nullable|numeric|min:0|max:100',
            'categorias' => 'nullable|array',
            'categorias.*.product_category_id' => 'nullable|integer|exists:product_categories,id',
            'categorias.*.descuento1' => 'nullable|numeric|min:0|max:100',
            'categorias.*.descuento2' => 'nullable|numeric|min:0|max:100',
            'categorias.*.descuento3' => 'nullable|numeric|min:0|max:100',
        ];
    }

    /** Reemplaza los descuentos por categoría del cliente con los enviados en el form. */
    private function syncCategoriaDescuentos(Cliente $cliente, Request $request): void
    {
        $cliente->categoriaDescuentos()->delete();

        $vistas = [];
        foreach ($request->input('categorias', []) as $fila) {
            $catId = $fila['product_category_id'] ?? null;

            // Saltar filas sin categoría o categorías repetidas (gana la primera)
            if (! $catId || in_array($catId, $vistas, true)) {
                continue;
            }
            $vistas[] = $catId;

            $cliente->categoriaDescuentos()->create([
                'product_category_id' => $catId,
                'descuento1' => $fila['descuento1'] ?? 0,
                'descuento2' => $fila['descuento2'] ?? 0,
                'descuento3' => $fila['descuento3'] ?? 0,
            ]);
        }
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return response()->json(['success' => true, 'message' => 'Cliente eliminado']);
    }

    public function toggleActivo(Cliente $cliente)
    {
        $wasInactive  = ! $cliente->activo;
        $notified     = false;

        $cliente->activo = ! $cliente->activo;
        $cliente->save();

        if ($wasInactive && $cliente->activo) {
            $notified = $this->notifyCuentaAprobada($cliente);
        }

        return response()->json([
            'success' => true,
            'activo'  => $cliente->activo,
            'message' => $cliente->activo
                ? ($notified ? 'Cliente activado y notificado por email' : 'Cliente activado')
                : 'Cliente desactivado',
        ]);
    }

    private function notifyCuentaAprobada(Cliente $cliente): bool
    {
        if ($cliente->cuenta_aprobada_notificada_at || empty($cliente->email)) {
            return false;
        }

        $contactData = Contact::first();

        try {
            // Placeholder: enviar mail cuando se configure Mailable
            $cliente->forceFill(['cuenta_aprobada_notificada_at' => now()])->save();
            return true;
        } catch (\Throwable $e) {
            Log::error('Error al notificar cuenta aprobada: ' . $e->getMessage(), [
                'cliente_id' => $cliente->id,
            ]);
            return false;
        }
    }
}
