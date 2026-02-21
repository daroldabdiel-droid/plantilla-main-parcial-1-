<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use Illuminate\Http\Response;

class CategoriaController extends Controller
{
    /**
     * Listar todas las categorías
     */
    public function index()
    {
        $categorias = Categoria::all();
        return response()->json([
            'success' => true,
            'message' => 'Categorías obtenidas correctamente',
            'data' => $categorias,
        ], Response::HTTP_OK);
    }

    /**
     * Crear una  nueva categoría
     */
    public function store(StoreCategoriaRequest $request)
    {
        try {
            $categoria = Categoria::create($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Categoría creada correctamente',
                'data' => $categoria,
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la categoría',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener una categoría específica
     */
    public function show(Categoria $categoria)
    {
        return response()->json([
            'success' => true,
            'message' => 'Categoría obtenida correctamente',
            'data' => $categoria,
        ], Response::HTTP_OK);
    }

    /**
     * Actualizar una categoría
     */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        try {
            $categoria->update($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Categoría actualizada correctamente',
                'data' => $categoria,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la categoría',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar una categoría
     */
    public function destroy(Categoria $categoria)
    {
        try {
            $categoria->delete();
            return response()->json([
                'success' => true,
                'message' => 'Categoría eliminada correctamente',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la categoría',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
