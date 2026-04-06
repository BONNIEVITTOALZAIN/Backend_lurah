<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * List log dengan pagination (cegah dump data masif)
     */
    public function index(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 20), 100); // maks 100/halaman

        $logs = ActivityLog::with('user')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $logs,
        ]);
    }

    /**
     * Clear semua activity logs (hanya Admin)
     */
    public function clearLogs()
    {
        try {
            $count = ActivityLog::count();

            ActivityLog::truncate();

            // Catat bahwa log dihapus (insert baru setelah truncate)
            ActivityLog::log('logs_cleared', "Log aktivitas dibersihkan ({$count} entri)");

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$count} aktivitas log",
            ]);
        } catch (\Exception $e) {
            report($e); // Catat ke log Laravel, tidak expose ke user
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus log. Hubungi administrator.',
            ], 500);
        }
    }
}
