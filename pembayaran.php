<?php
include 'config.php';

// CEK JIKA FORM DIKIRIM
if(isset($_POST['submit'])){
    $user_id = $_POST['user_id'];
    $game = $_POST['game'];
    $nominal = $_POST['nominal'];
    $metode = $_POST['metode'];

    $nama_file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file($tmp, "bukti_pembayaran/".$nama_file);

    $query = "INSERT INTO transaksi (user_id, game, nominal, metode, bukti)
    VALUES ('$user_id','$game','$nominal','$metode','$nama_file')";

    if(mysqli_query($conn, $query)){
        $msg = "Top Up Berhasil!";
    } else {
        $msg = "Gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Top Up Game</title>

    <style>
    body {
        font-family: Arial;
        background: linear-gradient(to right, #1d976c, #93f9b9);
    }

    .container {
        width: 400px;
        margin: 40px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        color: #1d976c;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #1d976c;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #159957;
    }

    .msg {
        text-align: center;
        color: green;
        font-weight: bold;
    }

    table {
        width: 90%;
        margin: 20px auto;
        background: white;
        border-collapse: collapse;
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    th {
        background: #1d976c;
        color: white;
        padding: 10px;
    }

    td {
        padding: 10px;
        text-align: center;
    }

    img {
        border-radius: 5px;
    }
    </style>

</head>
<body>

<div class="container">
<h2>TOP UP GAME</h2>

<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<form method="POST" enctype="multipart/form-data">

ID User:
<input type="text" name="user_id" required>

Game:
<select name="game">
    <option>Mobile Legends</option>
    <option>Free Fire</option>
    <option>PUBG</option>
</select>

Nominal:
<input type="number" name="nominal" required>

Metode:
<select name="metode">
    <option>DANA</option>
    <option>OVO</option>
    <option>Gopay</option>
</select>

Upload Bukti:
<input type="file" name="bukti" required>

<button type="submit" name="submit">Top Up</button>

</form>
</div>

<h3 style="text-align:center;">Data Transaksi</h3>

<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Game</th>
    <th>Nominal</th>
    <th>Metode</th>
    <th>Bukti</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM transaksi");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['id']; ?></td>
    <td><?= $d['user_id']; ?></td>
    <td><?= $d['game']; ?></td>
    <td><?= $d['nominal']; ?></td>
    <td><?= $d['metode']; ?></td>
    <td><img src="bukti_pembayaran/<?= $d['bukti']; ?>" width="80"></td>
</tr>
<?php } ?>

</table>

</body>
</html>