<?php ob_start(); ?>

<div class="admin-form-container">
    <h2><i class="fa fa-edit"></i> Edit Company Information</h2>

    <form action="<?= BASE_URL ?>admin/company-info/update" method="POST" enctype="multipart/form-data">
        
        <div class="form-grid">
            <div>
                <input type="hidden" name="id" value="<?= $companyInfo['id'] ?>">
            </div>
            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" value="<?= $companyInfo['company_name']?>">
            </div>
            <div class="form-group">
                <label>Established Date</label>
                <input type="date" name="established_date" value="<?= $companyInfo['established_date'] ?>" >
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Location / Address</label>
            <input type="text" name="location" value="<?= $companyInfo['location'] ?>" >
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Our Vision</label>
            <textarea name="vision" rows="4" ><?= $companyInfo['vision'] ?></textarea>
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label>Our Mission</label>
            <textarea name="mission" rows="4" ><?= $companyInfo['mission'] ?></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 25px; width:400px; height:450px;">
            <label>Company Logo</label>
            <div style="display: flex; align-items: center;  ">
                <input type="file" name="image" >
                <div style="width: 150px; height: 150px;">
                     <img src="<?= BASE_URL ?>uploads/<?= $companyInfo['image'] ?>" style="width:500px; height:400px"  >

                </div>
               
            </div>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="<?= BASE_URL ?>admin/company-info" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-submit">Update Information</button>
        </div>
    </form>
</div>