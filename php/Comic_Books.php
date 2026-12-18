<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Collection</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Edu+VIC+WA+NT+Beginner:wght@400..700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="Collection.css" />
</head>

<body>
    <header>
        <h1 id="heading">Comic Book Collection</h1>
        <p id="who">No shelf open yet.</p>
    </header>
    <?php
    require 'php/connection.php';
    ?>

    <p id="msg" role="status">
        Type a username in the panel on the right and press Open shelf.
    </p>

    <section id="tools">
        <form id="add_form" method="post">
            <input id="f_title" name="title" placeholder="Title" required />
            <select id="f_status" name="status">
                <option value="Playing">Playing</option>
                <option value="Completed">Completed</option>
                <option value="Wishlist">Wishlist</option>
            </select>
            <input id="f_rating" name="rating" type="number" min="0" max="10" value="0" title="Rating 0-10" />
            <input id="f_cover" name="cover" placeholder="Cover image link" />
            <button type="submit">Add to shelf</button>
        </form>
    </section>


    <?php


    $username = $_GET['username'];

    if (isset($_GET["username"])) {
        $username = trim($_GET["username"]);
    } else {
        echo "Please enter a username in the collection panel.";
        mysqli_close($conn);
        die();
    }

    $user_sql = "SELECT id FROM users WHERE username = '$username'";
    $user_result = mysqli_query($conn, $user_sql);
    if (mysqli_num_rows($user_result) == 0) {
        $insert_user = "INSERT INTO users (username) VALUES ('$username')";
        mysqli_query($conn, $insert_user);
        $user_result = mysqli_query($conn, $user_sql);
    }
    $user_row = mysqli_fetch_array($user_result);
    $user_id = (int)$user_row["id"];

    if (isset($_POST["title"])) {
        $title = trim($_POST["title"]);
        $category = "Comic_Books";
        $status = isset($_POST["status"]) ? trim($_POST["status"]) : "";
        $rating = isset($_POST["rating"]) ? (int)$_POST["rating"] : 0;
        $cover = isset($_POST["cover"]) ? trim($_POST["cover"]) : "";

        if ($title <> "" && $username <> "") {
            $insert_sql = "INSERT INTO collection (user_id, title, category, status, rating, cover) VALUES (" . $user_id . ", '" . $title . "', '" . $category . "', '" . $status . "', " . $rating . ", '" . $cover . "')";
            $insert_res = mysqli_query($conn, $insert_sql);
            if (!$insert_res) {
                echo "Insert error: " . mysqli_error($conn);
            }
        }
    }

    echo "<main id='grid'>";
    $items_sql = "SELECT * FROM collection WHERE user_id = $user_id AND category = 'Comic_Books' ORDER BY category, id DESC";
    $items_result = mysqli_query($conn, $items_sql);
    if (mysqli_num_rows($items_result) > 0) {
        while ($item = mysqli_fetch_array($items_result)) {
            echo '<div class="card"><div class="body">';
            echo '<img src="' . $item["cover"] . '" alt="Cover image" />';
            echo '<h3>' . $item["title"] . '</h3>';
            echo '<p class="meta">Status: ' . $item["status"] . '</p>';
            echo '<p class="meta">Rating: ' . (int)$item["rating"] . '/10</p>';
            echo '</div></div>';
        }
    } else {
        echo '<p class="empty">Your collection is empty. Choose a category to add something.</p>';
    }

    ?>

    <script src="JS/collection.js"></script>
</body>

</html>