<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FuncionariosModel;

class FuncionariosController extends Controller
{
    //

    public function __construct()
    {
        //
        $this->funcionariosModel = new FuncionariosModel();
    }

    public function index()
    {
        $data['funcionarios'] = $this->funcionariosModel::all();
        
        return view('home', $data);
    }

    public function showFormInserir()
    {
        return view('form_inserir');
    }

    public function inserirFuncionario(Request $request)
    {
        $this->funcionariosModel->nome = $request->input('nome');
        $this->funcionariosModel->email = $request->input('email');
        $this->funcionariosModel->save();

        return redirect('/');
    }

    public function destroy(Request $request)
    {
        $id = $request->input('id_botao_remover');
        $funcionario = $this->funcionariosModel::find($id);
        if ($funcionario) {
            $funcionario->delete();
        }

        return redirect('/');
    }


    public function showEditform($id)
    {
        $funcionario = $this->funcionariosModel::find($id);
        if ($funcionario) {
            return view('form_edit', ['func' => $funcionario]);
        } else {
            return redirect('/')->with('error', 'Funcionário não encontrado.');
        }
    }

    public function update(Request $request)
    {
        $id = $request->input('id_funcionario');
        $funcionario = $this->funcionariosModel::find($id);
        if ($funcionario) {
            $funcionario->nome = $request->input('nome');
            $funcionario->email = $request->input('email');
            $funcionario->save();
        }

        return redirect('/');
    }   

}
