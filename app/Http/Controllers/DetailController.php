<?php

namespace App\Http\Controllers;
use App\Models\Detail;
use App\Models\Buku;
// use Carbon/Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    public function index()
    {
     $detail = Detail::with('buku','peminjaman')->get();
    $data = $detail->map(function($detail) {
        return [
        'id' => $detail->id,
        'peminjaman_id' => $detail->peminjaman_id,
        'buku_id' => $detail->buku_id,
        'jumlah' => $detail->jumlah,
        'created_at' => $detail->created_at,
        'updated_at' => $detail->updated_at,
        ];
    });

    return response()->json([
        'message' => 'Get all peminjaman suucessful',
        'data' => [
            'detail'  => $data
        ]
    ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        // $buku = Buku::find($request->buku_id);
        //  $stok = $buku->stok - $buku->jumlah;
        // $tanggal_pinjam = Carbon::parse($request->tanggal_pinjam);
        // $tanggal_kembali = Carbon::parse($request->tanggal_kembali);
        // $lama = $tanggal_pinjam->diffInDays($tanggal_pinjam);
    // $jumlah = $buku->stok + $lama;
    //  $jumlah = 4;
        $buku = Buku::find($request->buku_id);
        // $jumlah = $buku->stok + $detail->jumlah;
         $detail = Detail::create([
            'peminjaman_id' => $request->peminjaman_id,
            'buku_id' => $request->buku_id,
            'jumlah' => $request->jumlah,
     ]);
        if($buku->stok < $detail->jumlah){            
            return response()->json([
                'message' => 'stok buku habis',
                'data' => $detail,
            ]);
        }else{
            return response()->json([
                'message' => 'stok masih ada ',
                'data' => $detail,
            ]);
        }
      

        // return response()->json([
        //     'message' => 'create detail successful',
        //     'data' => $detail
        // ], 201);

    }

    public function destroy($id)
    {
        Detail::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Delete detail success',
        ], 200);
    }

    public function update(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
             'peminjaman_id' => 'required|exists:peminjamans,id',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Field',
                'errors' => $validator->errors()
            ], 422);
        }

        $detail->update([
           'peminjaman_id' => $request->peminjaman_id,
            'peminjaman_id' => $request->peminjaman_id,
            'jumlah' => $request->jumlah,
        ]);

          return response()->json([
            'message' => 'update detail successful',
            'data' => $detail
        ], 200);
    }
   
}
