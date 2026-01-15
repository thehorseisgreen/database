<?php
// ===================================================
// ส่วนที่ 1 : เชื่อมต่อฐานข้อมูล MySQL
// ===================================================
$conn = new mysqli("localhost","root","","IT67");
mysqli_set_charset($conn,"utf8");

if($conn->connect_error){
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
}

// ===================================================
// ส่วนที่ 2 : เพิ่มข้อมูล (CREATE)
// ===================================================
if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO users(name,sex,phone,email,birthday)
    VALUES(
        '$_POST[name]',
        '$_POST[sex]',
        '$_POST[phone]',
        '$_POST[email]',
        '$_POST[birthday]'
    )");
    header("Location: crud_users.php");
}

// ===================================================
// ส่วนที่ 3 : ยืนยันลบข้อมูล (DELETE)
// ===================================================
$delete = null; // ★ เพิ่ม

// เมื่อคลิกปุ่มลบครั้งแรก (ยังไม่ลบ)
if(isset($_GET['delete'])){
    $delete = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM users WHERE id=".$_GET['delete'])
    );
}

// เมื่อกดยืนยันลบจริง
if(isset($_POST['confirm_delete'])){
    mysqli_query($conn,"DELETE FROM users WHERE id=".$_POST['id']);
    header("Location: crud_users.php");
}

// ===================================================
// ส่วนที่ 4 : อัปเดตข้อมูล (UPDATE)
// ===================================================
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE users SET
        name='$_POST[name]',
        sex='$_POST[sex]',
        phone='$_POST[phone]',
        email='$_POST[email]',
        birthday='$_POST[birthday]'
        WHERE id=".$_POST['id']
    );
    header("Location: crud_users.php");
}

// ===================================================
// ส่วนที่ 5 : ดึงข้อมูลมาแก้ไข (READ)
// ===================================================
$edit = null;
if(isset($_GET['edit'])){
    $edit = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM users WHERE id=".$_GET['edit'])
    );
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>CRUD Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#ff9a9e,#fad0c4,#fbc2eb,#a6c1ee);
    min-height:100vh;
}
h2{
    color:#fff;
    font-weight:bold;
    text-shadow:1px 1px 4px rgba(0,0,0,.4);
}
.card{ border-radius:18px; }
.table th{
    background: linear-gradient(90deg,#ff6a00,#ffb347);
    color:white;
}
.table tbody tr:nth-child(even){ background:#fff3e6; }
.table tbody tr:hover{ background:#ffe0b2; }
.btn{ border-radius:25px; }
</style>
</head>

<body>
<div class="container py-4">

<h2 class="text-center mb-4">🌈 ระบบจัดการข้อมูลผู้ใช้</h2>

<!-- ===================================================
     ★ ส่วนแสดงยืนยันการลบ
     =================================================== -->
<?php if($delete){ ?>
<div class="card border-danger shadow-lg mb-4">
<div class="card-header bg-danger text-white">
⚠️ ยืนยันการลบข้อมูล
</div>

<div class="card-body">
<p><b>ID:</b> <?= $delete['id']; ?></p>
<p><b>ชื่อ:</b> <?= $delete['name']; ?></p>
<p><b>เพศ:</b> <?= $delete['sex']; ?></p>
<p><b>โทรศัพท์:</b> <?= $delete['phone']; ?></p>
<p><b>Email:</b> <?= $delete['email']; ?></p>
<p><b>วันเกิด:</b> <?= $delete['birthday']; ?></p>

<hr>
<p class="text-danger fw-bold">คุณต้องการลบข้อมูลนี้ใช่หรือไม่?</p>

<form method="post">
    <input type="hidden" name="id" value="<?= $delete['id']; ?>">
    <button name="confirm_delete" class="btn btn-danger">🗑️ ยืนยันลบ</button>
    <a href="crud_users.php" class="btn btn-secondary">ยกเลิก</a>
</form>
</div>
</div>
<?php } ?>

<!-- ===================================================
     ฟอร์มเพิ่ม / แก้ไข
     =================================================== -->
<?php if(!$delete){ ?>
<div class="card shadow-lg mb-4">
<div class="card-header text-white"
style="background:linear-gradient(90deg,#00c6ff,#0072ff)">
<?= $edit ? "✏️ แก้ไขข้อมูลผู้ใช้" : "➕ เพิ่มข้อมูลผู้ใช้"; ?>
</div>

<div class="card-body">
<form method="post" class="row g-3">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<div class="col-md-6">
<label>ชื่อ - สกุล</label>
<input name="name" class="form-control" required value="<?= $edit['name'] ?? '' ?>">
</div>

<div class="col-md-6">
<label class="form-label d-block">เพศ</label>

<div class="form-check form-check-inline">
  <input class="form-check-input" 
         type="radio" 
         name="sex" 
         value="ชาย"
         <?= (!isset($edit) || $edit['sex']=="ชาย") ? "checked" : "" ?>>
  <label class="form-check-label">ชาย</label>
</div>

<div class="form-check form-check-inline">
  <input class="form-check-input" 
         type="radio" 
         name="sex" 
         value="หญิง"
         <?= (isset($edit) && $edit['sex']=="หญิง") ? "checked" : "" ?>>
  <label class="form-check-label">หญิง</label>
</div>

</div>


<div class="col-md-6">
<label>โทรศัพท์</label>
<input name="phone" class="form-control" value="<?= $edit['phone'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>อีเมล</label>
<input name="email" class="form-control" value="<?= $edit['email'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>วันเกิด</label>
<input type="date" name="birthday" class="form-control" value="<?= $edit['birthday'] ?? '' ?>">
</div>

<div class="col-12">
<?php if($edit){ ?>
<button class="btn btn-success" name="update">💾 อัปเดต</button>
<a href="crud_users.php" class="btn btn-secondary">ยกเลิก</a>
<?php } else { ?>
<button class="btn btn-primary" name="add">✅ บันทึก</button>
<?php } ?>
</div>

</form>
</div>
</div>
<?php } ?>

<!-- ===================================================
     ตารางข้อมูล
     =================================================== -->
<div class="card shadow-lg">
<div class="card-header text-white"
style="background:linear-gradient(90deg,#f953c6,#b91d73)">
📊 ข้อมูลผู้ใช้ทั้งหมด
</div>

<div class="card-body table-responsive">
<table class="table table-bordered text-center align-middle">
<tr>
<th>ID</th><th>ชื่อ</th><th>เพศ</th><th>โทรศัพท์</th>
<th>อีเมล</th><th>วันเกิด</th><th>จัดการ</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM users");
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td>
<span class="badge <?= $row['sex']=="ชาย"?"bg-primary":"bg-danger"; ?>">
<?= $row['sex']; ?>
</span>
</td>
<td><?= $row['phone']; ?></td>
<td><span class="badge bg-success"><?= $row['email']; ?></span></td>
<td><span class="badge bg-warning text-dark">🎂 <?= $row['birthday']; ?></span></td>
<td>
<a href="crud_users.php?edit=<?= $row['id']; ?>" class="btn btn-outline-warning btn-sm">
✏️
</a>
<a href="crud_users.php?delete=<?= $row['id']; ?>" class="btn btn-outline-danger btn-sm">
🗑️
</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>

</div>
</body>
</html>