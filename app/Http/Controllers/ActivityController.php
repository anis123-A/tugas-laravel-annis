<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Http\Requests\StoreActivityRequest;
use App\Services\ActivityService;
use Illuminate\Http\Request;

class ActivityController extends Controller {
    protected $service;

    // Menghubungkan Controller dengan Service (Refactor)
    public function __construct(ActivityService $service) {
        $this->service = $service;
    }

    // 1. Fungsi Tampilkan Data (Read)
    public function index() {
        return response()->json(Activity::all());
    }

    // 2. Fungsi Tambah Data (Create + Validasi + Service)
    public function store(StoreActivityRequest $request) {
        $result = $this->service->store($request->validated());
        return response()->json(['status' => true, 'data' => $result]);
    }

    // 3. Fungsi Ubah Data (Update)
    public function update(Request $request, $id) {
        $activity = Activity::findOrFail($id);
        $activity->update($request->all());
        return response()->json(['status' => true]);
    }

    // 4. Fungsi Hapus Data (Delete)
    public function destroy($id) {
        Activity::destroy($id);
        return response()->json(['status' => true]);
    }
}