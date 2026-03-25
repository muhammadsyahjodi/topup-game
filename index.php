<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Top Up Game</title>

<style>
body {
    font-family: Arial;
    background: url('MANTAP.jpg') no-repeat center center/cover;
    color: white;
    margin: 0;
    position: relative;
}

/* OVERLAY */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    top: 0;
    left: 0;
    z-index: 0;
    pointer-events: none;
}

/* semua di atas */
body > * {
    position: relative;
    z-index: 1;
}

/* ADMIN */
.admin-btn {
    position: fixed;
    top: 15px;
    right: 20px;
    background: red;
    padding: 10px 18px;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    z-index: 9999;
}

/* HEADER */
.header {
    text-align: center;
    padding: 20px;
    font-size: 24px;
}

/* GAME */
.games {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.game-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 15px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}

.game-card:hover {
    transform: scale(1.08);
    background: rgba(255,255,255,0.2);
}

.game-card img {
    width: 100px;
}

/* FORM */
.container {
    width: 400px;
    margin: 30px auto;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding: 20px;
    border-radius: 15px;
}

/* LABEL FIX */
label {
    display: block;
    margin-top: 12px;
    font-size: 14px;
    color: #ddd;
    text-align: left;
}

/* INPUT */
input, select {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    margin-bottom: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.2);
    color: white;
}

input::placeholder {
    color: #ccc;
}

input[type="file"] {
    background: none;
    color: #ccc;
}

/* BUTTON */
button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 8px;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(0,0,0,0.5);
}

/* LOADING */
.loader {
    margin: 20px auto;
    border: 6px solid #ccc;
    border-top: 6px solid #22c55e;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}

/* SUCCESS */
.checkmark {
    width: 60px;
    height: 60px;
    background: #22c55e;
    border-radius: 50%;
    margin: 20px auto;
    position: relative;
}

.checkmark::after {
    content: '';
    position: absolute;
    left: 18px;
    top: 10px;
    width: 15px;
    height: 30px;
    border: solid white;
    border-width: 0 5px 5px 0;
    transform: rotate(45deg);
}
</style>

<script>
function pilihGame(nama){
    document.getElementById("game").value = nama;
    updateHarga();
}

function updateHarga(){
    let game = document.getElementById("game").value;
    let nominal = document.getElementById("nominal");

    if(game === "Mobile Legends"){
        nominal.innerHTML = `
            <option value="">-- Pilih Paket --</option>
            <option value="5000">86 Diamond - 5000</option>
            <option value="10000">172 Diamond - 10000</option>
        `;
    } 
    else if(game === "Free Fire"){
        nominal.innerHTML = `
            <option value="">-- Pilih Paket --</option>
            <option value="5000">70 Diamond - 5000</option>
            <option value="15000">140 Diamond - 15000</option>
        `;
    }
    else {
        nominal.innerHTML = `
            <option value="">-- Pilih Paket --</option>
            <option value="10000">UC 60 - 10000</option>
            <option value="20000">UC 120 - 20000</option>
        `;
    }
}
</script>

</head>
<body>

<a href="login.php" class="admin-btn">Admin</a>

<div class="header">TOP UP GAME</div>

<div class="games">
    <div class="game-card" onclick="pilihGame('Mobile Legends')">
        <img src="ml.webp"><br>Mobile Legends
    </div>
    <div class="game-card" onclick="pilihGame('Free Fire')">
        <img src="ff.jpeg"><br>Free Fire
    </div>
    <div class="game-card" onclick="pilihGame('PUBG')">
        <img src="pubg.png"><br>PUBGM
    </div>
</div>

<div class="container" id="formBox">
<form id="formTopup" enctype="multipart/form-data">

<label>👤 ID User</label>
<input type="text" name="user_id" placeholder="Masukkan ID User" required>

<label>🎮 Game</label>
<input type="text" name="game" id="game" placeholder="Pilih game di atas" readonly required>

<label>💰 Paket Top Up</label>
<select name="nominal" id="nominal" required>
    <option value="">-- Pilih Paket --</option>
</select>

<label>💳 Metode Pembayaran</label>
<select name="metode">
    <option>DANA</option>
    <option>OVO</option>
    <option>Gopay</option>
</select>

<label>📸 Upload Bukti Pembayaran</label>
<input type="file" name="bukti" required>

<button type="submit">Top Up</button>

</form>
</div>

<div id="loadingBox" style="display:none; text-align:center;">
    <h3>Top Up sedang diproses...</h3>
    <div class="loader"></div>
</div>

<div id="successBox" style="display:none; text-align:center;">
    <h3 style="color:#22c55e;">Top Up Berhasil!</h3>
    <div class="checkmark"></div>
</div>

<script>
document.getElementById("formTopup").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    document.getElementById("formBox").style.display = "none";
    document.getElementById("loadingBox").style.display = "block";

    fetch("proses.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(() => {
        setTimeout(() => {
            document.getElementById("loadingBox").style.display = "none";
            document.getElementById("successBox").style.display = "block";
        }, 2000);
    });
});
</script>

</body>
</html>