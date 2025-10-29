<?php

$produk = [
    ["kode" => "A001", "nama" => "Indomie Goreng", "harga" => 3500, "stok" => 100],
    ["kode" => "A002", "nama" => "Teh Botol Sosro", "harga" => 4000, "stok" => 50],
    ["kode" => "A003", "nama" => "Susu Ultra Milk", "harga" => 12000, "stok" => 30],
    ["kode" => "A004", "nama" => "Roti Tawar Sari Roti", "harga" => 15000, "stok" => 20],
    ["kode" => "A005", "nama" => "Minyak Goreng Bimoli 1L", "harga" => 18000, "stok" => 15]
];

function cariProduk($array_produk, $kode) {
    foreach ($array_produk as $p) {
        if ($p['kode'] === $kode) return $p;
    }
    return null;
}
function hitungSubtotal($harga, $jumlah) { return $harga * $jumlah; }
function hitungDiskon($total) {
    if ($total >= 100000) return round($total * 0.10);
    elseif ($total >= 50000) return round($total * 0.05);
    else return 0;
}
function hitungPajak($total, $persen = 11) { return round($total * ($persen / 100)); }
function kurangiStok(&$produkItem, $jumlah) { $produkItem['stok'] = max(0, $produkItem['stok'] - $jumlah); }
function formatRupiah($angka) { return "Rp " . number_format($angka, 0, ',', '.'); }
function tanggalIndonesia() {
    $bulan = [1=>"Januari","Februari","Maret","April","Mei","Juni",
              "Juli","Agustus","September","Oktober","November","Desember"];
    $d = date('j'); $m = date('n'); $y = date('Y');
    return $d . " " . $bulan[$m] . " " . $y;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Minimarket Sejahtera - Kasir</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #005f73 50%, #e9d8a6 50%);
  padding: 20px;
}
.container {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  max-width: 700px;
  margin: auto;
}
h1 {
  text-align: center;
  color: #2c3e50;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}
th, td {
  border: 1px solid #ccc;
  padding: 8px;
  text-align: center;
}
button {
  padding: 8px 16px;
  background: #27ae60;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
button:hover {
  background: #2ecc71;
}
hr {
  margin: 20px 0;
}
.struk {
  background: #fafafa;
  border: 1px dashed #bbb;
  padding: 15px;
  white-space: pre-line;
  font-family: "Courier New", monospace;
}
</style>
</head>
<body>
<div class="container">
<h1>🛒 Minimarket Sejahtera</h1>
<hr>
<form method="post">
  <h3>Pilih Produk dan Jumlah Beli:</h3>
  <table>
    <tr>
      <th>Kode</th>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Jumlah Beli</th>
    </tr>
    <?php foreach ($produk as $p): ?>
    <tr>
      <td><?= $p['kode'] ?></td>
      <td><?= $p['nama'] ?></td>
      <td><?= formatRupiah($p['harga']) ?></td>
      <td><?= $p['stok'] ?></td>
      <td><input type="number" name="jumlah[<?= $p['kode'] ?>]" min="0" max="<?= $p['stok'] ?>" value="0"></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <br>
  <button type="submit" name="proses">Proses Transaksi</button>


</form>

<?php
if (isset($_POST['proses'])) {
    $jumlahBeli = $_POST['jumlah'];
    $transaksi = [];


    foreach ($jumlahBeli as $kode => $jml) {
        if ($jml > 0) {
            $transaksi[] = ["kode" => $kode, "jumlah" => (int)$jml];
        }
    }

    if (empty($transaksi)) {
        echo "<p style='color:red;'>Tidak ada produk yang dibeli!</p>";
    } else {
        echo "<hr><h3>🧾 Struk Belanja</h3>";
        echo "<div class='struk'>";
        echo "========================================\n";
        echo "         MINIMARKET SEJAHTERA\n";
        echo "========================================\n";
        echo "Tanggal: " . tanggalIndonesia() . "\n\n";

        $subtotal = 0;
        foreach ($transaksi as $item) {
            $p = cariProduk($produk, $item['kode']);
            if ($p == null) continue;
            $jumlah = $item['jumlah'];
            $sub = hitungSubtotal($p['harga'], $jumlah);
            $subtotal += $sub;

      
            foreach ($produk as &$pr) {
                if ($pr['kode'] == $p['kode']) {
                    kurangiStok($pr, $jumlah);
                    break;
                }
            }

            echo "{$p['nama']}\n";
            echo formatRupiah($p['harga']) . " x {$jumlah} = " . formatRupiah($sub) . "\n\n";
        }

        $diskon = hitungDiskon($subtotal);
        $setelahDiskon = $subtotal - $diskon;
        $ppn = hitungPajak($setelahDiskon);
        $total = $setelahDiskon + $ppn;

        echo "----------------------------------------\n";
        echo "Subtotal            = " . formatRupiah($subtotal) . "\n";
        echo "Diskon              = " . formatRupiah($diskon) . "\n";
        echo "Subtotal stl diskon = " . formatRupiah($setelahDiskon) . "\n";
        echo "PPN (11%)           = " . formatRupiah($ppn) . "\n";
        echo "----------------------------------------\n";
        echo "TOTAL BAYAR         = " . formatRupiah($total) . "\n";
        echo "========================================\n\n";
        echo "Status Stok Setelah Transaksi:\n";
        foreach ($produk as $p) {
            echo "- {$p['nama']}: {$p['stok']} pcs\n";
        }
        echo "========================================\n";
        echo "Terima kasih atas kunjungan Anda\n";
        echo "========================================\n";
        echo "</div>";
    }
}
?>
</div>
</body>
</html>
