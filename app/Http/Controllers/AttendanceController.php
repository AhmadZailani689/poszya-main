<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Outlet;
use App\Models\User;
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
        $outlet = Outlet::find($outletId);
        $timezone = $outlet?->timezone ?? config('app.timezone', 'Asia/Makassar');
        $now = Carbon::now($timezone);
        $today = $now->toDateString();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $canViewTeam = $user->hasAnyRole(['admin', 'supervisor']);
        $scope = ($canViewTeam && $request->get('scope') === 'team') ? 'team' : 'self';
        $selectedUserId = $canViewTeam && $scope === 'team' ? $request->integer('user_id') : null;

        $query = Attendance::with('user.roles')
            ->latest('date')
            ->latest('clock_in_time');

        if ($scope === 'team') {
            $query->where('outlet_id', $outletId);
            if ($selectedUserId) {
                $query->where('user_id', $selectedUserId);
            }
        } else {
            $query->where('user_id', $user->id);
        }

        $attendances = $query->paginate(15)->withQueryString();
        $outletUsers = $canViewTeam
            ? User::where('outlet_id', $outletId)->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('attendance.index', compact(
            'todayAttendance',
            'attendances',
            'now',
            'timezone',
            'canViewTeam',
            'scope',
            'outletUsers',
            'selectedUserId'
        ));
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
        $outlet = Outlet::find($outletId);
        $timezone = $outlet?->timezone ?? config('app.timezone', 'Asia/Makassar');
        $now = Carbon::now($timezone);
        $today = $now->toDateString();

        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan clock-in hari ini.');
        }

        // Determine late status (e.g. after 08:30)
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

        return back()->with('success', 'Presensi Masuk (Clock-In) berhasil dicatat pada '.$now->format('H:i:s').'.');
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
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;
        $outlet = Outlet::find($outletId);
        $timezone = $outlet?->timezone ?? config('app.timezone', 'Asia/Makassar');
        $now = Carbon::now($timezone);
        $today = $now->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance) {
            return back()->with('error', 'Belum ada catatan clock-in hari ini.');
        }

        if ($attendance->clock_out_time) {
            return back()->with('error', 'Anda sudah melakukan clock-out hari ini.');
        }

        $attendance->update([
            'clock_out_time' => $now->format('H:i:s'),
            'clock_out_selfie' => $request->selfie_image,
            'clock_out_lat' => $request->latitude,
            'clock_out_lng' => $request->longitude,
            'notes' => $attendance->notes.($request->notes ? " | Out: {$request->notes}" : ''),
        ]);

        AuditLog::log('attendance.clock_out', Attendance::class, $attendance->id);

        return back()->with('success', 'Presensi Pulang (Clock-Out) berhasil dicatat pada '.$now->format('H:i:s').'.');
    }
}
