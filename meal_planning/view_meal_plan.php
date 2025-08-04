<?php
$path = "../";
include '../database/database.php';
include("../login/auth.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Start output buffering to prevent any early output
ob_start();

$user_key = $_SESSION['user_key'];
$error_message = "";
$success_message = "";

if (isset($_GET['delete_meal_plan_id'])) {
    $delete_meal_plan_id = mysqli_real_escape_string($con, $_GET['delete_meal_plan_id']);

    // Check if the meal plan belongs to the logged-in user
    $sql_check_ownership = "SELECT meal_plan_id
                            FROM meal_plan
                            WHERE meal_plan_id = $delete_meal_plan_id AND user_key = $user_key";
    $result_check_ownership = mysqli_query($con, $sql_check_ownership);

    if (mysqli_num_rows($result_check_ownership) > 0) {
        // First, delete records from meal_plan_recipes
        $sql_delete_mpr = "DELETE FROM meal_plan_recipes WHERE meal_plan_id = $delete_meal_plan_id";
        if (mysqli_query($con, $sql_delete_mpr)) {
            // Then, delete the meal plan itself
            $sql_delete_plan = "DELETE FROM meal_plan WHERE meal_plan_id = $delete_meal_plan_id AND user_key = $user_key";
            if (mysqli_query($con, $sql_delete_plan)) {
                $success_message = "Meal plan deleted successfully.";
            } else {
                $error_message = "Error deleting meal plan: " . mysqli_error($con);
            }
        } else {
            $error_message = "Error deleting recipes from the meal plan: " . mysqli_error($con);
        }
    } else {
        $error_message = "You do not have permission to delete this meal plan.";
    }
}

// Fetch meal plans with additional data
$sql_meal_plans = "SELECT mp.meal_plan_id, mp.meal_plan_name, mp.created_at,
                        (SELECT COUNT(*) FROM meal_plan_recipes WHERE meal_plan_id = mp.meal_plan_id) as recipe_count,
                        (SELECT description FROM meal_plan_recipes WHERE meal_plan_id = mp.meal_plan_id LIMIT 1) as description
                        FROM meal_plan mp
                        WHERE mp.user_key = $user_key
                        ORDER BY mp.created_at DESC";
$result_meal_plans = mysqli_query($con, $sql_meal_plans);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Meal Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <style>
        .meal-plan-card {
            transition: all 0.3s ease;
            height: 100%;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .meal-plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .dashboard-header {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .action-btn {
            border-radius: 50px;
            margin: 0 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .stats-card {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            color: white;
            height: 100%;
        }
        .stats-card.purple {
            background: linear-gradient(135deg, #7367F0, #CE9FFC);
        }
        .stats-card.blue {
            background: linear-gradient(135deg, #45cafc, #303f9f);
        }
        .stats-card.green {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
        }
        .stats-icon {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        .empty-icon {
            font-size: 5rem;
            color: #adb5bd;
            margin-bottom: 20px;
        }
        .badge-recipe-count {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 0.9rem;
        }
        .plan-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 4.5rem;
        }
        .card-footer {
            background-color: rgba(0,0,0,0.03);
            border-top: 1px solid rgba(0,0,0,0.125);
        }
        .modal-confirm .modal-content {
            padding: 20px;
            border-radius: 10px;
            border: none;
        }
        .modal-confirm .modal-header {
            border-bottom: none;
            position: relative;
        }
        .modal-confirm .modal-footer {
            border-top: none;
            padding: 10px 15px 20px;
            justify-content: center;
        }
        .modal-confirm .icon-box {
            color: #fff;
            position: absolute;
            margin: 0 auto;
            left: 0;
            right: 0;
            top: -70px;
            width: 95px;
            height: 95px;
            border-radius: 50%;
            z-index: 9;
            background: #f15e5e;
            padding: 15px;
            text-align: center;
            box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);
        }
        .modal-confirm .icon-box i {
            font-size: 56px;
            position: relative;
            top: 4px;
        }
        .modal-confirm.modal-dialog {
            margin-top: 80px;
        }
    </style>
    <?php include($path."include/header.php"); ?>
</head>
<body>

    <?php include($path."include/navbar.php"); ?>

    <div class="container py-4">
        <div class="dashboard-header mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-0">My Meal Plans</h1>
                    <p class="text-muted mb-0">Manage and organize your personal meal plans</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="create_meal_plan.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Create New Plan
                    </a>
                </div>
            </div>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <?php
            // Count total meal plans
            $total_plans = mysqli_num_rows($result_meal_plans);
            
            // Count total recipes
            $sql_total_recipes = "SELECT SUM(recipe_count) as total_recipes FROM 
                                    (SELECT COUNT(*) as recipe_count FROM meal_plan_recipes 
                                     WHERE meal_plan_id IN (SELECT meal_plan_id FROM meal_plan WHERE user_key = $user_key)
                                     GROUP BY meal_plan_id) as counts";
            $result_total_recipes = mysqli_query($con, $sql_total_recipes);
            $total_recipes = 0;
            if ($recipe_data = mysqli_fetch_assoc($result_total_recipes)) {
                $total_recipes = $recipe_data['total_recipes'] ?: 0;
            }
            
            // Get most recent plan date
            $recent_date = "N/A";
            if ($total_plans > 0) {
                mysqli_data_seek($result_meal_plans, 0); 
                $first_row = mysqli_fetch_assoc($result_meal_plans);
                $recent_date = date("M d, Y", strtotime($first_row['created_at']));
                mysqli_data_seek($result_meal_plans, 0); 
            }
            ?>
            <div class="col-md-4">
                <div class="stats-card purple">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="mb-2"><?php echo $total_plans; ?></h3>
                    <p class="mb-0">Total Meal Plans</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card blue">
                    <div class="stats-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="mb-2"><?php echo $total_recipes; ?></h3>
                    <p class="mb-0">Planned Recipes</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card green">
                    <div class="stats-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="mb-2"><?php echo $recent_date; ?></h3>
                    <p class="mb-0">Latest Plan Created</p>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="fas fa-list-alt me-2"></i> My Meal Plans</h2>
                
                <div class="input-group w-50">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchPlans" placeholder="Search meal plans...">
                </div>
            </div>

            <?php if (mysqli_num_rows($result_meal_plans) > 0): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="mealPlansContainer">
                    <?php while ($plan = mysqli_fetch_assoc($result_meal_plans)): ?>
                        <div class="col meal-plan-item">
                            <div class="meal-plan-card card h-100">
                                <div class="card-body position-relative">
                                    <span class="badge bg-primary rounded-pill badge-recipe-count">
                                        <i class="fas fa-utensils me-1"></i> <?php echo $plan['recipe_count']; ?> recipes
                                    </span>
                                    <h5 class="card-title"><?php echo htmlspecialchars($plan['meal_plan_name']); ?></h5>
                                    <p class="card-text text-muted small">
                                        Created on <?php echo date("F j, Y", strtotime($plan['created_at'])); ?>
                                    </p>
                                    <p class="card-text plan-description">
                                        <?php echo htmlspecialchars($plan['description'] ?? 'No description available.'); ?>
                                    </p>
                                </div>
                                <div class="card-footer py-3">
                                    <div class="d-flex justify-content-between">
                                        <a href="view_plan_details.php?meal_plan_id=<?php echo $plan['meal_plan_id']; ?>" class="btn btn-sm btn-outline-primary action-btn">
                                            <i class="fas fa-eye me-1"></i> View
                                        </a>
                                        <div>
                                            <a href="edit_meal_plan.php?meal_plan_id=<?php echo $plan['meal_plan_id']; ?>" class="btn btn-sm btn-outline-warning action-btn">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger action-btn" 
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                                    data-mealplan-id="<?php echo $plan['meal_plan_id']; ?>"
                                                    data-mealplan-name="<?php echo htmlspecialchars($plan['meal_plan_name']); ?>">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <h3>No Meal Plans Yet</h3>
                    <p class="text-muted mb-4">You haven't created any meal plans. Start planning your meals today!</p>
                    <a href="create_meal_plan.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> Create Your First Meal Plan
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mt-4 d-none" id="tableView">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-table me-2"></i> Table View</h5>
                    <button class="btn btn-sm btn-outline-secondary" id="hideTableBtn">
                        <i class="fas fa-times me-1"></i> Hide Table
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="mealPlanTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Meal Plan Name</th>
                            <th>Recipes</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 1;
                        if (mysqli_num_rows($result_meal_plans) > 0) {
                            mysqli_data_seek($result_meal_plans, 0); 
                            while ($row = mysqli_fetch_assoc($result_meal_plans)) {
                                $meal_id = $row['meal_plan_id'];
                                echo "<tr>
                                        <td>" . $count . "</td>
                                        <td>" . htmlspecialchars($row['meal_plan_name']) . "</td>
                                        <td>" . $row['recipe_count'] . "</td>
                                        <td>" . date("M d, Y", strtotime($row['created_at'])) . "</td>
                                        <td>
                                            <a href='view_plan_details.php?meal_plan_id=" . $row['meal_plan_id'] . "' class='btn btn-sm btn-outline-primary me-1'><i class='fas fa-eye'></i></a>
                                            <a href='edit_meal_plan.php?meal_plan_id=" . $row['meal_plan_id'] . "' class='btn btn-sm btn-outline-warning me-1'><i class='fas fa-edit'></i></a>
                                            <button type='button' class='btn btn-sm btn-outline-danger' 
                                                    data-bs-toggle='modal' data-bs-target='#deleteModal' 
                                                    data-mealplan-id='" . $row['meal_plan_id'] . "'
                                                    data-mealplan-name='" . htmlspecialchars($row['meal_plan_name']) . "'>
                                                <i class='fas fa-trash-alt'></i>
                                            </button>
                                        </td>
                                    </tr>";
                                $count++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col">
            <div class="mb-3">
                <a href="../login/dashboard.php" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
            
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-confirm">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="icon-box">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="modal-body text-center pt-4">
                        <h4 class="modal-title" id="deleteModalLabel">Are you sure?</h4>
                        <p class="text-muted mt-3">Do you really want to delete "<span id="data-mealplan-name"></span>"This process cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../meal_planning/delete_meal_plan.php?meal_plan_id=<?php echo $meal_id; ?>" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var dataTable = $('#mealPlanTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                lengthMenu: [5, 10, 25, 50],
                language: {
                    lengthMenu: "Show _MENU_ meal plans",
                    search: "Search:",
                    zeroRecords: "No meal plans found",
                    info: "Showing page _PAGE_ of _PAGES_",
                    infoEmpty: "No meal plans available",
                    infoFiltered: "(filtered from _MAX_ total records)"
                }
            });

            // Toggle view button
            $('#toggleViewBtn').click(function() {
                var tableView = $('#tableView');
                var cardsView = $('#mealPlansContainer').parent();
                
                if (tableView.hasClass('d-none')) {
                    tableView.removeClass('d-none');
                    cardsView.addClass('d-none');
                    $(this).html('<i class="fas fa-th-large me-1"></i> Switch to Card View');
                    
                    // Redraw the datatable when showing it
                    dataTable.columns.adjust().draw();
                } else {
                    tableView.addClass('d-none');
                    cardsView.removeClass('d-none');
                    $(this).html('<i class="fas fa-table me-1"></i> Switch to Table View');
                }
            });
            
            $('#hideTableBtn').click(function() {
                $('#tableView').addClass('d-none');
                $('#mealPlansContainer').parent().removeClass('d-none');
                $('#toggleViewBtn').html('<i class="fas fa-table me-1"></i> Switch to Table View');
            });

            // Delete modal
            function confirmDelete(data-mealplan-id, data-mealplan-name) {
            var confirmation = confirm("Are you sure you want to delete the meal plan: " + data-mealplan-name + "?");
            if (confirmation) {
                var deleteUrl = '../meal_planning/delete_meal_plan.php?meal_plan_id=' + data-mealplan-id + '&confirm=1';
                console.log("Delete URL:", deleteUrl);
                window.location.href = deleteUrl; // Redirect to the delete page
            } else {
                console.log("Deletion cancelled by user.");
            }
        }

            // Search functionality for card view
            $('#searchPlans').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('.meal-plan-item').each(function() {
                    const title = $(this).find('h5').text().toLowerCase();
                    $(this).toggle(title.includes(searchTerm));
                });
            });
        });
    </script>

</body>
<?php include($path."include/footer.php"); ?>
</html>
<?php
// End output buffering and send to the browser
ob_end_flush();
mysqli_close($con);
?>
