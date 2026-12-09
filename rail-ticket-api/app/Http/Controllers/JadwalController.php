<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['status' => true, 'data' => Jadwal::latest()->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $jadwal = Jadwal::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Jadwal berhasil ditambahkan',
            'data' => $jadwal,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(['status' => true, 'data' => Jadwal::findOrFail($id)]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate($this->rules($jadwal->id));

        $jadwal->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data jadwal berhasil diperbarui',
            'data' => $jadwal,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Jadwal::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Jadwal berhasil dihapus']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'kode_jadwal' => 'required|string|max:20|unique:jadwal,kode_jadwal' . ($id ? ',' . $id : ''),
            'nama_kereta' => 'required|string|max:255',
            'stasiun_asal' => 'required|string|max:255',
            'stasiun_tujuan' => 'required|string|max:255|different:stasiun_asal',
            'tanggal' => 'required|date',
            'jam_berangkat' => 'required|date_format:H:i',
            'jam_tiba' => 'required|date_format:H:i',
            'kelas' => 'required|in:Ekonomi,Bisnis,Eksekutif',
            'harga' => 'required|integer|min:0',
            'kursi_tersedia' => 'required|integer|min:0',
        ];
    }
}
