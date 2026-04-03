<?php ob_start(); ?>

<div class="company-profile-container" >
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2><i class="fa fa-building"></i> Company Profile</h2>
        <a href="<?= BASE_URL ?>admin/company-info/edit?id=<?= $companyInfo['id'] ?>" class="btn-edit-profile" style="background: #007bff; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">
            <i class="fa fa-edit"></i> Edit Information
        </a>
    </div>

    <?php if (!empty($companyInfo)): 
        $info = $companyInfo; // since we only have one company info record, we can directly access it.
    ?>
    <div class="main-card-company-info">
        <div class="min-card-content">
            <img src="<?= BASE_URL ?>uploads/<?= $info['image'] ?>" alt="Logo" style="width: 120px; height: 120px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.2); object-fit: cover; margin-bottom: 15px;">
            <h1 style="margin: 0; font-size: 28px;"><?= $info['company_name'] ?></h1>
            <p style="opacity: 0.8;">Established since: <?= $info['established_date'] ?></p>
        </div>

        <div class="company-info-details">
            <div class="vision">
                <h3 style="color: #28a745;"><i class="fa fa-eye"></i> Our Vision</h3>
                <p style="line-height: 1.6; color: #555;"><?= $info['vision'] ?></p>
            </div>
            <div class="mission" >
                <h3 style="color: #17a2b8;"><i class="fa fa-bullseye"></i> Our Mission</h3>
                <p style="line-height: 1.6; color: #555;"><?= $info['mission'] ?></p>
            </div>
        </div>

        <div class="contact-company">
            <div style="margin: 10px;"><i class="fa fa-envelope" style="color: #007bff;"></i> <?= $info['email'] ?></div>
            <div style="margin: 10px;"><i class="fa fa-phone" style="color: #007bff;"></i> <?= $info['phone'] ?></div>
            <div style="margin: 10px; cursor: pointer; color: #007bff;" onclick="showMap('<?= $info['location'] ?>')">
                <i class="fa fa-map-marker-alt"></i> View Location
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-info">No company information added yet. <a href="<?= BASE_URL ?>admin/company-info/create">Add Now</a></div>
    <?php endif; ?>
</div>