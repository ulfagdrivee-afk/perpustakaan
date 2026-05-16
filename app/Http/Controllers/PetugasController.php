<?php

namespace App\Http\Controllers;
use App\Models\Petugas;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::get();

        return response()->json([
            'message' => 'Get all petugas successful',
            'data' => [
                'petugas' => $petugas
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'telepon' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $petugas = Petugas::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'telepon' => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Create petugas successful',
            'data' => $petugas
        ], 201);
    }

    public function destroy($id)
    {
        Petugas::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete petugas Success',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $petugas = Petugas::findOrFail($id);
         $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'telepon' => 'required|integer|min:1',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $petugas->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'telepon' => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Update petugas successful',
            'data' => $petugas
        ], 200);
    }
}
