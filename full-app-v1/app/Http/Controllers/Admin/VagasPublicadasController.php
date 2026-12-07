<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vaga;
use Illuminate\Http\Request;

class VagasPublicadasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reponse['vagaPublocadas'] = Vaga::get();
        return view('admin.vagasPublicadas.index', $reponse);
    }


    public function destroy($id)
    {
        Vaga::find($id)->delete();
        return  redirect()->back()->with('destroy', '1');
    }
}
