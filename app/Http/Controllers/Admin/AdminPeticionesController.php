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

        return redirect()->route('admin.peticiones.mine')->with('success', 'Petición creada correctamente.');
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
}
