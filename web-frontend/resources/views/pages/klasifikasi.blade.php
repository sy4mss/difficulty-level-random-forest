@extends('layouts.default')
@section('content')

    <main class="max-w-5xl mx-auto p-6 mt-6">

        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 mb-8">
            <h1 class="text-2xl font-extrabold mb-6 text-slate-800">Analisis Tingkat Kesulitan Soal <span
                    class="text-blue-600">(Random Forest)</span></h1>

            @if (session('success'))
                <div class="bg-green-100 p-4 mb-6 text-green-700 rounded-lg border border-green-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-100 p-4 mb-6 text-rose-700 rounded-lg border border-rose-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('upload.processUpload') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6 bg-slate-50 p-6 rounded-lg border border-slate-200">
                @csrf

                <div class="w-full">
                    <input type="file" name="file_excel"
                        class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer"
                        required accept=".xlsx, .xls, .csv">
                </div>

                <div class="flex flex-col sm:flex-row gap-4 items-center w-full">
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">

                        <select name="mapel"
                            class="w-full sm:w-48 px-4 py-2.5 bg-white rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-700"
                            required>
                            <option value="" disabled selected>Pilih Mata Pelajaran</option>
                            <option value="Asuhan Keperawatan">Asuhan Keperawatan</option>
                            <option value="Bahasa Arab">Bahasa Arab</option>
                            <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                            <option value="BK (Bimbingan Konseling)">BK (Bimbingan Konseling)</option>
                            <option value="Farmakognosi">Farmakognosi</option>
                            <option value="Farmakologi">Farmakologi</option>
                            <option value="Hematologi">Hematologi</option>
                            <option value="Histologi">Histologi</option>
                            <option value="Ilmu Penyakit">Ilmu Penyakit</option>
                            <option value="Imunoserologi">Imunoserologi</option>
                            <option value="KDM (Kebutuhan Dasar Manusia)">KDM (Kebutuhan Dasar Manusia)</option>
                            <option value="KDTK (Keterampilan Dasar Tindakan Keperawatan)">KDTK (Keterampilan Dasar Tindakan
                                Keperawatan)</option>
                            <option value="Kimia Farmasi">Kimia Farmasi</option>
                            <option value="Kimia Klinik">Kimia Klinik</option>
                            <option value="KWH (Kewirausahaan)">KWH (Kewirausahaan)</option>
                            <option value="Matematika">Matematika</option>
                            <option value="Mikrobiologi">Mikrobiologi</option>
                            <option value="PAI (Pendidikan Agama Islam)">PAI (Pendidikan Agama Islam)</option>
                            <option value="Pelayanan Farmasi">Pelayanan Farmasi</option>
                            <option value="Penjaskes (Pendidikan Jasmani dan Kesehatan)">Penjaskes</option>
                            <option value="Penunjang Diagnostik">Penunjang Diagnostik</option>
                            <option value="PKN (Pendidikan Kewarganegaraan)">PKN (Pendidikan Kewarganegaraan)</option>
                            <option value="Praktik Ilmu Resep">Praktik Ilmu Resep</option>
                        </select>

                        <select name="semester"
                            class="w-full sm:w-48 px-4 py-2.5 bg-white rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-colors text-slate-700"
                            required>
                            <option value="" disabled selected>Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>

                        <select name="tahun_ajaran" id="tahun_ajaran"
                            class="w-full sm:w-48 px-4 py-2.5 bg-white rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-colors text-slate-700"
                            required>
                            <option value="" disabled selected>Pilih Tahun Ajaran</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full sm:w-auto sm:ml-auto bg-blue-600 text-white px-6 py-2.5 rounded-md font-semibold hover:bg-blue-700 transition-colors shadow-sm whitespace-nowrap">
                        Proses Data
                    </button>
                </div>
            </form>
        </div>

        @if (isset($hasil) && count($hasil) > 0)
            <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-slate-800">Hasil Analisis Model</h2>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Total:
                        {{ count($hasil) }} Soal</span>
                </div>

                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-700 border-b border-slate-200">
                                <th class="p-4 text-sm font-semibold uppercase tracking-wider text-center w-24">ID Soal</th>
                                <th class="p-4 text-sm font-semibold uppercase tracking-wider text-center">Tingkat Kebenaran
                                </th>
                                <th class="p-4 text-sm font-semibold uppercase tracking-wider text-center w-48">Prediksi
                                    Kesulitan</th>
                            </tr>
                        </thead>
                        <td class="divide-y divide-slate-200">
                            @foreach ($hasil as $res)
                                <tr class="hover:bg-slate-50 transition-colors text-center">
                                    <td class="p-4 text-slate-800 font-medium border-r border-slate-100">
                                        {{ $res['id_soal'] }}</td>
                                    <td class="p-4 text-slate-600 border-r border-slate-100">{{ $res['persentase_benar'] }}%
                                    </td>
                                    <td class="p-4">
                                        @if ($res['prediksi_kesulitan'] == 'Sulit')
                                            <span
                                                class="bg-rose-100 text-rose-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide">SULIT</span>
                                        @elseif($res['prediksi_kesulitan'] == 'Sedang')
                                            <span
                                                class="bg-amber-100 text-amber-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide">SEDANG</span>
                                        @else
                                            <span
                                                class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide">MUDAH</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </td>
                    </table>
                </div>
            </div>
        @else
            @if (isset($hasil))
                <div class="mt-8 p-5 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3 text-amber-800">
                    <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <div>
                        <h3 class="font-bold">Data Tidak Valid</h3>
                        <p class="text-sm mt-1">Data berhasil diproses, namun tidak ada kolom soal yang terdeteksi sebagai
                            angka. Pastikan format file Excel sudah benar.</p>
                    </div>
                </div>
            @endif
        @endif

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const selectTahun = document.getElementById("tahun_ajaran");
                const tahunSekarang = new Date().getFullYear(); // Mendapatkan tahun saat ini secara dinamis

                // Mengatur rentang tahun: 2 tahun ke belakang dan 2 tahun ke depan
                const tahunMulai = tahunSekarang - 2;
                const tahunSelesai = tahunSekarang + 2;

                for (let i = tahunMulai; i <= tahunSelesai; i++) {
                    const tahunBerikutnya = i + 1;
                    const formatTahun = `${i}/${tahunBerikutnya}`; // Format: 2025/2026

                    const opsi = document.createElement("option");
                    opsi.value = formatTahun;
                    opsi.textContent = formatTahun;

                    // Opsional: Otomatis memilih tahun ajaran berjalan saat ini
                    // Jika sekarang Mei 2026, maka otomatis memilih "2025/2026" atau "2026/2027" sesuai kebutuhan

                    selectTahun.appendChild(opsi);
                }
            });
        </script>
    </main>
@endsection
