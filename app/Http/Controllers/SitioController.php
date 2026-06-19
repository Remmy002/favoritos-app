<?php

namespace App\Http\Controllers;

use App\Models\Sitio;
use App\Http\Requests\SitioRequest;
use Illuminate\Http\Request;

class SitioController extends Controller
{
    private array $categorias = [
        'Educación', 'Herramientas', 'Noticias',
        'Entretenimiento', 'Redes sociales', 'Otros'
    ];

    public function index(Request $request)
    {
        $query = auth()->user()->sitios();

        if ($request->filled('buscar')) {
            $query->where('titulo', 'ilike', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $sitios = $query->latest()->paginate(10)->withQueryString();

        return view('sitios.index', [
            'sitios'     => $sitios,
            'categorias' => $this->categorias,
        ]);
    }

    public function create()
    {
        return view('sitios.create', ['categorias' => $this->categorias]);
    }

    public function store(SitioRequest $request)
    {
        $data = $request->validated();
        $data['destacado'] = $request->boolean('destacado');

        auth()->user()->sitios()->create($data);

        return redirect()->route('sitios.index')
            ->with('success', '¡Sitio agregado correctamente!');
    }

    public function edit(Sitio $sitio)
    {
        abort_if($sitio->user_id !== auth()->id(), 403);

        return view('sitios.edit', [
            'sitio'      => $sitio,
            'categorias' => $this->categorias,
        ]);
    }

    public function update(SitioRequest $request, Sitio $sitio)
    {
        abort_if($sitio->user_id !== auth()->id(), 403);

        $data = $request->validated();
        $data['destacado'] = $request->boolean('destacado');

        $sitio->update($data);

        return redirect()->route('sitios.index')
            ->with('warning', '¡Sitio actualizado correctamente!');
    }

    public function destroy(Sitio $sitio)
    {
        abort_if($sitio->user_id !== auth()->id(), 403);

        $sitio->delete();

        return redirect()->route('sitios.index')
            ->with('danger', '¡Sitio eliminado correctamente!');
    }
}