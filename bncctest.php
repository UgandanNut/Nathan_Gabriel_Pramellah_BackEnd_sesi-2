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
        if ($p['kode'] === $kode) {
            return $p;
        }
    }
    return null;
}

function hitungSubtotal($harga, $jumlah) {
    return $harga * $jumlah;
}


function hitungDiskon($total) {
    if ($total >= 100000) {
        return round($total * 0.10); 
    } elseif ($total >= 50000) {
        return round($total * 0.05); 
    } else {
        return 0;
    }
}

function hitungPajak($total, $persen = 11) {
    return round($total * ($persen / 100));
}


function kurangiStok(&$produkItem, $jumlah) {
  
    $produkItem['stok'] = max(0, $produkItem['stok'] - $jumlah);
}


function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}


function tanggalIndonesia($timestamp = null) {
    if ($timestamp === null) $timestamp = time();
    $bulan = [
        1 => 'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];
    $d = date('j', $timestamp);
    $m = date('n', $timestamp);
    $y = date('Y', $timestamp);
    return $d . ' ' . $bulan[(int)$m] . ' ' . $y;
}


function buatStrukBelanja($transaksi, &$array_produk) {
    echo "========================================\n";
    echo "         MINIMARKET SEJAHTERA\n";
    echo "========================================\n";
    echo "Tanggal: " . tanggalIndonesia() . "\n\n";

    $subtotal = 0;

    
    foreach ($transaksi as $item) {
        $kode = $item['kode'];
        $jumlah = (int)$item['jumlah'];

      
        $prodData = cariProduk($array_produk, $kode);
        if ($prodData === null) {
           
            echo "Produk dengan kode {$kode} tidak ditemukan.\n\n";
            continue;
        }

        
        foreach ($array_produk as &$pRef) {
            if ($pRef['kode'] === $kode) {
               
                if ($pRef['stok'] < $jumlah) {
                    $beli = $pRef['stok'];
                } else {
                    $beli = $jumlah;
                }

 
                $sub = hitungSubtotal($pRef['harga'], $beli);
                $subtotal += $sub;

        
                kurangiStok($pRef, $beli);

                
                echo $pRef['nama'] . "\n";
            
                echo formatRupiah($pRef['harga']) . " x " . $beli . "       = " . formatRupiah($sub) . "\n\n";

                break; 
            }
        }
        unset($pRef); 
    }

   
    $diskon = hitungDiskon($subtotal);
    $setelahDiskon = $subtotal - $diskon;
    $pajak = hitungPajak($setelahDiskon, 11);
    $totalBayar = $setelahDiskon + $pajak;

 
    $persenDiskon = 0;
    if ($diskon > 0) {
        $persenDiskon = round(($diskon / ($subtotal == 0 ? 1 : $subtotal)) * 100);
    }

    echo "----------------------------------------\n";
    echo "Subtotal            = " . formatRupiah($subtotal) . "\n";
    if ($diskon > 0) {
        echo "Diskon ({$persenDiskon}%)         = " . formatRupiah($diskon) . "\n";
    } else {
        echo "Diskon (0%)         = " . formatRupiah(0) . "\n";
    }
    echo "Subtotal stl diskon = " . formatRupiah($setelahDiskon) . "\n";
    echo "PPN (11%)           = " . formatRupiah($pajak) . "\n";
    echo "----------------------------------------\n";
    echo "TOTAL BAYAR         = " . formatRupiah($totalBayar) . "\n";
    echo "========================================\n\n";

   
    echo "Status Stok Setelah Transaksi:\n";

    $kodeDibeli = array_map(function($t){ return $t['kode']; }, $transaksi);
    $unikKode = array_values(array_unique($kodeDibeli));

    foreach ($array_produk as $p) {
        if (in_array($p['kode'], $unikKode)) {
            echo "- " . $p['nama'] . ": " . $p['stok'] . " pcs\n";
        }
    }

    echo "========================================\n";
    echo "     Terima kasih atas kunjungan Anda\n";
    echo "========================================\n";
}


$transaksi = [
    ["kode" => "A001", "jumlah" => 5],
    ["kode" => "A003", "jumlah" => 2],
    ["kode" => "A004", "jumlah" => 1]
];


buatStrukBelanja($transaksi, $produk);


?>
