<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Vaga;
use Illuminate\Http\Request;

class EmpresasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reponse['empregos']=   Empresa::paginate(6);

        $reponse['totalempregos']=Empresa::count();
        return view('admin.empresas.list.index',$reponse);
    }


    public function store(Request $request)
    {
        return redirect("admin/empresas/show/$request->emprego");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $res= Empresa::where('nomeEmpresa', urldecode($id) )->count();
        if($res>0){
            try {
                $response['empregos'] = Empresa::where('nomeEmpresa', urldecode($id) )->paginate(6);
                $response['totalempregos'] = Empresa::where('nomeEmpresa', urldecode($id) )->count();
                return view('admin.empresas.detalis.index',$response);


            } catch (\Throwable $th) {
                return redirect()->route('admin.empresas.index')->with('notFond', '1');
            }
        }
        return redirect()->route('admin.empresas.index')->with('notFond', '1');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
