<?php

namespace App\Http\Controllers;
use App\Models\Anggota;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::get();

        return response()->json([
            'message' => 'Get all anggota successful',
            'data' => [
                'anggota' => $anggota
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $anggota = Anggota::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Create Anggota successful',
            'data' => $anggota
        ], 201);
    }

    public function destroy($id)
    {
        Anggota::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete Anggota Success',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);
         $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $anggota->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Update anggota successful',
            'data' => $anggota
        ], 200);
    }
}
