<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM booking");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=booking_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");


echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Nama</th>
        <th>Nomor HP</th>
        <th>Tanggal</th>
        <th>Layanan</th>
        <th>Status</th>
      </tr>";

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>" . $no++ . "</td>
            <td>" . $row['nama'] . "</td>
            <td>" . $row['no_hp'] . "</td>
            <td>" . $row['tanggal'] . "</td>
            <td>" . $row['layanan'] . "</td>
            <td>" . $row['status'] . "</td>
          </tr>";
}

echo "</table>";
