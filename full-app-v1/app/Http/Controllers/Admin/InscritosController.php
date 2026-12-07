<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidaturas;
use App\Models\Perfil;
use App\Models\Vaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscritosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reponse['vagaPublocadas'] = Vaga::where('fk_user', Auth::user()->id)->get();
        return view('admin.inscritos.list.index', $reponse);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $reponse['canditados'] = Candidaturas::with('canditados')->where('fk_vaga', $id)->where('fk_publicador', Auth::user()->id)->paginate(10);
        $reponse['tituloEmprego'] = Vaga::find($id);

        $reponse['total'] = Candidaturas::with('canditados')->where('fk_vaga', $id)->where('fk_publicador', Auth::user()->id)->count();
        return view('admin.inscritos.show.index', $reponse);
    }


    public function negar($id)
    {
        Candidaturas::find($id)->update([
            'status' => "Negado",
        ]);
        return redirect()->back()->with('edit', '1');
    }



    public function aprovar($id)
    {
        Candidaturas::find($id)->update([
            'status' => "Aprovado",
        ]);

        return redirect()->back()->with('edit', '1');
    }

    public function pendente($id)
    {
        Candidaturas::find($id)->update([
            'status' => "Pendente",
        ]);

        return redirect()->back()->with('edit', '1');
    }
    public function curriculo($id)
    {
        $reponse['curriculo'] = Perfil::where('fk_user', $id)->first();
        $curriculo = Perfil::where('fk_user', $id)->count();
        if ($curriculo <= 0) {
            return redirect()->back()->with('curriculoError', '1');
        } else {
            return view('admin.curriculo.index', $reponse);
        }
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
