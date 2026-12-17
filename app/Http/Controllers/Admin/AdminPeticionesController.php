<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminPeticionesController extends Controller
{
    public function index()
    {
        $peticiones = Peticione::paginate(5);
        return view('admin.peticiones.index' , compact('peticiones'));
    }
    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.peticiones.edit-add', compact('categorias'));
    }
    public function show($id)
    {
        $peticion = Peticione::with(['categoria', 'user', 'files'])->findOrFail($id);
        return view('admin.peticiones.show', compact('peticion'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'imagenes' => 'nullable|array|max:3',
            'imagenes.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $categoria = Categoria::findOrFail($request->input('categoria_id'));
            $user = Auth::user();

            $peticion = new Peticione($request->only(['titulo', 'descripcion', 'destinatario']));
            $peticion->categoria()->associate($categoria);
            $peticion->user()->associate($user);
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';
            $peticion->save();

            $this->guardarImagenes($request, $peticion);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición creada correctamente.');
    }
    private function guardarImagenes(Request $request, Peticione $peticion): void
    {
        foreach ($request->file('imagenes', []) as $archivo) {
            $ruta = $archivo->store('peticiones', 'public');

            $peticion->files()->create([
                'name' => $archivo->getClientOriginalName(),
                'file_path' => $ruta,
            ]);
        }
    }
    public function edit($id)
    {
        $peticion = Peticione::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);

        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'imagenes' => 'nullable|array|max:3',
            'imagenes.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'borrar' => 'nullable|array',
        ]);

        $aBorrar = $peticion->files()->whereIn('id', $request->input('borrar', []))->get();

        $nuevas = count($request->file('imagenes', []));
        if ($peticion->files()->count() - $aBorrar->count() + $nuevas > 3) {
            return back()->withErrors(['imagenes' => 'Una petición puede tener como máximo 3 imágenes.'])->withInput();
        }

        $peticion->fill($request->only(['titulo', 'descripcion', 'destinatario']));
        $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria_id')));
        $peticion->save();

        foreach ($aBorrar as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }
        $this->guardarImagenes($request, $peticion);

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición actualizada correctamente.');
    }
    public function delete($id)
    {
        $peticion = Peticione::findOrFail($id);

        foreach ($peticion->files as $file) {
            Storage::disk('public')->delete($file->file_path);
        }
        $peticion->files()->delete();
        $peticion->firmantes()->detach();
        $peticion->delete();

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición eliminada correctamente.');
    }
    public function cambiarEstado($id)
    {
        $peticion = Peticione::findOrFail($id);
        $peticion->estado = $peticion->estado === 'aceptada' ? 'pendiente' : 'aceptada';
        $peticion->save();

        return back()->with('success', 'Estado actualizado.');
    }
}
