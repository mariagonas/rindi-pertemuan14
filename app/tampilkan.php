<?php
  $host = 'db';
  $dbname = 'rindi_db';
  $user = 'rindi_user';
  $pass = trim(file_get_contents('/run/secrets/db_password'));
  $conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");
  if (!$conn) { die("❌ Gagal terhubung ke database. Silakan cek koneksi jaringan."); }
  $result = pg_query($conn, "SELECT * FROM catatan ORDER BY dibuat_pada DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Catatan Rindi</title>
<style>body{font-family:Arial;max-width:800px;margin:2rem auto;padding:0 1rem}h1{color:#2563eb;text-align:center}.status{background:#dcfce7;padding:0.5rem 1rem;border-radius:6px;display:inline-block;margin-bottom:1rem}.center{text-align:center}table{width:100%;border-collapse:collapse;margin-top:1rem}th,td{padding:0.75rem;text-align:left;border-bottom:1px solid #ddd}th{background:#f3f4f6}tr:hover{background:#f9fafb}a{color:#2563eb}</style>
</head>
<body>
<div class="center"><h1>📝 Data Catatan Rindi</h1><p><span class="status">✅ Terhubung ke Database PostgreSQL</span></p></div>
<p><b>Nama:</b> Maria Rindiani Gonas</p>
<p><b>NIM:</b> 26110004 | <b>Kelas:</b> A Sistem Informasi | <b>Mata Kuliah:</b> Teknologi Platform</p>
<?php if (pg_num_rows($result) > 0): ?>
<table><tr><th>ID</th><th>Judul</th><th>Isi</th><th>Dibuat Pada</th></tr>
<?php while($row = pg_fetch_assoc($result)): ?>
<tr><td><?= $row['id'] ?></td><td><?= htmlspecialchars($row['judul']) ?></td><td><?= htmlspecialchars($row['isi']) ?></td><td><?= $row['dibuat_pada'] ?></td></tr>
<?php endwhile; ?></table>
<?php else: ?><p>Belum ada data.</p><?php endif; ?>
<p style="margin-top:2rem"><a href="index.html">← Halaman Utama Rindi</a></p>
</body></html>
<?php pg_close($conn); ?>