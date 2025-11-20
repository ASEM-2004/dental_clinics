<?php include 'db_connection.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            background-color: #f0f8ff;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background-color: #1e90ff;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #0d6efd;
        }
        a {
            color: #1e90ff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>حجز موعد في عيادة الأسنان</h2>
        <form action="book_appointment.php" method="POST">
            الاسم:
            <input type="text" name="name" required>
            الهاتف:
            <input type="text" name="phone" required>
            البريد الإلكتروني:
            <input type="email" name="email" required>
            الطبيب:
            <select name="doctor_id">
                <?php
                $result = $conn->query("SELECT * FROM doctors");
                while($row = $result->fetch_assoc()){
                    echo "<option value='{$row['id']}'>{$row['name']} - {$row['specialty']}</option>";
                }
                ?>
            </select>
            التاريخ:
            <input type="date" name="date" required>
            الوقت:
            <input type="time" name="time" required>
            <input type="submit" value="حجز">
            git 
        </form>
    </div>
</body>
</html>
