<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * INDEX: Tampilkan semua transaksi dengan pagination & search
     */
    public function index(Request $request)
    {
        try {
            $query = Transaction::with('user', 'item')->orderBy('created_at', 'desc');

            // Filter berdasarkan tipe transaksi
            if ($request->has('transaction_type')) {
                $query->where('transaction_type', $request->transaction_type);
            }

            // Search berdasarkan nama user
            if ($request->has('user_name')) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . request('user_name') . '%');
                });
            }

            // Pagination
            $transactions = $query->paginate($request->get('per_page', 10));

            return response()->json([
                'status' => true,
                'message' => 'Data Transaksi',
                'data' => $transactions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STORE: Buat transaksi baru (Peminjaman atau Pengembalian)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:items,id',
            'transaction_type' => 'required|in:borrowing,returning',
            'quantity' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
            'borrow_date' => 'required_if:transaction_type,borrowing|date',
            'return_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi Gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $item = Item::find($request->item_id);
            $user_id = auth()->id();

            // Validasi jumlah stok untuk peminjaman
            if ($request->transaction_type === 'borrowing') {
                if ($item->quantity < $request->quantity) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Stok tidak cukup. Stok tersedia: ' . $item->quantity
                    ], 400);
                }

                // Kurangi stok
                $item->decrement('quantity', $request->quantity);
            } else {
                // Tambah stok saat pengembalian
                $item->increment('quantity', $request->quantity);
            }

            // Buat transaksi
            $transaction = Transaction::create([
                'user_id' => $user_id,
                'item_id' => $request->item_id,
                'transaction_type' => $request->transaction_type,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
                'borrow_date' => $request->transaction_type === 'borrowing' ? $request->borrow_date : null,
                'return_date' => $request->return_date
            ]);

            return response()->json([
                'status' => true,
                'message' => $request->transaction_type === 'borrowing' 
                    ? 'Peminjaman Berhasil Dicatat' 
                    : 'Pengembalian Berhasil Dicatat',
                'data' => $transaction->load('user', 'item')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * SHOW: Tampilkan detail 1 transaksi
     */
    public function show($id)
    {
        try {
            $transaction = Transaction::with('user', 'item')->find($id);

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaksi Tidak Ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Detail Transaksi',
                'data' => $transaction
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATE: Update transaksi (biasanya untuk update tanggal pengembalian)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'return_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi Gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $transaction = Transaction::find($id);

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaksi Tidak Ditemukan'
                ], 404);
            }

            $transaction->update($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Transaksi Berhasil Diupdate',
                'data' => $transaction->load('user', 'item')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DESTROY: Hapus transaksi
     */
    public function destroy($id)
    {
        try {
            $transaction = Transaction::find($id);

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaksi Tidak Ditemukan'
                ], 404);
            }

            // Jika peminjaman, mbalikan stok
            if ($transaction->transaction_type === 'borrowing') {
                $transaction->item->increment('quantity', $transaction->quantity);
            }

            $transaction->delete();

            return response()->json([
                'status' => true,
                'message' => 'Transaksi Berhasil Dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * RIWAYAT PEMINJAMAN: Lihat riwayat peminjaman user tertentu
     */
    public function getUserTransactions($userId, Request $request)
    {
        try {
            $transactions = Transaction::where('user_id', $userId)
                ->with('item')
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 10));

            return response()->json([
                'status' => true,
                'message' => 'Riwayat Transaksi User',
                'data' => $transactions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
