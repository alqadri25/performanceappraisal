<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tolong Lakukan Refresh Ulang - Performance Appraisal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="max-w-md w-full bg-white border-2 border-[#92302e] shadow-xl p-6 text-center">
        <div class="w-14 h-14 mx-auto mb-4 bg-rose-50 border-2 border-[#92302e] flex items-center justify-center text-[#92302e]">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </div>
        <h1 class="text-lg font-black tracking-wide text-[#92302e] uppercase">
            {{ $title ?? 'TOLONG LAKUKAN REFRESH ULANG' }}
        </h1>
        <p class="text-sm text-slate-600 font-medium mt-2 leading-relaxed">
            {{ $message ?? 'Terjadi gangguan sementara saat memuat halaman atau menghubungkan ke server. Data Anda tetap aman, silakan tekan tombol di bawah ini.' }}
        </p>
        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-2.5">
            <button type="button"
                    onclick="window.location.reload();"
                    class="w-full sm:w-auto px-5 py-2.5 bg-[#92302e] hover:bg-[#7a2523] text-white text-xs font-black uppercase tracking-wider shadow-sm cursor-pointer transition">
                REFRESH ULANG
            </button>
            <a href="{{ url('/dashboard') }}"
               class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 text-xs font-bold uppercase tracking-wider transition">
                Ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>
