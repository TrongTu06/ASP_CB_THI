<?php
include "myfunct.php";

// Gọi chức năng lấy danh sách sinh viên
$sinhViens = getSinhViens();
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
<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title text-danger fw-bold text-center">
                DANH SÁCH SINH VIÊN
            </h3>
            <a href="addsv.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>

        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ và tên</th>
                        <th>Phái</th>
                        <th>Ngày sinh</th>
                        <th>Khoa</th>
                        <th>Học bổng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i = 1; while ($rsv = mysqli_fetch_assoc($sinhViens)) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $rsv['hoten']; ?></td>
                        <td><?php echo $rsv['phai'] == 1 ? "Nam" : "Nữ"; ?></td>
                        <td><?php echo $rsv['ngaysinh']; ?></td>
                        <td><?php echo $rsv['tenkh']; ?></td>
                        <td><?php echo $rsv['hocbong']; ?></td>
                        <td>
                            <a href="editsv.php?masv=<?php echo $rsv['masv']; ?>" class="btn btn-danger">Sửa</a>
                            <a href="delete.php?masv=<?php echo $rsv['masv']; ?>" class="btn btn-danger">Xoá</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
