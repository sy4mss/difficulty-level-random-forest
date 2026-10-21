@extends('layouts.default')

@section('content')
<div class="space-y-6">

    <!-- Header & Filter Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Hasil Klasifikasi Soal</h1>
            <p class="text-sm text-slate-500">Daftar indikator psikometrik dan label tingkat kesulitan berbasis Random Forest.</p>
        </div>

        <!-- Form Filter Dropdown Mapel -->
        <form action="{{ route('hasilKlasifikasi') }}" method="GET" class="flex items-center gap-2">
            <label for="mapel" class="text-xs font-semibold text-slate-600 whitespace-nowrap">Pilih Mapel:</label>
            <select name="mapel" id="mapel" onchange="this.form.submit()" class="bg-white border border-slate-300 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                @foreach($daftarMapel as $mapel)
                    <option value="{{ $mapel }}" {{ $mapelTerpilih == $mapel ? 'selected' : '' }}>
                        {{ $mapel }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-700 text-xs uppercase font-semibold">
                        <th class="py-3 px-4">ID Soal</th>
                        <th class="py-3 px-4">Mata Pelajaran</th>
                        <th class="py-3 px-4 text-center">Kunci</th>
                        <th class="py-3 px-4">Difficulty (P)</th>
                        <th class="py-3 px-4">Discrimination (D)</th>
                        <th class="py-3 px-4">Entropy (H)</th>
                        <th class="py-3 px-4 text-center">Hasil Random Forest</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-600">
                    @forelse($dataSoal as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $item->id_soal }}</td>
                            <td class="py-3 px-4">{{ $item->mapel }}</td>
                            <td class="py-3 px-4 text-center font-bold text-slate-700">{{ $item->kunci_jawaban ?? '-' }}</td>
                            <td class="py-3 px-4">{{ number_format($item->difficulty_index ?? 0, 2) }}</td>
                            <td class="py-3 px-4">{{ number_format($item->discrimination_index ?? 0, 2) }}</td>
                            <td class="py-3 px-4">{{ number_format($item->entropy ?? 0, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $label = $item->label_kesulitan ?? 'Belum Diklasifikasi';
                                    $badgeStyle = match($label) {
                                        'Mudah' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'Sedang' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'Sulit' => 'bg-rose-100 text-rose-800 border-rose-300',
                                        default => 'bg-slate-100 text-slate-600 border-slate-300',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $badgeStyle }}">
                                    {{ $label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 italic">
                                Belum ada data hasil klasifikasi untuk mata pelajaran ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection