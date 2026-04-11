<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
public function store(Request $request, $id_order)
{
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        'type' => 'required',
    ]);

    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('evidences');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        $file->move($destinationPath, $fileName);

        \App\Models\Evidence::create([
            'id_order' => $id_order,
            'type' => $request->type,
            'photo_url' => 'evidences/' . $fileName,
        ]);

        return back()->with('success', 'Evidencia cargada con éxito.');
    }

    return back()->with('error', 'No se pudo subir la imagen.');
}
}