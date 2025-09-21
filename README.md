# Blog Management API (Laravel 11)

This is a simple **Blog Management System** built with **Laravel 11**.  
It provides a RESTful API for creating, reading, updating, and deleting blog posts.

---

## 🚀 Features

-   RESTful API endpoints
-   Posts table with fields:
    -   `id`
    -   `title`
    -   `content`
    -   `slug`
    -   `published_at`
-   Auto-generated unique slug from title
-   Validation for creating and updating posts
-   Pagination for listing posts

---

## ⚡ API Endpoints

| Method | Endpoint            | Description              |
| ------ | ------------------- | ------------------------ |
| GET    | `/api/posts`        | List all published posts |
| GET    | `/api/posts/{slug}` | Get single post by slug  |
| POST   | `/api/posts`        | Create a new post        |
| PUT    | `/api/posts/{slug}` | Update a post by slug    |
| DELETE | `/api/posts/{slug}` | Delete a post by slug    |

---

## 🛠 Installation

1. Clone the repository:
    ```bash
    git clone https://github.com/Sibinkrishna/blog.git
    cd blog
    ```
