<?php
require "db.php";

$result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Management System</title>
</head>
<body>

<h2>Management System of Book</h2>

<table border="10" cellpadding="20">
    <tr>
        <th>Book ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Publisher</th>
        <th>ISBN</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['author']) ?></td>
    <td><?= htmlspecialchars($row['genre']) ?></td>
    <td><?= $row['publication_year'] ?></td>
    <td><?= htmlspecialchars($row['publisher']) ?></td>
    <td><?= $row['isbn'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit Book?</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this book?')">Delete Book?</a>
    </td>
</tr>

<?php endwhile; ?>

</table>
<br>
<a href="add.php" style="border:5px solid black; padding:8px; text-decoration:none;">
    Insert Books
</a>
</body>
</html>
