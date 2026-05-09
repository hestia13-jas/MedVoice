<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$role = $conn->query("SELECT role FROM users WHERE id=".$_SESSION['user_id'])->fetch_assoc()['role'];
if($role!='admin'){ echo "Access denied"; exit; }

$clinics = $conn->query("SELECT * FROM clinics ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Clinics | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f0f2f7;}
.container{padding:40px;max-width:1200px;margin:auto;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.08);}
th,td{padding:12px;text-align:left;border-bottom:1px solid #eee;}
th{background:#1c57b2;color:#fff;}
tr:hover{background:#f9f9f9;}
.btn{padding:6px 12px;border:none;border-radius:6px;color:#fff;cursor:pointer;margin-right:5px;}
.btn.edit{background:#3a8dff;}
.btn.delete{background:#ff4d4d;}
</style>
</head>
<body>
<div class="container">
<h1>Clinics</h1>
<table>
<tr><th>ID</th><th>Name</th><th>Type</th><th>Location</th><th>Actions</th></tr>
<?php foreach($clinics as $cl): ?>
<tr>
<td><?php echo $cl['id']; ?></td>
<td><?php echo $cl['clinic_name']; ?></td>
<td><?php echo $cl['type']; ?></td>
<td><?php echo $cl['location'].' / '.$cl['barangay']; ?></td>
<td>
<button class="btn edit" onclick="alert('Edit ID <?php echo $cl['id']; ?>')">Edit</button>
<button class="btn delete" onclick="if(confirm('Delete ID <?php echo $cl['id']; ?>')) alert('Deleted')">Delete</button>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
