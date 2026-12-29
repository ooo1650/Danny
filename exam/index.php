<?php
/*
HOW TO CHANGE THIS PAGE FOR ANOTHER QUESTION
Example: movies -> gym

STEP 1: table name      exam_movies -> exam_members   (2 places)
STEP 2: column names    title, rating -> name, months
        ID column       movieID -> memberID
STEP 3: page heading    My Movies -> Gym Members
STEP 4: form inputs     name="..." must be the same as the column name
STEP 5: cards           change the label and the column name

Look for the STEP comments below. Everything else stays the same.
If you use a new file name, change it in header("Location: ...") too.
See gym.php and inventory.php for finished examples.
*/

require "connect.php";

// when the button is clicked, save the new row
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // STEP 2: column names inside $_POST
    $title = $_POST["title"];
    $rating = $_POST["rating"];

    // STEP 1 and 2: table name and column names (one ? for each column)
    $stmt = $pdo->prepare("INSERT INTO exam_movies (title, rating) VALUES (?, ?)");
    $stmt->execute([$title, $rating]);

    // go back to the page
    header("Location: index.php");
    exit;
}

// get all the rows
// STEP 1: table name
$stmt = $pdo->query("SELECT * FROM exam_movies");
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Movies</title>
</head>
<body>
    <!-- STEP 3: heading (and the title above) -->
    <h1>My Movies</h1>

    <!-- STEP 4: inputs and button text -->
    <form method="post">
        Title: <input type="text" name="title" required>

        Rating:
        <select name="rating">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>

        <button type="submit">Add Movie</button>
    </form>

    <!-- STEP 5: labels and column names -->
    <?php foreach ($rows as $row) { ?>
        <div class="card">
            <p>ID: <?php echo htmlspecialchars($row["movieID"]); ?></p>
            <p>Title: <?php echo htmlspecialchars($row["title"]); ?></p>
            <p>Rating: <?php echo htmlspecialchars($row["rating"]); ?></p>
        </div>
    <?php } ?>
</body>
</html>
