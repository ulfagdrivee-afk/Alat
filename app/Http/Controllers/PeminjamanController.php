<?php

namespace App\Http\Controllers;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user','alat')->get();
        $data = $peminjaman->map(function($peminjaman){
            return [
                'id' => $peminjaman->id,
                'user_id' => $peminjaman->user_id,
                'user_name' => $peminjaman->user->name,
                'alat_id' => $peminjaman->alat_id,
                'alat_name' => $peminjaman->alat->nama_alat,
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_kembali' => $peminjaman->tanggal_kembali,
                'status' => $peminjaman->status,
                'denda' => $peminjaman->denda,
                'created_at' => $peminjaman->created_at,
                'updated_at' => $peminjaman->updated_at,
            ];
    });

    return response()->json([
        'message' => 'Get all peminjaman Successful',
        'data' => [
            'peminjaman' => $data
        ]
    ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alat_id' => 'required|exists:alats,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|in:pending,disetujui,dikembalikan',
             'denda' => 'required|integer|min:1',

        ]);

         if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $peminjaman =  Peminjaman::create([
         'user_id' => auth()->id(),
        'alat_id' => $request->alat_id,
        'tanggal_kembali' => $request->tanggal_kembali,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'status' => $request->status,
        'denda' => $request->denda,
        ]);

        return response()->json([
            'message' => 'Create Alat Successful',
            'data' => $peminjaman,
        ], 201);
    }

    public function destroy($id)
    {
        Peminjaman::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete peminjaman Successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
            'alat_id' => 'required|exists:alats,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|in:pending,disetujui,dikembalikan',
             'denda' => 'required|integer',

        ]);

         if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $peminjaman->update([
        'user_id' => auth()->id(),
        'alat_id' => $request->alat_id,
        'tanggal_kembali' => $request->tanggal_kembali,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'status' => $request->status,
        'denda' => $request->denda,
        ]);

        return response()->json([
            'message' => 'Update peminjaman Successful',
            'data' => $peminjaman
        ], 200);
    }
}
