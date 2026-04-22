<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan halaman utama
     */
    public function index()
    {
        return view('mahasiswa.index');
    }

    /**
     * Ambil data mahasiswa dari file JSON dan kembalikan sebagai JSON response
     * Endpoint ini dipanggil oleh AJAX dari halaman utama
     */
    public function getData()
    {
        try {
            // Baca file JSON dari storage/app/mahasiswa.json
            $jsonPath = storage_path('app/mahasiswa.json');

            if (!file_exists($jsonPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File data mahasiswa tidak ditemukan.'
                ], 404);
            }

            $jsonContent = file_get_contents($jsonPath);
            $mahasiswa   = json_decode($jsonContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format JSON tidak valid.'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'data'    => $mahasiswa,
                'total'   => count($mahasiswa)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
