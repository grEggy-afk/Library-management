<?php
require "db.php";

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = htmlspecialchars(trim($_POST["title"]));
    $author = htmlspecialchars(trim($_POST["author"]));
    $genre = htmlspecialchars(trim($_POST["genre"]));
    $year = $_POST["publication_year"];
    $publisher = htmlspecialchars(trim($_POST["publisher"]));
    $price = $_POST["price"];

    $update = $conn->prepare("UPDATE books 
                              SET title=?, author=?, genre=?, publication_year=?, publisher=?, price=?
                              WHERE id=?");

    $update->bind_param("sssissi", $title, $author, $genre, $year, $publisher, $price, $id);

    $update->execute();
    header("Location: index.php");
    exit();
}
?>

<h2>Edit the Book Section</h2>

<form method="POST">
    Title: <input type="text" name="title" value="<?= $book['title'] ?>" required><br><br>
    Author: <input type="text" name="author" value="<?= $book['author'] ?>" required><br><br>
    Genre: <input type="text" name="genre" value="<?= $book['genre'] ?>" required><br><br>
    Publication Year: <input type="number" name="publication_year" value="<?= $book['publication_year'] ?>" required><br><br>
    Publisher: <input type="text" name="publisher" value="<?= $book['publisher'] ?>" required><br><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $book['price'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>

<a href="index.php" style="border:5px solid black; padding:8px; text-decoration:none;">Back</a>
