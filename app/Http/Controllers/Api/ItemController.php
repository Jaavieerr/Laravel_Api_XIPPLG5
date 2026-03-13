<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    /**
     * INDEX: Tampilkan semua barang dengan fitur search & pagination
     */
    public function index(Request $request)
    {
        try {
            $query = Item::with('category');

            // Search berdasarkan nama barang
            if ($request->has('name')) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            // Filter berdasarkan kategori
            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Pagination (default 10 per halaman)
            $items = $query->latest()->paginate($request->get('per_page', 10));

            return response()->json([
                'status' => true,
                'message' => 'Data Barang',
                'data' => $items
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STORE: Tambah barang baru dengan upload foto
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi Gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();

            // Upload foto jika ada
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/items', $imageName);
                $data['image'] = $imageName;
            }

            $item = Item::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Barang Berhasil Ditambahkan',
                'data' => $item->load('category')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * SHOW: Tampilkan detail 1 barang
     */
    public function show($id)
    {
        try {
            $item = Item::with('category')->find($id);

            if (!$item) {
                return response()->json([
                    'status' => false,
                    'message' => 'Barang Tidak Ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Detail Barang',
                'data' => $item
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATE: Update barang
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi Gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $item = Item::find($id);

            if (!$item) {
                return response()->json([
                    'status' => false,
                    'message' => 'Barang Tidak Ditemukan'
                ], 404);
            }

            $data = $request->all();

            // Upload foto jika ada
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/items', $imageName);
                $data['image'] = $imageName;
            }

            $item->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Barang Berhasil Diupdate',
                'data' => $item->load('category')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DESTROY: Hapus barang
     */
    public function destroy($id)
    {
        try {
            $item = Item::find($id);

            if (!$item) {
                return response()->json([
                    'status' => false,
                    'message' => 'Barang Tidak Ditemukan'
                ], 404);
            }

            $item->delete();

            return response()->json([
                'status' => true,
                'message' => 'Barang Berhasil Dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
