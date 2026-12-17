<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('peticiones')->paginate(5);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function show($id)
    {
        $categoria = Categoria::with('peticiones')->findOrFail($id);
        return view('admin.categorias.show', compact('categoria'));
    }

    public function create()
    {
        return view('admin.categorias.edit-add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255|unique:categorias,nombre',
        ]);

        Categoria::create($request->only('nombre'));

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente.');
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:255|unique:categorias,nombre,' . $categoria->id,
        ]);

        $categoria->update($request->only('nombre'));

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function delete($id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->peticiones()->exists()) {
            return back()->withError('No se puede borrar «' . $categoria->nombre . '» porque tiene peticiones asociadas.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }
}
