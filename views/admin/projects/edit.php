<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Edit Project</h2>

<form action="<?= BASE_URL ?>admin/projects/update" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $project['id'] ?>">

ClientName : <input type="text" name="name" value="<?= $project['client_name'] ?>"><br>

<input type="text" name="project_type" value="<?= $project['project_type'] ?>"><br>
<input type="date" name="start_date" value="<?= $project['start_date'] ?>"><br>
<input type="date" name="end_date" value="<?= $project['end_date'] ?>"><br>
<textarea name="description"><?= $project['description'] ?></textarea><br>      
employees : <br>
<?php foreach ($project['employees'] as $employee): ?>
    <input type="checkbox" name="employees[]" value="<?= $employee['id'] ?>" <?= in_array($employee['id'], array_column($project['employees'], 'id')) ? 'checked' : '' ?>>
    <label><?= $employee['name'] ?></label><br> 

<input type="file" name="images[]" multiple><br>

<button type="submit" class="update_project">Update</button>
</form>

<h3>Images</h3>
<?php foreach ($project['images'] as $img): ?>
    <img src="<?= BASE_URL ?>uploads/<?= $img['image'] ?>" width="100">
    <a class="delete_project_image" href="<?= BASE_URL ?>admin/projects/delete-image?id=<?= $img['id'] ?>"><i class="fa-solid fa-trash"></i></a>
<?php endforeach; ?>
<?php  endforeach; ?>