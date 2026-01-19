<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\Request;

class DestinasiController extends Controller
{
    public function home()
    {
        $destinasi = Destinasi::latest()->limit(5)->get();

        return response()->json([
            "message" => "Data home berhasil diambil",
            "data" => $destinasi
        ]);
    }

    public function index()
    {
        $destinasi = Destinasi::all();

        return response()->json([
            "message" => "List destinasi",
            "data" => $destinasi
        ]);
    }

    public function show($id)
    {
        $destinasi = Destinasi::findOrFail($id);

        return response()->json([
            "message" => "Detail destinasi",
            "data" => $destinasi
        ]);
    }
}
