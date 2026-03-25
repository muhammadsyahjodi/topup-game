<?php
session_start();
include 'config.php';

// CEK LOGIN
if(!isset($_SESSION['login'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #141e30, #243b55);
    color: white;
    margin: 0;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: #0f172a;
}

.header h2 {
    margin: 0;
}

/* LOGOUT */
.logout {
    background: red;
    padding: 8px 15px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

/* CONTAINER */
.container {
    width: 90%;
    margin: 30px auto;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    color: black;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #1d976c;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

/* BUTTON */
.btn-hapus {
    background: red;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.btn-hapus:hover {
    background: darkred;
}

/* GAMBAR */
img {
    border-radius: 5px;
}

/* TITLE */
.title {
    text-align: center;
    margin-bottom: 20px;
}
</style>

</head>
<body>

<div class="header">
    <h2>ADMIN PANEL</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">
<h3 class="title">Data Transaksi</h3>

<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Game</th>
    <th>Nominal</th>
    <th>Metode</th>
    <th>Bukti</th>
    <th>Aksi</th>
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
    <td>
        <img src="bukti_pembayaran/<?= $d['bukti']; ?>" width="80">
    </td>
    <td>
        <a href="hapus.php?id=<?= $d['id']; ?>" 
        onclick="return confirm('Yakin mau hapus?')" 
        class="btn-hapus">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>