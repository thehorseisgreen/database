<?php
// ================= CONNECT PDO =================
$host = "localhost";
$dbname = "IT67";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Connection failed : " . $e->getMessage());
}

// ================= AJAX PROCESS =================
if (isset($_POST['action'])) {

    if ($_POST['action'] == 'add') {
        $stmt = $conn->prepare(
            "INSERT INTO users (name,sex,phone,email,birthday)
             VALUES (:name,:sex,:phone,:email,:birthday)"
        );
        $stmt->execute([
            ':name' => $_POST['name'],
            ':sex' => $_POST['sex'],
            ':phone' => $_POST['phone'],
            ':email' => $_POST['email'],
            ':birthday' => $_POST['birthday']
        ]);
        exit;
    }

    if ($_POST['action'] == 'get') {
        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$_POST['id']]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        exit;
    }

    if ($_POST['action'] == 'update') {
        $stmt = $conn->prepare(
            "UPDATE users SET
             name=:name, sex=:sex, phone=:phone,
             email=:email, birthday=:birthday
             WHERE id=:id"
        );
        $stmt->execute([
            ':id' => $_POST['id'],
            ':name' => $_POST['name'],
            ':sex' => $_POST['sex'],
            ':phone' => $_POST['phone'],
            ':email' => $_POST['email'],
            ':birthday' => $_POST['birthday']
        ]);
        exit;
    }

    if ($_POST['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$_POST['id']]);
        exit;
    }
}

// ================= FETCH DATA =================
$users = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>CRUD USERS PDO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
}

.card{
    border:none;
    border-radius:25px;
}

.card-header{
    border-radius:25px 25px 0 0;
    background: linear-gradient(135deg,#ff758c,#ff7eb3);
}

.table thead{
    background: linear-gradient(135deg,#43cea2,#185a9d);
    color:#fff;
}

.btn-add{
    background: linear-gradient(135deg,#42e695,#3bb2b8);
    border:none;
    color:#fff;
    border-radius:50px;
    padding:6px 16px;
}

.btn-warning,.btn-danger{
    border-radius:50px;
}

.badge-male{
    background:#4facfe;
}
.badge-female{
    background:#fa709a;
}

.modal-content{
    border-radius:20px;
}

input.form-control{
    border-radius:12px;
}

.footer-text{
    color:#fff;
    opacity:0.8;
}
</style>
</head>

<body>
<div class="container mt-5">

<div class="card shadow-lg">
<div class="card-header text-white d-flex justify-content-between align-items-center">
<h4 class="mb-0">🌈 CRUD USERS</h4>
<button class="btn btn-add" onclick="openAdd()">➕ เพิ่มข้อมูล</button>
</div>

<div class="card-body bg-white">
<table class="table table-hover align-middle text-center">
<thead>
<tr>
<th>ID</th>
<th>ชื่อ</th>
<th>เพศ</th>
<th>โทร</th>
<th>Email</th>
<th>วันเกิด</th>
<th>จัดการ</th>
</tr>
</thead>
<tbody>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['name']) ?></td>
<td>
<?php if($u['sex']=='ชาย'): ?>
<span class="badge badge-male">ชาย</span>
<?php else: ?>
<span class="badge badge-female">หญิง</span>
<?php endif; ?>
</td>
<td><?= $u['phone'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['birthday'] ?></td>
<td>
<button class="btn btn-warning btn-sm" onclick="editUser(<?= $u['id'] ?>)">✏️</button>
<button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $u['id'] ?>,'<?= $u['name'] ?>')">🗑️</button>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>

<p class="text-center mt-3 footer-text">PDO + AJAX + Bootstrap • Fileเดียวจบ</p>
</div>

<!-- ===== FORM MODAL ===== -->
<div class="modal fade" id="formModal">
<div class="modal-dialog">
<div class="modal-content">
<form id="userForm">
<div class="modal-header">
<h5 id="modalTitle"></h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id" id="uid">
<input type="hidden" name="action" id="action">

<input class="form-control mb-2" name="name" id="uname" placeholder="ชื่อ" required>

<div class="mb-2 text-center">
<label><input type="radio" name="sex" value="ชาย"> ชาย</label>
<label class="ms-4"><input type="radio" name="sex" value="หญิง"> หญิง</label>
</div>

<input class="form-control mb-2" name="phone" id="uphone" placeholder="โทร">
<input class="form-control mb-2" name="email" id="uemail" placeholder="Email">
<input class="form-control" type="date" name="birthday" id="ubirthday">
</div>

<div class="modal-footer">
<button class="btn btn-success rounded-pill px-4">💾 บันทึก</button>
</div>
</form>
</div>
</div>
</div>

<!-- ===== DELETE MODAL ===== -->
<div class="modal fade" id="deleteModal">
<div class="modal-dialog modal-sm">
<div class="modal-content text-center">
<div class="modal-header bg-danger text-white">
<h5>ยืนยันการลบ</h5>
</div>
<div class="modal-body">
<p id="deleteText"></p>
</div>
<div class="modal-footer justify-content-center">
<button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
<button class="btn btn-danger" onclick="deleteUser()">ลบ</button>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const formModal = new bootstrap.Modal(document.getElementById('formModal'));
const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

const uid=document.getElementById('uid'),
uname=document.getElementById('uname'),
uphone=document.getElementById('uphone'),
uemail=document.getElementById('uemail'),
ubirthday=document.getElementById('ubirthday'),
action=document.getElementById('action');

let deleteId=0;

userForm.addEventListener('submit',e=>{
e.preventDefault();
fetch('',{method:'POST',body:new FormData(e.target)})
.then(()=>location.reload());
});

function openAdd(){
userForm.reset();
action.value='add';
modalTitle.innerText='➕ เพิ่มข้อมูล';
formModal.show();
}

function editUser(id){
fetch('',{
method:'POST',
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`action=get&id=${id}`
})
.then(r=>r.json())
.then(d=>{
uid.value=d.id;
uname.value=d.name;
uphone.value=d.phone;
uemail.value=d.email;
ubirthday.value=d.birthday;
document.querySelector(`input[name=sex][value="${d.sex}"]`).checked=true;
action.value='update';
modalTitle.innerText='✏️ แก้ไขข้อมูล';
formModal.show();
});
}

function confirmDelete(id,name){
deleteId=id;
deleteText.innerText=`ต้องการลบ "${name}" ใช่หรือไม่?`;
deleteModal.show();
}

function deleteUser(){
fetch('',{
method:'POST',
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`action=delete&id=${deleteId}`
}).then(()=>location.reload());
}
</script>
</body>
</html>
