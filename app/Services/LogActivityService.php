<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

class LogActivityService
{
    public static function log($action, $module, $description = null)
    {
        try {
            $user = session('pengguna');
            
            ActivityLog::create([
                'user_id' => $user->id_pengguna ?? null,
                'user_name' => $user->nama ?? 'Guest',
                'action' => $action,
                'module' => $module,
                'description' => $description,
                'ip_address' => Request::ip(),
                'user_agent' => Request::header('User-Agent'),
            ]);
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('ActivityLog Error: ' . $e->getMessage(), [
                'action' => $action,
                'module' => $module,
                'user' => session('pengguna'),
            ]);
        }
    }
}
