<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $major = $_POST['major'];
    $year = $_POST['academic_year'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "รูปแบบอีเมลไม่ถูกต้อง";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO members (fullname,email,major,academic_year)
            VALUES (?,?,?,?)"
        );
        $stmt->bind_param("sssi", $fullname, $email, $major, $year);
        $stmt->execute();
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มสมาชิก DevClub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .form-card {
            border-radius: 16px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-12">

                <div class="card form-card shadow-lg p-4">

                    <h4 class="text-center mb-4">
                        เพิ่มสมาชิก <span class="text-primary">DevClub</span>
                    </h4>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="form-floating mb-3">
                            <input type="text" name="fullname" class="form-control" placeholder="ชื่อ-นามสกุล" required>
                            <label>ชื่อ-นามสกุล</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control" placeholder="อีเมล" required>
                            <label>อีเมล</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="major" class="form-control" placeholder="สาขา" required>
                            <label>สาขาที่ศึกษา</label>
                        </div>

                        <div class="form-floating mb-4">
                            <input type="number" name="academic_year" class="form-control" placeholder="ปีการศึกษา"
                                required>
                            <label>ปีการศึกษา (พ.ศ.)</label>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            บันทึกข้อมูล
                        </button>

                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">
                            กลับหน้าหลัก
                        </a>

                    </form>

                </div>

            </div>
        </div>
    </div>

</body>

</html>