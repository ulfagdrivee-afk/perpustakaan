<?php

namespace App\Http\Controllers;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
     $peminjaman = Peminjaman::with('anggota','petugas')->get();
    $data = $peminjaman->map(function($peminjaman) {
        return [
        'id' => $peminjaman->id,
        'anggota_id' => $peminjaman->anggota_id,
        'petugas_id' => $peminjaman->petugas_id,
        'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
        'tanggal_kembali' => $peminjaman->tanggal_kembali,
        'created_at' => $peminjaman->created_at,
        'updated_at' => $peminjaman->updated_at,
        ];
    });

    return response()->json([
        'message' => 'Get all peminjaman suucessful',
        'data' => [
            'peminjaman'  => $peminjaman
        ]
    ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggotas,id',
            'petugas_id' => 'required|exists:petugas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $peminjaman = Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'petugas_id' => $request->petugas_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        return response()->json([
            'message' => 'create peminjaman successful',
            'data' => $peminjaman
        ], 201);

    }

    public function destroy($id)
    {
        Peminjaman::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Delete peminajaman success',
        ], 200);
    }

    public function update(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggotas,id',
            'petugas_id' => 'required|exists:petugas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $peminjaman->update([
            'anggota_id' => $request->anggota_id,
            'petugas_id' => $request->petugas_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

          return response()->json([
            'message' => 'update peminjaman successful',
            'data' => $peminjaman
        ], 200);
    }
   
}
