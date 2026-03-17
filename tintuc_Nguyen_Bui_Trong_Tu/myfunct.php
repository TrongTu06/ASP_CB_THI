<?php
    // Tạo kết nối
    $conn = mysqli_connect("localhost","root","","tintuc_c24");

    function getSlides() {
        global $conn;
        $sql = "SELECT * FROM slide";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy danh sách thể loại
    function getTheLoais() {
        global $conn;
        $sql = "SELECT * FROM theloai";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy danh sách loại tin theo id thể loại truyền vào
    function getLoaiTinByIdTheLoai($idTL){
        global $conn;
        $sql = "SELECT * FROM loaitin WHERE idTheLoai = $idTL";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy 1 tin nổi bật theo id thể loại truyền vào
    function getTinNoiBatByIdTheLoai($idTL){
        global $conn;
        $sql = "SELECT tintuc.* FROM loaitin INNER JOIN tintuc ON loaitin.id = tintuc.idLoaiTin WHERE NoiBat = 1 AND idTheLoai = $idTL LIMIT 0,1";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy tin theo id tin truyền vào
    function getTinByIdTin($idTin){
        global $conn;
        $sql = "SELECT * FROM tintuc WHERE id = $idTin";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy 4 tin liên quan với tin hiện hành -> Tin liên quan là các tin có cùng loại tin với tin hiện hành
    function getTinLienQuan($idLT){
        global $conn;
        $sql = "SELECT * FROM tintuc WHERE idLoaiTin = $idLT LIMIT 0,4";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy danh sách tin theo id loại tin truyền vào
    function getTinByLoaiTin($idLT){
        global $conn;
        $sql = "SELECT * FROM tintuc WHERE idLoaiTin = $idLT";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy danh sách tin theo id loại tin truyền vào, có phân trang
    function getTinByLoaiTinPaging($idLT,$from,$st1t){
        global $conn;
        $sql = "SELECT * FROM tintuc WHERE idLoaiTin = $idLT LIMIT $from,$st1t";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy 4 tin nổi bật với tin hiện hành -> Tin nổi bật là các tin có NoiBat = 1 và cùng thể loại với tin hiện hành
    function get4TinNoiBat($idTL){
        global $conn;
        $sql = "SELECT tintuc.* FROM loaitin INNER JOIN tintuc ON loaitin.id = tintuc.idLoaiTin WHERE NoiBat = 1 AND idTheLoai = $idTL LIMIT 0,4";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Lấy thể loại theo loại tin truyền vào
    function getTheLoaiByIdLoaiTin($idLT) {
        global $conn;
        $sql = "SELECT * FROM loaitin WHERE id = $idLT LIMIT 0,1";
        $kq = mysqli_query($conn,$sql);
        return $kq;
    }

    // Kiểm tra đăng nhập
    function checkLogin($email, $password) {
        global $conn;
        $email = mysqli_real_escape_string($conn, $email);
        $password = md5($password); // Mã hóa mật khẩu MD5
        $sql = "SELECT * FROM thanhvien WHERE Email = '$email' AND MatKhau = '$password'";
        $kq = mysqli_query($conn, $sql);
        if (mysqli_num_rows($kq) > 0) {
            return mysqli_fetch_assoc($kq);
        }
        return false;
    }
?>