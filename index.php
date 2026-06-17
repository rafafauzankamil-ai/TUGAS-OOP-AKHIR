<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Ojek Online Premium</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f0f0f0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistem Ojek Online Premium</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Pelanggan:</label>
                <input type="text" name="nama" required>
            </div>
            
            <div class="form-group">
                <label>Nomor HP:</label>
                <input type="text" name="noHp" required>
            </div>
            
            <div class="form-group">
                <label>Jenis Layanan:</label>
                <select name="layanan" id="layanan" onchange="updateTarif()">
                    <option value="GoRide Reguler">GoRide Reguler - Rp2.500/km</option>
                    <option value="GoRide Prioritas">GoRide Prioritas - Rp3.000/km</option>
                    <option value="GoCar">GoCar - Rp4.500/km</option>
                    <option value="GoCar XL">GoCar XL - Rp6.000/km</option>
                    <option value="GoFood">GoFood - Rp2.000/km</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Jarak Tempuh (km):</label>
                <input type="number" name="jarak" step="0.1" required>
            </div>
            
            <div class="form-group">
                <label>Voucher:</label>
                <select name="voucher">
                    <option value="">Tidak pakai voucher</option>
                    <option value="hemat10">hemat10 (10%)</option>
                    <option value="hemat20">hemat20 (20%)</option>
                    <option value="hemat30">hemat30 (30%)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Metode Pembayaran:</label>
                <select name="pembayaran" required>
                    <option value="ewallet">EWallet (Admin Rp1.000)</option>
                    <option value="transfer">Transfer Bank (Admin Rp2.500)</option>
                    <option value="cash">Cash (Admin Rp0)</option>
                </select>
            </div>
            
            <button type="submit" name="submit">Proses Transaksi</button>
        </form>
        
        <?php
        if (isset($_POST['submit'])) {
            try {
                require_once 'ujian.php';
                
                $nama = $_POST['nama'];
                $noHp = $_POST['noHp'];
                $jarak = floatval($_POST['jarak']);
                $jenisLayanan = $_POST['layanan'];
                $kodeVoucher = $_POST['voucher'];
                $metodePembayaran = $_POST['pembayaran'];
                $errors = validasiInput($nama, $noHp, $jarak);
                
                if (!empty($errors)) {
                    echo '<div class="result error">';
                    foreach ($errors as $error) {
                        echo "<p>$error</p>";
                    }
                    echo '</div>';
                } else {
                    $pelanggan = new Pelanggan($nama, $noHp);
                    $layanan = new Layanan($jenisLayanan);
                    $voucher = null;
                    if (!empty($kodeVoucher)) {
                        $voucher = new Voucher($kodeVoucher);
                    }   
                    switch ($metodePembayaran) {
                        case 'ewallet':
                            $pembayaran = new EWallet();
                            break;
                        case 'transfer':
                            $pembayaran = new TransferBank();
                            break;
                        case 'cash':
                            $pembayaran = new Cash();
                            break;
                        default:
                            throw new Exception("Metode pembayaran tidak valid");
                    }
                    $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $voucher, $jarak);
                    echo '<div class="result">';
                    echo '<h3>Detail Transaksi</h3>';
                    echo '<table>';
                    $detail = $transaksi->getDetailTransaksi();
                    foreach ($detail as $key => $value) {
                        $label = ucwords(str_replace('_', ' ', $key));
                        echo "<tr><td>$label</td><td>$value</td></tr>";
                    }
                    echo '</table>';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="result error">';
                echo "<p>Error: " . $e->getMessage() . "</p>";
                echo '</div>';
            }
        }
        ?>
    </div>
    
    <script>
        function updateTarif() {
            var layanan = document.getElementById('layanan').value;
            var tarif = {
                'GoRide Reguler': 2500,
                'GoRide Prioritas': 3000,
                'GoCar': 4500,
                'GoCar XL': 6000,
                'GoFood': 2000
            };
            console.log('Tarif: Rp ' + tarif[layanan] + '/km');
        }
    </script>
</body>
</html>