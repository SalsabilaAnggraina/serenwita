<?php

namespace App\Controllers;
use App\Models\MotivasiModel;

class Motivasi extends BaseController
{
    public function index()
    {
        $motivasiModel = new MotivasiModel();
        $data['quote'] = $motivasiModel->getDailyQuote();
        return view('motivasi_view', $data);
    }
}
