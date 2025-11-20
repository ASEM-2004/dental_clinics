<?php
include 'db_connection.php';
    
// تغيير حالة الموعد إذا تم الضغط على زر
if(isset($_GET['id']) && isset($_GET['status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];
    $conn->query("UPDATE appointments SET status='$status' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>المواعيد</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            background-color: #e6f2ff;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #004080;
            margin-bottom: 20px;
        }
        table {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            border-radius: 10px;
            overflow: hidden;
            background-color: #ffffff;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #0073e6;
            color: white;
            font-size: 16px;
        }
        tr.pending { background-color: #fff9c4; font-weight: bold; }
        tr.confirmed { background-color: #c8e6c9; font-weight: bold; }
        tr.done { background-color: #b0bec5; color: #fff; font-weight: bold; }
        tr.cancelled { background-color: #ffcdd2; font-weight: bold; }
        tr:hover { background-color: #d1ecf1; }
        a.button {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin: 2px;
            font-size: 0.9em;
            transition: 0.3s;
            display: inline-block;
        }
        a.pending { background-color: #fbc02d; color: #000; }
        a.pending:hover { background-color: #f9a825; }
        a.confirmed { background-color: #43a047; }
        a.confirmed:hover { background-color: #388e3c; }
        a.done { background-color: #546e7a; }
        a.done:hover { background-color: #455a64; }
        a.cancelled { background-color: #e53935; }
        a.cancelled:hover { background-color: #c62828; }
    </style>
</head>
<body>
    <h2>المواعيد الحالية</h2>
    <table>
        <tr>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>المريض</th>
            <th>الطبيب</th>
            <th>الحالة</th>
            <th>تغيير الحالة</th>
        </tr>
        <?php
        $result = $conn->query("
            SELECT a.id, a.date, a.time, p.name AS patient, d.name AS doctor, a.status
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
        ");
        while($row = $result->fetch_assoc()){
            $statusClass = $row['status'];
            echo "<tr class='{$statusClass}'>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['patient']}</td>
                    <td>{$row['doctor']}</td>
                    <td>{$row['status']}</td>
                    <td>
                        <a class='pending button' href='?id={$row['id']}&status=pending'>معلق</a>
                        <a class='confirmed button' href='?id={$row['id']}&status=confirmed'>مؤكد</a>
                        <a class='done button' href='?id={$row['id']}&status=done'>تم</a>
                        <a class='cancelled button' href='?id={$row['id']}&status=cancelled'>ملغى</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
