<?php
include "database.php";

if(isset($_POST['update'])){
    $id_resep = $_POST['id_resep'];
    $catatan_dokter = $_POST['catatan_dokter'];

    $id_detail_arr = $_POST['id_detail'];
    $nama_obat_arr = $_POST['nama_obat'];
    $dosis_arr = $_POST['dosis'];
    $jumlah_arr = $_POST['jumlah'];
    $cara_pakai_arr = $_POST['cara_pakai'];

    // update tabel resep
    $stmt = $conn->prepare("UPDATE resep SET catatan_dokter=? WHERE id_resep=?");
    $stmt->bind_param("si", $catatan_dokter, $id_resep);
    $stmt->execute();

    // update atau insert detail obat
    foreach($nama_obat_arr as $i => $nama_obat){
        $id_detail = $id_detail_arr[$i];
        if($id_detail){ // update
            $stmt2 = $conn->prepare("UPDATE resep_detail SET nama_obat=?, dosis=?, jumlah=?, cara_pakai=? WHERE id_detail=?");
            $stmt2->bind_param("ssisi", $nama_obat, $dosis_arr[$i], $jumlah_arr[$i], $cara_pakai_arr[$i], $id_detail);
            $stmt2->execute();
        } else { // insert
            $stmt2 = $conn->prepare("INSERT INTO resep_detail (id_resep,nama_obat,dosis,jumlah,cara_pakai) VALUES (?,?,?,?,?)");
            $stmt2->bind_param("issis", $id_resep, $nama_obat, $dosis_arr[$i], $jumlah_arr[$i], $cara_pakai_arr[$i]);
            $stmt2->execute();
        }
    }
// ambil id_kunjungan dari resep supaya bisa redirect
$query = $conn->query("SELECT id_kunjungan FROM resep WHERE id_resep='$id_resep'");
$row = $query->fetch_assoc();
$id_kunjungan = $row['id_kunjungan'] ?? 0;

header("Location: ../dodokter/detailkunjungandokter.php?id_kunjungan=" . $id_kunjungan . "&update=success");
exit;

}
?>
