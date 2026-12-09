<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pemesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    public function index(): JsonResponse
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'jadwal'])->latest()->get();

        return response()->json(['status' => true, 'data' => $pemesanan]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id',
            'id_jadwal' => 'required|exists:jadwal,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
        ]);

        // Kunci baris jadwal supaya kursi tidak balapan saat ada pemesanan bersamaan
        $pemesanan = DB::transaction(function () use ($validated) {
            $jadwal = Jadwal::lockForUpdate()->findOrFail($validated['id_jadwal']);

            if ($jadwal->kursi_tersedia < $validated['jumlah']) {
                return null;
            }

            $jadwal->decrement('kursi_tersedia', $validated['jumlah']);

            return Pemesanan::create($validated + [
                'total_harga' => $jadwal->harga * $validated['jumlah'],
                'status' => 'dibayar',
            ]);
        });

        if ($pemesanan === null) {
            return response()->json([
                'status' => false,
                'message' => 'Kursi tidak mencukupi',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pemesanan tiket berhasil dicatat',
            'data' => $pemesanan->load(['pelanggan', 'jadwal']),
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'jadwal'])->findOrFail($id);

        return response()->json(['status' => true, 'data' => $pemesanan]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $validated = $request->validate([
            'tanggal_pesan' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:dibayar,dibatalkan',
        ]);

        DB::transaction(function () use ($pemesanan, $validated) {
            // Kursi otomatis tersedia lagi jika pemesanan baru saja dibatalkan
            $baruBatal = $pemesanan->status !== 'dibatalkan'
                && ($validated['status'] ?? null) === 'dibatalkan';

            $pemesanan->update($validated);

            if ($baruBatal) {
                $pemesanan->jadwal()->increment('kursi_tersedia', $pemesanan->jumlah);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'Data pemesanan berhasil diperbarui',
            'data' => $pemesanan->load(['pelanggan', 'jadwal']),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $pemesanan = Pemesanan::findOrFail($id);

        DB::transaction(function () use ($pemesanan) {
            // Jika dihapus saat masih aktif, kembalikan kursinya
            if ($pemesanan->status !== 'dibatalkan') {
                $pemesanan->jadwal()->increment('kursi_tersedia', $pemesanan->jumlah);
            }

            $pemesanan->delete();
        });

        return response()->json(['status' => true, 'message' => 'Data pemesanan berhasil dihapus']);
    }
}
