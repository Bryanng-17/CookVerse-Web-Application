<?php
include("../login/auth.php");
require('../database/database.php');

$entries = [];
$filter = '';
$comp_title = '';

// Check if a valid competition ID is passed via GET
if (isset($_GET['comp_id']) && is_numeric($_GET['comp_id'])) {
    $comp_id = intval($_GET['comp_id']);
    $filter = "WHERE ce.comp_id = $comp_id";

    // Get the title of the selected competition
    $title_query = "SELECT title FROM competitions WHERE comp_id = $comp_id";
    $title_result = mysqli_query($con, $title_query);
    if ($title_row = mysqli_fetch_assoc($title_result)) {
        $comp_title = $title_row['title'];
    }
}

// Fetch entries along with user info and vote count
$query = "
    SELECT ce.*, u.user_name, COUNT(v.vote_id) AS total_votes
    FROM competitions_entries ce
    JOIN users u ON ce.user_key = u.user_key
    LEFT JOIN votes v ON ce.entry_id = v.entry_id
    $filter
    GROUP BY ce.entry_id
    ORDER BY total_votes DESC, ce.entry_id ASC
";

$result = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $entries[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Competition Entries</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <h2>Competition Entries <?= $comp_title ? "for \"$comp_title\"" : "" ?></h2>
    <?php if (empty($entries)): ?>
        <div class="alert alert-info">No entries found for this competition.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Rank</th>
                    <th>Recipe</th>
                    <th>User</th>
                    <th>Description</th>
                    <th>Ingredients</th>
                    <th>Image</th>
                    <th>Total Votes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rank = 1;
                $prevVotes = null;
                $actualRank = 1;
                $sameRankCount = 0;

                foreach ($entries as $i => $entry):
                    if ($prevVotes !== null) {
                        if ($entry['total_votes'] < $prevVotes) {
                            $actualRank = $rank;
                            $sameRankCount = 0;
                        } else {
                            $sameRankCount++;
                        }
                    }
                    $displayedRank = ($sameRankCount > 0) ? "=$actualRank" : $actualRank;
                    $prevVotes = $entry['total_votes'];
                ?>
                    <tr>
                        <td><?= $displayedRank ?></td>
                        <td><?= htmlspecialchars($entry['recipe_name']) ?></td>
                        <td><?= htmlspecialchars($entry['user_name']) ?></td>
                        <td><?= htmlspecialchars($entry['recipe_description']) ?></td>
                        <td><?= htmlspecialchars($entry['recipe_ingredients']) ?></td>
                        <td><img src="../asset/Image/<?= $entry['recipe_image'] ?>" width="80"></td>
                        <td><?= $entry['total_votes'] ?></td>
                        <td>
                            <a href="admin_edit_entry.php?id=<?= $entry['entry_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="admin_delete_entry.php?id=<?= $entry['entry_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this entry?')">Delete</a>
                        </td>
                    </tr>
                <?php
                    $rank++;
                endforeach ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
