<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงข้อมูลจากฐานข้อมูล</title>

    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f0f4ff;
            margin: 0;
            padding: 20px;
        }

        h1{
            text-align:center;
            margin-bottom:25px;
            color:#2c3e50;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: #4a76f7;
            color:white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f6f8ff;
        }

        tr:hover {
            background:#dfe8ff;
            transition:.2s;
        }

        .noData {
            text-align:center;
            margin-top:20px;
            font-size:18px;
            color:#555;
        }
    </style>
</head>
<body>

<h1>แสดงข้อมูลจากฐานข้อมูล</h1>

<?php
    include 'db_connect.php';

    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        echo "<table>";
        echo "<tr>
                <th>รหัส</th>
                <th>ชื่อ - สกุล</th>
                <th>เพศ</th>
                <th>โทรศัพท์</th>
                <th>อีเมล</th>
                <th>วันเกิด</th>
              </tr>";

        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['sex']."</td>
                    <td>".$row['phone']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['birthday']."</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='noData'>ยังไม่มีข้อมูลในฐานข้อมูล</p>";
    }

    mysqli_close($conn);
?>

</body>
</html>
