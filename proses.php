<?php
include 'koneksi.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $nama = $_POST['nama'];
    $jekel = $_POST['jekel'];
    $tgl_lahir = $_POST['tgl_lahir'];

    $stmt = $conn->prepare("INSERT INTO siswa (nama, jekel, tgl_lahir) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $jekel, $tgl_lahir);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

if ($action == 'edit') {
    $old_id = $_POST['old_id'];
    $nama = $_POST['nama'];
    $jekel = $_POST['jekel'];
    $tgl_lahir = $_POST['tgl_lahir'];

    $stmt = $conn->prepare("UPDATE siswa SET nama=?, jekel=?, tgl_lahir=? WHERE id=?");
    $stmt->bind_param("ssss", $nama, $jekel, $tgl_lahir, $old_id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM siswa WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
?>