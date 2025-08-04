<?php
include("../login/auth.php");
require('../database/database.php');

if (isset($_GET['comp_id'])) {
    $_SESSION['comp_id'] = $_GET['comp_id'];
}

// Retrieve comp_id from session
if (isset($_SESSION['comp_id'])) {
    $comp_id = $_SESSION['comp_id'];

    // Fetch title from DB
    $title = "Competition";
    $titleQuery = "SELECT title FROM competitions WHERE comp_id = $comp_id";
    $titleResult = mysqli_query($con, $titleQuery);
    if ($titleRow = mysqli_fetch_assoc($titleResult)) {
        $title = $titleRow['title'];
    }
} else {
    die("Error: No competition selected.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Rankings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow">
        <h2 class="mb-4">Ranking for <?php echo $title; ?></h2>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Rank</th>
                        <th>Recipe Name</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Total Votes</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = "
                    SELECT ce.entry_id, ce.recipe_name, ce.recipe_description, ce.recipe_image, COUNT(v.vote_id) AS total_votes
                    FROM competitions_entries ce
                    LEFT JOIN votes v ON ce.entry_id = v.entry_id
                    WHERE ce.comp_id = $comp_id
                    GROUP BY ce.entry_id
                    ORDER BY total_votes DESC
                ";

                $result = mysqli_query($con, $query);

                $rank = 1;
                $prevVotes = null;
                $sameRankCount = 0;
                $actualRank = 1;
                $hasEntries = false;

                while ($row = mysqli_fetch_assoc($result)) {
                    $hasEntries = true;

                    if ($prevVotes !== null) {
                        if ($row['total_votes'] < $prevVotes) {
                            $actualRank = $rank;
                            $sameRankCount = 0;
                        } else {
                            $sameRankCount++;
                        }
                    }

                    $displayedRank = ($sameRankCount > 0) ? "=$actualRank" : $actualRank;
                    $prevVotes = $row['total_votes'];
                ?>
                    <tr>
                        <td><?php echo $displayedRank; ?></td>
                        <td><?php echo htmlspecialchars($row["recipe_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["recipe_description"]); ?></td>
                        <td>
                            <img src="../asset/Image/<?php echo htmlspecialchars($row["recipe_image"]); ?>" width="100" height="100" alt="Recipe Image">
                        </td>
                        <td><?php echo $row['total_votes']; ?></td>
                    </tr>
                <?php
                    $rank++;
                }

                if (!$hasEntries) {
                    echo '<tr><td colspan="5" class="text-center">No entries found for this competition.</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
