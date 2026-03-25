<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 40px;
        }
        h2 {
            color: #007bff;
        }
        form {
            background: #fff;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        select, input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
        label {
            font-weight: bold;
        }
    </style>
    <script>
        const paketData = {
            "Mobile Legends": {
                "500 Diamonds": 120000,
                "1000 Diamonds": 230000
            },
            "Pubgm": {
                "600+60 UC": 150000,
                "1800+180 UC": 400000
            },
            "Api Gratis": {
                "730 Diamonds + Bonus": 100000,
                "1400 Diamonds + Bonus": 180000
            }
        };

        function updatePaket() {
            const game = document.getElementById("game").value;
            const paket = document.getElementById("paket");
            const harga = document.getElementById("harga");

            paket.innerHTML = "";

            if (paketData[game]) {
                for (const option in paketData[game]) {
                    const opt = document.createElement("option");
                    opt.value = option;
                    opt.textContent = `${option} - Rp${paketData[game][option].toLocaleString()}`;
                    paket.appendChild(opt);
                }

                const selected = Object.keys(paketData[game])[0];
                harga.value = paketData[game][selected];
            }
        }

        function updateHarga() {
            const game = document.getElementById("game").value;
            const paket = document.getElementById("paket").value;
            const harga = document.getElementById("harga");

            if (paketData[game] && paketData[game][paket]) {
                harga.value = paketData[game][paket];
            }
        }
    </script>
</head>
<body onload="updatePaket()">
    <h2>Tambah Transaksi Top Up Game</h2>
    <form method="post">
        <label>Nickname / ID Game:</label>
        <input type="text" name="nama" required>

        <label>Nama Game:</label>
        <select name="nama_game" id="game" onchange="updatePaket()" required>
            <option value="Mobile Legends">Mobile Legends</option>
            <option value="Pubgm">Pubgm</option>
            <option value="Api Gratis">Api Gratis</option>
        </select>

        <label>Paket:</label>
        <select name="paket" id="paket" onchange="updateHarga()" required></select>

        <label>Harga (Rp):</label>
        <input type="number" name="nominal" id="harga" readonly>

        <label>Metode Pembayaran:</label>
        <select name="metode_pembayaran" required>
            <option value="DANA">DANA</option>
            <option value="OVO">OVO</option>
            <option value="Gopay">Gopay</option>
            <option value="Transfer Bank">Transfer Bank</option>
        </select>

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $game = $_POST['nama_game'];
        $paket = $_POST['paket'];
        $nominal = $_POST['nominal'];
        $metode = $_POST['metode_pembayaran'];

       mysqli_query($conn, "INSERT INTO transaksi_topup (nama, nama_game, nominal, metode_pembayaran, status, id_game)
    VALUES ('$nama', '$game - $paket', '$nominal', '$metode', 'Menunggu', '')");

$id = mysqli_insert_id($conn); // Ambil ID terakhir
header("Location: pembayaran.php?id=$id");
    }
    ?>
</body>
</html>
