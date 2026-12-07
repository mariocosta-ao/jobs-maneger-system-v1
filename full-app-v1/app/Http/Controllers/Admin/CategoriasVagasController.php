<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriasVagasController extends Controller
{
   public function index(){

    $response['categorias']= Categoria::get();

    return view('admin.categoriaVagas.list.index',$response);
   }

   public function create(){
return  view('admin.categoriaVagas.create.index');
   }


   public function store(Request $request)
   {
       $request->validate([

           'categoria' => 'required|string|max:60|unique:categorias', ]);


       Categoria::create([

           'categoria' => $request->categoria,

       ]);
       return redirect()->route('admin.categorias.index')->with('create', '1');
   }
   
   public function destroy($id)
   {
    Categoria::find($id)->delete();
       return  redirect()->back()->with('destroy', '1');
   }
}
