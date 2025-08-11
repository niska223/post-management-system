<?php
if (!defined('FOOTER_INCLUDED')) {
    define('FOOTER_INCLUDED', 1);
?>
</div>
<footer class="footer mt-auto py-3 border-top" style="background: linear-gradient(90deg, #ffb6ea 0%, #fff0f6 100%); color: #d72660; border-top: 2px solid #ff6fcb; border-radius:1rem 1rem 0 0;">
  <div class="container text-center">
    <div class="mb-2">
      <a href="home.php" class="text-decoration-none fw-bold me-3" style="color:#d72660;">Home</a>
      <a href="index.php" class="text-decoration-none fw-bold me-3" style="color:#d72660;">Posts</a>
      <a href="view_posts.php" class="text-decoration-none fw-bold" style="color:#d72660;">View Only</a>
    </div>
    <span style="color:#d72660;">&copy; <?php echo date('Y'); ?> <b>Post Management System</b> &mdash; Crafted with <span style="color:#e25555;">&#10084;</span> for Intern Assignments</span>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } ?>
