<?php 
include "../config/db.php";
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = ?";
$data = $conn->prepare($sql);
$data->execute([$id]);
$student = $data->fetch();

?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Studentni tahrirlash</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Student qo‘shish</h2>

    <form action="update.php" method="Post">
        
        <div class="form-group">
            <input type="hidden" name="id" value="<?= $student['id'] ?>">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= $student['first_name']?>"required>
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= $student['last_name']?>" required>
        </div>

        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" value="<?= $student['age']?>">
        </div>

        <div class="form-group">
            <label>Class Name</label>
            <input type="text" name="class_name" value="<?= $student['class_name']?>" >
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= $student['phone']?>">
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="<?= $student['address']?>">
        </div>

        <button type="submit" class="btn">Saqlash</button>

    </form>
</div>

</body>
</html>