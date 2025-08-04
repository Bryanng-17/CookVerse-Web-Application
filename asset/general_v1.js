$(document).ready(function() {
    $('#userTable').DataTable({
        "paging": true,         // Enable pagination
        "searching": true,      // Enable search box
        "ordering": true,       // Enable column sorting
        "info": true,           // Show info text
        "lengthMenu": [10, 25, 50, 100], // Dropdown for number of entries
        "pageLength": 10        // Default number of entries per page
    });
});

//-----------------------------------Recipe Management------------------------------------------------------------------//

// Function to preview images
document.getElementById("recipeImages").addEventListener("change", function(event) {
    let previewContainer = document.getElementById("imagePreview");
    previewContainer.innerHTML = ""; // Clear previous previews

    const files = event.target.files;
    if (files.length > 0) {
        for (let file of files) {
            if (file.type.startsWith("image/")) { // Ensure it's an image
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
document.getElementById("recipeVideo").addEventListener("change", function(event) {
    let previewContainer = document.getElementById("videoPreview");
    previewContainer.innerHTML = ""; // Clear previous previews

    const files = event.target.files;
    if (files.length > 0) {
        for (let file of files) {
            if (file.type.startsWith("video/")) { // Ensure it's a video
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


let ingredientContainer = document.getElementById("ingredientContainer");

function updatePlaceholders() {
    let inputs = ingredientContainer.querySelectorAll("input[name='ingredientName[]']");
    inputs.forEach((input, index) => {
        input.placeholder = `Please enter ingredient ${index + 1}`;
    });
}

// Add new ingredient field
ingredientContainer.addEventListener("click", function(event) {
    if (event.target.classList.contains("add-ingredient")) {
        // Remove existing "+" button to ensure only one at the end
        let addBtns = ingredientContainer.querySelectorAll(".add-ingredient");
        addBtns.forEach(btn => btn.remove());

        let newInputGroup = document.createElement("div");
        newInputGroup.classList.add("input-group", "ingredient-input", "mb-2");

        newInputGroup.innerHTML = `
            <input type="text" class="form-control" name="ingredientName[]" placeholder="" required>
            <button type="button" class="btn btn-danger remove-ingredient">-</button>
        `;

        ingredientContainer.appendChild(newInputGroup);

        // Add "+" to the last group only
        let lastGroup = ingredientContainer.querySelector(".ingredient-input:last-child");
        let addButton = document.createElement("button");
        addButton.type = "button";
        addButton.className = "btn btn-success add-ingredient";
        addButton.textContent = "+";
        lastGroup.appendChild(addButton);

        updatePlaceholders();
    }

    // Remove an ingredient field
    if (event.target.classList.contains("remove-ingredient")) {
        event.target.parentElement.remove();
        updatePlaceholders();

        // Ensure "+" is only on the last group
        let allGroups = ingredientContainer.querySelectorAll(".ingredient-input");
        allGroups.forEach(group => {
            let btn = group.querySelector(".add-ingredient");
            if (btn) btn.remove();
        });

        let lastGroup = ingredientContainer.querySelector(".ingredient-input:last-child");
        if (lastGroup) {
            let addButton = document.createElement("button");
            addButton.type = "button";
            addButton.className = "btn btn-success add-ingredient";
            addButton.textContent = "+";
            lastGroup.appendChild(addButton);
        }
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const addPreparationButton = document.querySelector(".add-preparation-step");
    const preparationContainer = document.getElementById("preparationContainer");

    // Function to add a new preparation step
    function addPreparationStep() {
        // Get the number of existing steps
        const stepCount = preparationContainer.getElementsByClassName("preparation-input").length + 1;

        const newPreparationInput = document.createElement("div");
        newPreparationInput.classList.add("input-group", "preparation-input");
        newPreparationInput.innerHTML = `
            <input type="text" class="form-control" name="preparationSteps[]" placeholder="Please enter preparation step ${stepCount}" required>
            <button type="button" class="btn btn-danger remove-preparation-step">-</button>
        `;

        // Append the new input field to the container
        preparationContainer.appendChild(newPreparationInput);

        // Add event listener to the remove button
        const removeButton = newPreparationInput.querySelector(".remove-preparation-step");
        removeButton.addEventListener("click", function () {
            preparationContainer.removeChild(newPreparationInput);
            // Update placeholder numbers after removal
            updatePlaceholders();
        });

        // Remove any existing "+ Add Step" button
        const existingAddButton = preparationContainer.querySelector(".add-preparation-step");
        if (existingAddButton) {
            existingAddButton.remove();
        }

        // Add the "+ Add Step" button only to the last group
        let lastGroup = preparationContainer.querySelector(".preparation-input:last-child");
        let addButton = document.createElement("button");
        addButton.type = "button";
        addButton.className = "btn btn-success add-preparation-step";
        addButton.textContent = "+";
        lastGroup.appendChild(addButton);

        // Add event listener for the new add button
        addButton.addEventListener("click", addPreparationStep);
    }

    // Function to update placeholder numbers
    function updatePlaceholders() {
        const preparationSteps = preparationContainer.querySelectorAll(".preparation-input input");
        preparationSteps.forEach((input, index) => {
            input.setAttribute("placeholder", `Please enter preparation step ${index + 1}`);
        });
    }

    // Event listener for the initial add button
    addPreparationButton.addEventListener("click", addPreparationStep);
});


function submitrecipeForm(event) {
    event.preventDefault(); // Prevent the default form submission

    var formData = new FormData();
    formData.append("submitRecipeForm", true);
    formData.append("user_key", $("#user_key").val());
    formData.append("recipe_Name", $("#recipe_Name").val());
    formData.append("recipe_desc", $("#recipe_desc").val());
    formData.append("cuisineType", $("#cuisineType").val());
    formData.append("difficultyLvl", $("input[name='difficultyLvl']:checked").val());
    formData.append("cooking_time", $("#cooking_time").val());
    formData.append("servings_size", $("#servings_size").val());

    // Handle multiple file uploads for recipeImages
    var recipeImages = $("#recipeImages")[0].files;
    if (recipeImages.length > 0) {
        Array.from(recipeImages).forEach((file, index) => {
            formData.append(`recipeImages[]`, file); // Use a single key for the file array
        });
    }

    var recipeVideos = $("#recipeVideo")[0].files;
    if (recipeVideos.length > 0) {
        Array.from(recipeVideos).forEach((file, index) => {
            formData.append("recipeVideo[]", file);
        });
    }

    $("input[name='ingredientName[]']").each(function () {
        formData.append("ingredientName[]", $(this).val());
    });

    $("input[name='preparationSteps[]']").each(function () {
        formData.append("preparationSteps[]", $(this).val());
    });
    

    $.ajax({
        url: "../recipe_management/insert_recipe_process.php",
        cache: false,
        processData: false,
        contentType: false,
        dataType: "JSON",
        type: "POST",
        data: formData,
        beforeSend: function () {
            $("#errorMsgEditUser").fadeOut();
            $("#btnEditRecipeForm").html(
                '<div class="spinner-border spinner-border-sm text-light" role="status"><span class="sr-only">Loading...</span></div> Submitting...'
            );
            $("#btnEditRecipeForm").attr("disabled", "disabled");
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $("#btnEditRecipeForm").removeAttr("disabled");
            $("#btnEditRecipeForm").html("Submit");
            $("#errorMsgEditUser").fadeIn();
            $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
            $("#errorMsgEditUser span").html(
                "<p>Status Code: " + jqXHR.status + "</p>" +
                "<p>errorThrown: " + errorThrown + "</p>" +
                "<p>jqXHR.responseText: " + jqXHR.responseText + "</p>"
            );
        },
        success: function (data) {
            $("#btnEditRecipeForm").removeAttr("disabled");
            $("#btnEditRecipeForm").html("Submit");

            if (data.response == "ok") {
                $("#errorMsgEditUser").fadeIn();
                $("#errorMsgEditUser").addClass("alert-success").removeClass("alert-danger");
                $("#errorMsgEditUser span").html(data.message);
                setTimeout("location.reload();", 1500);
            } else {
                $("#errorMsgEditUser").fadeIn();
                $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
                $("#errorMsgEditUser span").html(data.message);
            }
        }
    });
}

//----------------------------------------------Update Recipe Form---------------------------------------------------------//
function submitEditRecipeForm(event) {
    event.preventDefault(); // Prevent the default form submission

    var formData = new FormData();
    formData.append("submitEditRecipeForm", true);
    formData.append("recipe_id", $("#recipe_id").val());
    formData.append("recipe_Name", $("#recipe_Name").val());
    formData.append("recipe_desc", $("#recipe_desc").val());
    formData.append("cuisineType", $("#cuisineType").val());
    formData.append("difficultyLvl", $("input[name='difficultyLvl']:checked").val());
    formData.append("cooking_time", $("#cooking_time").val());
    formData.append("servings_size", $("#servings_size").val());

    // Handle multiple file uploads for recipeImages
    var recipeImages = $("#recipeImages")[0].files;
    if (recipeImages.length > 0) {
        Array.from(recipeImages).forEach((file, index) => {
            formData.append(`recipeImages[]`, file); // Use a single key for the file array
        });
    }

    var recipeVideos = $("#recipeVideo")[0].files;
    if (recipeVideos.length > 0) {
        Array.from(recipeVideos).forEach((file, index) => {
            formData.append("recipeVideo[]", file);
        });
    }

    // Add ingredients to formData
    $("input[name='ingredientName[]']").each(function () {
        formData.append("ingredientName[]", $(this).val());
    });

    // Add preparation steps to formData
    $("input[name='preparationSteps[]']").each(function () {
        formData.append("preparationSteps[]", $(this).val());
    });    

    // AJAX request
    $.ajax({
        url: "../recipe_management/edit_recipe_process.php", // Update with your server-side PHP file
        cache: false,
        processData: false,
        contentType: false,
        dataType: "JSON",
        type: "POST",
        data: formData,
        beforeSend: function () {
            $("#errorMsgEditUser").fadeOut();
            $("#btnEditRecipeForm").html(
                '<div class="spinner-border spinner-border-sm text-light" role="status"><span class="sr-only">Loading...</span></div> Submitting...'
            );
            $("#btnEditRecipeForm").attr("disabled", "disabled");
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $("#btnEditRecipeForm").removeAttr("disabled");
            $("#btnEditRecipeForm").html("Submit");
            $("#errorMsgEditUser").fadeIn();
            $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
            $("#errorMsgEditUser span").html(
                "<p>Status Code: " + jqXHR.status + "</p>" +
                "<p>errorThrown: " + errorThrown + "</p>" +
                "<p>jqXHR.responseText: " + jqXHR.responseText + "</p>"
            );
        },
        success: function (data) {
            $("#btnEditRecipeForm").removeAttr("disabled");
            $("#btnEditRecipeForm").html("Submit");

            if (data.response == "ok") {
                $("#errorMsgEditUser").fadeIn();
                $("#errorMsgEditUser").addClass("alert-success").removeClass("alert-danger");
                $("#errorMsgEditUser span").html(data.message);
                setTimeout("location.reload();", 1500); // Reload the page after submission
            } else {
                $("#errorMsgEditUser").fadeIn();
                $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
                $("#errorMsgEditUser span").html(data.message);
            }
        }
    });
}


//----------------------------------------------------Delete Recipe---------------------------------------------------------------------//
function confirmDelete(recipeId) {
    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this action!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform AJAX request for soft delete
            $.ajax({
                url: '../recipe_management/delete_recipe.php',
                method: 'GET',
                data: { recipe_id: recipeId },
                success: function (response) {
                    const res = JSON.parse(response); // Assuming the response is JSON
                    if (res.response === 'ok') {
                        // Show success message and reload page
                        Swal.fire(
                            'Deleted!',
                            res.message,
                            'success'
                        ).then(() => {
                            location.reload(); // Reload the page to reflect the changes
                        });
                    } else {
                        // Show error message
                        Swal.fire(
                            'Error!',
                            res.message,
                            'error'
                        );
                    }
                },
                error: function () {
                    // Handle AJAX request failure
                    Swal.fire(
                        'Error!',
                        'An error occurred while trying to delete the recipe.',
                        'error'
                    );
                }
            });
        }
    });
}

//------------------------------------Manage User Recipes(Admin)--------------------------------------------------//
$(document).ready(function() {
    $('#UsersRecipeTable').DataTable();
});


//----------------------------------Edit User Recipe(Admin)---------------------------------------------------//
function submitEditUsersRecipeForm(event) {
    event.preventDefault(); // Prevent the default form submission

    var formData = new FormData();
    formData.append("submitEditUsersRecipeForm", true);
    formData.append("recipe_id", $("#recipe_id").val()); // Recipe ID
    formData.append("recipe_Name", $("#recipe_Name").val()); // Recipe Title
    formData.append("recipe_desc", $("#recipe_desc").val()); // Recipe Description
    formData.append("cuisineType", $("#cuisineType").val()); // Cuisine Type
    formData.append("difficultyLvl", $("input[name='difficultyLvl']:checked").val()); // Difficulty Level
    formData.append("cooking_time", $("#cooking_time").val()); // Cooking Time
    formData.append("servings_size", $("#servings_size").val()); // Servings Size

    // Add recipe status to formData
    formData.append("recipe_status", $("#recipe_status").val()); // Recipe Status (Active or Deleted)

    // Handle multiple file uploads for recipeImages
    var recipeImages = $("#recipeImages")[0].files;
    if (recipeImages.length > 0) {
        Array.from(recipeImages).forEach(function(file) {
            formData.append("recipeImages[]", file); // Append each image file
        });
    }

    // Handle multiple file uploads for recipeVideos
    var recipeVideos = $("#recipeVideo")[0].files;
    if (recipeVideos.length > 0) {
        Array.from(recipeVideos).forEach(function(file) {
            formData.append("recipeVideo[]", file); // Append each video file
        });
    }

    // Add ingredients to formData
    $("input[name='ingredientName[]']").each(function() {
        formData.append("ingredientName[]", $(this).val()); // Ingredient names
    });

    // Add preparation steps to formData
    $("input[name='preparationSteps[]']").each(function() {
        formData.append("preparationSteps[]", $(this).val()); // Preparation steps
    });

    // Send AJAX request to server
    $.ajax({
        url: "../login/edit_Users_recipe_process.php", // Path to your PHP handler
        cache: false,
        processData: false,
        contentType: false,
        dataType: "JSON", // Expected response type
        type: "POST",
        data: formData,
        beforeSend: function() {
            $("#errorMsgEditUser").fadeOut(); // Hide previous error messages
            $("#btnEditUsersRecipeForm").html(
                '<div class="spinner-border spinner-border-sm text-light" role="status"><span class="sr-only">Loading...</span></div> Submitting...'
            );
            $("#btnEditUsersRecipeForm").attr("disabled", "disabled"); // Disable the submit button
        },
        error: function(jqXHR, textStatus, errorThrown) {
            $("#btnEditUsersRecipeForm").removeAttr("disabled"); // Re-enable submit button
            $("#btnEditUsersRecipeForm").html("Submit"); // Reset submit button text
            $("#errorMsgEditUser").fadeIn(); // Show error message
            $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
            $("#errorMsgEditUser span").html(
                "<p>Status Code: " + jqXHR.status + "</p>" +
                "<p>errorThrown: " + errorThrown + "</p>" +
                "<p>jqXHR.responseText: " + jqXHR.responseText + "</p>"
            );
        },
        success: function(data) {
            $("#btnEditUsersRecipeForm").removeAttr("disabled"); // Re-enable submit button
            $("#btnEditUsersRecipeForm").html("Submit"); // Reset submit button text

            if (data.response == "ok") {
                $("#errorMsgEditUser").fadeIn(); // Show success message
                $("#errorMsgEditUser").addClass("alert-success").removeClass("alert-danger");
                $("#errorMsgEditUser span").html(data.message);
                setTimeout(function() {
                    window.location.href = "../login/manage_users_recipe.php"; // Redirect to view recipe page
                }, 1500); // Redirect after 1.5 seconds
            } else {
                $("#errorMsgEditUser").fadeIn(); // Show error message
                $("#errorMsgEditUser").addClass("alert-danger").removeClass("alert-success");
                $("#errorMsgEditUser span").html(data.message);
            }
        }
    });
}

//----------------------------------------------Delete User Recipe(Admin)-----------------------------------------------------//

function confirmDeleteUsersRecipe(recipeId) {
    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this action!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform AJAX request for soft delete
            $.ajax({
                url: '../login/delete_users_recipe.php',
                method: 'GET',
                data: { recipe_id: recipeId },
                success: function (response) {
                    const res = JSON.parse(response); // Assuming the response is JSON
                    if (res.response === 'ok') {
                        // Show success message and reload page
                        Swal.fire(
                            'Deleted!',
                            res.message,
                            'success'
                        ).then(() => {
                            location.reload(); // Reload the page to reflect the changes
                        });
                    } else {
                        // Show error message
                        Swal.fire(
                            'Error!',
                            res.message,
                            'error'
                        );
                    }
                },
                error: function () {
                    // Handle AJAX request failure
                    Swal.fire(
                        'Error!',
                        'An error occurred while trying to delete the recipe.',
                        'error'
                    );
                }
            });
        }
    });
}