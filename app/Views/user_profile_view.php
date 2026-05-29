<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Picture & Paging Lab</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 40px; }
        .wrapper { max-width: 800px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2, h3 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .user-item { display: flex; align-items: center; gap: 15px; padding: 10px; border-bottom: 1px solid #eee; }
        .avatar-preview { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; background: #ccc; }
        .pagination-container { margin-top: 20px; text-align: center; }
        .pagination-container ul { display: inline-flex; list-style: none; padding: 0; gap: 5px; }
        .pagination-container a, .pagination-container span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff; }
        .pagination-container .active span { background-color: #007bff; color: white; border-color: #007bff; }
    </style>
</head>
<body>

<div class="wrapper">
    
    <div class="card">
        <h2>👤 Create Profile</h2>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username Name:</label>
                <input type="text" id="username" name="username" placeholder="Type account label name...">
            </div>
            <div class="form-group">
                <label for="avatar">Upload Profile Picture (Image sizes < 2MB):</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
            </div>
            <button type="submit">Submit Registration</button>
        </form>
    </div>

    <div class="card">
        <h3>📋 Registered Profiles</h3>
        
        <form action="/" method="get" style="margin-bottom: 15px; display: flex; gap: 5px;">
            <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Search users by name...">
            <button type="submit" style="background-color: #007bff;">Search</button>
        </form>

        <div class="user-list">
            <?php if (!empty($users) && is_array($users)): ?>
                <?php foreach ($users as $user): ?>
                    <div class="user-item">
                        <img src="<?= base_url('uploads/' . esc($user['avatar'])) ?>" class="avatar-preview" alt="Avatar">
                        <span><b><?= esc($user['username']) ?></b></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No profile entries found on database matching parameters.</p>
            <?php endif; ?>
        </div>

        <div class="pagination-container">
            <?= $pager->links() ?>
        </div>
    </div>

</div>

</body>
</html>