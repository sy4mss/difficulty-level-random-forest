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
            'file_excel' => 'required|mimes:xlsx,xls,csv,txt|max:10000',
            'mapel' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        try{
            $file = $request->file('file_excel');
            $mapel = $request->input('mapel');
            $semester = $request->input('semester');
            $tahun_ajaran = $request->input('tahun_ajaran');

            $response = Http::attach(
                'file',
                file_get_contents($file),
                $file->getClientOriginalName()
            )->post('http://127.0.0.1:8000/file-upload', [
                'mapel' => $mapel,
                'semester' => $semester,
                'tahun_ajaran' => $tahun_ajaran
            ]);

            if($response->successful()){
                $hasilJson = $response->json();

                if(isset($hasilJson['error'])){
                    return back()->with('Format File Tidak Sesuai', $hasilJson['error']);
                }
            
                DB::beginTransaction();
                try {
                    foreach ($hasilJson['data_soal'] as $soal) {
                        DB::table('soal')->updateOrInsert(
                            ['id_soal' => $soal['id_soal']],
                            [
                                'kunci_jawaban' => $soal['kunci_jawaban'],
                                'mapel' => $soal['mapel']
                            ]
                        );
                    }
                    foreach ($hasilJson['data_siswa'] as $siswa) {
                        DB::table('siswa')->updateOrInsert(
                            ['id_siswa' => $siswa['id_siswa']],
                            [
                                'nama' => $siswa['nama'],
                                'kelas' => $siswa['kelas']
                            ]
                        );
                    }
                    foreach ($hasilJson['data_respons'] as $response) {
                        DB::table('respons')->updateOrInsert(
                            ['id_siswa' => $response['id_siswa'], 'id_soal' => $response['id_soal']],
                            [
                                'jawaban' => $response['jawaban'],
                                'pilihan_jawaban' => $response['pilihan_jawaban']
                            ]
                        );
                    }
                    foreach ($hasilJson['fitur_item'] as $fitur_item) {
                        DB::table('fitur_item')->updateOrInsert(
                            ['id_soal' => $fitur_item ['id_soal']],
                            [
                                'difficulty_index' => $fitur_item['difficulty_index'],
                                'discrimination_index' => $fitur_item['discrimination_index'],
                                'entropi' => $fitur_item['entropi']
                            ]
                        );
                    }
                    foreach ($hasilJson['hasil_klasifikasi'] as $hasil_klasifikasi) {
                        DB::table('hasil_klasifikasi')->updateOrInsert(
                            ['id_soal'=> $hasil_klasifikasi['id_soal']],
                            [
                                'label_kesulitan' => $hasil_klasifikasi['label_kesulitan']
                            ]
                        );
                    }
                    DB::commit();
            }
                catch (\Exception $dbError) { 
                    DB::rollback();
                    return back()->with('error', 'Terjadi kesalahan saat menyimpan data ke database: ' . $dbError->getMessage());
                }
            }
                else {
                    return back()->with('error', 'Gagal mengunggah file ke server Python');
                }
        }
        catch (\Exception $e){
            return back()->with('error', 'Terjadi kesalahan saat mengunggah file: ' . $e->getMessage());
        }
    }
}