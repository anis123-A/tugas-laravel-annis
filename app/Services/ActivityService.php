<?php

namespace App\Services;

use App\Models\Activity;

class ActivityService {
    public function store($data) {
        try {
            // Proses simpan data (ORM)
            return Activity::create($data); 
        } catch (\Exception $e) {
            // Menangkap error (Error Handling)
            throw $e; 
        }
    }
}