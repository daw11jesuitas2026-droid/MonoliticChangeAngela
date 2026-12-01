<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PeticioneController extends Controller
{
    public function index()
    {
        try {
            $peticiones = Peticione::where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return redirect()->route('home')->withError($exception->getMessage());
        }
        return view('peticiones.index', compact('peticiones'));
    }

    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return view('peticiones.show', compact('peticion'));
    }

    public function listMine()
    {
        try {
            $peticiones = Auth::user()->peticiones()->paginate(5);
        } catch (\Exception $exception) {
            return redirect()->route('home')->withError($exception->getMessage());
        }
        return view('peticiones.mine', compact('peticiones'));
    }

    public function peticionesFirmadas()
    {
        try {
            $peticiones = Auth::user()->firmas()->paginate(5);
        } catch (\Exception $exception) {
            return redirect()->route('home')->withError($exception->getMessage());
        }
        $titulo = 'Mis firmas';
        $vacio = 'Todavía no has firmado ninguna petición.';
        return view('peticiones.mine', compact('peticiones', 'titulo', 'vacio'));
    }

    public function create(Request $request)
    {
        $categorias = Categoria::all();
        return view('peticiones.edit-add', compact('categorias'));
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

        return redirect()->route('peticiones.mine')->with('success', 'Petición creada correctamente.');
    }

    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();

            if ($peticion->firmantes()->where('user_id', $user->id)->exists()) {
                return back()->withError('Ya has firmado esta petición.')->withInput();
            }

            $peticion->firmantes()->attach($user->id);

            $peticion->firmantes = $peticion->firmantes + 1;
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return back()->with('success', '¡Gracias! Tu firma se ha registrado.');
    }

    public function verCategoria(Request $request, $id){
        $peticion = Peticione::findOrFail($id);
        $categoria = $peticion->categoria;
        return response()->json(['message' => 'Categoria encontrada', 'data' =>$categoria],200);
    }

    public function verFirmantes(Request $request, $id){
        $peticion = Peticione::findOrFail($id);
        $firmantes = $peticion->firmantes()->get();
        return response()->json(['message' => 'Peticion encontrada', 'data' =>$firmantes],200);
    }

    // CAMBIO: antes guardarImagen (una sola). Ahora recorre todas las que lleguen
    private function guardarImagenes(Request $request, Peticione $peticion): void
    {
        // Si no se sube ninguna, file() devuelve [] y el foreach no se ejecuta
        foreach ($request->file('imagenes', []) as $archivo) {
            $ruta = $archivo->store('peticiones', 'public');

            $peticion->files()->create([
                'name' => $archivo->getClientOriginalName(),
                'file_path' => $ruta,
            ]);
        }
    }

    private function borrarImagenes(Peticione $peticion): void
    {
        foreach ($peticion->files as $file) {
            Storage::disk('public')->delete($file->file_path);
        }
        $peticion->files()->delete();
    }

    private function puedeModificar(Peticione $peticion): bool
    {
        return (int) $peticion->user_id === (int) Auth::id()
            && $peticion->firmantes()->count() === 0;
    }

    public function edit($id)
    {
        $peticion = Peticione::findOrFail($id);
        if (! $this->puedeModificar($peticion)) {
            return redirect()->route('peticiones.mine')
                ->withError('Solo puedes modificar tus peticiones mientras no tengan firmas.');
        }
        $categorias = Categoria::all();
        return view('peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);
        if (! $this->puedeModificar($peticion)) {
            return redirect()->route('peticiones.mine')
                ->withError('Solo puedes modificar tus peticiones mientras no tengan firmas.');
        }

        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            // CAMBIO: array de imágenes nuevas y array de ids de imágenes a eliminar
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

        // CAMBIO: primero se eliminan las marcadas (archivo y registro) y luego se añaden las nuevas
        foreach ($aBorrar as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }
        $this->guardarImagenes($request, $peticion);

        return redirect()->route('peticiones.mine')->with('success', 'Petición actualizada correctamente.');
    }

    public function delete($id)
    {
        $peticion = Peticione::findOrFail($id);
        if (! $this->puedeModificar($peticion)) {
            return redirect()->route('peticiones.mine')
                ->withError('Solo puedes eliminar tus peticiones mientras no tengan firmas.');
        }

        $this->borrarImagenes($peticion);
        $peticion->delete();

        return redirect()->route('peticiones.mine')->with('success', 'Petición eliminada correctamente.');
    }
}
