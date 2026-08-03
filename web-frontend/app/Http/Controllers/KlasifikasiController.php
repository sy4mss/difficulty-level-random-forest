<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class KlasifikasiController extends Controller
{
    // Memproses unggahan file CSV
    public function proses(Request $request)
    {
        // 1. Validasi Input File
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv,txt|max:10000',
        ]);

        try {
            $file = $request->file('file_excel');

            // 2. Data Hand-off: Kirim file mentah ke endpoint Python FastAPI
            $response = Http::attach(
                'file',
                file_get_contents($file),
                $file->getClientOriginalName()
            )->post('http://127.0.0.1:8000/klasifikasi');

            // Jika komunikasi dengan Python berhasil
            if ($response->successful()) {
                $hasilJson = $response->json();

                // Cek jika ada error dari Python
                if (isset($hasilJson['error'])) {
                    return back()->with('error', $hasilJson['error']);
                }

                // 3. Data Persistence: Simpan hasil pemisahan & analisis ML ke Database
                DB::beginTransaction();
                try {
                    // Menyimpan ke Tabel Soal
                    foreach ($hasilJson['data_soal'] as $soal) {
                        DB::table('soal')->updateOrInsert(
                            ['id_soal' => $soal['id_soal']],
                            ['kunci_jawaban' => $soal['kunci_jawaban']]
                        );
                    }

                    // Menyimpan ke Tabel Siswa
                    foreach ($hasilJson['data_siswa'] as $siswa) {
                        DB::table('siswa')->updateOrInsert(
                            ['id_siswa' => $siswa['id_siswa']],
                            ['nama' => $siswa['nama'], 'kelas' => $siswa['kelas']]
                        );
                    }

                    // Menyimpan ke Tabel Respons
                    foreach ($hasilJson['data_respons'] as $respons) {
                        DB::table('respons')->updateOrInsert(
                            ['id_siswa' => $respons['id_siswa'], 'id_soal' => $respons['id_soal']],
                            ['pilihan_jawaban' => $respons['pilihan_jawaban']]
                        );
                    }

                    // Menyimpan ke Tabel Fitur_Item (P, D, H) & Hasil_Klasifikasi
                    foreach ($hasilJson['hasil_analisis'] as $analisis) {
                        DB::table('fitur_item')->updateOrInsert(
                            ['id_soal' => $analisis['id_soal']],
                            [
                                'difficulty_index' => $analisis['difficulty_index'],
                                'discrimination_index' => $analisis['discrimination_index'],
                                'entropi' => $analisis['entropi']
                            ]
                        );

                        DB::table('hasil_klasifikasi')->updateOrInsert(
                            ['id_soal' => $analisis['id_soal']],
                            ['label_kesulitan' => $analisis['label_kesulitan']]
                        );
                    }

                    // Kunci penyimpanan agar masuk ke database secara permanen
                    DB::commit();
                } catch (\Exception $dbError) {
                    // Batalkan penyimpanan jika terjadi error pada database (mencegah data korup)
                    DB::rollBack();
                    return back()->with('error', 'Gagal menyimpan ke database: ' . $dbError->getMessage());
                }

                // 4. Kirim hasil analisis dan metrik evaluasi ke View (Frontend)
                $hasil = $hasilJson['hasil_analisis'];
                $metrik = $hasilJson['metrik_evaluasi']; // Menangkap Accuracy, Precision, Recall, F1-Score

                return view('pages/klasifikasi', compact('hasil', 'metrik'))
                    ->with('success', 'File berhasil diproses. Model semakin cerdas dan data sukses tersimpan di Database!');
            }

            return back()->with('error', 'Server Python memberikan respon error atau tidak aktif.');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke FastAPI gagal: ' . $e->getMessage());
        }
    }
}
