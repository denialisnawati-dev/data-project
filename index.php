<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Projek</title>
<style>
    body { background:#121212; color:#D4AF37; font-family:'Segoe UI', sans-serif; padding:20px; }
    .container { max-width:850px; margin:auto; border:2px solid #D4AF37; padding:25px; border-radius:15px; background:#1a1a1a; box-shadow:0 0 20px rgba(212,175,55,0.2); }
    h2 { text-align:center; color:#fff; margin-bottom:20px; text-transform:uppercase; letter-spacing:2px; }
    label { font-size:13px; color:#D4AF37; display:block; margin-top:10px; }
    input, select, button { width:100%; padding:12px; margin:5px 0 15px 0; border-radius:8px; border:1px solid #D4AF37; background:#222; color:#fff; box-sizing:border-box; }
    button { background:#D4AF37; color:#000; font-weight:bold; cursor:pointer; transition:0.3s; font-size:16px; margin-top:10px; }
    button:hover { background:#fff; color:#D4AF37; }
    table { width:100%; border-collapse:collapse; margin-top:30px; background:#1a1a1a; }
    th { color:#D4AF37; padding:15px; border-bottom:2px solid #D4AF37; text-align:left; font-size:14px; }
    td { padding:15px; border-bottom:1px solid #333; color:#fff; font-size:14px; vertical-align:top; }
    .btn-delete { color:#ff4d4d; text-decoration:none; font-weight:bold; font-size:20px; }
    .small-text { font-size:11px; color:#aaa; display:block; margin-top:4px; }
    .klien-text { color:#D4AF37; font-weight:bold; font-size:15px; }
</style>
</head>
<body>

   <div class="container">
       <h2>🛠️ Kontrol Projek</h2>

       <form action="proses_login.php" method="POST">
           <label>Nama Claim Project :</label>
           <input type="text" name="Claim_Project" placeholder="Masukan Nama Anda" required>

           <label>👤 Nama Klien:</label>
           <input type="text" name="klien" placeholder="Masukkan Nama Klien..." required>

           <label>📋 Apa yang ingin dikerjakan? (Nama Tugas):</label>
           <input type="text" name="task_name" placeholder="Contoh: Desain Interior Ruang Tamu" required>

           <label>🆔 Kode Projek:</label>
           <input type="text" name="kode_projek" placeholder="Contoh: PRJ-2026-01">

           <label>📂 Pekerjaan:</label>
           <select name="pekerjaan">
               <option value="3D (Architectural)">3D (Architectural)</option>
               <option value="2D (Structural & Architectural)">2D (Gambar Kerja)</option>
               <option value="RAB (Structural)">RAB</option>
               <option value="Pengawas Lapangan">Pengawas Lapangan</option>
</select>

          <label>🏗️ Divisi Penanggung Jawab:</label>
          <select name="divisi">
               <option value="ESCARCH">ESCARCH</option>
               <option value="ELIT">ELIT</option>
               <option value="ETB">ETB</option>
</select>
          <label>📅 Deadline:</label>
          <input type="date" name="deadline" required>

          <button type="submit" name="save_task">TAMBAHKAN KE DAFTAR PROJEK</button>
</form>

<table>
    <thead>
         <tr>
             <th>Pekerja</th>
             <th>Klien</th>
             <th>Tugas</th>
             <th>Kode</th>
             <th>Pekerjaan</th>
             <th>Divisi</th>
             <th>Status</th>
             <th>Deadline</th>
             <th>Aksi</th>
        </tr>
   </thead>

<tbody>

<?php
$query = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($query)) {
?>

<tr>

<td>
<?php echo $row['Claim_Project'] ?? '-'; ?>
</td>

<td class="klien-text">
<?php echo $row['klien'] ?? '-'; ?>
</td>

<td>
<?php echo $row['task_name'] ?? '-'; ?>
</td>

<td>
<?php echo $row['kode_projek'] ?? '-'; ?>
</td>

<td>
<?php echo $row['pekerjaan'] ?? '-'; ?>
</td>

<td>
<?php echo $row['divisi'] ?? '-'; ?>
</td>

<td>

<?php
if(isset($row['status']) && $row['status'] == "Selesai"){
echo "<span class='status-done'>Selesai ✔</span>";
}else{
echo "<span class='status-pending'>Pending</span>";
}
?>

</td>

<td>
<?php echo date('d M Y', strtotime($row['deadline'])); ?>
</td>

<td style="text-align:center;">

<a href="proses_login.php?selesai=<?php echo $row['id']; ?>" 
style="background:#00c853;color:white;padding:4px 8px;border-radius:6px;text-decoration:none;font-size:14px;margin-right:6px;">
✔
</a>

<a href="proses_login.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Hapus data ini?')" 
style="background:#ff4d4d;color:white;padding:4px 8px;border-radius:6px;text-decoration:none;font-size:14px;">
×
</a>

</div>
</td>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<p style="text-align:center;">
<a href="logout.php" style="color:#D4AF37; text-decoration:none; font-size:12px;">Keluar dari Akun</a>
</p>

</body>
</html>