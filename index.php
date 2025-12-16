<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>DevClub Members</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .table-card {
            border-radius: 16px;
        }

        .btn-sm {
            min-width: 60px;
        }

        @media (max-width: 576px) {
            .btn-sm {
                margin-bottom: 5px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">
        <h2 class="mb-3 text-center"> รายชื่อสมาชิก DevClub</h2>

        <div class="d-flex justify-content-end mb-3">
            <a href="add.php" class="btn btn-success"> เพิ่มสมาชิกใหม่</a>
        </div>

        <div class="card table-card shadow-lg p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width:5%;">รหัส</th>
                            <th style="width:20%;">ชื่อ-นามสกุล</th>
                            <th style="width:25%;">อีเมล</th>
                            <th style="width:20%;">สาขา</th>
                            <th style="width:10%;">ปีการศึกษา</th>
                            <th style="width:20%;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM members");
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-center"><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['fullname']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['major']) ?></td>
                                <td class="text-center"><?= $row['academic_year'] ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1">แก้ไข</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>