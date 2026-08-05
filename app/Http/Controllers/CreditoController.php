<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CreditoService;

class CreditoController extends Controller
{
    // Inyeccion del servicio 
    protected $creditoService;

    public function __construct(CreditoService $creditoService)
    {
        $this->creditoService = $creditoService;
    }

    //Listar
    public function index(Request $request)
    {
        $creditoService = $this->creditoService->list();

        return response()->json([
            'data' => $creditoService,
            'message' => 'Listado de creditos',
        ]);
     
    }
    //Store
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            "cedula" => "required|string|max:10",
            "nombres" => "required|string|max:50",
            "apellidos" => "required|string|max:50",
            "tasaInteres" => "required|numeric|min:0",
            "plazo" => "required|numeric|min:0",
            "valorCredito" => "required|numeric|min:0",
        ]);

        // Enviar en array al Servicio 
        $creditoStore = $this->creditoService->create($validatedData);

        return response()->json([
            'data' => $creditoStore,
            'message' => 'Credito creado correctamente',
        ]);
    }
    //Update
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            "cedula" => "nullable|string|max:10",
            "nombres" => "nullable|string|max:50",
            "plazo" => "nullable|numeric|min:0",
            "apellidos" => "nullable|string|max:50",
            "tasaInteres" => "nullable|numeric|min:0",
            "valorCredito" => "nullable|numeric|min:0",
            "id"=>"required|numeric|max:10",
        ]);

        // Enviar en array al Servicio 
        $creditoUpdate = $this->creditoService->update($validatedData);

        return response()->json([
            'data' => $creditoUpdate,
            'message' => 'Credito actualizado correctamente',
        ]);
    }
    //Show
    public function show(Request $request)
    {
        $validatedData = $request->validate([
            "id" => "required|numeric|max:10",
        ]);

        // Enviar en array al Servicio 
        $creditoShow = $this->creditoService->show($validatedData['id']);

        return response()->json([
            'data' => $creditoShow,
            'message' => 'Credito encontrado correctamente',
        ]);
    }
    //Delete
    public function destroy(Request $request)
    {
        $validatedData = $request->validate([
            "id" => "required|numeric|max:10",
        ]);

        // Enviar en array al Servicio 
        $creditoDelete = $this->creditoService->delete($validatedData["id"]);

        return response()->json([
            'data' => $creditoDelete,
            'message' => 'Credito eliminado correctamente',
        ]);
    }

}
