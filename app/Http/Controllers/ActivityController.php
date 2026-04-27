<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Models\Activity;
use App\Http\Requests\StoreActivityRequest;
use App\Services\ActivityService;
use Illuminate\Http\Request;

class ActivityController extends Controller {
    protected $service;

    // Menghubungkan Controller dengan Service (Refactor)
    public function __construct(ActivityService $service) {
        $this->service = $service;
        
        // SYARAT 1: Autentikasi (Wajib Login untuk akses data)
        $this->middleware('auth:sanctum');
    }

    // 1. Fungsi Tampilkan Data (Hanya bisa dilihat jika sudah login)
    public function index() {
        return response()->json(Activity::all());
    }

    // 2. Fungsi Tambah Data
    public function store(StoreActivityRequest $request) {
        $result = $this->service->store($request->validated());
        return response()->json(['status' => true, 'data' => $result]);
    }

    // 3. Fungsi Ubah Data
    public function update(Request $request, $id) {
        $activity = Activity::findOrFail($id);
        $activity->update($request->all());
        return response()->json(['status' => true]);
    }

    // 4. Fungsi Hapus Data (SYARAT 2: Otorisasi - Hanya Admin yang bisa)
    public function destroy($id) {
        // Cek apakah user yang login punya hak akses 'admin-only'
        if (Gate::denies('admin-only')) {
            return response()->json([
                'message' => 'Akses ditolak! Proses delete hanya bisa dilakukan oleh admin.'
            ], 403);
        }

        Activity::destroy($id);
        return response()->json([
            'status' => true, 
            'message' => 'Berhasil dihapus oleh Admin'
        ]);
    }
}