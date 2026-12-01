<!-- ========================================================================= -->
<!-- 2. DASHBOARD ADMIN (Table-First, Sesuai Master Karyawan & Sharp Musashi)   -->
<!-- ========================================================================= -->
<div class="space-y-6">

    <!-- Top Header Card (Musashi Red Banner, Solid & Clean) -->
    <div class="bg-gradient-to-r from-[#962226] via-[#92302e] to-[#781b1f] text-white rounded-none p-5 sm:p-6 border border-[#781b1f] shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                {{ $user->isSuperadmin() ? 'Dashboard Super Admin' : 'Dashboard Admin' }}
            </h1>
            <p class="text-xs text-red-100 font-medium mt-0.5">
                Selamat datang, <strong class="text-white">{{ $user->nama ?? ($user->isSuperadmin() ? 'Super Administrator' : 'Admin Penilaian Karyawan') }}</strong> &bull; Pantauan realisasi &amp; struktur penilaian karyawan riil
            </p>
        </div>
        
        <!-- Action Buttons (Kelola Karyawan & Sinkron DB) -->
        <div class="flex flex-wrap items-center gap-2">
            @if($user->isSuperadmin())
            <a href="{{ route('superadmin.pengaturan') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-none bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/30 shadow-xs transition">
                <svg class="w-3.5 h-3.5 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Pengaturan Sistem</span>
            </a>
            @else
            <a href="{{ route('admin.historyPenilaian') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-none bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/30 shadow-xs transition">
                <svg class="w-3.5 h-3.5 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>History Penilaian</span>
            </a>
            @endif
            <a href="{{ route('admin.karyawan') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-none bg-white hover:bg-slate-100 text-[#92302e] text-xs font-bold shadow-xs transition">
                <svg class="w-3.5 h-3.5 text-[#92302e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span>Kelola Karyawan ({{ $adminStats['total_karyawan'] }})</span>
            </a>
        </div>
    </div>

    <!-- 5 Stat Cards di Atas (Total Karyawan Seluruhnya, Division, Department, Section Head, Foreman) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        
        <!-- 1. Total Karyawan (Seluruhnya) -->
        <a href="{{ route('admin.karyawan') }}" 
           class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex items-center justify-between hover:border-slate-400 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-none bg-[#fbe8e8] text-[#92302e] font-black flex items-center justify-center text-sm flex-shrink-0 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium leading-none">Total Karyawan</p>
                    <div class="flex items-baseline gap-1 mt-1.5">
                        <span class="text-2xl font-black text-slate-900 leading-none">{{ $adminStats['total_karyawan'] }}</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-none">(Semua Divisi)</span>
                    </div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-700">&rarr;</span>
        </a>

        <!-- 2. Total Division -->
        <a href="{{ route('admin.divisiDepartemen') }}" 
           class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex items-center justify-between hover:border-slate-400 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-none bg-indigo-50 text-indigo-700 font-black flex items-center justify-center text-sm flex-shrink-0 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium leading-none">Total Divisi</p>
                    <div class="flex items-baseline gap-1 mt-1.5">
                        <span class="text-2xl font-black text-slate-900 leading-none">{{ $adminStats['total_divisi'] ?? 0 }}</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-none">Divisi Aktif</span>
                    </div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-700">&rarr;</span>
        </a>

        <!-- 3. Total Departemen -->
        <a href="{{ route('admin.divisiDepartemen') }}" 
           class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex items-center justify-between hover:border-slate-400 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-none bg-blue-50 text-blue-700 font-black flex items-center justify-center text-sm flex-shrink-0 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium leading-none">Total Departemen</p>
                    <div class="flex items-baseline gap-1 mt-1.5">
                        <span class="text-2xl font-black text-slate-900 leading-none">{{ $adminStats['total_departemen'] }}</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-none">Tahun {{ date('Y') }}</span>
                    </div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-700">&rarr;</span>
        </a>

        <!-- 4. Total Section Head -->
        <a href="#tabel-hierarki" 
           class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex items-center justify-between hover:border-slate-400 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-none bg-amber-50 text-amber-800 font-black flex items-center justify-center text-sm flex-shrink-0 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium leading-none">Total Section Head</p>
                    <div class="flex items-baseline gap-1 mt-1.5">
                        <span class="text-2xl font-black text-slate-900 leading-none">{{ $adminStats['total_section_head'] ?? 0 }}</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-none">Penilai Seksi</span>
                    </div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-700">&darr;</span>
        </a>

        <!-- 5. Total Foreman -->
        <a href="#tabel-hierarki" 
           class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex items-center justify-between hover:border-slate-400 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-none bg-emerald-50 text-emerald-700 font-black flex items-center justify-center text-sm flex-shrink-0 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium leading-none">Total Foreman</p>
                    <div class="flex items-baseline gap-1 mt-1.5">
                        <span class="text-2xl font-black text-slate-900 leading-none">{{ $adminStats['total_foreman'] ?? 0 }}</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-none">Penilai Lapangan</span>
                    </div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-700">&darr;</span>
        </a>

    </div>

    <!-- Ringkasan Status Evaluasi Karyawan (Total Sudah Dinilai & Total Belum Dinilai) -->
    <div class="bg-white rounded-none p-4 border border-slate-300 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-6">
            <!-- Total Sudah Dinilai -->
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-none bg-emerald-500 flex-shrink-0"></span>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Total Sudah Dinilai</p>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-black text-slate-900">{{ $adminStats['total_dinilai'] }}</span>
                        <span class="text-xs font-bold text-emerald-700">({{ $adminStats['pct_dinilai'] }}%)</span>
                    </div>
                </div>
            </div>

            <!-- Separator -->
            <div class="hidden sm:block h-8 w-px bg-slate-200"></div>

            <!-- Total Belum Dinilai -->
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-none bg-amber-500 flex-shrink-0"></span>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Total Belum Dinilai</p>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-black text-slate-900">{{ $adminStats['total_belum'] }}</span>
                        <span class="text-xs font-bold text-amber-700">({{ $adminStats['pct_belum'] }}%)</span>
                    </div>
                </div>
            </div>

            <!-- Separator -->
            <div class="hidden sm:block h-8 w-px bg-slate-200"></div>

            <!-- Target Seluruh Perusahaan -->
            <div>
                <p class="text-xs text-slate-500 font-medium">Target Evaluasi Perusahaan</p>
                <p class="text-xl font-black text-slate-900">{{ $adminStats['total_karyawan'] }} <span class="text-xs font-medium text-slate-500">Karyawan</span></p>
            </div>
        </div>

        <!-- Progress Bar Realisasi Perusahaan -->
        <div class="w-full md:w-64">
            <div class="flex items-center justify-between text-xs font-bold mb-1">
                <span class="text-slate-600">Progres Penilaian Masuk</span>
                <span class="text-[#92302e] font-black">{{ $adminStats['pct_dinilai'] }}%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-none h-2.5 overflow-hidden border border-slate-200">
                <div class="bg-emerald-600 h-2.5 rounded-none" style="width: {{ $adminStats['pct_dinilai'] }}%"></div>
            </div>
        </div>
    </div>

    <!-- Middle Card: Aktivitas Penilaian (Tabel Progress per Departemen) -->
    <div class="bg-white rounded-none border border-slate-300 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-none bg-[#92302e]"></span>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">
                        Aktivitas Penilaian
                    </h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Perbandingan target kuota dan realisasi penilaian per departemen (Data Riil)
                </p>
            </div>
            <a href="{{ route('admin.karyawan') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 underline">
                Lihat Karyawan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold text-[11px] uppercase tracking-wider">
                        <th class="py-2.5 px-3 border border-slate-300 text-center w-10 whitespace-nowrap">No</th>
                        <th class="py-2.5 px-3 border border-slate-300 whitespace-nowrap">Departemen</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">Target</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-center text-emerald-800 whitespace-nowrap">Sudah Dinilai</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-center text-amber-800 whitespace-nowrap">Belum Dinilai</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-right whitespace-nowrap w-48">Progress</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($aktivitasDivisi as $idx => $div)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-2 px-3 border border-slate-300 text-center text-slate-500 font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2 px-3 border border-slate-300 font-bold text-slate-900 whitespace-nowrap">{{ $div['kode'] }}</td>
                        <td class="py-2 px-3 border border-slate-300 text-center font-bold text-slate-800 whitespace-nowrap">{{ $div['target'] }} org</td>
                        <td class="py-2 px-3 border border-slate-300 text-center font-bold text-emerald-700 whitespace-nowrap">{{ $div['dinilai'] }} org</td>
                        <td class="py-2 px-3 border border-slate-300 text-center font-bold text-amber-700 whitespace-nowrap">{{ $div['belum'] ?? max(0, $div['target'] - $div['dinilai']) }} org</td>
                        <td class="py-2 px-3 border border-slate-300 whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <div class="w-24 bg-slate-200 h-2 rounded-none overflow-hidden">
                                    <div class="bg-blue-500 h-2" style="width: {{ min(100, (int)$div['persentase']) }}%"></div>
                                </div>
                                <span class="font-black text-slate-900 w-10 text-right">{{ $div['persentase'] }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 px-3.5 border border-slate-300 text-center text-slate-400 font-medium">
                            Belum ada data aktivitas departemen (Data Karyawan Kosong)
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TABEL 2: RINGKASAN DIVISI & TARGET KUOTA PENILAIAN PER DEPARTEMEN         -->
    <!-- (Tabel Komprehensif Sesuai Master Karyawan: Progres & Kuota S, A, B, C, K)-->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-none border border-slate-300 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-none bg-[#92302e]"></span>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">
                        Ringkasan Divisi
                    </h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Rekapitulasi realisasi penilaian final per divisi terhubung dengan TARGETDIVISION (S, AS, A, B+, B, C, K)
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.targetKuota') }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-xs font-bold text-[#92302e] shadow-2xs transition">
                    <span>Aturan Kuota</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('admin.targetDivisi') }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#92302e] hover:bg-[#7e2524] text-xs font-bold text-white shadow-2xs transition">
                    <span>Target Divisi</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        @php
            $dashDivRows = $adminTargetDivRows ?? collect();
            $dashDivPop = $dashDivRows->sum('total_karyawan_07006');
            $dashDivS = $dashDivRows->sum('actual_s');
            $dashDivAS = $dashDivRows->sum('actual_as');
            $dashDivA = $dashDivRows->sum('actual_a');
            $dashDivBP = $dashDivRows->sum('actual_bplus');
            $dashDivB = $dashDivRows->sum('actual_b');
            $dashDivC = $dashDivRows->sum('actual_c');
            $dashDivK = $dashDivRows->sum('actual_k');
            $dashDivAct = $dashDivRows->sum('total_actual');
            $dashDivBlm = max(0, $dashDivPop - $dashDivAct);
            $dashDivPct = $dashDivPop > 0 ? (int)round(($dashDivAct / $dashDivPop) * 100) : 0;
            $dashDivStartedAny = collect($adminTargetDivStatusMap ?? [])->contains(fn($st) => in_array($st, ['Sementara Di Proses', 'Selesai Di Proses'], true));
            $dashDivOverallStatus = ($dashDivPop > 0 && $dashDivAct >= $dashDivPop)
                ? 'Selesai Di Proses'
                : ($dashDivStartedAny ? 'Sementara Di Proses' : 'Belum Di Proses');
            $dashDivOverallClass = match ($dashDivOverallStatus) {
                'Selesai Di Proses' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'Sementara Di Proses' => 'bg-amber-50 text-amber-700 border-amber-200',
                default => 'bg-slate-100 text-slate-600 border-slate-300',
            };
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold text-[11px] uppercase tracking-wider">
                        <th class="py-2.5 px-3 border border-slate-300 text-center w-10 whitespace-nowrap">No</th>
                        <th class="py-2.5 px-3 border border-slate-300 whitespace-nowrap">Nama Divisi</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">Populasi 07-006</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-emerald-50/40 text-emerald-800">Grade S</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-teal-50/40 text-teal-800">Grade AS</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-blue-50/40 text-blue-800">Grade A</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-indigo-50/40 text-indigo-800">Grade B+</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-amber-50/40 text-amber-800">Grade B</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-orange-50/40 text-orange-800">Grade C</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center whitespace-nowrap bg-red-50/40 text-red-800">Grade K</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center text-emerald-800 whitespace-nowrap">Sudah Dinilai</th>
                        <th class="py-2.5 px-2.5 border border-slate-300 text-center text-amber-800 whitespace-nowrap">Belum Dinilai</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-right whitespace-nowrap">Progres</th>
                        <th class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dashDivRows as $idx => $dr)
                    @php
                        $pop = (int)($dr->total_karyawan_07006 ?? 0);
                        $act = (int)($dr->total_actual ?? 0);
                        $blm = max(0, $pop - $act);
                        $pct = $pop > 0 ? (int)round(($act / $pop) * 100) : 0;
                        $stLabel = ($adminTargetDivStatusMap ?? [])[$dr->divisi] ?? 'Belum Di Proses';
                        $stClass = match ($stLabel) {
                            'Selesai Di Proses' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Sementara Di Proses' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-300',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-2.5 px-3 border border-slate-300 text-center text-slate-500 font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2.5 px-3 border border-slate-300 font-bold text-slate-900 whitespace-nowrap">{{ $dr->divisi }}</td>
                        <td class="py-2.5 px-3 border border-slate-300 text-center font-bold text-slate-900 whitespace-nowrap">{{ $pop }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-emerald-800 whitespace-nowrap">{{ (int)($dr->actual_s ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-teal-800 whitespace-nowrap">{{ (int)($dr->actual_as ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-blue-800 whitespace-nowrap">{{ (int)($dr->actual_a ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-indigo-800 whitespace-nowrap">{{ (int)($dr->actual_bplus ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-amber-800 whitespace-nowrap">{{ (int)($dr->actual_b ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-orange-800 whitespace-nowrap">{{ (int)($dr->actual_c ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-red-800 whitespace-nowrap">{{ (int)($dr->actual_k ?? 0) }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-emerald-700 whitespace-nowrap">{{ $act }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-bold text-amber-700 whitespace-nowrap">{{ $blm }}</td>
                        <td class="py-2.5 px-3 border border-slate-300 text-right font-black text-slate-900 whitespace-nowrap">{{ $pct }}%</td>
                        <td class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-none text-[10px] font-bold border {{ $stClass }}">
                                {{ $stLabel }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="14" class="py-6 px-3 border border-slate-300 text-center text-slate-400 font-medium">
                            Belum ada data divisi terdaftar pada TARGETDIVISION.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($dashDivRows) > 0)
                <tfoot>
                    <tr class="bg-slate-100 font-bold text-slate-900 border-t-2 border-slate-300 text-xs">
                        <td colspan="2" class="py-2.5 px-3 border border-slate-300 uppercase tracking-wider text-[11px]">
                            TOTAL GABUNGAN SELURUH DIVISI
                        </td>
                        <td class="py-2.5 px-3 border border-slate-300 text-center font-black">{{ $dashDivPop }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-emerald-800">{{ $dashDivS }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-teal-800">{{ $dashDivAS }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-blue-800">{{ $dashDivA }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-indigo-800">{{ $dashDivBP }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-amber-800">{{ $dashDivB }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-orange-800">{{ $dashDivC }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-red-800">{{ $dashDivK }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-emerald-700">{{ $dashDivAct }}</td>
                        <td class="py-2.5 px-2.5 border border-slate-300 text-center font-black text-amber-700">{{ $dashDivBlm }}</td>
                        <td class="py-2.5 px-3 border border-slate-300 text-right font-black text-slate-900">{{ $dashDivPct }}%</td>
                        <td class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-none text-[10px] font-bold border {{ $dashDivOverallClass }}">
                                {{ $dashDivOverallStatus }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <div class="p-3 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
            <span>Total {{ count($dashDivRows) }} Divisi Terdata pada TARGETDIVISION</span>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.targetKuota') }}" class="font-bold text-[#92302e] hover:underline">
                    Aturan Kuota &rarr;
                </a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ $user->isSuperadmin() ? route('laporan.index') : route('admin.historyPenilaian') }}" class="font-bold text-emerald-700 hover:underline">
                    {{ $user->isSuperadmin() ? 'Buka Laporan Lengkap →' : 'Buka History Penilaian →' }}
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- CARD: TOTAL PENILAIAN PERUSAHAAN (Distribusi Predikat Grade S, A, B, C, K) -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-none border border-slate-300 shadow-sm p-5 space-y-4">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-200 gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-none bg-[#92302e]"></span>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">
                        Total Penilaian (Seluruh Perusahaan)
                    </h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Target <strong>{{ $adminStats['total_karyawan'] }}</strong> Karyawan &bull; <strong>{{ $adminStats['total_dinilai'] }}</strong> Selesai Dinilai
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-none text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-2 h-2 rounded-none bg-emerald-600"></span>
                    <span>Realisasi {{ $adminStats['pct_dinilai'] }}%</span>
                </span>
                <a href="{{ route('admin.targetKuota') }}" class="text-xs font-bold text-[#92302e] hover:underline">
                    Aturan Kuota &rarr;
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
            
            <!-- Left: Donut Charts & Summary Cards (Col 4) -->
            <div class="lg:col-span-4 bg-slate-50/60 p-4 border border-slate-200 flex flex-col items-center justify-center space-y-4">
                <div class="grid grid-cols-2 gap-2 w-full items-center">
                    <!-- Donut 1: Realisasi Masuk -->
                    <div class="flex flex-col items-center">
                        <div class="h-28 w-28 relative">
                            <canvas id="adminStatusDonutChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-sm font-black text-slate-900 leading-none">{{ $adminStats['pct_dinilai'] }}%</span>
                                <span class="text-[7px] text-slate-400 font-bold uppercase">Realisasi</span>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-600 mt-1">Status Progres</span>
                    </div>

                    <!-- Donut 2: Sebaran Grade S-K -->
                    <div class="flex flex-col items-center">
                        <div class="h-28 w-28 relative">
                            <canvas id="adminTotalPenilaianChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-sm font-black text-slate-900 leading-none">{{ $adminStats['total_dinilai'] }}</span>
                                <span class="text-[7px] text-slate-400 font-bold uppercase">Dinilai</span>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-600 mt-1">Sebaran Grade</span>
                    </div>
                </div>

                <div class="w-full space-y-1.5 text-xs">
                    <div class="p-2 bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                        <span class="font-bold text-emerald-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-none bg-emerald-500"></span>
                            <span>Sudah Dinilai</span>
                        </span>
                        <span class="font-black text-emerald-800">{{ $adminStats['total_dinilai'] }} org</span>
                    </div>
                    <div class="p-2 bg-amber-50 border border-amber-200 flex items-center justify-between">
                        <span class="font-bold text-amber-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-none bg-amber-500"></span>
                            <span>Belum Dinilai</span>
                        </span>
                        <span class="font-black text-amber-800">{{ $adminStats['total_belum'] }} org</span>
                    </div>
                    <div class="p-2 bg-white border border-slate-200 flex items-center justify-between text-[11px] text-slate-600">
                        <span>Total Target:</span>
                        <span class="font-black text-slate-900">{{ $adminStats['total_karyawan'] }} Karyawan</span>
                    </div>
                </div>
            </div>

            <!-- Right: Tabel Distribusi Kuota Grade (Col 8) -->
            <div class="lg:col-span-8 overflow-x-auto">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Rincian Distribusi Grade Penilaian (S, AS, A, B+, B, C, K):
                </span>
                <table class="w-full text-left text-xs border-collapse border border-slate-300">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 font-bold text-[11px] uppercase tracking-wider">
                            <th class="py-2.5 px-3 border border-slate-300 whitespace-nowrap">Grade</th>
                            <th class="py-2.5 px-3 border border-slate-300 whitespace-nowrap">Predikat Evaluasi</th>
                            <th class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">Target Kuota</th>
                            <th class="py-2.5 px-3 border border-slate-300 text-center whitespace-nowrap">Jumlah Realisasi</th>
                            <th class="py-2.5 px-3 border border-slate-300 text-right whitespace-nowrap">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php
                            $t7Total = max(1, (int)($totalTargetCompany7['total'] ?? array_sum($totalTargetCompany7 ?? [])));
                            $gradeRows7 = [
                                ['key' => 'S', 'label' => 'S (Sangat Baik)', 'pred' => 'Istimewa / Di Atas Ekspektasi', 'color' => '#10b981'],
                                ['key' => 'AS', 'label' => 'AS (Amat Baik)', 'pred' => 'Sangat Baik / Melampaui Ekspektasi', 'color' => '#14b8a6'],
                                ['key' => 'A', 'label' => 'A (Baik)', 'pred' => 'Memenuhi Semua Ekspektasi', 'color' => '#2563eb'],
                                ['key' => 'B+', 'label' => 'B+ (Baik / Cukup+)', 'pred' => 'Di Atas Standar Kinerja', 'color' => '#6366f1'],
                                ['key' => 'B', 'label' => 'B (Cukup)', 'pred' => 'Standar Kinerja Standar', 'color' => '#eab308'],
                                ['key' => 'C', 'label' => 'C (Kurang)', 'pred' => 'Perlu Peningkatan Kinerja', 'color' => '#f97316'],
                                ['key' => 'K', 'label' => 'K (Kurang Sekali)', 'pred' => 'Di Bawah Standar Minimum', 'color' => '#ef4444'],
                            ];
                        @endphp
                        @foreach($gradeRows7 as $gr)
                        @php
                            $tVal = (int)($totalTargetCompany7[$gr['key']] ?? 0);
                            $tPct = round(($tVal / $t7Total) * 100);
                            $aVal = (int)($totalPenilaianCompany[$gr['key']] ?? 0);
                            $aPct = $adminStats['total_dinilai'] > 0 ? round(($aVal / $adminStats['total_dinilai']) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-2.5 px-3 border border-slate-300 font-bold text-slate-900 whitespace-nowrap flex items-center gap-2">
                                <span class="w-3 h-3 rounded-none flex-shrink-0" style="background-color: {{ $gr['color'] }}"></span>
                                <span>{{ $gr['label'] }}</span>
                            </td>
                            <td class="py-2.5 px-3 border border-slate-300 text-slate-600 whitespace-nowrap">{{ $gr['pred'] }}</td>
                            <td class="py-2.5 px-3 border border-slate-300 text-center text-slate-500 whitespace-nowrap">{{ $tPct }}% ({{ $tVal }} org)</td>
                            <td class="py-2.5 px-3 border border-slate-300 text-center font-bold text-slate-900 whitespace-nowrap">{{ $aVal }} org</td>
                            <td class="py-2.5 px-3 border border-slate-300 text-right font-bold text-slate-800 whitespace-nowrap">{{ $aPct }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 font-bold text-slate-900 border-t-2 border-slate-300 text-xs">
                            <td colspan="3" class="py-2.5 px-3 border border-slate-300 uppercase tracking-wider text-[11px]">Total Masuk Evaluasi</td>
                            <td class="py-2.5 px-3 border border-slate-300 text-center font-black text-slate-900">{{ $adminStats['total_dinilai'] }} org</td>
                            <td class="py-2.5 px-3 border border-slate-300 text-right font-black text-slate-900">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>

        <!-- Footer -->
        <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <span>Total target perusahaan: <strong>{{ $adminStats['total_karyawan'] }}</strong> Karyawan</span>
            <a href="{{ route('admin.targetKuota') }}" class="font-bold text-[#92302e] hover:underline">
                Aturan Kuota &rarr;
            </a>
        </div>
    </div>

</div>

<!-- Chart.js Scripts for Admin Dashboard -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Bar Chart: Aktivitas Penilaian (Aktivitas per Divisi)
    const ctxAktivitas = document.getElementById('adminAktivitasChart');
    if (ctxAktivitas) {
        new Chart(ctxAktivitas, {
            type: 'bar',
            data: {
                labels: @json(array_column($aktivitasDivisi, 'kode')),
                datasets: [
                    {
                        label: 'Target',
                        data: @json(array_column($aktivitasDivisi, 'target')),
                        backgroundColor: '#f87171',
                        borderRadius: 0,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    },
                    {
                        label: 'Sudah Dinilai',
                        data: @json(array_column($aktivitasDivisi, 'dinilai')),
                        backgroundColor: '#60a5fa',
                        borderRadius: 0,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': ' + context.raw + ' orang';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: 'bold' }, color: '#475569' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { size: 10 }, color: '#94a3b8' }
                    }
                }
            }
        });
    }

    // 2. Donut Chart 1: Status Realisasi (Sudah Dinilai vs Belum Dinilai)
    const ctxStatus = document.getElementById('adminStatusDonutChart');
    if (ctxStatus) {
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Sudah Dinilai', 'Belum Dinilai'],
                datasets: [{
                    data: [{{ $adminStats['total_dinilai'] }}, {{ $adminStats['total_belum'] }}],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // 3. Donut Chart 2: Total Penilaian Grade S, AS, A, B+, B, C, K
    const ctxDonut = document.getElementById('adminTotalPenilaianChart');
    if (ctxDonut) {
        const donutData = [
            {{ $totalPenilaianCompany['S'] ?? 0 }},
            {{ $totalPenilaianCompany['AS'] ?? 0 }},
            {{ $totalPenilaianCompany['A'] ?? 0 }},
            {{ $totalPenilaianCompany['B+'] ?? 0 }},
            {{ $totalPenilaianCompany['B'] ?? 0 }},
            {{ $totalPenilaianCompany['C'] ?? 0 }},
            {{ $totalPenilaianCompany['K'] ?? 0 }}
        ];
        const hasData = donutData.reduce((a, b) => a + b, 0) > 0;

        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['S (Sangat Baik)', 'AS (Amat Baik)', 'A (Baik)', 'B+ (Baik / Cukup+)', 'B (Cukup)', 'C (Kurang)', 'K (Kurang Sekali)'],
                datasets: [{
                    data: hasData ? donutData : [1, 1, 1, 1, 1, 1, 1],
                    backgroundColor: hasData 
                        ? ['#10b981', '#14b8a6', '#2563eb', '#6366f1', '#eab308', '#f97316', '#ef4444']
                        : ['#e2e8f0', '#cbd5e1', '#94a3b8', '#cbd5e1', '#64748b', '#94a3b8', '#475569'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
