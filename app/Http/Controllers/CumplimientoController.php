<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CumplimientoTareaEjecutivo2;
use App\Models\CumplimientoTareaEjecutivo3;
use Illuminate\Http\Request;
use App\Models\CumplimientoTareaEjecutivo;
class CumplimientoController extends Controller
{
    //
    public function create()
    {
        return view('cumplimiento.create');
    }

    public function create2()
    {
        return view('cumplimiento.create2'); // vista del segundo formulario
    }

    public function create3()
    {
        return view('cumplimiento.create3'); // vista del segundo formulario
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'RealizadoPor' => 'required|string|max:255',
            'Fecha'        => 'required|date',
            'Completado'   => 'required|boolean',
            'Comentario'   => 'nullable|string',
        ]);

        CumplimientoTareaEjecutivo::create($data);

        return back()->with('success','Tarea registrada correctamente. Completa el siguiente formulario.');
    }

    public function store2(Request $request)
    {
        $data = $request->validate([
            'RealizadoPor' => 'required|string|max:100',
            'Fecha' => 'required|date',
            'TipoArea' => 'required|string|max:100',
            'Comentario' => 'nullable|string|max:1000',
        ]);

        CumplimientoTareaEjecutivo2::create($data);

        return back()->with('success2', 'Registro guardado en CumplimientoTareaEjecutivos_2 correctamente.');
    }

    public function store3(Request $request)
    {
        $data = $request->validate([
            'RealizadoPor' => 'required|string|max:100',
            'Fecha' => 'required|date',
            'Asunto' => 'required|string|max:100',
            'Comentario' => 'nullable|string|max:1000',
        ]);

        CumplimientoTareaEjecutivo3::create($data);

        return back()->with('success3', 'Registro guardado en CumplimientoTareaEjecutivos_2 correctamente.');
    }

    public function index()
    {
        $rows = CumplimientoTareaEjecutivo::orderByDesc('Id')->limit(10)->get();
        $rows2 = CumplimientoTareaEjecutivo2::orderByDesc('Id')->limit(10)->get();
        return view('cumplimiento.index', compact('rows','rows2'));
    }
}
