<?php
require_once 'functions.php';

// Handle add or edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['edit_id']) && $_POST['edit_id'] !== '') {
        updatePost($_POST['edit_id'], $_POST['title'], $_POST['content']);
    } elseif (isset($_POST['title'], $_POST['content'])) {
        addPost($_POST['title'], $_POST['content']);
    }
    header("Location: index.php");
    exit;
}

// Handle delete (non-AJAX)
if (isset($_GET['delete'])) {
    deletePost($_GET['delete']);
    header("Location: index.php");
    exit;
}

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $posts = array_filter(getPosts(), function ($post) use ($search) {
        return stripos($post['title'], $search) !== false || stripos($post['content'], $search) !== false;
    });
} else {
    $posts = getPosts();
}

include 'include/header.php';
?>

<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="https://img.icons8.com/fluency/40/000000/add-property.png" alt="Add" class="me-2">
                    <h2 class="mb-0 fw-bold" id="formTitle">Add a Post</h2>
                </div>
                <form method="post" id="addPostForm">
                    <input type="hidden" name="edit_id" id="edit_id" value="">
                    <div class="mb-3">
                        <input type="text" name="title" id="title" class="form-control form-control-lg" placeholder="Title" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="content" id="content" class="form-control form-control-lg" placeholder="Content" rows="4" required></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">Add Post</button>
                        <button type="button" class="btn btn-secondary d-none" id="cancelEditBtn" onclick="resetForm()">Cancel Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-3">
    <div class="col-lg-8">
        <form class="d-flex mb-2" method="get" action="index.php">
            <input type="text" name="search" class="form-control form-control-lg me-2" placeholder="Search posts..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-primary px-4" type="submit">Search</button>
            <?php if ($search): ?>
                <a href="index.php" class="btn btn-link ms-2">Clear</a>
            <?php endif; ?>
        </form>
        <h2 class="mb-0 text-center fw-bold"><img src="https://img.icons8.com/fluency/32/000000/list.png" class="me-2"/>All Posts</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php if (empty($posts)): ?>
            <div class="alert alert-info text-center">No posts found. Start by adding a new post above!</div>
        <?php endif; ?>

        <?php foreach ($posts as $post): ?>
            <div class="card mb-4 shadow-sm border-0 list-group-item">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0 fw-bold" id="title-<?= $post['id'] ?>">
                            <img src="https://img.icons8.com/ios-filled/20/4f8cff/edit-property.png" class="me-1"/>
                            <?= htmlspecialchars($post['title']) ?>
                        </h5>
                        <small class="text-muted">
                            <img src="https://img.icons8.com/ios-glyphs/16/cccccc/time.png" class="me-1"/>
                            <?= $post['created_at'] ?>
                        </small>
                    </div>
                    <p class="card-text mb-3" id="content-<?= $post['id'] ?>"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                    <div class="d-flex gap-2">
                        <a href="#"
                           class="btn btn-warning btn-sm px-3"
                           onclick='editPost(<?= json_encode($post['id']) ?>, <?= json_encode($post['title']) ?>, <?= json_encode($post['content']) ?>)'

                            <img src="https://img.icons8.com/ios-glyphs/16/ffffff/edit.png"/> Edit
                        </a>
                        <button class="btn btn-info btn-sm px-3" onclick="togglePin(<?= $post['id'] ?>, <?= $post['pinned'] ? '1' : '0' ?>, this)">
                            <img src="https://img.icons8.com/ios-glyphs/16/ffffff/<?= $post['pinned'] ? 'star' : 'star--v1' ?>.png"/>
                            <?= $post['pinned'] ? 'Unpin' : 'Pin' ?>
                        </button>
                        <button class="btn btn-danger btn-sm px-3" onclick="ajaxDeletePost(<?= $post['id'] ?>, this)">
                            <img src="https://img.icons8.com/ios-glyphs/16/ffffff/trash.png"/> Delete
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function editPost(id, title, content) {
    document.getElementById('edit_id').value = id || '';
    document.getElementById('title').value = title || '';
    document.getElementById('content').value = content || '';
    document.getElementById('submitBtn').textContent = 'Update Post';
    document.getElementById('cancelEditBtn').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('edit_id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('content').value = '';
    document.getElementById('submitBtn').textContent = 'Add Post';
    document.getElementById('cancelEditBtn').classList.add('d-none');
}

function togglePin(id, pinned, btn) {
    btn.disabled = true;
    fetch('pin_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id) + '&pinned=' + (pinned ? 0 : 1)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update pin status.');
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Failed to update pin status.');
        btn.disabled = false;
    });
}

function ajaxDeletePost(id, btn) {
    if (!confirm('Delete this post?')) return;
    btn.disabled = true;
    fetch('delete_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let item = btn.closest('.list-group-item, .card');
            if (item) item.remove();
        } else {
            alert('Delete failed.');
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Delete failed.');
        btn.disabled = false;
    });
}
</script>

<?php include 'include/footer.php'; ?>
