<?php  
namespace App\Models;  
use CodeIgniter\Model;  

class SerenwitaModel extends Model  
{  
    protected $table = 'curhatan';        // tabel yang dipakai
    protected $primaryKey = 'ID_CURHAT';  // primary key-nya
    protected $allowedFields = ['ID_USER', 'TANGGAL_WAKTU', 'ISI'];  
}