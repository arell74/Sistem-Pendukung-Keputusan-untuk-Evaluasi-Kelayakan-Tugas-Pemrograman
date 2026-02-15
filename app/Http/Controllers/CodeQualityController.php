<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class CodeQualityController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function gradeSubmission(Request $request)
    {
        // validasi input
        $request->validate([
            'test_cases' => 'required|numeric|min:0|max:100',
            'clean_code' => 'required|in:ya,tidak',
            'on_time'    => 'required|in:ya,tidak'
        ]);

        // syarat
        $test_cases = (int) $request->input('test_cases');
        
        $P = $test_cases > 80;
        $Q = $request->input('clean_code') === 'ya';
        $R = $request->input('on_time') === 'ya';

        // data untuk ditampilkan di breakdown
        $breakdown = [
            [
                'label' => 'P (Test Case > 80%)',
                'pass'  => $P
            ],
            [
                'label' => 'Q (Kode Rapi)',
                'pass'  => $Q
            ],
            [
                'label' => 'R (Tepat Waktu)',
                'pass'  => $R
            ],
        ];

        // logika Keputusan
        if (!$P) {
            // Gagal/Remedial (D): ¬P
            $status      = 'Gagal / Remedial (D)';
            $color       = 'text-[#DC2626]';
            $description = 'Jumlah test case yang lolos tidak memenuhi syarat utama. Kode dianggap salah.';

        } elseif ($P && $Q && $R) {
            // Nilai Sempurna (A): P ∧ Q ∧ R
            $status      = 'Nilai Sempurna (A)';
            $color       = 'text-[#16A34A]';
            $description = 'Lolos banyak tes, kode rapi, dan submit tepat waktu. Kerja bagus!';

        } else { 
            /* Ini mencakup P ∧ ¬(Q ∧ R)
             Nilai Cukup/Review Manual (B)
            */
            $status      = 'Nilai Cukup / Review Manual (B)';
            $color       = 'text-[#CA8A04]';
            $description = 'Lolos syarat utama, namun kode perlu direview manual karena tidak rapi atau terlambat.';
        }

        // simpan hasil ke session dan redirect
        Session::put('status',        $status);
        Session::put('color',         $color);
        Session::put('description',   $description);
        Session::put('breakdown',     $breakdown);
        return Redirect::back();
    }

    public function resetGrade()
    {
        Session::forget(['status', 'color', 'description', 'breakdown']);
        return Redirect::to('/');
    }
}