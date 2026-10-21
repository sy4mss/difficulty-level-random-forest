<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


class UploadController extends Controller
{
    public function processUpload(Request $request)
    {

        $request->validate([
            'file_excel' => 'required|extensions:xlsx,xls,csv,txt|max:100000',
            'mapel' => 'required|string|max:100',
            'semester' => 'required|string|max:100',
            'tahun_ajaran' => 'required|string|max:100',
        ]);

        try {
            $file = $request->file('file_excel');
            $mapel = $request->input('mapel');
            $semester = $request->input('semester');
            $tahun_ajaran = $request->input('tahun_ajaran');

            $response = Http::attach(
                'file',
                fopen($file->getRealPath(), 'r'),
                $file->getClientOriginalName()
            )->post('http://127.0.0.1:8000/file-upload', [
                'mapel' => $mapel,
                'semester' => $semester,
                'tahun_ajaran' => $tahun_ajaran
            ]);

            if ($response->successful()) {
                $hasilJson = $response->json();
                if (isset($hasilJson['error'])) {
                    return back()->with('Format File Tidak Sesuai', $hasilJson['error']);
                }

                DB::beginTransaction();
                try {
                    foreach ($hasilJson['data_soal'] as $data_soal) {
                        DB::table('soal')->updateOrInsert(
                            ['id_soal' => $data_soal['id_soal']],
                            [
                                'kunci_jawaban' => $data_soal['kunci_jawaban'],
                                'mapel' => $data_soal['mapel'],
                                'kelas' => $data_soal['kelas'],
                                'semester' => $data_soal['semester'],
                                'tahun_ajaran' =>$data_soal['tahun_ajaran'],
                                'kunci_jawaban' => $data_soal['kunci_jawaban'],
                                'total_benar' => $data_soal['total_benar'],
                                'jumlah_siswa' => $data_soal['jumlah_siswa'],
                                'total_a' => $data_soal['total_a'],
                                'total_b' => $data_soal['total_b'],
                                'total_c' => $data_soal['total_c'],
                                'total_d' => $data_soal['total_d'],
                                'total_e' => $data_soal['total_e']
                            ]
                        );
                    }
                    foreach ($hasilJson['data_siswa'] as $data_siswa) {
                        DB::table('siswa')->updateOrInsert(
                            ['id_siswa' => $data_siswa['id_siswa']],
                            [
                                'nama' => $data_siswa['nama'],
                                'kelas' => $data_siswa['kelas']
                            ]
                        );
                    }
                    foreach ($hasilJson['data_respons'] as $data_respons) {
                        DB::table('respons')->updateOrInsert(
                            ['id_respons' => $data_respons['id_respons']],
                            [
                                'id_siswa' => $data_respons['id_siswa'],
                                'id_soal' => $data_respons['id_soal'],
                                'pilihan_jawaban' => $data_respons['pilihan_jawaban']
                            ]
                        );
                    }
                    foreach($hasilJson['data_nilai_siswa'] as $data_nilai_siswa){
                        DB::table('nilai')->updateOrInsert(
                            ['id_nilai' => $data_nilai_siswa['id_nilai']], [
                                'id_siswa' => $data_nilai_siswa['id_siswa'],
                                'nama' => $data_nilai_siswa['nama'],
                                'kelas' => $data_nilai_siswa['kelas'],
                                'mapel' => $data_nilai_siswa['mapel'],
                                'semester' => $data_nilai_siswa['semester'],
                                'tahun' => $data_nilai_siswa['tahun'],
                                'total_skor' => $data_nilai_siswa['total_skor']
                            ]
                        );
                    }
                    foreach ($hasilJson['data_fitur_item'] as $data_fitur_item) {
                        DB::table('fitur_item')->updateOrInsert(
                            ['id_soal' => $data_fitur_item ['id_soal']],
                            [
                                'difficulty_index' => $data_fitur_item['difficulty_index'],
                                'discrimination_index' => $data_fitur_item['discrimination_index'],
                                'entropy' => $data_fitur_item['entropy'],
                                'ground_truth' => $data_fitur_item['ground_truth']
                            ]
                        );
                    }
                    
                    foreach ($hasilJson['data_hasil_klasifikasi'] as $hasil_klasifikasi) {
                        DB::table('hasil_klasifikasi')->updateOrInsert(
                            ['id_soal'=> $hasil_klasifikasi['id_soal']],
                            [
                                'label_kesulitan' => $hasil_klasifikasi['label_kesulitan']
                            ]
                        );
                    }
                    DB::commit();
                } catch (\Exception $dbError) {
                    DB::rollback();
                    return back()->with('error', 'Terjadi kesalahan saat menyimpan data ke database: ' . $dbError->getMessage());
                }
            
            return back()->with('success','Data Berhasil Diupload');
                } else {
                return back()->with('error', 'Gagal mengunggah file ke server Python');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengunggah file: ' . $e->getMessage());
        }
    }
}
