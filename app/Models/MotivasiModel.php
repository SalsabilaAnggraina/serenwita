<?php

namespace App\Models;
use CodeIgniter\Model;

class MotivasiModel extends Model
{
    protected $table = 'motivasi';
    protected $primaryKey = 'ID_MOTIVASI';
    protected $allowedFields = ['ID_ADMIN', 'TANGGAL_WAKTU', 'ISI'];

    public function getDailyQuote()
    {
        $session = session();
        $today = date('Y-m-d');

        // kalau sudah ada motivasi untuk hari ini di session, pakai itu
        if ($session->has('daily_quote') && $session->get('daily_quote_date') === $today) {
            return $session->get('daily_quote');
        }

        // kalau belum, ambil kutipan baru dari database
        $result = $this->orderBy('RAND()')->first();

        if ($result) {
            $quote = $result['ISI'];
            // simpan di session
            $session->set('daily_quote', $quote);
            $session->set('daily_quote_date', $today);
            return $quote;
        }

        // kalau database kosong
        return 'Hari ini adalah awal baru untuk kamu 🌸';
    }
}
