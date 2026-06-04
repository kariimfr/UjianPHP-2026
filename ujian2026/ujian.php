<?php

class User
{
    public $nama;
    protected $noHP;

    public function __construct($nama, $noHP)
    {
        $this->nama = $nama;
        $this->noHP = $noHP;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getStatus()
    {
        return "User";
    }
}

class Pelanggan extends User
{
    private $poin = 0;

    public function tambahPoin($jumlah)
    {
        $this->poin += $jumlah;
    }

    public function getPoin()
    {
        return $this->poin;
    }

    public function getStatus()
    {
        return "Pelanggan";
    }
}

class Layanan
{
    public $jenisLayanan;
    public $tarif;

    public function __construct($jenisLayanan)
    {
        $this->jenisLayanan = $jenisLayanan;

        if ($jenisLayanan == "GR") {
            $this->tarif = 2500;
        } elseif ($jenisLayanan == "GP") {
            $this->tarif = 3000;
        } elseif ($jenisLayanan == "Gocar") {
            $this->tarif = 4500;
        } elseif ($jenisLayanan == "GocarXL") {
            $this->tarif = 6000;
        } elseif ($jenisLayanan == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getTarif()
    {
        return $this->tarif;
    }
}

class Voucher
{
    protected $kodeVoucher;

    public function __construct($kodeVoucher)
    {
        $this->kodeVoucher = $kodeVoucher;
    }

    public function getHitungDiskon()
    {
        if ($this->kodeVoucher == "HEMAT10") {
            return 10;
        } elseif ($this->kodeVoucher == "HEMAT20") {
            return 20;
        } elseif ($this->kodeVoucher == "HEMAT30") {
            return 30;
        }

        return 0;
    }
}

class Pembayaran
{

    public function getMetode()
    {
        return "";
    }
}

class EWallet extends Pembayaran
{
    public function getMetode()
    {
        return "EWallet";
    }

    public function biayaAdmin()
    {
        return 1000;
    }
}

class TransferBank extends Pembayaran
{
    public function getMetode()
    {
        return "Transfer Bank";
    }

    public function biayaAdmin()
    {
        return 2500;
    }
}

class Cash extends Pembayaran
{
    public function getMetode()
    {
        return "Cash";
    }

    public function biayaAdmin()
    {
        return 0;
    }
}

class Transaksi
{
    private static $totalTransaksi = 0;

    private $pelanggan;
    private $noHP;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;

    public function __construct(
        $pelanggan,
        $noHP,
        $layanan,
        $pembayaran,
        $voucher,
        $jarakTempuh
    ) {

        if (empty($pelanggan->getNama())) {
            echo "Nama tidak boleh kosong";
        }

        if (strlen($noHP) < 10) {
            echo "No HP minimal 10 digit";
            return;
        }


        if ($jarakTempuh <= 0) {
            echo "Jarak harus lebih dari 0 km";
        }

        $this->pelanggan = $pelanggan;
        $this->noHP = $noHP;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function hitungSubTotal()
    {
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskonVoucher()
    {
        return $this->voucher->getHitungDiskon();
    }

    public function hitungTotal()
    {
        $subtotal = $this->hitungSubTotal();
        $diskonVoucher = $subtotal * ($this->hitungDiskonVoucher() / 100);

        return $subtotal - $diskonVoucher;
    }

    public static function getTotalTransaksi()
    {
        return self::$totalTransaksi;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Layanan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #59cde9, #2848aa);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 132px;
            right: 132px;

            background: white;
            height: 60px;
            display: flex;
            align-items: center;
            padding-left: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .text {
            margin-left: 10px;
            font-weight: bold;
            display: inline;
        }

        .huruf-g {
            color: #59cde9;
            display: inline;
            font-weight: bold;
            font-size: 25px;
        }

        .promo-container {
            display: flex;
            justify-content: flex-end;
            padding-right: 132px;
            margin-top: 100px;
            width: 100%;
            position: relative;
            top: 37px;
            transition: transform 0.3s ease;
        }

        .promo-container:hover {
            transform: translateY(-5px);
        }

        .promo-card {
            width: 530px;
            padding: 30px;
            background: #23a1f5;
            color: white;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-left: 5px solid #86c4ee;
        }

        .metode-pembayaran-card {
            position: relative;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-left: 5px solid #23a1f5;
            margin-left: auto;
            margin-right: 135px;
            width: 525px;
            max-width: 90%;
            margin-top: 70px;
            transition: transform 0.3s ease;
        }

        .metode-pembayaran-card:hover {
            transform: translateY(-5px);
        }

        .payment-options-card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            color: #2c3e50;
        }

        .biaya-admin {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .admin-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            flex: 1;
            border: 1px solid #e2e8f0;
        }

        .admin-card h3 {
            font-size: 16px;
            margin: 5px 0;
        }

        .admin-card p {
            font-size: 14px;
            color: #718096;
            margin: 0;
        }

        .profil-card {
            background: linear-gradient(rgba(255, 255, 255, 0.50), rgba(255, 255, 255, 0.50)),
                url('kariim.png');
            background-size: cover;
            background-position: center;
            padding: 5px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            margin-left: auto;
            margin-right: 405px;
            display: flex;
            align-items: center;
            flex-direction: column;
            gap: 5px;
            width: 250px;
            max-width: 90%;
            margin-top: 30px;
            position: relative;
            transition: transform 0.3s ease;
        }

        .profil-card:hover {
            transform: translateY(-5px);
        }

        .profil-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
        }

        .profil-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #23a1f5;
        }

        .profil-content {
            flex: 1;
        }

        .owner-badge {
            display: inline-block;
            background: #23a1f5;
            color: white;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
            margin: 5px 0;
        }

        .profil-info h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 22px;
        }

        .profil-info p {
            margin: 5px 0 0;
            color: #000000;
            font-size: 14px;
            line-height: 1.4;
        }

        .profil-actions {
            margin-top: 20px;
            width: 100%;
        }

        .btn-chat {
            width: 85%;
            padding: 9px;
            bottom: 10px;
            align-items: center;
            display: block;
            margin: auto;
            border: none;
            border-radius: 12px;
            background: #2c3e50;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-chat:hover {
            background: #1a252f;
        }

        .promo-inner-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 10px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 235px;
            margin-left: auto;
            margin-right: 135px;
            margin-top: -319px;
            position: relative;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .promo-inner-card:hover {
            transform: translateY(-5px);
        }

        .promo-inner-card h3 {
            margin: 0 0 10px 0;
            color: #23a1f5;
            font-size: 18px;
        }

        .promo-inner-card p {
            margin: 0;
            color: #555;
            font-size: 14px;
        }


        /* // card dua // */

        .promo-inner-card2 {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 235px;
            margin-left: auto;
            margin-right: 135px;
            margin-top: 39px;
            position: relative;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .promo-inner-card2:hover {
            transform: translateY(-5px);
        }

        .promo-inner-card2 h3 {
            margin: 0 0 10px 0;
            color: #23a1f5;
            font-size: 18px;
        }

        .promo-inner-card2 p {
            margin: 0;
            color: #555;
            font-size: 14px;
        }

        .container {
            width: 550px;
            max-width: 90%;
            margin: -80px 135px;
            margin-top: 5px;
            position: absolute;
            top: 136px;
            left: -3px;
            padding: 23px;
            height: auto;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #4a5568;
        }

        input,
        select {
            width: 100%;
            height: 40px;
            padding: 0 15px;
            border: 1.5px solid #cbd5e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #23a1f5;
            box-shadow: 0 0 0 3px rgba(35, 161, 245, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: linear-gradient(135deg, #23a1f5, #0183da);
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(35, 161, 245, 0.4);
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.5);
            border-left: 6px solid #23a1f5;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>

</head>

<body>

    <nav class="navbar">
        <img src="ojeg1.png" alt="Logo" class="logo">
        <p class="text">OJE</p>
        <p class="huruf-g">G</p>
    </nav>

    <div class="promo-container">
        <div class="promo-card">
            <h3>Pesan Ojek Gercep</h3>
            <p>Kalo masih bisa megang hp kenapa harus beranjak</p>
        </div>
    </div>

    <div class="metode-pembayaran-card">
        <h3>Pilihan Pembayaran</h3>
        <div class="biaya-admin">
            <div class="admin-card">
                <h3>EWallet</h3>
                <p>Admin Rp1.000</p>
            </div>
            <div class="admin-card">
                <h3>Transfer Bank</h3>
                <p>Admin Rp2.500</p>
            </div>
            <div class="admin-card">
                <h3>Cash</h3>
                <p>Tidak ada</p>
            </div>
        </div>
    </div>

    <div class="profil-card">
        <div class="profil-header">
            <img src="kariim.png" alt="Foto Profil" class="profil-img">
            <div class="profil-info">
                <h3>Kariim Faidlurrahman</h3>
                <span class="owner-badge">👑 Owner & Developer</span>
                <p>Berkarya dengan perkembangan tehknologi.</p>
            </div>
        </div>
        <div class="profil-actions">
            <button class="btn-chat">Hubungi Saya</button>
        </div>
    </div>

    <div class="promo-inner-card">
        <h3>Kenapa Harus Ojek Gercep?</h3>
        <p>Harga transparan, diriver berpengalaman, dan layanan 24/7</p>
    </div>

    <div class="promo-inner-card2">
        <h3>Berita Terkini</h3>
        <p>Dapatkan diskon khusus untuk pengguna baru di setiap transaksi pertama.</p>
    </div>

    <div class="container">

        <h2>Form Pemesanan Layanan</h2>

        <form method="POST">

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="nohp" required>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="layanan" required>
                    <option value="GR">GR</option>
                    <option value="GP">GP</option>
                    <option value="Gocar">Gocar</option>
                    <option value="GocarXL">GocarXL</option>
                    <option value="GoFood">GoFood</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kode Voucher</label>
                <select name="voucher">
                    <option value="">Tanpa Voucher</option>
                    <option value="HEMAT10">HEMAT10</option>
                    <option value="HEMAT20">HEMAT20</option>
                    <option value="HEMAT30">HEMAT30</option>
                </select>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="saldo">
                    <option value="EWallet">EWallet</option>
                    <option value="TransferBank">Transfer Bank</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jarak Tempuh (Km)</label>
                <input type="number" step="0.1" name="jarak" required>
            </div>

            <button type="submit" name="proses">Proses Transaksi</button>

        </form>


        <?php



        if (isset($_POST['proses'])) {

            $nama = $_POST['nama'];
            $nohp = $_POST['nohp'];
            $jenisLayanan = $_POST['layanan'];
            $kodeVoucher = $_POST['voucher'];
            $metodePembayaran = $_POST['saldo'];
            $jarak = (float)$_POST['jarak'];

            $pelanggan = new Pelanggan($nama, $nohp);
            $layanan = new Layanan($jenisLayanan);
            $voucher = new Voucher($kodeVoucher);

            if ($metodePembayaran == "EWallet") {
                $pembayaran = new EWallet();
            } elseif ($metodePembayaran == "TransferBank") {
                $pembayaran = new TransferBank();
            } else {
                $pembayaran = new Cash();
            }

            $transaksi = new Transaksi(
                $pelanggan,
                $nohp,
                $layanan,
                $pembayaran,
                $voucher,
                $jarak
            );


            $subtotal = $transaksi->hitungSubTotal();
            $diskon = $voucher->getHitungDiskon();
            $totalBayar = $transaksi->hitungTotal();

            $poin = floor($totalBayar / 10000);
            $pelanggan->tambahPoin($poin);

            echo "<div class='result'>";

            echo "<h3>Hasil Transaksi</h3>";
            echo "<p><b>Nama :</b> {$pelanggan->getNama()}</p>";
            echo "<p><b>Status :</b> {$pelanggan->getStatus()}</p>";
            echo "<p><b>No HP :</b> {$nohp}</p>";
            echo "<p><b>Jenis Layanan :</b> {$jenisLayanan}</p>";
            echo "<p><b>Tarif per Km :</b> Rp " . number_format($layanan->getTarif(), 0, ',', '.') . "</p>";
            echo "<p><b>Jarak :</b> {$jarak} Km</p>";
            echo "<p><b>Voucher :</b> " . ($kodeVoucher == "" ? "Tidak Ada" : $kodeVoucher) . "</p>";
            echo "<p><b>Diskon :</b> {$diskon}</p>";
            echo "<p><b>Subtotal :</b> Rp " . number_format($subtotal, 0, ',', '.') . "</p>";
            echo "<p><b>Total Bayar :</b> Rp " . number_format($totalBayar, 0, ',', '.') . "</p>";
            echo "<p><b>Total Poin :</b> {$pelanggan->getPoin()}</p>";
            echo "<p><b>Total Transaksi :</b> " . Transaksi::getTotalTransaksi() . "</p>";
            echo "<p><b>Metode Pembayaran :</b> " . $pembayaran->getMetode() . "</p>";
            echo "<p><b>Biaya Admin :</b> Rp " . number_format($pembayaran->biayaAdmin(), 0, ',', '.') . "</p>";

            echo "</div>";
        }
        ?>
    </div>

</body>

</html>