<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$servername = "db-server";
$username = "root";
$password = "password123"; // *** เปลี่ยนตรงนี้เป็นรหัสผ่านที่คุณพิมพ์ไว้ในไฟล์ .db_root_pass.txt ***
$dbname = "event_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// เช็คการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Registration System</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #dddddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>รายชื่อนักศึกษาที่ลงทะเบียน (Event Registration)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Submitted At</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // วนลูปแสดงข้อมูล
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["student_id"] . "</td>
                        <td>" . $row["full_name"] . "</td>
                        <td>" . $row["username"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td>" . $row["status"] . "</td>
                        <td>" . $row["submitted_at"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>ไม่มีข้อมูลในระบบ</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>