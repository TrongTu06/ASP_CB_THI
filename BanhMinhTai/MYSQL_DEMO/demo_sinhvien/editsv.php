<?php
include "myfunct.php";

// Lấy dữ liệu khoa để nạp vào thẻ select
$khoas = getKhoas();
$maSV = $_GET['masv'];
$rowSinhVien = mysqli_fetch_assoc(getSinhVienByMaSV($maSV));
if (isset($_POST['btnUpdate'])) {
    // Thêm mới dữ liệu vào bảng sinh viên => Sau khi thêm mới => Quay về listsv.php
    // 1. Lấy thông tin các điều khiển => Gán cho các biến
    $maSV      = $_POST['masv'];
    $hoTen     = $_POST['hoten'];
    $phai      = $_POST['phai'];
    $ngaySinh  = $_POST['ngaysinh'];
    $maKH      = $_POST['makh'];
    $hocBong   = $_POST['hocbong'];

    // 2. Thêm thông tin vừa tạo vào MySQL
    if (updateSinhVien($maSV, $hoTen, $phai, $ngaySinh, $maKH, $hocBong)) {
        // Quay về listsv.php
        header("Location: listsv.php");
    }

} elseif (isset($_POST['btnReturn'])) {
    // Quay về trang list.php
    header("Location: listsv.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container form mt-3">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title text-danger fw-bold text-center">
                CẬP NHẬT SINH VIÊN
            </h3>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <input type="hidden" class="form-control" id="masv" name="masv" value="<?php echo $rowSinhVien['masv']; ?>">
                 
                <div class="row mb-3">
                    <label for="hoten" class="col-sm-2 col-form-label">Họ tên sinh viên</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="hoten" name="hoten" value="<?php echo $rowSinhVien['hoten']; ?>">
                    </div>
                </div>

               <div class="row mb-3">
                    <label class="col-sm-2 col-form-label pt-0">Phái</label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="nam" value="1" name="phai"
                                <?php echo $rowSinhVien['phai'] == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="nam">Nam</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="nu" value="0" name="phai"
                                <?php echo $rowSinhVien['phai'] == '0' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="nu">Nữ</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="ngaysinh" class="col-sm-2 col-form-label">Ngày sinh</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="ngaysinh" name="ngaysinh"
                               value="<?php echo $rowSinhVien['ngaysinh']; ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Khoa</label>
                    <div class="col-sm-10">
                        <select class="form-select" name="makh">
                            <?php while ($rowKhoa = mysqli_fetch_assoc($khoas)) { ?>
                                <option value="<?php echo $rowKhoa['makh']; ?>"
                                    <?php echo $rowKhoa['makh'] == $rowSinhVien['makh'] ? 'selected' : ''; ?>>
                                    <?php echo $rowKhoa['tenkh']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="hocbong" class="col-sm-2 col-form-label">Học bổng</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="hocbong" name="hocbong"
                               value="<?php echo $rowSinhVien['hocbong']; ?>">
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary" name="btnUpdate">Cập nhật</button>
                    <button type="submit" class="btn btn-primary" name="btnReturn">Hủy bỏ</button>
                </div>

            </form>
        </div>
    </div>
</div>
</body>
</html>
