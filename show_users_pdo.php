<?php
// ====== CONNECT PDO ======
$host = "localhost";
$dbname = "IT67";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อไม่สำเร็จ : " . $e->getMessage());
}

// ====== FETCH DATA ======
$stmt = $conn->prepare("SELECT * FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Show Users</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Card -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📋 ข้อมูลผู้ใช้</h4>
        </div>

        <div class="card-body">

            <!-- Table -->
            <table class="table table-bordered table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>ชื่อ</th>
                        <th>เพศ</th>
                        <th>โทรศัพท์</th>
                        <th>Email</th>
                        <th>วันเกิด</th>
                    </tr>
                </thead>

                <tbody>
                <?php if(count($users) > 0): ?>
                    <?php foreach($users as $row): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td>
                            <span class="badge <?= $row['sex']=='ชาย'?'bg-info':'bg-warning'; ?>">
                                <?= htmlspecialchars($row['sex']); ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['birthday']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-danger">ไม่พบข้อมูล</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

        </div>

        <div class="card-footer text-center text-muted">
            ระบบจัดการข้อมูลผู้ใช้ | PDO + Bootstrap
        </div>
    </div>

</div>

</body>
</html>
