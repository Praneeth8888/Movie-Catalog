<?php
include "db.php";

$movie_name = $_POST['movie_name'];
$genre = $_POST['genre'];
$rating = $_POST['rating'];

$sql = "INSERT INTO movies (movie_name, genre, rating)
        VALUES ('$movie_name', '$genre', '$rating')";

mysqli_query($conn, $sql);

header("Location: index.html");
?>
