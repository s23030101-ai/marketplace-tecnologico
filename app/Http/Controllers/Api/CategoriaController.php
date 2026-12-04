<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA;

class CategoriaController extends Controller
{
    #[OA\Get(
        path: "/api/categorias",
        summary: "Listar todas las categorías del catálogo",
        tags: ["Categorías"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Listado de categorías obtenido exitosamente"),
            new OA\Response(response: 401, description: "No autenticado (Token requerido)")
        ]
    )]
    public function index()
    {
        $categorias = Categoria::all();
        return CategoriaResource::collection($categorias);
    }

    #[OA\Post(
        path: "/api/categorias",
        summary: "Crear una nueva categoría (Solo Admin)",
        tags: ["Categorías"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Libros y Guías"),
                    new OA\Property(property: "description", type: "string", example: "Material académico del ITSCH")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Categoría creada con éxito"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acción no autorizada (Requiere rol Admin)"),
            new OA\Response(response: 422, description: "Error de validación en los datos enviados")
        ]
    )]
    public function store(StoreCategoriaRequest $request)
    {
        Gate::authorize('create', Categoria::class);
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $categoria = Categoria::create($data);

        return response()->json([
            'mensaje' => 'Categoría creada con éxito',
            'datos' => new CategoriaResource($categoria)
        ], 201);
    }

    #[OA\Get(
        path: "/api/categorias/{id}",
        summary: "Mostrar el detalle de una categoría por ID",
        tags: ["Categorías"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Detalle de la categoría obtenido"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acción no autorizada"),
            new OA\Response(response: 404, description: "Categoría no encontrada")
        ]
    )]
    public function show($id)
    {
        Gate::authorize('view', Categoria::class);
        $categoria = Categoria::findOrFail($id);
        return new CategoriaResource($categoria);
    }

    #[OA\Put(
        path: "/api/categorias/{id}",
        summary: "Actualizar una categoría existente (Solo Admin)",
        tags: ["Categorías"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría a actualizar",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Electrónica y Componentes"),
                    new OA\Property(property: "description", type: "string", example: "Calculadoras, arduinos y accesorios")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Categoría actualizada con éxito"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acción no autorizada (Requiere rol Admin)"),
            new OA\Response(response: 404, description: "Categoría no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateCategoriaRequest $request, $id)
    {
        $categoria = Categoria::findOrFail($id);
        Gate::authorize('update', $categoria);
        $data = $request->validated();

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $categoria->update($data);

        return response()->json([
            'mensaje' => 'Categoría actualizada con éxito',
            'datos' => new CategoriaResource($categoria)
        ], 200);
    }

    #[OA\Delete(
        path: "/api/categorias/{id}",
        summary: "Eliminar una categoría (Solo Admin)",
        tags: ["Categorías"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría a eliminar",
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Categoría eliminada con éxito"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acción no autorizada (Requiere rol Admin)"),
            new OA\Response(response: 404, description: "Categoría no encontrada")
        ]
    )]
    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        Gate::authorize('delete', $categoria);
        $categoria->delete();

        return response()->json([
            'mensaje' => 'Categoría eliminada con éxito'
        ], 200);
    }
}