<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    //
     public function formtamu(){
        return view('formtamu');
    }

    public function simpanse(Request $request){
        Tamu::create([
            'namatm' => $request->namatm,
            'nokamar' => $request->nokamar,
            'tgli' => $request->tgli,
            'tglo' => $request->tglo,
            'status'=> $request->status,
        ]);
        return "Data Tamu Berhasil Disimpan";
    }

    public function daftartamu(){
        $data = Tamu::all();
        return view('tamu', ['tamu'=> $data]);
    }
}
