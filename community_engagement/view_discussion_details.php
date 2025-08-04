<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";
$user_key = $_SESSION['user_key'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $discussion_id = mysqli_real_escape_string($con, $_GET['id']);

    // Handle comment submission and replies
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment_content'])) {
        $user_key = $_SESSION['user_key'];
        $comment_content = mysqli_real_escape_string($con, $_POST['comment_content']);
        $parent_id = isset($_POST['parent_comment_id']) ? mysqli_real_escape_string($con, $_POST['parent_comment_id']) : NULL;

        $insert_query = "INSERT INTO discussion_comments (user_key, discussion_id, content, parent_comment_id) VALUES ('$user_key', '$discussion_id', '$comment_content', " . ($parent_id !== NULL ? "'$parent_id'" : 'NULL') . ")";
        if (mysqli_query($con, $insert_query)) {
            $comment_submitted = true;
        } else {
            $comment_error = "Error adding comment: " . mysqli_error($con);
        }
    }

    // Fetch discussion details
    $discussion_result = mysqli_query($con, "SELECT d.*, u.user_name FROM discussions d JOIN users u ON d.user_key = u.user_key WHERE d.discussion_id = '$discussion_id'");
    $discussion = mysqli_fetch_assoc($discussion_result);

    if (!$discussion) {
        echo "<p>Discussion not found.</p>";
        exit();
    }
    
    // Fetch discussion images and videos
    $media_query = "SELECT * FROM discussion_media WHERE discussion_id = '$discussion_id' ORDER BY media_type";
    $media_result = mysqli_query($con, $media_query);
    $media_items = [];
    
    if ($media_result && mysqli_num_rows($media_result) > 0) {
        while ($media = mysqli_fetch_assoc($media_result)) {
            $media_items[] = $media;
        }
    }

    // Function to recursively fetch and display comments with replies
    function displayDiscussionComments($con, $discussion_id, $parent_id = NULL, $level = 0) {
        $sql = "SELECT dc.*, u.user_name
                FROM discussion_comments dc
                JOIN users u ON dc.user_key = u.user_key
                WHERE dc.discussion_id = ? AND dc.parent_comment_id ";

        if ($parent_id === NULL) {
            $sql .= "IS NULL";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $discussion_id);
        } else {
            $sql .= "= ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ii", $discussion_id, $parent_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0 && $level === 0) {
            echo "<p>No comments yet. Be the first to share your thoughts!</p>";
            return;
        }

        while ($row = $result->fetch_assoc()) {
            echo "<div class='comment' style='margin-left: " . ($level * 20) . "px;'>";
            echo "<div class='comment-header'>";
            echo "<strong>" . htmlspecialchars($row['user_name']) . "</strong> ";
            echo "<small class='text-muted'>(" . date('F d, Y \a\t g:i A', strtotime($row['created_at'])) . ")</small>";
            echo "</div>";
            echo "<div class='comment-content'>" . nl2br(htmlspecialchars($row['content'])) . "</div>";
            echo "<div class='comment-actions'>";
            echo "<a href='#' class='reply-link' data-comment-id='" . $row['dis_comment_id'] . "'><i class='fa-solid fa-reply'></i> Reply</a>";
            echo "</div>";

            // Reply form which is hidden by default
            echo "<div id='reply-form-" . $row['dis_comment_id'] . "' class='reply-form' style='display:none;'>";
            echo "<form method='POST'>";
            echo "<div class='mb-3'>";
            echo "<textarea name='comment_content' placeholder='Write your reply...' rows='3' class='form-control' required></textarea>";
            echo "</div>";
            echo "<input type='hidden' name='parent_comment_id' value='" . $row['dis_comment_id'] . "'>";
            echo "<button type='submit' class='btn btn-primary btn-sm'><i class='fa-solid fa-paper-plane'></i> Post Reply</button>";
            echo "<button type='button' class='btn btn-outline-secondary btn-sm cancel-reply' data-comment-id='" . $row['dis_comment_id'] . "'><i class='fa-solid fa-times'></i> Cancel</button>";
            echo "</form>";
            echo "</div>";

            // Display all replies
            displayDiscussionComments($con, $discussion_id, $row['dis_comment_id'], $level + 1);

            echo "</div>";
        }
    }

    // Get comment count
    $comment_count_query = "SELECT COUNT(*) as count FROM discussion_comments WHERE discussion_id = '$discussion_id'";
    $comment_count_result = mysqli_query($con, $comment_count_query);
    $comment_count = mysqli_fetch_assoc($comment_count_result)['count'];

} else {
    echo "<p>Invalid discussion ID.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($discussion['title']); ?> | Discussion</title>
    <link rel="stylesheet" href="../css/v1.css">
    <style>
        body {
            color: #24292e;
            background-color: #f6f8fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
        }

        .discussion-container {
            max-width: 1012px;
            margin: 0 auto;
            background-color: #fff;
            border: 1px solid #e1e4e8;
            border-radius: 6px;
            box-shadow: 0 1px 0 rgba(27, 31, 35, 0.04);
        }

        .discussion-header {
            padding: 16px;
            border-bottom: 1px solid #e1e4e8;
        }

        .discussion-title {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.25;
            color: #24292e;
        }

        .discussion-meta {
            margin-top: 8px;
            font-size: 14px;
            color: #586069;
            display: flex;
            justify-content: space-between;
        }

        .label {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 12px;
            background-color: #0366d6;
            color: #fff;
            margin-right: 4px;
        }

        .comment {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fff;
        }

        .comment:hover {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .comment-header {
            margin-bottom: 10px;
        }

        .comment-content {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .comment-actions {
            margin-top: 10px;
            color: #6c757d;
        }

        .comment-actions a {
            margin-right: 15px;
            color: #6c757d;
            text-decoration: none;
        }

        .comment-actions a:hover {
            color: #007bff;
            text-decoration: underline;
        }

        .reply-form {
            margin-top: 10px;
            margin-bottom: 15px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
        }

        .discussion-content {
            padding: 20px;
            line-height: 1.6;
            border-bottom: 1px solid #e1e4e8;
        }

        .comment-stats {
            margin-bottom: 15px;
            padding: 15px;
            background-color: #f6f8fa;
            border-radius: 6px;
            text-align: center;
        }

        .comment-section {
            padding: 20px;
        }

        .comment-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e1e4e8;
        }

        .add-comment-section {
            margin-top: 30px;
            padding: 20px;
            background-color: #f6f8fa;
            border-radius: 6px;
        }

        .back-links {
            margin-top: 20px;
            margin-bottom: 40px;
        }
        
        /* Media gallery styling */
        .media-gallery {
            margin: 20px 0;
            border-top: 1px solid #e1e4e8;
            padding-top: 20px;
        }
        
        .media-gallery-header {
            font-size: 18px;
            margin-bottom: 15px;
            color: #24292e;
            font-weight: 600;
        }
        
        .media-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .media-item {
            position: relative;
            width: 200px;
            height: 200px;
            border: 1px solid #e1e4e8;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .media-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }
        
        .media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Lightbox styles */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            padding: 20px;
            overflow: auto;
            text-align: center;
        }
        
        .lightbox-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .lightbox-caption {
            margin: auto;
            color: #ccc;
            font-size: 16px;
            padding: 10px 0;
        }
    </style>
    <?php include($path . "include/header.php"); ?>
</head>
<body>
    <?php include($path."include/navbar.php"); ?>

    <div class="container-fluid py-4">
        <div class="discussion-container">
            <div class="discussion-header">
                <h1 class="discussion-title"><?php echo htmlspecialchars($discussion['title']); ?></h1>
                <div class="discussion-meta">
                    <div>
                        <i class="fa-solid fa-user"></i> Posted by: <?php echo htmlspecialchars($discussion['user_name']); ?>
                    </div>
                    <div class="discussion-actions">
                                <?php if ($discussion['user_key'] == $user_key): ?>
                                    <a href="edit_discussion.php?id=<?php echo $discussion['discussion_id']; ?>" class="btn btn-warning">
                                        <i class="fa-solid fa-pencil-alt"></i> Edit
                                    </a>
                                    <a href="view_discussions.php?delete_id=<?php echo $discussion['discussion_id']; ?>"
                                       onclick="return confirm('Are you sure you want to delete this discussion?');"
                                       class="btn btn-danger">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>
                                <?php endif; ?>
                                <div></div>
                                <i class="fa-solid fa-calendar"></i> <?php echo date('F d, Y \a\t g:i A', strtotime($discussion['created_at'])); ?>
                                <div class="discussion-meta">
                                <?php if (!empty($discussion['modified_at'])): ?>
                                    <br><small><i class="fa-solid fa-clock"></i> Last modified: <?php echo date('F j, Y \a\t g:i a', strtotime($discussion['modified_at'])); ?></small>
                                <?php endif; ?>
                            </div>
                    </div>
                </div>
            </div>

            <div class="discussion-content">
                <?php echo nl2br(htmlspecialchars($discussion['content'])); ?>
            
            
            <?php if (!empty($media_items)): ?>
            <div class="media-gallery">
                <?php 
                $has_images = false;
                $has_videos = false;
                
                foreach ($media_items as $media) {
                    if ($media['media_type'] == 'image') $has_images = true;
                    if ($media['media_type'] == 'video') $has_videos = true;
                }
                ?>
                
                <?php if ($has_images): ?>
                <div class="media-gallery-header">
                    <i class="fa-solid fa-images"></i> Images
                </div>
                <div class="media-container">
                    <?php foreach ($media_items as $index => $media): ?>
                        <?php if ($media['media_type'] == 'image'): ?>
                        <div class="media-item">
                            <img src="../uploads/discussions/images/<?php echo htmlspecialchars($media['media_path']); ?>" 
                                 alt="Discussion image" 
                                 onclick="openLightbox(this, <?php echo $index; ?>)">
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($has_videos): ?>
                <div class="media-gallery-header">
                    <i class="fa-solid fa-video"></i> Videos
                </div>
                <div class="media-container">
                    <?php foreach ($media_items as $media): ?>
                        <?php if ($media['media_type'] == 'video'): ?>
                        <div class="media-item">
                            <video controls>
                                <source src="../uploads/discussions/videos/<?php echo htmlspecialchars($media['media_path']); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            </div>
            <?php endif; ?>

            <div class="comment-section">
                <div class="comment-header-bar">
                    <h3><i class="fa-solid fa-comments"></i> Comments</h3>
                    <span class="comment-count">
                        <?php echo number_format($comment_count); ?>
                        <?php echo $comment_count == 1 ? 'Comment' : 'Comments'; ?>
                    </span>
                </div>

                <?php
                if (isset($comment_submitted)) {
                    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                            <i class='fa-solid fa-check-circle'></i> Your comment has been added successfully!
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
                }
                if (isset($comment_error)) {
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            <i class='fa-solid fa-exclamation-triangle'></i> " . $comment_error . "
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
                }

                displayDiscussionComments($con, $discussion_id); // Display comments
                ?>

                <div class="add-comment-section">
                    <h4><i class="fa-solid fa-pen-to-square"></i> Add a Comment</h4>
                    <form method="POST" id="main-comment-form">
                        <div class="form-group mb-3">
                            <textarea name="comment_content" class="form-control" placeholder="Share your thoughts..." rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Post Comment</button>
                        <input type="hidden" name="id" value="<?php echo $discussion_id; ?>">
                    </form>
                </div>
            </div>
        </div>

        <div class="back-links">
            <a href="view_discussions.php" class="btn btn-secondary"><i class="fa-solid fa-list"></i> Back to All Discussions</a>
            <a href="../login/dashboard.php" class="btn btn-outline-secondary"><i class="fa-solid fa-home"></i> Back to Dashboard</a>
        </div>
    </div>
    
    <!-- Lightbox for image viewing -->
    <div id="imageLightbox" class="lightbox">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <img class="lightbox-content" id="lightboxImage">
        <div id="lightboxCaption" class="lightbox-caption"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle reply forms
            const replyLinks = document.querySelectorAll('.reply-link');
            replyLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const commentId = this.getAttribute('data-comment-id');
                    const replyForm = document.getElementById('reply-form-' + commentId);
                    replyForm.style.display = replyForm.style.display === 'block' ? 'none' : 'block';
                });
            });

            // Cancel reply buttons
            const cancelButtons = document.querySelectorAll('.cancel-reply');
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const commentId = this.getAttribute('data-comment-id');
                    const replyForm = document.getElementById('reply-form-' + commentId);
                    replyForm.style.display = 'none';
                });
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
        
        // Lightbox functionality
        function openLightbox(imgElement, index) {
            const lightbox = document.getElementById("imageLightbox");
            const lightboxImg = document.getElementById("lightboxImage");
            const caption = document.getElementById("lightboxCaption");
            
            lightbox.style.display = "block";
            lightboxImg.src = imgElement.src;
            caption.innerHTML = "Image " + (index + 1);
            
            // Add keyboard navigation support
            document.addEventListener('keydown', handleLightboxKeyPress);
        }
        
        function closeLightbox() {
            document.getElementById("imageLightbox").style.display = "none";
            document.removeEventListener('keydown', handleLightboxKeyPress);
        }
        
        function handleLightboxKeyPress(e) {
            if (e.key === "Escape") {
                closeLightbox();
            }
        }
        
        // Close the lightbox when user click outside the image
        document.getElementById("imageLightbox").addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
    </script>

    <?php include($path."include/footer.php"); ?>
</body>
</html>