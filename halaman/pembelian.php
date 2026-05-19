<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian Makanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f4f4f9;
        }
        .container {
            max-width: 400px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        label, select, input {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        input[type="number"], select {
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #218838;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pembelian Makanan</h2>
    <form action="" method="POST">
        <label for="status_member">Status Pelanggan:</label>
        <select name="status_member" id="status_member" required>
            <option value="1">Member</option>
            <option value="0">Bukan Member</option>
        </select>

        <label for="total_belanja">Total Belanja (Rp):</label>
        <input type="number" name="total_belanja" id="total_belanja" min="0" required>

        <button type="submit" name="hitung">Hitung Total Bayar</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $isMember = $_POST['status_member']; // 1 jika member, 0 jika bukan
        $totalBelanja = $_POST['total_belanja'];
        $diskon = 0;
        $persentase = 0;

        // Logika diskon: Jika member dan belanja >= 100.000
        if ($isMember == 1 && $totalBelanja >= 100000) {
            $persentase = 10;
            $diskon = $totalBelanja * ($persentase / 100);
        }

        $totalBayar = $totalBelanja - $diskon;
        $statusTeks = $isMember == 1 ? "Member" : "Bukan Member";

        echo "<div class='result'>";
        echo "<strong>Detail Pembayaran:</strong><br><br>";
        echo "Status: $statusTeks<br>";
        echo "Total Belanja: Rp " . number_format($totalBelanja, 0, ',', '.') . "<br>";
        
        if ($diskon > 0) {
            echo "Diskon ($persentase%): Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        } else {
            echo "Diskon: Rp 0 (Tidak dapat diskon)<br>";
        }
        
        echo "<strong>Total Bayar: Rp " . number_format($totalBayar, 0, ',', '.') . "</strong>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
