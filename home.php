<?php include 'include/header.php'; ?>

<section class="hero-section text-center py-5 mb-5" style="background: linear-gradient(90deg, #4f8cff 0%, #6fd6ff 100%); color: #fff; border-radius: 1rem; box-shadow: 0 4px 24px rgba(79,140,255,0.08);">
    <div class="container">
        <img src="https://img.icons8.com/ios-filled/100/ffffff/edit-property.png" alt="Post Icon" class="mb-3" style="width:80px;">
        <h1 class="display-4 fw-bold mb-3">Welcome to Post Management System</h1>
        <p class="lead mb-4">A modern, professional platform to manage your posts efficiently.<br>
        Add, edit, and delete posts with ease using our intuitive interface.</p>
    <a href="index.php" class="btn btn-light btn-lg px-5 shadow-sm fw-semibold me-2">Go to Posts</a>
    <a href="view_posts.php" class="btn btn-outline-info btn-lg px-5 shadow-sm fw-semibold">View All Posts</a>
    </div>
</section>

<div class="row justify-content-center g-4 mb-5">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="mb-3">
                    <img src="https://img.icons8.com/fluency/48/000000/add-property.png" alt="Add">
                </div>
                <h5 class="card-title fw-bold">Add & Edit Posts</h5>
                <p class="card-text">Quickly add new posts or update existing ones with a clean, simple form. All posts are timestamped automatically.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="mb-3">
                    <img src="https://img.icons8.com/color/48/000000/star--v1.png" alt="Pin">
                </div>
                <h5 class="card-title fw-bold">Pin Important Posts</h5>
                <p class="card-text">Pin your most important posts to keep them at the top. Instantly toggle pin status with one click.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="mb-3">
                    <img src="https://img.icons8.com/fluency/48/000000/search.png" alt="Search">
                </div>
                <h5 class="card-title fw-bold">Search & View-Only Mode</h5>
                <p class="card-text">Find posts instantly with search. Use the view-only page for a clean, public-friendly post list.</p>
            </div>
        </div>
    </div>
</div>

<div class="text-center mb-5">
    <small class="text-muted">Intern Assignment &mdash; Powered by PHP, MySQL, and Bootstrap</small>
</div>

<?php include 'include/footer.php'; ?>
