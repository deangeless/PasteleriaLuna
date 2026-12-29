<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CakeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $availability = $request->query('availability', 'all');

        $cakes = Cake::latest()
            ->when($availability === 'available', function ($query) {
                $query -> where('is_available', true);
            })
            ->when($availability === 'unavailable', function ($query) {
                $query -> where('is_available', false);
            })
            ->get();

        return view('admin.cakes.index', compact('cakes', 'availability'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cakes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('cakes', 'public');
        }

        Cake::create($data);

        return redirect()->route('admin.cakes.index')
            ->with('success', 'Pastel creado correctamente.');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cake $cake)
    {
        return view('admin.cakes.edit', compact('cake'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cake $cake)
    {

        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($cake->image_path) {
                Storage::disk('public')->delete($cake->image_path);
            }

            $data['image_path'] = $request->file('image')->store('cakes', 'public');
        }

        $cake->update($data);

        return redirect()->route('admin.cakes.index')
            ->with('success', 'Pastel actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cake $cake)
    {
        if ($cake->image_path) {
            Storage::disk('public')->delete($cake->image_path);
        }

        $cake->delete();

        return redirect()->route('admin.cakes.index')
            ->with('success', 'Pastel eliminado correctamente');

    }

    public function toggleAvailability(Cake $cake)
    {
        if ($cake->isAvailable()) {
            $cake->markAsUnavailable();
            $message = 'Pastel marcado como no disponible.';
        } else {
            $cake->markAsAvailable();
            $message = 'Pastel marcado como disponible.';
        }

        return redirect()->route('admin.cakes.index')
            ->with('success', $message);

    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Debes agregar un nombre al pastel.',
            'name.max' => 'El nombre debe tener 100 caracteres o menos',
            'price.required' => 'Debes agregar un precio',
            'price.numeric' => 'El precio debe ser un numero',
            'price.min' => 'El precio no puede ser negativo',
            'image.image' => 'El archivo debe ser una imagen',
            'image.max' => 'La imagen no puede pesar mas de 2 MB'
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        return $validated;

    }

}
