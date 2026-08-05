<?php

namespace App\Services;
use App\Models\Credito;

class CreditoService
{
    // Crear
    public function create(array $data)
    {
        

        // Llamar funcion privada para calcular la cuota
        $cuota = $this->calcularCuota($data['valorCredito'], $data['plazo'], $data['tasaInteres']);
        $data['cuota'] = $cuota;

        // crear un nuevo registro en la tabla creditos
        Credito::create($data);

        return "Credito creado correctamente"; 

    }
    // Eliminar
    public function delete($id)
    {
        // Eliminar un registro en la tabla creditos
        Credito::destroy($id); 

    }
    // Actualizar
    public function update(array $data)
    {
        // actualizar un registro en la tabla creditos
        $credito = Credito::find($data['id']);

        // Llamar funcion privada para calcular la cuota
        $cuota = $this->calcularCuota($data['valorCredito'], $data['plazo'], $data['tasaInteres']);
        $data['cuota'] = $cuota;

        $credito->update($data);

        return "Credito actualizado correctamente";

    }
    // Mostrar
    public function show($id)
    {
        // mostrar un registro en la tabla creditos
        $credito = Credito::find($id);
        return $credito;
    }
    // Listar
    public function list()
    {
        // Listar todos los registros en la tabla creditos
        $creditos = Credito::all();

        return $creditos;
    }

    // Funcion privada para calcular la cuota
    private function calcularCuota($valorCredito, $plazo, $tasaInteres)
    {
        // Calcular la cuota mensual utilizando la fórmula de amortización
        //cuota = (valorCredito + (valorCredito * tasaInteres / 100)) / plazo
        $cuota = ($valorCredito + ($valorCredito * $tasaInteres / 100)) / $plazo;

        return round($cuota, 2);
    }

}