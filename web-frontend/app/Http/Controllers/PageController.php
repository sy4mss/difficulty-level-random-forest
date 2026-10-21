<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard()
    {
        // 1. Statistik Populasi Utama
        $totalSoal    = DB::table('soal')->count();
        $totalSiswa   = DB::table('siswa')->count();
        $totalMapel   = DB::table('soal')->distinct()->count('mapel');
        $totalRespons = DB::table('respons')->count();

        // 2. Distribusi Hasil Klasifikasi Random Forest
        $countMudah  = DB::table('hasil_klasifikasi')->where('label_kesulitan', 'Mudah')->count();
        $countSedang = DB::table('hasil_klasifikasi')->where('label_kesulitan', 'Sedang')->count();
        $countSulit  = DB::table('hasil_klasifikasi')->where('label_kesulitan', 'Sulit')->count();

        // Hitung Persentase Kategori (%)
        $pctMudah  = $totalSoal > 0 ? round(($countMudah / $totalSoal) * 100, 1) : 0;
        $pctSedang = $totalSoal > 0 ? round(($countSedang / $totalSoal) * 100, 1) : 0;
        $pctSulit  = $totalSoal > 0 ? round(($countSulit / $totalSoal) * 100, 1) : 0;

        // 3. Rata-Rata Fitur Psikometrik (P, D, H)
        // Catatan: Nama kolom di tabel fitur_item adalah 'entropi' (sesuai ERD/Migrasi)
        $avgDifficulty     = DB::table('fitur_item')->avg('difficulty_index') ?? 0;
        $avgDiscrimination = DB::table('fitur_item')->avg('discrimination_index') ?? 0;
        $avgEntropy        = DB::table('fitur_item')->avg('entropy') ?? 0;

        // 4. Sebaran Jumlah Soal per Mata Pelajaran (Diurutkan terbanyak)
        $soalPerMapel = DB::table('soal')
            ->select('mapel', DB::raw('count(*) as total'))
            ->groupBy('mapel')
            ->orderBy('total', 'desc')
            ->get();

        return view('pages.dashboard', compact(
            'totalSoal',
            'totalSiswa',
            'totalMapel',
            'totalRespons',
            'countMudah',
            'countSedang',
            'countSulit',
            'pctMudah',
            'pctSedang',
            'pctSulit',
            'avgDifficulty',
            'avgDiscrimination',
            'avgEntropy',
            'soalPerMapel'
        ));
    }

    public function hasilKlasifikasi(Request $request)
    {
        // 1. Ambil daftar mata pelajaran unik untuk filter
        $daftarMapel = DB::table('soal')->distinct()->pluck('mapel');

        // Default pilih mata pelajaran pertama, fallback ke 'PKN' jika DB masih kosong
        $mapelTerpilih = $request->get('mapel', $daftarMapel->first() ?? 'PKN');

        // 2. Query dengan SELECT spesifik dari masing-masing tabel
        $query = DB::table('soal')
            ->select(
                'soal.id_soal',
                'soal.mapel',
                'soal.kunci_jawaban',
                'fitur_item.difficulty_index',
                'fitur_item.discrimination_index',
                'fitur_item.entropy',
                'hasil_klasifikasi.label_kesulitan'
            )
            ->leftJoin('fitur_item', 'soal.id_soal', '=', 'fitur_item.id_soal')
            ->leftJoin('hasil_klasifikasi', 'soal.id_soal', '=', 'hasil_klasifikasi.id_soal');

        // Filter per mata pelajaran
        if ($mapelTerpilih) {
            $query->where('soal.mapel', $mapelTerpilih);
        }

        $dataSoal = $query->get();

        return view('pages.result', compact('daftarMapel', 'mapelTerpilih', 'dataSoal'));
    }

    public function data()
    {
        return view('pages.data');
    }
    public function klasifikasi()
    {
        return view('pages.klasifikasi');
    }
}
