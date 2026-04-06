---

**PROJECT TITLE:**
Complete News Portal (PHP + MySQL) with Admin Panel

---

**OBJECTIVE:**
Build a fully functional, production-ready news website with an advanced admin panel. The system must support multi-category news publishing, SEO optimization, media handling, user roles, and high performance.

---

## TECH STACK

* Backend: Core PHP (OOP, MVC structure preferred)
* Database: MySQL (optimized schema, indexing)
* Frontend: HTML5, CSS3, Bootstrap 5, JavaScript (Vanilla or minimal libs)
* Server: Apache (XAMPP/Laragon compatible)
* Optional: REST API for mobile apps

---

## MAIN WEBSITE FEATURES

### 1. Homepage

* Latest news feed (paginated + infinite scroll optional)
* Breaking news ticker
* Featured news slider
* Category-wise sections
* Trending / Most Viewed news
* Ads placement (header, sidebar, inline)

### 2. News Article Page

* Title, subtitle, content, images, embedded video
* Author, publish date, category
* Social share buttons
* Related news
* View count tracking
* Comments system (optional toggle)

### 3. Categories

* Unlimited categories & subcategories
* SEO-friendly URLs (`/category/politics`)

### 4. Search

* Live search suggestions
* Full-text search optimized

### 5. User Features (Optional but included)

* User registration/login
* Bookmark articles
* Commenting system

### 6. SEO

* Clean URLs (htaccess routing)
* Meta title, description, keywords per article
* Open Graph tags
* Sitemap.xml auto-generate
* Robots.txt

### 7. Performance

* Lazy loading images
* Caching (file-based or simple cache system)
* Optimized queries

---

## ADMIN PANEL FEATURES

### 1. Dashboard

* Total posts, views, users
* Graphs (daily traffic, posts)

### 2. News Management

* Create, edit, delete news
* Rich text editor (CKEditor or TinyMCE)
* Upload multiple images
* Schedule posts
* Draft system

### 3. Categories Management

* Add/edit/delete categories
* Nested categories support

### 4. Media Library

* Upload/manage images
* Image compression

### 5. Users & Roles

* Admin, Editor, Author roles
* Permission system

### 6. Comments Moderation

* Approve/reject/delete comments

### 7. Ads Management

* Add ad codes (AdSense/manual)
* Position-based control

### 8. Settings

* Site name, logo, favicon
* SMTP email config
* Social links
* Theme settings

---

## DATABASE STRUCTURE (CORE TABLES)

* users (id, name, email, password, role, status)
* categories (id, name, slug, parent_id)
* posts (id, title, slug, content, image, category_id, author_id, views, status, created_at)
* comments (id, post_id, user_id, comment, status)
* media (id, file_path, type)
* ads (id, position, code)
* settings (key, value)

---

## SECURITY

* Prepared statements (PDO/MySQLi)
* CSRF protection
* XSS sanitization
* Password hashing (bcrypt)
* Admin route protection
* File upload validation

---

## EXTRA FEATURES

* Multi-language support (optional structure ready)
* Dark mode toggle
* API endpoints (JSON)
* RSS feed
* Newsletter system

---

## FOLDER STRUCTURE

```
/app
  /controllers
  /models
  /views
/config
/public
  /assets
  /uploads
/routes
/admin
  /views
  /controllers
/core
```

---

## URL STRUCTURE

* `/` → homepage
* `/news/{slug}`
* `/category/{slug}`
* `/admin`

---

## DEPLOYMENT REQUIREMENTS

* Works on shared hosting
* .htaccess routing enabled
* Environment config file (.env)

---

## OUTPUT REQUIREMENTS

* Complete working code
* SQL file included
* Dummy data included
* Clean UI (modern news portal look)
* No placeholders — fully functional

---