<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Presensi & Absensi Karyawan
                    </h2>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">
                        Selfie & GPS <i class="fa-solid fa-camera ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Clock-in dan clock-out mandiri dilengkapi validasi foto selfie kamera dan verifikasi koordinat GPS.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="attendanceManager()">

        <!-- Clock-In / Clock-Out Action Cards Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Camera & Action Card -->
            <div class="lg:col-span-1 cute-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-black text-slate-900 text-sm">Validasi Kamera & GPS</h3>
                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 font-mono text-xs" x-text="currentTime"></span>
                    </div>

                    <!-- Webcam Preview / Canvas -->
                    <div class="relative w-full aspect-4/3 bg-slate-900 rounded-xl overflow-hidden mb-4 flex items-center justify-center">
                        <video
                            x-ref="video"
                            autoplay
                            playsinline
                            class="w-full h-full object-cover"
                            :style="unmirrorCamera ? 'transform: scaleX(-1);' : ''"
                            :class="{'hidden': photoCaptured}"
                        ></video>
                        <canvas x-ref="canvas" class="w-full h-full object-cover" :class="{'hidden': !photoCaptured}"></canvas>

                        <!-- Camera Placeholder / Overlay -->
                        <div x-show="!isStreaming && !photoCaptured" class="absolute inset-0 flex flex-col items-center justify-center text-white p-4 text-center">
                            <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center text-xl mb-2">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                            <p class="text-xs font-semibold">Kamera Belum Aktif</p>
                            <button type="button" @click="startCamera()" class="mt-2.5 px-4 py-2 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 rounded-lg text-xs font-semibold transition">
                                Nyalakan Kamera
                            </button>
                        </div>
                    </div>

                    <!-- GPS Coordinates & Camera Orientation Pill -->
                    <div class="p-3 bg-emerald-50/50 rounded-lg text-[11px] text-slate-600 mb-4 flex items-center justify-between gap-2 border border-emerald-200/75">
                        <span class="flex items-center min-w-0 truncate">
                            <i class="fa-solid fa-location-crosshairs mr-1.5 text-[#15803D] shrink-0"></i>
                            <span class="truncate">GPS: <strong class="ml-1 text-slate-800" x-text="lat && lng ? `${lat.toFixed(4)}, ${lng.toFixed(4)}` : 'Mendeteksi...'"></strong></span>
                        </span>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" @click="toggleCameraFlip()" title="Balik arah kamera secara horizontal" class="px-2 py-1 rounded bg-white hover:bg-emerald-100/70 border border-emerald-200 text-[#166534] text-[10px] font-semibold flex items-center gap-1 transition">
                                <i class="fa-solid fa-left-right text-[9px]"></i>
                                <span>Balik</span>
                            </button>
                            <button type="button" @click="detectLocation()" title="Perbarui Koordinat GPS" class="w-6 h-6 rounded hover:bg-slate-200 text-slate-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-rotate-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Action Forms -->
                <div>
                    @if (!$todayAttendance)
                        <!-- CLOCK IN FORM -->
                        <form action="{{ route('attendance.clock-in') }}" method="POST" @submit="captureBeforeSubmit($event)">
                            @csrf
                            <input type="hidden" name="selfie_image" x-model="photoData">
                            <input type="hidden" name="latitude" x-model="lat">
                            <input type="hidden" name="longitude" x-model="lng">

                            <div class="mb-3">
                                <input type="text" name="notes" placeholder="Catatan shift masuk · opsional" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-full focus:ring-4 focus:ring-pastel-mint-100">
                            </div>

                            <button type="submit" class="w-full py-3.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-camera"></i>
                                <span>AMBIL FOTO & CLOCK-IN MASUK</span>
                            </button>
                        </form>
                    @elseif (!$todayAttendance->clock_out_time)
                        <!-- CLOCK OUT FORM -->
                        <form action="{{ route('attendance.clock-out') }}" method="POST" @submit="captureBeforeSubmit($event)">
                            @csrf
                            <input type="hidden" name="selfie_image" x-model="photoData">
                            <input type="hidden" name="latitude" x-model="lat">
                            <input type="hidden" name="longitude" x-model="lng">

                            <div class="mb-3">
                                <input type="text" name="notes" placeholder="Catatan shift pulang · opsional" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-full focus:ring-4 focus:ring-pastel-coral-100">
                            </div>

                            <button type="submit" class="w-full py-3.5 bg-pastel-coral-500 hover:bg-pastel-coral-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-person-walking-arrow-right"></i>
                                <span>AMBIL FOTO & CLOCK-OUT PULANG</span>
                            </button>
                        </form>
                    @else
                        <!-- Already Finished for Today -->
                        <div class="p-5 bg-pastel-mint-50 rounded-3xl border border-pastel-mint-200 text-center shadow-xs">
                            <div class="w-12 h-12 bg-pastel-mint-200 text-pastel-mint-800 rounded-full flex items-center justify-center mx-auto text-xl mb-2 shadow-xs">
                                <i class="fa-solid fa-check-double"></i>
                            </div>
                            <h4 class="font-extrabold text-pastel-mint-950 text-xs">Presensi Hari Ini Lengkap <i class="fa-solid fa-circle-check text-pastel-mint-700 ml-1"></i></h4>
                            <p class="text-[11px] text-pastel-mint-800 mt-1">
                                Masuk: {{ $todayAttendance->clock_in_time }} | Pulang: {{ $todayAttendance->clock_out_time }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status & History Column (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Today's Attendance Badge Card -->
                <div class="cute-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Status Presensi Anda ({{ $now->copy()->locale('id')->translatedFormat('l, d F Y') }})</span>
                            <span class="cute-pill bg-slate-100 text-slate-700 text-[10px] font-bold">
                                <i class="fa-regular fa-clock mr-1 text-[#3B683A]"></i> Masuk ≤ 08:00 • Pulang 16:30
                            </span>
                        </div>
                        <h3 class="font-black text-slate-900 text-lg mt-1">
                            @if ($todayAttendance)
                                <span class="{{ $todayAttendance->status === 'present' ? 'text-pastel-mint-800' : 'text-pastel-peach-800' }} flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $todayAttendance->status === 'present' ? 'bg-pastel-mint-500' : 'bg-pastel-peach-500' }}"></span>
                                    Sudah Presensi ({{ $todayAttendance->status === 'present' ? 'Tepat Waktu' : 'Terlambat' }})
                                </span>
                            @else
                                <span class="text-pastel-peach-800 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-pastel-peach-500 animate-pulse"></span>
                                    Belum Melakukan Clock-In
                                </span>
                            @endif
                        </h3>
                    </div>

                    @if ($todayAttendance)
                        <div class="flex items-center gap-4">
                            @if ($todayAttendance->clock_in_selfie || $todayAttendance->clock_out_selfie)
                                <div class="flex -space-x-2">
                                    @if ($todayAttendance->clock_in_selfie)
                                        @php $inSrc = str_starts_with($todayAttendance->clock_in_selfie, 'data:') ? $todayAttendance->clock_in_selfie : asset($todayAttendance->clock_in_selfie); @endphp
                                        <button type="button" @click="previewPhoto = @js($inSrc)" title="Lihat Selfie Masuk" class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-emerald-500 shadow-xs hover:scale-105 transition">
                                            <img src="{{ $inSrc }}" alt="Selfie Masuk" class="w-full h-full object-cover">
                                        </button>
                                    @endif
                                    @if ($todayAttendance->clock_out_selfie)
                                        @php $outSrc = str_starts_with($todayAttendance->clock_out_selfie, 'data:') ? $todayAttendance->clock_out_selfie : asset($todayAttendance->clock_out_selfie); @endphp
                                        <button type="button" @click="previewPhoto = @js($outSrc)" title="Lihat Selfie Pulang" class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-rose-400 shadow-xs hover:scale-105 transition">
                                            <img src="{{ $outSrc }}" alt="Selfie Pulang" class="w-full h-full object-cover">
                                        </button>
                                    @endif
                                </div>
                            @endif
                            <div class="text-left sm:text-right text-xs">
                                <div class="text-slate-500">Jam Masuk: <strong class="text-slate-900">{{ $todayAttendance->clock_in_time }}</strong></div>
                                <div class="text-slate-500 mt-0.5">Jam Pulang: <strong class="text-slate-900">{{ $todayAttendance->clock_out_time ?? '-' }}</strong></div>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($canViewTeam && $scope === 'team')
                    <!-- Today's Member Selfie Status Grid (Admin, Supervisor, Kasir) -->
                    <div class="cute-card p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                                Status Absen Selfie Hari Ini (Admin, Supervisor & Kasir)
                            </h4>
                            <span class="text-[11px] font-bold text-slate-400">{{ $now->format('d/m/Y') }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach ($outletUsers->filter(fn ($u) => $u->hasAnyRole(['admin', 'supervisor', 'cashier'])) as $member)
                                @php
                                    $memberAtt = $todayTeamAttendances->get($member->id);
                                    $memberRole = $member->role ?? 'staff';
                                    $memberInSrc = $memberAtt?->clock_in_selfie
                                        ? (str_starts_with($memberAtt->clock_in_selfie, 'data:') ? $memberAtt->clock_in_selfie : asset($memberAtt->clock_in_selfie))
                                        : null;
                                @endphp
                                <div class="p-3 rounded-2xl border {{ $memberAtt ? 'bg-emerald-50/50 border-emerald-200/80' : 'bg-slate-50/70 border-slate-200/70' }} flex items-center justify-between gap-2.5">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        @if ($memberInSrc)
                                            <button type="button" @click="previewPhoto = @js($memberInSrc)" class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-emerald-500 shrink-0 hover:scale-105 transition">
                                                <img src="{{ $memberInSrc }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                            </button>
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="text-xs font-extrabold text-slate-900 truncate">{{ $member->name }}</div>
                                            <div class="text-[10px] font-bold uppercase text-slate-400">{{ $memberRole }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        @if ($memberAtt)
                                            <span class="cute-pill bg-emerald-100 text-emerald-800 text-[9px] font-black">
                                                <i class="fa-solid fa-camera mr-1"></i>
                                                {{ $memberAtt->clock_in_selfie ? 'Selfie OK' : 'Sudah Absen' }}
                                            </span>
                                            <div class="text-[10px] font-mono font-bold text-slate-600 mt-0.5">{{ $memberAtt->clock_in_time }}</div>
                                        @else
                                            <span class="cute-pill bg-amber-100 text-amber-800 text-[9px] font-black">Belum Absen</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Attendance Log Table Card -->
                <div class="cute-card overflow-hidden">
                    <div class="p-4 bg-slate-50/70 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                            @if ($scope === 'team')
                                Rekap Presensi Semua Anggota
                            @else
                                Riwayat Presensi Saya ({{ Auth::user()->name }})
                            @endif
                        </div>

                        @if ($canViewTeam)
                            <div class="flex flex-wrap items-center gap-2">
                                <div class="inline-flex p-0.5 bg-white rounded-lg border border-emerald-200 text-[11px] font-semibold">
                                    <a href="{{ route('attendance.index') }}"
                                        class="px-3 py-1 rounded-md transition {{ $scope === 'self' ? 'bg-gradient-to-r from-[#166534] to-[#15803D] text-white' : 'text-slate-600 hover:text-[#166534]' }}">
                                        Absensi Saya
                                    </a>
                                    <a href="{{ route('attendance.index', ['scope' => 'team']) }}"
                                        class="px-3 py-1 rounded-md transition {{ $scope === 'team' ? 'bg-gradient-to-r from-[#166534] to-[#15803D] text-white' : 'text-slate-600 hover:text-[#166534]' }}">
                                        Semua Anggota
                                    </a>
                                </div>

                                @if ($scope === 'team')
                                    <form method="GET" action="{{ route('attendance.index') }}" class="flex items-center gap-1.5">
                                        <input type="hidden" name="scope" value="team">
                                        <select name="user_id" onchange="this.form.submit()" class="text-[11px] font-semibold py-1.5 pl-3 pr-7 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-[#15803D]/15 focus:border-[#15803D]">
                                            <option value="">Semua Anggota</option>
                                            @foreach ($outletUsers as $u)
                                                <option value="{{ $u->id }}" {{ $selectedUserId === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-emerald-50/60 uppercase text-[10px] font-bold text-[#166534] border-b border-emerald-200/80">
                                <tr>
                                    <th class="py-3.5 px-5">Tanggal</th>
                                    <th class="py-3.5 px-4">Karyawan</th>
                                    <th class="py-3.5 px-4">Clock-In</th>
                                    <th class="py-3.5 px-4">Clock-Out</th>
                                    <th class="py-3.5 px-4 text-center">Selfie</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-5">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse ($attendances as $att)
                                    @php
                                        $inSelfie = $att->clock_in_selfie
                                            ? (str_starts_with($att->clock_in_selfie, 'data:') ? $att->clock_in_selfie : asset($att->clock_in_selfie))
                                            : null;
                                        $outSelfie = $att->clock_out_selfie
                                            ? (str_starts_with($att->clock_out_selfie, 'data:') ? $att->clock_out_selfie : asset($att->clock_out_selfie))
                                            : null;
                                    @endphp
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="py-3.5 px-5">{{ $att->date->format('d/m/Y') }}</td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-7 h-7 rounded-full bg-pastel-peach-200 text-slate-800 flex items-center justify-center font-bold text-xs shadow-xs">
                                                    {{ strtoupper(substr($att->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <span class="font-extrabold text-slate-900 block">{{ $att->user->name }}</span>
                                                    <span class="text-[9px] uppercase font-bold text-slate-400">{{ $att->user->role ?? 'Staff' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-pastel-mint-800">{{ $att->clock_in_time }}</td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-pastel-coral-800">
                                            @if ($att->clock_out_time)
                                                <span>{{ $att->clock_out_time }}</span>
                                                <span class="block font-sans text-[9px] font-bold {{ substr($att->clock_out_time, 0, 5) < '16:30' ? 'text-amber-600' : 'text-emerald-700' }}">
                                                    {{ substr($att->clock_out_time, 0, 5) < '16:30' ? 'Pulang Awal (< 16:30)' : 'Sesuai Jadwal' }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if ($inSelfie || $outSelfie)
                                                <div class="inline-flex items-center gap-1.5">
                                                    @if ($inSelfie)
                                                        <button type="button" @click="previewPhoto = @js($inSelfie)" title="Selfie Masuk" class="w-8 h-8 rounded-full overflow-hidden ring-2 ring-emerald-400 hover:scale-110 transition">
                                                            <img src="{{ $inSelfie }}" alt="Selfie Masuk" class="w-full h-full object-cover">
                                                        </button>
                                                    @endif
                                                    @if ($outSelfie)
                                                        <button type="button" @click="previewPhoto = @js($outSelfie)" title="Selfie Pulang" class="w-8 h-8 rounded-full overflow-hidden ring-2 ring-rose-300 hover:scale-110 transition">
                                                            <img src="{{ $outSelfie }}" alt="Selfie Pulang" class="w-full h-full object-cover">
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-[10px] text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="cute-pill text-[10px] uppercase {{ $att->status === 'present' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-pastel-peach-100 text-pastel-peach-800' }}">
                                                {{ $att->status === 'present' ? 'Tepat Waktu' : 'Terlambat' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-400">{{ $att->notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-slate-400">
                                            <div class="w-12 h-12 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xl mx-auto mb-2">
                                                <i class="fa-solid fa-camera"></i>
                                            </div>
                                            <div class="text-xs font-bold text-slate-600">Belum ada data presensi.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($attendances->hasPages())
                        <div class="p-4 border-t border-slate-200/80 bg-slate-50/70">
                            {{ $attendances->links() }}
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <!-- Selfie Lightbox Modal -->
        <div x-show="previewPhoto" x-cloak @click="previewPhoto = null" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div @click.stop class="bg-white rounded-3xl p-4 max-w-md w-full shadow-cute-lg space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black text-slate-800">Bukti Foto Selfie Presensi</span>
                    <button type="button" @click="previewPhoto = null" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>
                <img :src="previewPhoto" alt="Foto Selfie Presensi" class="w-full rounded-2xl object-cover">
            </div>
        </div>

    </div>

    <!-- Alpine Camera & Geolocation Script -->
    <script>
        function attendanceManager() {
            return {
                currentTime: '',
                isStreaming: false,
                unmirrorCamera: localStorage.getItem('poszya_attendance_unmirror') !== 'false',
                photoCaptured: false,
                photoData: '',
                previewPhoto: null,
                lat: null,
                lng: null,

                init() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    this.detectLocation();
                    this.startCamera();
                },

                toggleCameraFlip() {
                    this.unmirrorCamera = !this.unmirrorCamera;
                    localStorage.setItem('poszya_attendance_unmirror', String(this.unmirrorCamera));
                },

                updateTime() {
                    const now = new Date();
                    const timeStr = now.toLocaleTimeString('en-GB', {
                        timeZone: @js($timezone ?? 'Asia/Makassar'),
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    });
                    const tzLabel = @js(($timezone ?? 'Asia/Makassar') === 'Asia/Makassar' ? 'WITA' : (($timezone ?? '') === 'Asia/Jakarta' ? 'WIB' : 'WIT'));
                    this.currentTime = timeStr + ' ' + tzLabel;
                },

                detectLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            pos => {
                                this.lat = pos.coords.latitude;
                                this.lng = pos.coords.longitude;
                            },
                            err => {
                                this.lat = -0.5022;
                                this.lng = 117.1536;
                            }
                        );
                    } else {
                        this.lat = -0.5022;
                        this.lng = 117.1536;
                    }
                },

                async startCamera() {
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ video: { width: 400, height: 300 } });
                        this.$refs.video.srcObject = stream;
                        this.isStreaming = true;
                    } catch (e) {
                        console.warn('Camera access error or denied:', e);
                    }
                },

                captureBeforeSubmit(e) {
                    const form = e.target;
                    const selfieInput = form.querySelector('input[name="selfie_image"]');
                    const latInput = form.querySelector('input[name="latitude"]');
                    const lngInput = form.querySelector('input[name="longitude"]');

                    if (this.isStreaming) {
                        const video = this.$refs.video;
                        const canvas = this.$refs.canvas;
                        canvas.width = video.videoWidth || 400;
                        canvas.height = video.videoHeight || 300;
                        const ctx = canvas.getContext('2d');
                        ctx.save();
                        if (this.unmirrorCamera) {
                            ctx.translate(canvas.width, 0);
                            ctx.scale(-1, 1);
                        }
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                        ctx.restore();
                        this.photoData = canvas.toDataURL('image/jpeg', 0.8);
                        this.photoCaptured = true;
                        if (selfieInput) selfieInput.value = this.photoData;
                    }
                    if (latInput) latInput.value = this.lat ?? '';
                    if (lngInput) lngInput.value = this.lng ?? '';
                }
            };
        }
    </script>
</x-app-layout>
