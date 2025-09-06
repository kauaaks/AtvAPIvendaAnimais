<?php

namespace App\Http\Controllers;

use App\Models\Animais;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class AnimaisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registros = Animais::all();

        $contador = $registros->count();

        if ($contador > 0){
            return response ()->json([
                'sucess'=>true,
                'message'=> 'Animais encontrados com sucesso no registro!',
                'data'=> $registros,
                'total'=> $contador], 200);
        } else{
            return response()->json([
                'sucess'=> false,
                'message'=> 'nehum animal encontrado registrado.',
            ], 404);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'especie_animal'=>'required',
            'venenoso'=>'required',
            'idade'=>'required',
            'preco'=>'required',
        ]);

        if($validator->fails()){
            return response()->json([
                'sucess'=> false,
                'message'=> 'registros inválidos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $registros = Animais::create($request->all());

        if($registros) {
            return response()->json([
                'sucess'=> true,
                'message'=> 'Animais cadastrados com sucesso!',
                'data'=> $registros
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $registros = Animais::find($id);

        if($registros) {
            return response()->json([
                'sucess'=>true,
                'message'=> 'Animal localizado com sucesso!',
                'data'=> $registros
            ], 200);
        } else{
            return response()->json([
                'sucess'=> false,
                'message'=> 'Animal não encontrado',

            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'especie_animal'=> 'required',
            'venenoso'=> 'required',
            'idade'=> 'required',
            'preco'=> 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'sucess'=> false,
                'message'=> 'registros invalidos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $registrosBanco = Animais::find($id);

        if (!$registrosBanco) {
            return response()->json([
                'sucess'=> false,
                'message' => 'Animal não encontrado'
            ], 404);
        }

        $registrosBanco->especie_animal = $request->especie_animal;
        $registrosBanco->venenoso = $request->venenoso;
        $registrosBanco->idade = $request->idade;
        $registrosBanco->preco = $request->preco;

        if ($registrosBanco->save()) {
            return response()->json([
                'sucess'=> true,
                'message'=> 'informações do animal atualizadas com sucesso!',
                'data'=> $registrosBanco
            ], 200);
        } else{
            return response()->json([
                'sucess'=> false,
                'message'=> 'erro ao atualizar informações'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $registros = Animais::find($id);
        
        if (!$registros) {
            return response()->json([
                'sucess'=> false,
                'message' => 'Animal não encontrado'
            ], 404);
        }

        if ($registros->delete()) {
            return response()->json([
                'sucess' => true,
                'message' => 'Animal apagado dos Registros'
            ], 200);
        }

        return response()->json([
            'sucess'=> false,
            'message'=>'erro ao deletar um animal'
        ], 500);
    }
}
