<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form information
$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$kursus = $_POST['kursus'];

// Save using SESSION
$_SESSION['nama'] = $nama;

// Save using COOKIE
setcookie("nama", $nama, time() + 3600, "/");

// Insert into MySQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan (nama, matrik, kursus)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $nama, $matrik, $kursus);

if ($stmt->execute()) {
    echo "<h2>Permohonan Berjaya!</h2>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "No. Matrik: " . htmlspecialchars($matrik) . "<br>";
    echo "Kursus: " . htmlspecialchars($kursus);
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>