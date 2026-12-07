<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;

class RegistroEmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $response['empresasSolocitacoes']=  Empresa::get();

      return view('admin.registro.list.index',$response);
    }



    public function negar($id)
    {
        Empresa::find($id)->update([
            'status' => "Negado",
        ]);
        return redirect()->back()->with('edit', '1');
    }

    public function aprovar($id)
    {
        Empresa::find($id)->update([
            'status' => "Aprovado",
        ]);

        return redirect()->back()->with('edit', '1');
    }

    public function pendente($id)
    {
        Empresa::find($id)->update([
            'status' => "Pendente",
        ]);

        return redirect()->back()->with('edit', '1');
    }

}
