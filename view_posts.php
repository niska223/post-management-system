
<?php
require_once 'functions.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $posts = array_filter(getPosts(), function($post) use ($search) {
        return stripos($post['title'], $search) !== false || stripos($post['content'], $search) !== false;
    });
} else {
    $posts = getPosts();
}
?>
<?php include 'include/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center mb-3">
      <div class="col-lg-8">
        <form class="d-flex mb-2" method="get" action="view_posts.php">
          <input type="text" name="search" class="form-control form-control-lg me-2" placeholder="Search posts..." value="<?= htmlspecialchars($search) ?>">
          <button class="btn btn-outline-primary px-4" type="submit">Search</button>
          <?php if ($search): ?>
            <a href="view_posts.php" class="btn btn-link ms-2">Clear</a>
          <?php endif; ?>
        </form>
  <h2 class="mb-0 text-center fw-bold" style="letter-spacing:1px;"><img src="https://img.icons8.com/fluency/32/000000/list.png" class="me-2"/>All Posts <span class="badge ms-2" style="font-size:1rem; background:#ff6fcb; color:#fff;">Pin & Search Enabled</span></h2>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <?php if (empty($posts)): ?>
          <div class="alert alert-info text-center">No posts found.</div>
        <?php endif; ?>
        <?php foreach ($posts as $post): ?>
          <div class="card mb-4 shadow border-0 list-group-item" style="border-radius:1rem;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title mb-0 fw-bold" id="title-<?= $post['id'] ?>">
                  <?php if (!empty($post['pinned'])): ?>
                    <img src="https://img.icons8.com/ios-glyphs/20/ffd700/star--v1.png" class="me-1" title="Pinned"/>
                  <?php else: ?>
                    <img src="https://img.icons8.com/ios-filled/20/4f8cff/edit-property.png" class="me-1"/>
                  <?php endif; ?>
                  <?= htmlspecialchars($post['title']) ?>
                </h5>
                <small class="text-muted"><img src="https://img.icons8.com/ios-glyphs/16/cccccc/time.png" class="me-1"/><?= $post['created_at'] ?></small>
              </div>
              <p class="card-text mb-0" id="content-<?= $post['id'] ?>"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
</div>
<?php include 'include/footer.php'; ?>
