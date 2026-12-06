<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoriaController extends Controller
{
    /**
     * Muestra la lista de categorías con la cantidad de productos asociados.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Categoria::class);

        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     */
    public function create(): View
    {
        $this->authorize('create', Categoria::class);

        return view('categorias.create');
    }

    /**
     * Almacena una nueva categoría validada mediante FormRequest.
     */
    public function store(StoreCategoriaRequest $request): RedirectResponse
    {
        $this->authorize('create', Categoria::class);

        $categoria = Categoria::create($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría "'.$categoria->nombre.'" creada exitosamente.');
    }

    /**
     * Muestra una categoría y todos los productos que pertenecen a ella.
     */
    public function show(Categoria $categoria): View
    {
        $this->authorize('view', $categoria);

        $categoria->load(['productos.usuario']);

        return view('categorias.show', compact('categoria'));
    }

    /**
     * Muestra el formulario para editar una categoría.
     */
    public function edit(Categoria $categoria): View
    {
        $this->authorize('update', $categoria);

        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza la categoría validada mediante FormRequest.
     */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $this->authorize('update', $categoria);

        $categoria->update($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría "'.$categoria->nombre.'" actualizada correctamente.');
    }

    /**
     * Elimina la categoría.
     */
    public function destroy(Categoria $categoria): RedirectResponse
    {
        $this->authorize('delete', $categoria);

        $nombre = $categoria->nombre;
        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('info', 'Categoría "'.$nombre.'" eliminada.');
    }
}
