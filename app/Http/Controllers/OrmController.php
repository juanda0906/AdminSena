<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apprentice; // 👈 importa tu modelo aquí

class OrmController extends Controller
{
    public function consulta(){
        $apprentices = Apprentice::all();
        return response()->json($apprentices);
    }
}
