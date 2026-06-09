<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();

        return response()->json([
            'message' => 'Get All Kategori  Successful',
            'data' => $kategori
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return response()->json([
            'message' => 'Create Kategori Successful',
            'data' => $kategori
        ], 201);
    }

    public function destroy($id)
    {
        Kategori::destroy($id);

        return response()->json([
            'status' => 'Success',
            'message' => 'Delete Kategori Successful',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid Field',
                'error' =>$validator->errors(),
            ], 422);
        }

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return response()->json([
            'message' => 'Update Kategori Successful',
            'data' => $kategori
        ], 200);
    }
}
