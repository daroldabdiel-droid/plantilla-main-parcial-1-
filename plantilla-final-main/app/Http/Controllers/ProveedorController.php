<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Http\Requests\StoreProveedorRequest;
use App\Http\Requests\UpdateProveedorRequest;
use Illuminate\Http\Response;

class ProveedorController extends Controller
{
    /**
     * Listar todos los proveedores
     */
    public function index()
    {
        $proveedores = Proveedor::all();
        return response()->json([
            'success' => true,
            'message' => 'Proveedores obtenidos correctamente',
            'data' => $proveedores,
        ], Response::HTTP_OK);
    }

    /**
     * Crear un nuevo proveedor
     */
    public function store(StoreProveedorRequest $request)
    {
        try {
            $proveedor = Proveedor::create($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Proveedor creado correctamente',
                'data' => $proveedor,
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el proveedor',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener un proveedor específico
     */
    public function show(Proveedor $proveedor)
    {
        return response()->json([
            'success' => true,
            'message' => 'Proveedor obtenido correctamente',
            'data' => $proveedor,
        ], Response::HTTP_OK);
    }

    /**
     * Actualizar un proveedor
     */
    public function update(UpdateProveedorRequest $request, Proveedor $proveedor)
    {
        try {
            $proveedor->update($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Proveedor actualizado correctamente',
                'data' => $proveedor,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el proveedor',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar un proveedor
     */
    public function destroy(Proveedor $proveedor)
    {
        try {
            $proveedor->delete();
            return response()->json([
                'success' => true,
                'message' => 'Proveedor eliminado correctamente',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el proveedor',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
