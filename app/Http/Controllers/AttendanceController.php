<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Outlet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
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
            ? User::where('outlet_id', $outletId)->where('is_active', true)->with('roles')->orderBy('name')->get()
            : collect();

        $todayTeamAttendances = $canViewTeam
            ? Attendance::where('outlet_id', $outletId)
                ->whereDate('date', $today)
                ->get()
                ->keyBy('user_id')
            : collect();

        return view('attendance.index', compact(
            'todayAttendance',
            'attendances',
            'now',
            'timezone',
            'canViewTeam',
            'scope',
            'outletUsers',
            'selectedUserId',
            'todayTeamAttendances'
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

        // Tepat waktu <= 08:00, lewat jam 08:00 (08:01+) dihitung terlambat
        $isLate = $now->hour > 8 || ($now->hour === 8 && $now->minute > 0);
        $status = $isLate ? 'late' : 'present';

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'outlet_id' => $outletId,
            'date' => $today,
            'clock_in_time' => $now->format('H:i:s'),
            'clock_in_selfie' => $this->saveSelfieImage($request->selfie_image),
            'clock_in_lat' => $request->latitude,
            'clock_in_lng' => $request->longitude,
            'status' => $status,
            'notes' => $request->notes,
        ]);

        AuditLog::log('attendance.clock_in', Attendance::class, $attendance->id);

        $statusLabel = $isLate ? 'Terlambat (lewat 08:00)' : 'Tepat Waktu';

        return back()->with('success', "Presensi Masuk ({$statusLabel}) dicatat pada ".$now->format('H:i:s').'.');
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

        $scheduledEnd = $now->copy()->setTime(16, 30, 0);
        $isEarlyLeave = $now->lt($scheduledEnd);
        $outNote = $request->notes ?: ($isEarlyLeave ? 'Pulang sebelum jam 16:30' : 'Pulang sesuai jadwal (16:30)');
        $combinedNotes = trim(($attendance->notes ? $attendance->notes.' | ' : '').'Out: '.$outNote);

        $attendance->update([
            'clock_out_time' => $now->format('H:i:s'),
            'clock_out_selfie' => $this->saveSelfieImage($request->selfie_image),
            'clock_out_lat' => $request->latitude,
            'clock_out_lng' => $request->longitude,
            'notes' => $combinedNotes,
        ]);

        AuditLog::log('attendance.clock_out', Attendance::class, $attendance->id);

        $outLabel = $isEarlyLeave ? 'Pulang lebih awal (jadwal 16:30)' : 'Sesuai jadwal (16:30)';

        return back()->with('success', "Presensi Pulang ({$outLabel}) dicatat pada ".$now->format('H:i:s').'.');
    }

    private function saveSelfieImage(?string $dataUri): ?string
    {
        if (! $dataUri || ! str_starts_with($dataUri, 'data:image/')) {
            return null;
        }

        if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/', $dataUri, $matches)) {
            return null;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || $binary === '') {
            return null;
        }

        $dir = public_path('uploads/attendances');
        File::ensureDirectoryExists($dir);

        $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $filename = Str::uuid().'.'.$ext;
        File::put($dir.DIRECTORY_SEPARATOR.$filename, $binary);

        return 'uploads/attendances/'.$filename;
    }
}
