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
    <title>Student ma'lumotlari</title>

<style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            width: 400px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 12px;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .info strong {
            display: inline-block;
            width: 120px;
        }

        .btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Student ma'lumotlari</h2>

    <!-- Bu joyga backenddan ma'lumot keladi -->
    <div class="info"><strong>First Name:</strong> Ali</div>
    <div class="info"><strong>Last Name:</strong> Valiyev</div>
    <div class="info"><strong>Age:</strong> 20</div>
    <div class="info"><strong>Class:</strong> 10-A</div>
    <div class="info"><strong>Phone:</strong> +998901234567</div>
    <div class="info"><strong>Address:</strong> Tashkent</div>

    <a href="#" class="btn">Ortga</a>
</div>

</body>
</html>