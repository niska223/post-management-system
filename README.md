# Post Management System

A modern, professional PHP & MySQL web application for managing posts. Features include add, edit, delete, pin, search, and a view-only mode—all with a beautiful pink Bootstrap theme.

## Features
- Add, edit, and delete posts
- Pin/unpin important posts (pinned posts stay at the top)
- Search posts by title or content
- AJAX delete and pin for instant UI updates
- View-only mode for public sharing
- Responsive, mobile-friendly, and visually attractive

## Setup Instructions
1. **Clone the repository:**
   ```
   git clone https://github.com/niska223/post-management-system
   ```
2. **Database:**
   - Import `posts_table.sql` into your MySQL database.
   - Update `db.php` with your database credentials.
   - If upgrading, run:
     ```sql
     ALTER TABLE posts ADD COLUMN pinned TINYINT(1) DEFAULT 0;
     ```
3. **Run Locally:**
   - Place the project in your web server root (e.g., `htdocs` for XAMPP).
   - Access `home.php` in your browser.

## Version Control
- Use Git for all changes.
- Write clear, meaningful commit messages for each feature, fix, or improvement.
- Example commit messages:
  - `feat: add pin/unpin feature for posts`
  - `fix: resolve edit button JS error with quotes`
  - `style: apply pink theme to all buttons and badges`

## File Structure
- `index.php` — Main post management (add, edit, delete, pin, search)
- `view_posts.php` — View-only, public-friendly post list
- `home.php` — Landing page with feature highlights
- `include/` — Header, footer, and CSS
- `functions.php` — All reusable PHP functions
- `db.php` — Database connection
- `posts_table.sql` — SQL for table structure

## Credits
- Icons by [Icons8](https://icons8.com/)
- Built with PHP, MySQL, and Bootstrap

---

**Intern Assignment — Professional Demo Project**
