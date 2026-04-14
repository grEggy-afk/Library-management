<?php
require "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = htmlspecialchars(trim($_POST["title"]));
    $author = htmlspecialchars(trim($_POST["author"]));
    $genre = htmlspecialchars(trim($_POST["genre"]));
    $year = trim($_POST["publication_year"]);
    $publisher = htmlspecialchars(trim($_POST["publisher"]));
    $isbn = trim($_POST["isbn"]);
    $price = trim($_POST["price"]);

    if (empty($title)) $errors[] = "Title must not be empty.";
    if (empty($author)) $errors[] = "Author must not be empty.";
    if (!is_numeric($year) || $year < 1000 || $year > date("Y"))
        $errors[] = "Invalid publication year please insert it  correctly.";
    if (!is_numeric($price) || $price <= 0)
        $errors[] = "Price must be a valid number.";

    if (!preg_match("/^[0-9\-]+$/", $isbn))
        $errors[] = "Invalid ISBN format.";

    
    $check = $conn->prepare("SELECT id FROM books WHERE isbn = ?");
    $check->bind_param("s", $isbn);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $errors[] = "ISBN already exists.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, publication_year, publisher, isbn, price)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssissd", $title, $author, $genre, $year, $publisher, $isbn, $price);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        }
    }
}
?>

<h2>Insert The Book Section</h2>

<?php foreach ($errors as $error): ?>
<p style="color:red;"><?= $error ?></p>
<?php endforeach; ?>

<form method="POST">
    Title: <input type="text" name="title" required><br><br>
    Author: <input type="text" name="author" required><br><br>
    Genre: <input type="text" name="genre" required><br><br>
    Publication Year: <input type="number" name="publication_year" required><br><br>
    Publisher: <input type="text" name="publisher" required><br><br>
    ISBN: <input type="text" name="isbn" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    <button type="submit">Save</button>
</form>

<a href="index.php" style="border:5px solid black; padding:8px; text-decoration:none;"> Back</a>
