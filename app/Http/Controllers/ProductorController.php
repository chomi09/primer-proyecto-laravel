<?php

namespace App\Http\Controllers;

use App\Models\Productor;
use Illuminate\Http\Request;

class ProductorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productores = Productor::orderBy('id', 'desc')->paginate(10);
        return view('productores.index', compact('productores'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('productores.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'comite' => 'required|string|max:255',
            'sector_comunidad' => 'required|string|max:255',
            'genero' => 'required|string|in:Masculino,Femenino',
            'dni' => 'required|string|max:15|unique:productores',
            'ubigeo' => 'nullable|string|max:10',
            'telefono' => 'nullable|string|max:20',
            'nombres_completos' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'n_padron' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'nivel_academico' => 'required|string|max:50',
            'fecha_ingreso_cert' => 'nullable|date',
            'fecha_ingreso_emp' => 'nullable|date',
            'ruc' => 'nullable|string|max:20',
            'status' => 'required|string|in:Activo,Inactivo',
        ]);

        Productor::create($validatedData);

        return redirect()->route('productores.index')->with('success', 'Productor creado exitosamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Productor  $productore
     * @return \Illuminate\Http\Response
     */
    public function show(Productor $productore)
    {
        return view('productores.show', compact('productore'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Productor  $productor
     * @return \Illuminate\Http\Response
     */
    public function edit(Productor $productore) // Laravel usa singular 'productore' porque asume q la 's' al final es plural
    {
        return view('productores.edit', compact('productore'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Productor  $productor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Productor $productore)
    {
        $validatedData = $request->validate([
            'comite' => 'required|string|max:255',
            'sector_comunidad' => 'required|string|max:255',
            'genero' => 'required|string|in:Masculino,Femenino',
            'dni' => 'required|string|max:15|unique:productores,dni,' . $productore->id,
            'ubigeo' => 'nullable|string|max:10',
            'telefono' => 'nullable|string|max:20',
            'nombres_completos' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'n_padron' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'nivel_academico' => 'required|string|max:50',
            'fecha_ingreso_cert' => 'nullable|date',
            'fecha_ingreso_emp' => 'nullable|date',
            'ruc' => 'nullable|string|max:20',
            'status' => 'required|string|in:Activo,Inactivo',
        ]);

        $productore->update($validatedData);

        return redirect()->route('productores.index')->with('success', 'Productor actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Productor  $productor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Productor $productore)
    {
        $productore->delete();
        return redirect()->route('productores.index')->with('success', 'Productor eliminado exitosamente.');
    }
}
