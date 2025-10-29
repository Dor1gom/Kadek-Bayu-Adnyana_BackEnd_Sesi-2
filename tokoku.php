<?php
// Array produk sesuai data yang diberikan
$produk = [
    ["kode" => "A001", "nama" => "Indomie Goreng", "harga" => 3500, "stok" => 100],
    ["kode" => "A002", "nama" => "Teh Botol Sosro", "harga" => 4000, "stok" => 50],
    ["kode" => "A003", "nama" => "Susu Ultra Milk", "harga" => 12000, "stok" => 30],
    ["kode" => "A004", "nama" => "Roti Tawar Sari Roti", "harga" => 15000, "stok" => 20],
    ["kode" => "A005", "nama" => "Minyak Goreng Bimoli 1L", "harga" => 18000, "stok" => 15]
];

// Fungsi untuk mencari indeks produk berdasarkan kode
function cariIndeksProduk($array_produk, $kode) {
    foreach ($array_produk as $index => $item) {
        if ($item['kode'] === $kode) {
            return $index;
        }
    }
    return -1;
}

// Fungsi untuk menghitung subtotal
function hitungSubtotal($harga, $jumlah) {
    return $harga * $jumlah;
}

// Fungsi untuk menghitung diskon
function hitungDiskon($total) {
    if ($total >= 100000) {
        return $total * 0.10;
    } elseif ($total >= 50000) {
        return $total * 0.05;
    } else {
        return 0;
    }
}

// Fungsi untuk menghitung pajak
function hitungPajak($total, $persen = 11) {
    return $total * ($persen / 100);
}

// Fungsi untuk mengurangi stok
function kurangiStok(&$array_produk, $index, $jumlah) {
    if ($index !== -1) {
        $array_produk[$index]['stok'] -= $jumlah;
    }
}

// Fungsi untuk format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk membuat struk
function buatStrukBelanja($transaksi, &$array_produk) {
    $subtotal = 0;
    $tanggal = date("d F Y");

    echo "========================================\n";
    echo "         MINIMARKET SEJAHTERA\n";
    echo "========================================\n";
    echo "Tanggal: $tanggal\n\n";

    foreach ($transaksi as $item) {
        $index = cariIndeksProduk($array_produk, $item['kode']);
        if ($index !== -1) {
            $produk_ditemukan = $array_produk[$index];
            $subtotal_item = hitungSubtotal($produk_ditemukan['harga'], $item['jumlah']);
            $subtotal += $subtotal_item;
            echo $produk_ditemukan['nama'] . "\n";
            echo formatRupiah($produk_ditemukan['harga']) . " x " . $item['jumlah'] . "        = " . formatRupiah($subtotal_item) . "\n\n";
            kurangiStok($array_produk, $index, $item['jumlah']);
        }
    }

    $diskon = hitungDiskon($subtotal);
    $subtotal_setelah_diskon = $subtotal - $diskon;
    $pajak = hitungPajak($subtotal_setelah_diskon);
    $total_bayar = $subtotal_setelah_diskon + $pajak;

    echo "----------------------------------------\n";
    echo "Subtotal             = " . formatRupiah($subtotal) . "\n";
    echo "Diskon (" . (int)(($diskon / $subtotal) * 100) . "%)          = " . formatRupiah($diskon) . "\n";
    echo "Subtotal stl diskon  = " . formatRupiah($subtotal_setelah_diskon) . "\n";
    echo "PPN (11%)            = " . formatRupiah($pajak) . "\n";
    echo "----------------------------------------\n";
    echo "TOTAL BAYAR          = " . formatRupiah($total_bayar) . "\n";
    echo "========================================\n";

    echo "Status Stok Setelah Transaksi:\n";
    foreach ($transaksi as $item) {
        $index = cariIndeksProduk($array_produk, $item['kode']);
        if ($index !== -1) {
            echo "- " . $array_produk[$index]['nama'] . ": " . $array_produk[$index]['stok'] . " pcs\n";
        }
    }
    echo "========================================\n";
    echo "      Terima kasih atas kunjungan Anda\n";
    echo "========================================\n";
}

// Contoh transaksi
$transaksi = [
    ["kode" => "A001", "jumlah" => 5],
    ["kode" => "A003", "jumlah" => 2],
    ["kode" => "A004", "jumlah" => 1]
];

buatStrukBelanja($transaksi, $produk);
?>
