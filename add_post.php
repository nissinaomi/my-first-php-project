<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];

    $sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        echo "Post Added Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add New Post</h2>

<form method="POST">
    Title:<br>
    <input type="text" name="title"><br><br>

    Content:<br>
    <textarea name="content"></textarea><br><br>

    <input type="submit" value="Add Post">
</form>