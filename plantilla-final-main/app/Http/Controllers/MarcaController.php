<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Http\Requests\StoreMarcaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use Illuminate\Http\Response;

class MarcaController extends Controller
{
    /**
     * Listar todas las marcas
     */
    public function index()
    {
        $marcas = Marca::all();
        return response()->json([
            'success' => true,
            'message' => 'Marcas obtenidas correctamente',
            'data' => $marcas,
        ], Response::HTTP_OK);
    }

    /**
     * Crear una nueva marca
     */
    public function store(StoreMarcaRequest $request)
    {
        try {
            $marca = Marca::create($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Marca creada correctamente',
                'data' => $marca,
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la marca',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener una marca específica
     */
    public function show(Marca $marca)
    {
        return response()->json([
            'success' => true,
            'message' => 'Marca obtenida correctamente',
            'data' => $marca,
        ], Response::HTTP_OK);
    }

    /**
     * Actualizar una marca
     */
    public function update(UpdateMarcaRequest $request, Marca $marca)
    {
        try {
            $marca->update($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Marca actualizada correctamente',
                'data' => $marca,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la marca',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar una marca
     */
    public function destroy(Marca $marca)
    {
        try {
            $marca->delete();
            return response()->json([
                'success' => true,
                'message' => 'Marca eliminada correctamente',
              ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la marca',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
