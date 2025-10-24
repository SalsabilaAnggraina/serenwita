<?php  
namespace App\Controllers;  
use App\Models\SerenwitaModel;  

class SerenwitaController extends BaseController  
{
    public function curhat()
    {
        $model = new SerenwitaModel();
        $data['curhat'] = $model->orderBy('TANGGAL_WAKTU', 'DESC')->findAll(); // biar urut dari terbaru
        return view('curhat_view', $data);
    }

    public function tambahCurhat()
    {
        date_default_timezone_set('Asia/Jakarta'); // timezone wib

        $model = new \App\Models\SerenwitaModel();

        $data = [
            'ID_USER' => 1, // sementara hardcoded, bisa diganti kalau nanti ada login
            'ISI' => $this->request->getPost('ISI'),
            'TANGGAL_WAKTU' => date('Y-m-d H:i:s') // waktu saat dikirim
        ];

        $model->insert($data);

        return redirect()->to('/curhat')->with('success', 'Curhatan kamu sudah terkirim 💕');
    }

    public function motivasi()
    {
        $motivasiModel = new \App\Models\MotivasiModel();

        // Ambil semua data motivasi dari database
        $semuaMotivasi = $motivasiModel->findAll();

        // Jika tabel kosong
        if (empty($semuaMotivasi)) {
            $quote = "Belum ada motivasi hari ini 🌷";
        } else {
            // Pilih 1 motivasi berdasarkan tanggal
            $day = date('j');
            $index = $day % count($semuaMotivasi);
            $quote = $semuaMotivasi[$index]['ISI'];
        }

        // Kirim data ke view
        return view('motivasi_view', ['quote' => $quote]);
    }
}