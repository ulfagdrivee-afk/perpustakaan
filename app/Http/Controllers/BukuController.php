<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::get();

        return response()->json([
            'message' => 'Get all buku successful',
            'data' => [
                'buku' => $buku
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|date',
            'stok' => 'required|integer',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return response()->json([
            'message' => 'Create buku successful',
            'data' => $buku
        ], 201);
    }

    public function destroy($id)
    {
        Buku::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete buku Success',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
         $validator = Validator::make($request->all(), [
           'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|date',
            'stok' => 'required|integer',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
        ]);

        return response()->json([
            'message' => 'Update buku successful',
            'data' => $buku
        ], 200);
    }
}
