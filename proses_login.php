<?php
include 'koneksi.php';
session_start();


// ============================
// PROSES LOGIN
// ============================

if (isset($_POST['username']) && !isset($_POST['save_task'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();

    } else {

        echo "<script>alert('Gagal! Username/Password Salah'); window.location='login.php';</script>";

    }
}



// ============================
// PROSES SIMPAN TUGAS
// ============================

if (isset($_POST['save_task'])) {

    $claim_project = mysqli_real_escape_string($conn, $_POST['Claim_Project']);
    $klien = mysqli_real_escape_string($conn, $_POST['klien']);
    $task_name = mysqli_real_escape_string($conn, $_POST['task_name']);
    $kode_projek = mysqli_real_escape_string($conn, $_POST['kode_projek']);
    $pekerjaan = mysqli_real_escape_string($conn, $_POST['pekerjaan']);
    $divisi = mysqli_real_escape_string($conn, $_POST['divisi']);
    $deadline = $_POST['deadline'];

    $sql = "INSERT INTO tasks 
    (Claim_Project, klien, task_name, kode_projek, pekerjaan, divisi, deadline, status)
    
    VALUES 
    ('$claim_project','$klien','$task_name','$kode_projek','$pekerjaan','$divisi','$deadline','Pending')";

    if (mysqli_query($conn, $sql)) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }

}



// ============================
// PROSES TANDAI SELESAI
// ============================

if (isset($_GET['selesai'])) {

    $id = $_GET['selesai'];

    mysqli_query($conn, "UPDATE tasks SET status='Selesai' WHERE id='$id'");

    header("Location: index.php");
    exit();

}



// ============================
// PROSES HAPUS
// ============================

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");

    header("Location: index.php");
    exit();

}

?>