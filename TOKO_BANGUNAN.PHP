<?php $nama_pelanggan = isset($_POST['nama_pelanggan']) ? $_POST['nama_pelanggan'] : '';
$kode_barang = isset($_POST['kode_barang']) ? $_POST['kode_barang'] : '';
$jumlah_beli = isset($_POST['jumlah_beli']) ? intval($_POST['jumlah_beli']) : 0;
$status_pelanggan = isset($_POST['status_pelanggan']) ? $_POST['status_pelanggan'] : 'Biasa';
$harga_satuan = 0;
$nama_barang = '';
$subtotal = 0;
$diskon_jumlah = 0;
$diskon_premium = 0;
$total_diskon = 0;
$total_bayar = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hitung'])) {
    switch ($kode_barang) {
        case "SM":
            $nama_barang = "Semen Tiga Roda"; $harga_satuan = 50000;
            break;
        case "PS":
            $nama_barang = "Pasir Beton"; $harga_satuan = 35000;
            break;
        case "BS":
            $nama_barang = "Besi Ulir 12mm"; $harga_satuan = 75000;
            break;
        case "KR":
            $nama_barang = "Keramik"; $harga_satuan = 30000;
            break;
        case "PG":
            $nama_barang = "Papan Gypsum"; $harga_satuan = 45000;
            break;
        default:
            $nama_barang = ""; $harga_satuan = 0;
    }
    
    $subtotal = $harga_satuan * $jumlah_beli;
    
    if ($jumlah_beli >= 10) 
       {$diskon_jumlah = $subtotal * 0.05;} 
       else {$diskon_jumlah = 0;}
    
    if ($status_pelanggan == "Premium") 
       {$diskon_premium = $subtotal * 0.02;}
        else { $diskon_premium = 0; }

    $total_diskon = $diskon_jumlah + $diskon_premium;
    $total_bayar = $subtotal - $total_diskon;}?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Pemrograman Web 2 - Toko Bahan Bangunan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container"> 
        <h2>Transaksi Toko Bangunan Amelia</h2>
        <h3>Input Data Transaksi</h3>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

            <label for="nama_pelanggan">Nama Pelanggan:</label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="<?php echo isset($nama_pelanggan) ? htmlspecialchars($nama_pelanggan) : 
            ''; ?>" required>
            <label for="kode_barang">Pilih Barang: </label>
            <select id="kode_barang" name="kode_barang" required>
                <option value="">~~~Silahkan Pilih Barang~~~</option>
                <option value="SM" <?php if (isset($kode_barang) && $kode_barang == "SM") echo 'selected'; 
                ?>>Semen Tiga Roda - Rp 50.000</option>
                <option value="PS" <?php if (isset($kode_barang) && $kode_barang == "PS") echo 'selected'; 
                ?>>Pasir Beton - Rp 35.000</option>
                <option value="BS" <?php if (isset($kode_barang) && $kode_barang == "BS") echo 'selected'; 
                ?>>Besi Ulir 12mm - Rp 75.000</option>
                <option value="KR" <?php if (isset($kode_barang) && $kode_barang == "KR") echo 'selected'; 
                ?>>Keramik - Rp 30.000</option>
                <option value="PG" <?php if (isset($kode_barang) && $kode_barang == "PG") echo 'selected'; 
                ?>>Papan Gypsum - Rp 45.000</option>
            </select>

            <label for="jumlah_beli">Jumlah Beli (satuan): <span style="font-style: italic; opacity: 0.7;">*pembelian diatas 10 dapat diskon 5%</span></label>
            <input type="number" id="jumlah_beli" name="jumlah_beli" min="1" value="<?php echo isset($jumlah_beli) ? $jumlah_beli : ''; ?>" required>
            
            <label>Status Pelanggan:</label>
            <input type="radio" id="biasa" name="status_pelanggan" value="Biasa" <?php 
                if (isset($status_pelanggan) && $status_pelanggan == "Biasa") echo 'checked'; ?>>
            <label for="biasa" style="display:inline;">Biasa</label><br>
            <input type="radio" id="premium" name="status_pelanggan" value="Premium" <?php 
                if (isset($status_pelanggan) && $status_pelanggan == "Premium") echo 'checked'; ?>>
            <label for="premium" style="display:inline;">Premium (Diskon Tambahan 2%)</label><br><br>

            <button type="submit" name="hitung">Hitung Total Bayar</button>
        </form>
        <hr>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hitung']) && isset($harga_satuan) && $harga_satuan > 0): ?>
            <h3>Nota Hasil Perhitungan</h3>
            <table cellpadding="10" cellspacing="0">
                <tr><td>Nama Pelanggan</td><td>:</td><td>
                    <?php echo isset($nama_pelanggan) ? htmlspecialchars($nama_pelanggan) : ''; ?></td></tr>
                <tr><td>Barang</td><td>:</td><td><?php echo isset($nama_barang) ? htmlspecialchars($nama_barang) : ''; ?></td></tr>
                <tr><td>Harga Satuan</td><td>:</td><td>Rp 
                    <?php echo isset($harga_satuan) ? number_format($harga_satuan, 0, ',', '.') : '0'; ?></td></tr>
                <tr><td>Jumlah Beli</td><td>:</td><td><?php echo isset($jumlah_beli) ? htmlspecialchars($jumlah_beli) : '0'; ?></td></tr>
                <tr><td>Subtotal</td><td>:</td><td>Rp 
                    <?php echo isset($subtotal) ? number_format($subtotal, 0, ',', '.') : '0'; ?></td></tr>
                <tr><td>Diskon Kuantitas (<?php echo (isset($diskon_jumlah) && $diskon_jumlah > 0) ? 'Dapat' : 'Tidak Dapat'; ?>)</td><td>:</td><td>Rp 
                    <?php echo isset($diskon_jumlah) ? number_format($diskon_jumlah, 0, ',', '.') : '0'; ?></td></tr>
                <tr><td>Diskon Pelanggan (<?php echo isset($status_pelanggan) ? htmlspecialchars($status_pelanggan) : 'Biasa'; ?>)</td><td>:</td><td>Rp 
                    <?php echo isset($diskon_premium) ? number_format($diskon_premium, 0, ',', '.') : '0'; ?></td></tr>
                <tr><td>TOTAL DISKON</td><td>:</td><td style="color: #8aff93ff; font-weight: bold;">Rp 
                    <?php echo isset($total_diskon) ? number_format($total_diskon, 0, ',', '.') : '0'; ?></td></tr>
                <tr><td colspan="2">TOTAL BAYAR</td><td style="color: #ffffff; font-weight: bold;">Rp 
                    <?php echo isset($total_bayar) ? number_format($total_bayar, 0, ',', '.') : '0'; ?></td></tr>
            </table>
            <br>
            
          
            <div style="padding: 3px 15px; border: 1px dashed rgba(255, 255, 255, 0.3); border-radius: 10px; background-color: rgba(255, 255, 255, 0.05);">
            <h4 style="margin: 0 0 8px 0;">Terimakasih telah berbelanja di toko kami ^-^</h4>
            <?php
            // ini perulangan for nya 
            if (isset($jumlah_beli) && isset($nama_barang) && $jumlah_beli > 0) {
                for ($i = 1; $i <= $jumlah_beli; $i++) {
                    echo "<span style='color: #ffffffff;'>Item ke-$i: " . htmlspecialchars($nama_barang) . "</span> <br>";
                }
            }
            ?>
            </div>

        <?php endif; ?>

    </div>
</body>
</html>