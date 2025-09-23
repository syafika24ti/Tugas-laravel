<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        $data['name'] = 'Andrew';
        $tanggal_lahir = Carbon::parse('2004-12-07');
        $data['my_age'] = $tanggal_lahir->age;
        $data['hobbies'] = ['Memancing','Main Game','Mendengarkan Musik','Ngoding','Menonton Film'];
        $tgl_wisuda = Carbon::create(2027, 7, 25);
        $data['tgl_harus_wisuda'] = $tgl_wisuda->translatedFormat('d F Y');
        $hari_ini = Carbon::now();
        $data['time_to_study_left'] = $hari_ini->diffInDays($tgl_wisuda);
        $data['current_semester'] = 2;
        if ($data['current_semester'] < 3) {
            $data['semester_message'] = 'Masih Awal, Kejar TAK';
        } else {
            $data['semester_message'] = 'Jangan main-main, kurang-kurangi main game!';
        }
        $data['future_goal'] = 'Be rich';
        return view('profile', $data);
    }
}
