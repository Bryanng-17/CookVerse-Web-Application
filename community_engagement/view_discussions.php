<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_key'])) {
    echo "<p>You are not logged in.</p><p><a href='login.php'>Login</a></p>";
    exit();
}

$user_key = $_SESSION['user_key'];

// Handle deletion of discussions
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($con, $_GET['delete_id']);
    $delete_query = "DELETE FROM discussions WHERE discussion_id='$delete_id' AND user_key='$user_key'";
    if (mysqli_query($con, $delete_query)) {
        $deletion_message = "<p style='color: green;'>Discussion deleted successfully.</p>";
        $deletion_type = "success";
    } else {
        $deletion_message = "<p style='color: red;'>Error deleting discussion: " . mysqli_error($con) . "</p>";
        $deletion_type = "danger";
    }
}


$result = mysqli_query($con, "SELECT d.*, u.user_name FROM discussions d JOIN users u ON d.user_key = u.user_key ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Discussions</title>
    <link rel="stylesheet" href="../css/v1.css">
    <style>
        body {
            color: #24292e;
            background-color: #f6f8fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
        }

        .discussion-container {
            max-width: 1012px;
            margin: 30px auto;
            background-color: #fff;
            border: 1px solid #e1e4e8;
            border-radius: 6px;
            box-shadow: 0 1px 0 rgba(27, 31, 35, 0.04);
            padding: 20px;
        }

        .discussion-header {
            padding-bottom: 16px;
            border-bottom: 1px solid #e1e4e8;
            margin-bottom: 20px;
        }

        .discussion-title {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.25;
            color: #24292e;
        }

        .discussion-list {
            list-style: none;
            padding: 0;
        }

        .discussion-item {
            background-color: #fff;
            border: 1px solid #e1e4e8;
            border-radius: 6px;
            margin-bottom: 15px;
            padding: 15px;
            box-shadow: 0 1px 0 rgba(27, 31, 35, 0.04);
        }

        .discussion-item:hover {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .discussion-meta {
            font-size: 14px;
            color: #586069;
            margin-bottom: 10px;
        }

        .discussion-actions {
            margin-top: 10px;
            display: flex; 
            gap: 5px; 
            align-items: center; 
        }

        .btn {
            padding: 8px 12px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }

        .btn-primary {
            color: #fff;
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-primary:hover {
            background-color: #22863a;
            border-color: #1e7e34;
        }

        .btn-outline-primary {
            color: #007bff;
            background-color: transparent;
            border-color: #007bff;
        }

        .btn-outline-primary:hover {
            color: #fff;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-danger {
            color: #fff;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-warning {
            color: #212529;
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .btn-secondary {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 6px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }

        .back-links {
            margin-top: 20px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .fa-pencil-alt {
            margin-right: 3px;
        }
    </style>
    <?php include($path . "include/header.php"); ?>
</head>
<body>
    <?php include($path."include/navbar.php"); ?>

    <div class="container-fluid py-4">
        <div class="discussion-container">
            <div class="discussion-header">
                <h1 class="discussion-title"><i class="fa-solid fa-comments"></i> Community Discussions</h1>
                <div class="mt-2">
                    <a href="create_discussion.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Start a New Discussion</a>
                </div>
            </div>

            <?php if (isset($deletion_message)): ?>
                <div class="alert alert-<?php echo $deletion_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $deletion_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'unauthorized'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-exclamation-triangle"></i> You are not authorized to edit this discussion.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <ul class="discussion-list">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <li class="discussion-item">
                            <h5 class="mb-0"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <div class="discussion-meta">
                                Posted by: <?php echo htmlspecialchars($row['user_name']); ?> on <?php echo date('F d, Y \a\t g:i A', strtotime($row['created_at'])); ?>
                                <?php if (!empty($row['modified_at'])): ?>
                                    <br><small><i class="fa-solid fa-clock"></i> Last modified: <?php echo date('F j, Y \a\t g:i a', strtotime($row['modified_at'])); ?></small>
                                <?php endif; ?>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 200))); ?>
                                <?php if (strlen($row['content']) > 200): ?>
                                    <span>...</span>
                                <?php endif; ?>
                            </p>
                            <div class="discussion-actions">
                                <a href="view_discussion_details.php?id=<?php echo $row['discussion_id']; ?>" class="btn btn-outline-primary">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                <?php if ($row['user_key'] == $user_key): ?>
                                    <a href="edit_discussion.php?id=<?php echo $row['discussion_id']; ?>" class="btn btn-warning">
                                        <i class="fa-solid fa-pencil-alt"></i> Edit
                                    </a>
                                    <a href="view_discussions.php?delete_id=<?php echo $row['discussion_id']; ?>"
                                       onclick="return confirm('Are you sure you want to delete this discussion?');"
                                       class="btn btn-danger">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="alert alert-info">
                    No discussions found. Be the first to start a discussion!
                </div>
            <?php endif; ?>

            <div class="back-links mt-3">
                <a href="../login/dashboard.php" class="btn btn-secondary"><i class="fa-solid fa-home"></i> Back to Dashboard</a>
            </div>
        </div>
    </div>

    <?php include($path."include/footer.php"); ?>
</body>
</html>