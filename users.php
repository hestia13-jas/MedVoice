<?php
session_start();
require 'db_connect.php';

// Admin check
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
$role = $conn->query("SELECT role FROM users WHERE id=$user_id")->fetch_assoc()['role'];
if($role!='admin'){ echo "Access denied"; exit; }

// Fetch users
$users = $conn->query("SELECT id, first_name, last_name, email, role, last_login FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
<h1>Users</h1>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Last Login</th><th>Actions</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?php echo $u['id']; ?></td>
<td><?php echo $u['first_name'].' '.$u['last_name']; ?></td>
<td><?php echo $u['email']; ?></td>
<td><?php echo ucfirst($u['role']); ?></td>
<td><?php echo $u['last_login']; ?></td>
<td>
<button class="btn edit" onclick="alert('Edit ID <?php echo $u['id']; ?>')">Edit</button>
<button class="btn delete" onclick="if(confirm('Delete ID <?php echo $u['id']; ?>')) alert('Deleted')">Delete</button>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
