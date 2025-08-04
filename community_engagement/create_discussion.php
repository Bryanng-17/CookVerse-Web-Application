<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_key = $_SESSION['user_key']; 
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $content = mysqli_real_escape_string($con, $_POST['content']);

    mysqli_begin_transaction($con);
    
    try {
        // Insert discussion
        $query = "INSERT INTO discussions (user_key, title, content) VALUES ('$user_key', '$title', '$content')";
        if (mysqli_query($con, $query)) {
            $discussion_id = mysqli_insert_id($con);
            
            // Handle image uploads
            if(isset($_FILES['discussionImages']) && !empty($_FILES['discussionImages']['name'][0])) {
                $total_images = count($_FILES['discussionImages']['name']);
                
                for($i = 0; $i < $total_images; $i++) {
                    if($_FILES['discussionImages']['error'][$i] == 0) {
                        $image_name = uniqid() . '_' . $_FILES['discussionImages']['name'][$i];
                        $image_tmp = $_FILES['discussionImages']['tmp_name'][$i];
                        $image_type = $_FILES['discussionImages']['type'][$i];
                        $upload_dir = "../uploads/discussions/images/";
                        
                        // Create directory if not exists
                        if(!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        // Move uploaded file to a directory
                        if(move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
                            $insert_image = "INSERT INTO discussion_media (discussion_id, media_type, media_path) 
                                            VALUES ('$discussion_id', 'image', '$image_name')";
                            mysqli_query($con, $insert_image);
                        }
                    }
                }
            }
            
            // Handle video uploads
            if(isset($_FILES['discussionVideo']) && !empty($_FILES['discussionVideo']['name'][0])) {
                $total_videos = count($_FILES['discussionVideo']['name']);
                
                for($i = 0; $i < $total_videos; $i++) {
                    if($_FILES['discussionVideo']['error'][$i] == 0) {
                        $video_name = uniqid() . '_' . $_FILES['discussionVideo']['name'][$i];
                        $video_tmp = $_FILES['discussionVideo']['tmp_name'][$i];
                        $video_type = $_FILES['discussionVideo']['type'][$i];
                        $upload_dir = "../uploads/discussions/videos/";
                        
                        // Create directory if not exists
                        if(!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        // Move uploaded file to the directory
                        if(move_uploaded_file($video_tmp, $upload_dir . $video_name)) {
                            $insert_video = "INSERT INTO discussion_media (discussion_id, media_type, media_path) 
                                            VALUES ('$discussion_id', 'video', '$video_name')";
                            mysqli_query($con, $insert_video);
                        }
                    }
                }
            }
            
            mysqli_commit($con);
            $success_message = "Discussion created successfully!";
        } else {
            throw new Exception(mysqli_error($con));
        }
    } catch (Exception $e) {
        mysqli_rollback($con);
        $error_message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start a New Discussion</title>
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

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: 500;
            color: #24292e;
            display: block;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #d1d5da;
            border-radius: 6px;
            box-shadow: inset 0 1px 2px rgba(27, 31, 35, 0.075);
        }

        .form-control:focus {
            outline: none;
            border-color: #0366d6;
            box-shadow: inset 0 1px 2px rgba(27, 31, 35, 0.075), 0 0 0 0.2em rgba(3, 102, 214, 0.3);
        }

        .btn-primary {
            color: #fff;
            background-color: #28a745;
            border-color: #28a745;
            padding: 10px 16px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #22863a;
            border-color: #1e7e34;
        }

        .btn-secondary {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 10px 16px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
            background-color: transparent;
            padding: 10px 16px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: color 0.2s ease-in-out, border-color 0.2s ease-in-out, background-color 0.2s ease-in-out;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .back-links {
            margin-top: 20px;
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

        /* Media Preview Styles */
        .preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .preview-box {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }

        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background-color: rgba(255, 0, 0, 0.7);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            font-size: 12px;
        }

        .file-input-area {
            border: 2px dashed #ccc;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            transition: border-color 0.3s;
        }

        .file-input-area:hover {
            border-color: #0366d6;
        }
    </style>
    <?php include($path . "include/header.php"); ?>
</head>
<body>
    <?php include($path."include/navbar.php"); ?>

    <div class="container-fluid py-4">
        <div class="discussion-container">
            <div class="discussion-header">
                <h1 class="discussion-title"><i class="fa-solid fa-plus"></i> Start a New Discussion</h1>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-check-circle"></i> <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title" class="form-label">Discussion Title:</label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Enter a descriptive title" required>
                </div>

                <div class="form-group">
                    <label for="content" class="form-label">Content:</label>
                    <textarea class="form-control" id="content" name="content" placeholder="Write your discussion content here..." rows="8" required></textarea>
                </div>
                
                <!-- Image Uploads -->
                <div class="form-group">
                    <label for="discussionImages" class="form-label">Images (Optional):</label>
                    <div class="file-input-area">
                        <input type="file" class="form-control" id="discussionImages" name="discussionImages[]" accept="image/*" multiple>
                        <small class="form-text text-muted">You can select multiple images</small>
                    </div>
                    <div id="imagePreview" class="preview-container"></div>
                </div>
                
                <!-- Video Uploads -->
                <div class="form-group">
                    <label for="discussionVideo" class="form-label">Videos (Optional):</label>
                    <div class="file-input-area">
                        <input type="file" class="form-control" id="discussionVideo" name="discussionVideo[]" accept="video/*" multiple>
                        <small class="form-text text-muted">You can select multiple videos</small>
                    </div>
                    <div id="videoPreview" class="preview-container"></div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Post Discussion</button>
                </div>
            </form>

            <div class="back-links mt-3">
                <a href="view_discussions.php" class="btn btn-secondary"><i class="fa-solid fa-list"></i> Back to Discussions</a>
                <a href="../login/dashboard.php" class="btn btn-outline-secondary"><i class="fa-solid fa-home"></i> Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        // Function to preview images
        document.getElementById("discussionImages").addEventListener("change", function(event) {
            let previewContainer = document.getElementById("imagePreview");
            previewContainer.innerHTML = ""; // Clear previous previews

            const files = event.target.files;
            if (files.length > 0) {
                for (let file of files) {
                    if (file.type.startsWith("image/")) { // Ensure the input is an image
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            let div = document.createElement("div");
                            div.classList.add("preview-box");

                            let img = document.createElement("img");
                            img.src = e.target.result;
                            img.classList.add("preview-image");

                            let removeBtn = document.createElement("button");
                            removeBtn.innerHTML = "X";
                            removeBtn.classList.add("remove-btn");
                            removeBtn.onclick = function() {
                                div.remove(); // Remove the image preview
                            };

                            div.appendChild(img);
                            div.appendChild(removeBtn);
                            previewContainer.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }
        });

        // Function to preview videos
        document.getElementById("discussionVideo").addEventListener("change", function(event) {
            let previewContainer = document.getElementById("videoPreview");
            previewContainer.innerHTML = ""; // Clear previous previews

            const files = event.target.files;
            if (files.length > 0) {
                for (let file of files) {
                    if (file.type.startsWith("video/")) { // Ensure the input is a video
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            let div = document.createElement("div");
                            div.classList.add("preview-box");

                            let video = document.createElement("video");
                            video.src = e.target.result;
                            video.classList.add("preview-video");
                            video.controls = true;

                            let removeBtn = document.createElement("button");
                            removeBtn.innerHTML = "X";
                            removeBtn.classList.add("remove-btn");
                            removeBtn.onclick = function() {
                                div.remove(); // Remove the video preview
                            };

                            div.appendChild(video);
                            div.appendChild(removeBtn);
                            previewContainer.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }
        });
    </script>

    <?php include($path."include/footer.php"); ?>
</body>
</html>