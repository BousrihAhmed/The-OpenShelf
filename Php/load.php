<?php

$host = "localhost";
$username = "root";
$password = "";
$dbname = "OpenShelf";

$conn = mysqli_connect($host, $username, $password, $dbname) or die("Connection failed: " . mysqli_connect_error());
echo "query successful";
echo '<main id="grid">';

$username = $_GET['username'];

$sql = "SELECT * FROM collection WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo '<div class="card">';

        echo '<div class="cover" style="background-image: url(\'' . $row['cover'] . '\');">';
        echo '</div>';

        echo '<div class="body">';

        echo '<h3>' . $row['title'] . '</h3>';

        echo '<p class="meta">Status: ' . $row['status'] . '</p>';

        echo '<p class="meta">Rating: ' . $row['rating'] . '</p>';

        echo '</div>';

        echo '</div>';
    }
} else {
    echo '<p class="empty">No items in the collection.</p>';
}

echo '</main>';

mysqli_close($conn);
