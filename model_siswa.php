<?php
// busat koneksi dengan database mysql
function buatKoneksi()
{
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "sekolahku";
    return mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
}

//ambil tabel siswa
function getTabelSiswa()
{
    $link = buatKoneksi();
    $query = "SELECT * FROM siswa";
    #result = mysqli_query($link, $query);

    // ambil semua isi tabel ke dalam bentuk array 2 dimensi
    $hasil = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $hasil;
}