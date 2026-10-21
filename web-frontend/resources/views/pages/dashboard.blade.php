@extends('layouts.default')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500">Ringkasan Statistik Evaluasi Soal Ujian berbasis Random Forest</p>
    </div>

    <!-- 1. Statistik Populasi Utama (4 Card Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Soal -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Soal</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalSoal) }}</h3>
                <p class="text-xs text-slate-400 mt-1">Butir soal terdaftar</p>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Siswa</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalSiswa) }}</h3>
                <p class="text-xs text-slate-400 mt-1">Siswa berpartisipasi</p>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>

        <!-- Total Mapel -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Pelajaran</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalMapel }}</h3>
                <p class="text-xs text-slate-400 mt-1">Mapel teranalisis</p>
            </div>
            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
        </div>

        <!-- Total Respons -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Respons</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalRespons) }}</h3>
                <p class="text-xs text-slate-400 mt-1">Jawaban terkumpul</p>
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
        </div>
    </div>

    <!-- 2. Section Grafik Distribusi & Psikometrik -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Distribusi Klasifikasi Random Forest (2 Kolom) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3">Distribusi Klasifikasi Random Forest</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Card Mudah -->
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                    <p class="text-xs font-medium text-emerald-600">Kategori Mudah</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $pctMudah }}%</p>
                    <p class="text-xs text-emerald-600 mt-0.5">{{ $countMudah }} Soal</p>
                </div>

                <!-- Card Sedang -->
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">
                    <p class="text-xs font-medium text-amber-600">Kategori Sedang</p>
                    <p class="text-2xl font-bold text-amber-700 mt-1">{{ $pctSedang }}%</p>
                    <p class="text-xs text-amber-600 mt-0.5">{{ $countSedang }} Soal</p>
                </div>

                <!-- Card Sulit -->
                <div class="p-4 bg-rose-50 rounded-xl border border-rose-100">
                    <p class="text-xs font-medium text-rose-600">Kategori Sulit</p>
                    <p class="text-2xl font-bold text-rose-700 mt-1">{{ $pctSulit }}%</p>
                    <p class="text-xs text-rose-600 mt-0.5">{{ $countSulit }} Soal</p>
                </div>
            </div>
        </div>

        <!-- Rata-Rata Indikator Psikometrik (1 Kolom) -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3">Rata-Rata Fitur Psikometrik</h2>
            
            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs font-medium text-slate-600">Difficulty Index (P)</span>
                    <span class="text-sm font-bold text-slate-800">{{ number_format($avgDifficulty, 2) }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs font-medium text-slate-600">Discrimination Index (D)</span>
                    <span class="text-sm font-bold text-slate-800">{{ number_format($avgDiscrimination, 2) }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs font-medium text-slate-600">Entropy (H)</span>
                    <span class="text-sm font-bold text-slate-800">{{ number_format($avgEntropy, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Tabel Sebaran Jumlah Soal per Mata Pelajaran -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-800">Jumlah Soal per Mata Pelajaran</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-semibold">
                        <th class="py-3 px-4">Mata Pelajaran</th>
                        <th class="py-3 px-4 text-right">Jumlah Soal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-600">
                    @forelse($soalPerMapel as $mapel)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $mapel->mapel }}</td>
                            <td class="py-3 px-4 text-right font-semibold text-slate-800">{{ number_format($mapel->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-6 text-center text-slate-400 italic">
                                Belum ada data soal
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection