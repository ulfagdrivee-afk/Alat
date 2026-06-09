<?php

namespace App\Http\Controllers;
use App\Models\Alat;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->get();
        $data = $alat->map(function($alat){
            return [
                'id' => $alat->id,
                'nama_alat' => $alat->nama_alat,
                'kategori_id' => $alat->kategori_id,
                'kategori_name' => $alat->kategori->nama_kategori,
                'stok' => $alat->stok,
                'created_at' => $alat->created_at,
                'updated_at' => $alat->updated_at,
            ];
    });

    return response()->json([
        'message' => 'Get all Alat Successful',
        'data' => [
            'alat' => $data
        ]
    ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:1',
        ]);

         if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $alat =  Alat::create([
            'nama_alat' => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok,
        ]);

        return response()->json([
            'message' => 'Create Alat Successful',
            'data' => $alat
        ], 201);
    }

    public function destroy($id)
    {
        Alat::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete Alat Successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:1',
        ]);

         if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $alat->update([
        'nama_alat' => $request->nama_alat,
        'kategori_id' => $request->kategori_id,
        'stok' => $request->stok,
        ]);

        return response()->json([
            'message' => 'Update Alat Successful',
            'data' => $alat
        ], 200);
    }
}
