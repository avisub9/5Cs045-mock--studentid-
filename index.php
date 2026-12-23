<?php
require 'connect.php';

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>MOVIE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Exam movie</h1>


    <form method="post">
        <label>Title:</label><br>
        <input type="text" name="title"><br>

        <label>Rating:</label><br>
        <select name="Rating">
        	<option value="1">1</option>
        	<option value="2">2</option>
        	<option value="3">3</option>
        	<option value="4">4</option>
        	<option value="5">5</option>
            </select><br>


        <button type="submit">Save Book</button>
        <a href="index.php">Cancel</a>
    </form>

          
        <h2>Books Cards</h2>
    <div class="card-container">
        <?php
        $result = $conn->query("SELECT  title, Rating FROM EXAM_MOVIES");
        while($row = $result->fetch()) {
            echo "<div class='card'>";
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p>Rating: " . htmlspecialchars($row['Rating']) . "</p>";
            echo "</div>";
        }
        ?>
    </div>


        
    


</body>
</html>
