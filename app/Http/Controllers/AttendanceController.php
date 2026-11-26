<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $today = Carbon::today();
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        // Recent attendances
        $attendances = Attendance::where('outlet_id', $outletId)
            ->with('user')
            ->latest('date')
            ->paginate(15);

        return view('attendance.index', compact('todayAttendance', 'attendances'));
    }

    /**
     * Process Clock-In
     */
    public function clockIn(Request $request): RedirectResponse
    {
        $request->validate([
            'selfie_image' => 'nullable|string', // Base64 data URI
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;
        $today = Carbon::today();

        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan clock-in hari ini.');
        }

        // Determine late status (e.g. after 08:30)
        $now = Carbon::now();
        $status = ($now->hour > 8 || ($now->hour == 8 && $now->minute > 30)) ? 'late' : 'present';

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'outlet_id' => $outletId,
            'date' => $today,
            'clock_in_time' => $now->format('H:i:s'),
            'clock_in_selfie' => $request->selfie_image,
            'clock_in_lat' => $request->latitude,
            'clock_in_lng' => $request->longitude,
            'status' => $status,
            'notes' => $request->notes,
        ]);

        AuditLog::log('attendance.clock_in', Attendance::class, $attendance->id);

        return back()->with('success', 'Presensi Masuk (Clock-In) berhasil dicatat.');
    }

    /**
     * Process Clock-Out
     */
    public function clockOut(Request $request): RedirectResponse
    {
        $request->validate([
            'selfie_image' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Belum ada catatan clock-in hari ini.');
        }

        if ($attendance->clock_out_time) {
            return back()->with('error', 'Anda sudah melakukan clock-out hari ini.');
        }

        $now = Carbon::now();
        $attendance->update([
            'clock_out_time' => $now->format('H:i:s'),
            'clock_out_selfie' => $request->selfie_image,
            'clock_out_lat' => $request->latitude,
            'clock_out_lng' => $request->longitude,
            'notes' => $attendance->notes . ($request->notes ? " | Out: {$request->notes}" : ''),
        ]);

        AuditLog::log('attendance.clock_out', Attendance::class, $attendance->id);

        return back()->with('success', 'Presensi Pulang (Clock-Out) berhasil dicatat.');
    }
}
