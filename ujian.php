<?php
abstract class User {
    protected $nama;
    protected $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNoHp() {
        return $this->noHp;
    }

    public abstract function getStatus();
}




class Pelanggan extends User {
    private $poin;

    public function __construct($nama, $noHp) {
        parent::__construct($nama, $noHp);
        $this->poin = 0;
    }

    public function getStatus() {
        return "Pelanggan";
    }

    public function getPoin() {
        return $this->poin;
    }

    public function tambahPoin($totalPembayaran) {
        $poinDidapat = floor($totalPembayaran / 10000);
        $this->poin += $poinDidapat;
        return $poinDidapat;
    }
}






class Layanan {
    private $jenis;
    private $tarifPerKm;

    private static $daftarLayanan = [
        
        'GoRide Reguler' => 2500,
        'GoRide Prioritas' => 3000,
        'GoCar' => 4500,
        'GoCar XL' => 6000,
        'GoFood' => 2000
    ];

    public function __construct($jenis) {
        if (isset(self::$daftarLayanan[$jenis])) {
            $this->jenis = $jenis;
            $this->tarifPerKm = self::$daftarLayanan[$jenis];
        } else {
return "Error";
        }
    }

    public function getJenis() {
        return $this->jenis;
    }

    public function getTarifPerKm() {
        return $this->tarifPerKm;
    }

    public static function getDaftarLayanan() {
        return self::$daftarLayanan;
    }
}





class Voucher {
    private $kodeVoucher;
    private $diskonPersen;
    
    private static $daftarVoucher = [
        'hemat10' => 10,
        'hemat20' => 20,
        'hemat30' => 30
    ];

    public function __construct($kodeVoucher) {
        if (isset(self::$daftarVoucher[$kodeVoucher])) {
            $this->kodeVoucher = $kodeVoucher;
            $this->diskonPersen = self::$daftarVoucher[$kodeVoucher];
        } else {
return "error";
        }
    }

    public function getKodeVoucher() {
        return $this->kodeVoucher;
    }

    public function getDiskonPersen() {
        return $this->diskonPersen;
    }

    public function hitungDiskon($subtotal) {
        return $subtotal * ($this->diskonPersen / 100);
    }
}






abstract class Pembayaran {
    protected $metode;
    
    public function __construct($metode) {
        $this->metode = $metode;
    }
    
    public abstract function getMetode();
    public abstract function getBiayaAdmin();
}
class EWallet extends Pembayaran {
    public function __construct() {
        parent::__construct("EWallet");
    }
    
    public function getMetode() {
        return $this->metode;
    }
    
    public function getBiayaAdmin() {
        return 1000;
    }
}
class TransferBank extends Pembayaran {
    public function __construct() {
        parent::__construct("Transfer Bank");
    }
    
    public function getMetode() {
        return $this->metode;
    }
    
    public function getBiayaAdmin() {
        return 2500;
    }
}
class Cash extends Pembayaran {
    public function __construct() {
        parent::__construct("Cash");
    }
    
    public function getMetode() {
        return $this->metode;
    }
    
    public function getBiayaAdmin() {
        return 0;
    }
}






class Transaksi {
    private static $totalTransaksi = 0;
    private $pelanggan;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;
    private $subtotal;
    private $diskonMember;
    private $diskonVoucher;
    private $biayaAdmin;
    private $total;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;
    
        $this->hitungSubtotal();
        $this->hitungDiskon();
        $this->hitungBiayaAdmin();
        $this->hitungTotal();
        
        $this->pelanggan->tambahPoin($this->total);
        
        self::$totalTransaksi++;
    }

    private function hitungSubtotal() {
        $this->subtotal = $this->jarakTempuh * $this->layanan->getTarifPerKm();
        return $this->subtotal;
    }

   private function hitungDiskon() {
        if ($this->subtotal > 50000) {
                $this ->diskonMember = $this->subtotal * 0.05;
        }
        else{
            $this->diskonMember = 0;
        }
        if ($this-> voucher != null) {
            $this->diskonVoucher = $this->voucher->hitungDiskon($this->subtotal);
        }
        else{
            $this->diskonVoucher = 0;
        }
        return $this->diskonVoucher + $this->diskonVoucher;
   }
    private function hitungBiayaAdmin() {
        $this->biayaAdmin = $this->pembayaran->getBiayaAdmin();
        return $this->biayaAdmin;
    }
 private function hitungTotal() {
        $this->total = $this->subtotal - $this->diskonMember - $this->diskonVoucher + $this->biayaAdmin;
        return $this->total;
    }
    public function getSubtotal() {
        return $this->subtotal;
    }
    public function getDiskonMember() {
        return $this->diskonMember;
    }
    public function getDiskonVoucher() {
        return $this->diskonVoucher;
    }

    public function getBiayaAdmin() {
        return $this->biayaAdmin;
    }

    public function getTotal() {
        return $this->total;
    }

    public static function getTotalTransaksi() {
        return self::$totalTransaksi;
    }

    public function getDetailTransaksi() {
        return [
            'pelanggan' => $this->pelanggan->getNama(),
            'status' => $this->pelanggan->getStatus(),
            'no_hp' => $this->pelanggan->getNoHp(),
            'poin' => $this->pelanggan->getPoin(),
            'layanan' => $this->layanan->getJenis(),
            'jarak' => $this->jarakTempuh . ' km',
            'metode_pembayaran' => $this->pembayaran->getMetode(),
            'voucher' => $this->voucher ? $this->voucher->getKodeVoucher() : 'Tidak pakai',
            'subtotal' => 'Rp ' . number_format($this->subtotal, 0, ',', '.'),
            'diskon_member' => 'Rp ' . number_format($this->diskonMember, 0, ',', '.'),
            'diskon_voucher' => 'Rp ' . number_format($this->diskonVoucher, 0, ',', '.'),
            'biaya_admin' => 'Rp ' . number_format($this->biayaAdmin, 0, ',', '.'),
            'total' => 'Rp ' . number_format($this->total, 0, ',', '.')
        ];
    }
}
function validasiInput($nama, $noHp, $jarak) {
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = "Nama tidak boleh kosong";
    }
    
    if (strlen($noHp) < 10) {
        $errors[] = "Nomor HP minimal 10 digit";
    }
    
    if ($jarak <= 0) {
        $errors[] = "Jarak harus lebih dari 0 km";
    }
    
    return $errors;
}
?>