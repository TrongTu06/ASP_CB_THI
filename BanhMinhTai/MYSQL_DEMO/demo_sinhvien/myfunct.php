<?php
$conn = mysqli_connect('localhost', 'root', '', 'qlsv_c24', 3306);

function getSinhViens() {
    global $conn;

    $sql = "SELECT sinhvien.*, khoa.tenkh
            FROM sinhvien
            INNER JOIN khoa ON khoa.makh = sinhvien.makh";

    $kq = mysqli_query($conn, $sql);
    return $kq;
}

function getKhoas() {
    global $conn;

    $sql = "SELECT * FROM khoa";
    $kq = mysqli_query($conn, $sql);
    return $kq;
}

function getSinhVienByMaSV($maSV) {
    global $conn;

    $sql = "SELECT * FROM sinhvien WHERE masv = '$maSV'";
    $kq = mysqli_query($conn, $sql);
    return $kq;
}

function addSinhVien($maSV, $hoTen, $phai, $ngaySinh, $maKH, $hocBong) {
    global $conn;

    $sql = "INSERT INTO sinhvien (masv, hoten, phai, ngaysinh, makh, hocbong)
            VALUES ('$maSV', '$hoTen', '$phai', '$ngaySinh', '$maKH', '$hocBong')";

    return mysqli_query($conn, $sql);
}

function updateSinhVien($maSV, $hoTen, $phai, $ngaySinh, $maKH, $hocBong) {
    global $conn;

    $sql = "UPDATE sinhvien
            SET hoten = '$hoTen',
                phai = '$phai',
                ngaysinh = '$ngaySinh',
                makh = '$maKH',
                hocbong = '$hocBong'
            WHERE masv = '$maSV'";

    return mysqli_query($conn, $sql);
}

function deleteSinhVien($maSV) {
    global $conn;

    $sql = "DELETE FROM sinhvien WHERE masv = '$maSV'";
    return mysqli_query($conn, $sql);
}

function delSinhVien($maSV) {
    global $conn;

    $sql = "DELETE FROM sinhvien WHERE masv = '$maSV'";
    return mysqli_query($conn, $sql);
}