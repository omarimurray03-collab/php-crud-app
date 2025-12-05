<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD App</title>
</head>
<body>

<h2>User List</h2>
<a href="create.php">Add New User</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM users");

while($row = $result->fetch_assoc()):
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
 <a href="update.php?id=<?= $row['id']; ?>">Edit</a>

        <a href="delete.php?id=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
