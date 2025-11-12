<?php
// PHP Logic: Koneksi dan Generator Kode Barang
include('koneksi.php');
$db = new database();

$kode_barang = $db->kode_barang();
$kode_barangbaru = 'BRG01'; // Default

// Logika untuk membuat kode barang baru (BRG01, BRG02, dst.)
// Kode ini disempurnakan dari logika explode('0', $kode_max) Job Sheet
foreach($kode_barang as $row) {
    if (isset($row['kd_barang'])) {
        $kode_max = $row['kd_barang'];
        
        // Memisahkan 'BRG' dan angka '09'
        preg_match('/([a-zA-Z]+)(\d+)/', $kode_max, $matches);
        
        $text_part = $matches[1]; // e.g., BRG
        $number_part = (int)$matches[2]; // e.g., 9
        
        $number_part++; // Increment (e.g., becomes 10)
        
        // Menggunakan str_pad untuk menjaga format angka (e.g., 01, 10)
        $kode_barangbaru = $text_part . str_pad($number_part, strlen($matches[2]), '0', STR_PAD_LEFT); 
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Data Barang</title>
    
    <style type="text/css">
        /* Style Global */
        * {
            font-family: 'Trebuchet MS';
        }
        
        /* Container untuk Memusatkan Form */
        .form-container {
            width: 450px; /* Lebar Form */
            margin: 50px auto; /* Pusat horizontal */
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); /* Efek bayangan ringan */
        }
        
        /* Judul */
        h3 {
            color: #47CDCB; 
            text-align: center;
            margin-bottom: 25px;
        }
        
        /* Struktur Tabel (untuk tata letak) */
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 0;
        }
        table td {
            padding: 12px 0;
            color: #333;
            /* Label kiri, Input kanan */
        }
        
        /* Kolom Pemisah (Titik Dua) */
        table td:nth-child(2) {
            text-align: center;
            width: 15px;
        }
        
        /* Input Fields */
        input[type="text"], 
        input[type="file"] {
            width: 100%;
            padding: 10px;
            box-sizing: border-box; 
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        
        /* Penempatan Tombol */
        .posisi_tombol {
            text-align: right;
            padding-top: 20px;
        }
        
        /* Tombol Simpan (Warna Cyan) */
        .tombol_simpan {
            background: #47CDCB; 
            color: white;
            font-size: 11pt;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        /* Tombol Kembali (Warna Abu-abu) */
        .tombol_kembali {
            background: #6c757d; 
            color: white;
            font-size: 11pt;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none; 
            display: inline-block;
        }
    </style>
</head>
<body>
    
    <div class="form-container">
        <h3>Form Tambah Data Barang</h3>

        <form method="post" action="proses_barang.php?action=add" enctype="multipart/form-data">
            <table>
                
                <tr>
                    <td width="30%">Kode Barang</td>
                    <td width="5%">:</td>
                    <td width="65%">
                        <input type="text" name="kd_barang" value="<?php echo $kode_barangbaru;?>" readonly>
                    </td>
                </tr>
                
                <tr>
                    <td>Nama Barang</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="nama_barang">
                    </td>
                </tr>
                
                <tr>
                    <td>Stok</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="stok">
                    </td>
                </tr>
                
                <tr>
                    <td>Harga Beli</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="harga_beli">
                    </td>
                </tr>
                
                <tr>
                    <td>Harga Jual</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="harga_jual">
                    </td>
                </tr>
                
                <tr>
                    <td>Gambar Produk</td>
                    <td>:</td>
                    <td>
                        <input type="file" name="gambar_produk" required="required">
                    </td>
                </tr>

                <tr>
                    <td colspan="3" class="posisi_tombol">
                        <input type="submit" class="tombol_simpan" name="tombol" value="Simpan Data">
                        <a href="index.php" class="tombol_kembali">Kembali</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>