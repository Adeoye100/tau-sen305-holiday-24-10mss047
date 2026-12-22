# TAU Dispatch (TAU-SEN 305 holiday practical)

Full-stack multi-user blog, categories, and comments platform built with Laravel 13, Blade, Tailwind CSS, and stateless JWT authentication (`php-open-source-saver/jwt-auth`).

| Field | Value |
| :--- | :--- |
| Full name | Adeoye Opeyemi |
| Matric number | 24-10MSS047 |
| Department | Software Engineering (300 Level) |
| University | Thomas Adewumi University |
| GitHub | [@Adeoye100](https://github.com/Adeoye100) |
| PHP version | 8.4.1 |
| Laravel version | 13.49.0 |
| JWT package | `php-open-source-saver/jwt-auth` v2.10.0 |

## Repository layout

```text
tau-sen305-holiday-24-10mss047/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/   # AuthController, CategoryController, PostController, CommentController
│   │   ├── Controllers/Web/      # BlogController, AuthController, DashboardPostController, CommentController
│   │   ├── Requests/             # Form Request validation classes
│   │   └── Resources/            # UserResource, CategoryResource, PostResource, CommentResource
│   ├── Models/                   # User (JWTSubject), Category, Post, Comment
│   └── Policies/                 # PostPolicy, CommentPolicy (strict ownership checks)
├── database/
│   ├── factories/                # Model factories with draft/published states
│   ├── migrations/               # users, categories, posts, comments
│   └── seeders/                  # CategorySeeder, PostSeeder, CommentSeeder, DatabaseSeeder
├── docs/
│   └── api_collection.json       # Exported Postman v2.1 collection with auto-saved {{token}}
├── resources/views/              # Wiki-framed Blade layout, public feed, post reader, auth, dashboard
├── routes/
│   ├── web.php                   # Session-backed Blade routes
│   └── api.php                   # /api/v1/ public and auth:api JWT routes
├── screenshots/                  # Desktop, mobile, post reader, and live JWT API proof captures
└── tests/Feature/                # 17 PHPUnit tests (JWT auth, API CRUD/401/403/404/422, Storage uploads, Web CRUD)
```

## Implemented features

### Database and Eloquent
- Four relational tables (`users`, `categories`, `posts`, `comments`) with cascading foreign keys, unique slugs, and indexes on `status` and `published_at`.
- `Post` supports `draft` and `published` states, `published_at`, and optional `featured_image` uploads stored on `Storage::disk('public')`.
- Seeded with 3 authors, 5 categories (`Software Engineering`, `Web Systems`, `Mobile Dev`, `Study Notes`, `Campus Life`), 8 published posts, 2 private drafts, and 8 comments.

### Web application (Blade + Tailwind CSS)
- Public paginated feed with category filtering and keyword search.
- Single article view with reading time, optional featured image, related posts, and comments.
- Session authentication (`/register`, `/login`, `/logout`) and an author dashboard (`/dashboard`) to create, edit, publish/draft, upload featured images, and delete your own posts and comments with validation errors and flash messages.

### RESTful API (`/api/v1/`) and JWT security
- Stateless Bearer JWT authentication using `php-open-source-saver/jwt-auth` with `auth:api` guard and token blacklisting on refresh/logout.
- `PostPolicy` and `CommentPolicy` return `403 Forbidden` when an authenticated user attempts to edit or delete another user's post or comment, and `404 Not Found` when attempting to read another user's private draft.
- `POST /api/v1/posts` and `PUT/PATCH /api/v1/posts/{id}` accept JSON or `multipart/form-data` (for featured image uploads).

| Method | Endpoint | Auth | Notes |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/register` | Public | Creates account and returns JWT (`201`) |
| `POST` | `/api/v1/auth/login` | Public | Returns JWT Bearer token (`200` / `401`) |
| `GET` | `/api/v1/auth/me` | `auth:api` | Returns authenticated user (`200` / `401`) |
| `POST` | `/api/v1/auth/refresh` | `auth:api` | Issues fresh JWT and invalidates previous token (`200`) |
| `POST` | `/api/v1/auth/logout` | `auth:api` | Blacklists current JWT (`200`) |
| `GET` | `/api/v1/categories` | Public | Lists categories with published post counts (`200`) |
| `GET` | `/api/v1/posts` | Public | Paginated published posts (`?category=<slug>&search=<term>`) |
| `GET` | `/api/v1/posts/{id}` | Public / Owner | Published post, or owner's own draft via JWT (`200` / `404`) |
| `POST` | `/api/v1/posts` | `auth:api` | Creates post with optional `featured_image` (`201` / `422`) |
| `PUT/PATCH` | `/api/v1/posts/{id}` | `auth:api` | Owner only (`200` / `403` / `422`) |
| `DELETE` | `/api/v1/posts/{id}` | `auth:api` | Owner only, cleans up stored image (`200` / `403`) |
| `POST` | `/api/v1/posts/{id}/comments` | `auth:api` | Adds comment to visible post (`201` / `404` / `422`) |
| `DELETE` | `/api/v1/comments/{id}` | `auth:api` | Owner only (`200` / `403`) |

## Local setup

```bash
git clone https://github.com/Adeoye100/tau-sen305-holiday-24-10mss047.git
cd tau-sen305-holiday-24-10mss047

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# Default SQLite database (or switch DB_CONNECTION=mysql in .env)
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

npm run build
php artisan serve
```

### Seeded demo accounts

| Author | Email | Password |
| :--- | :--- | :--- |
| Adeoye Opeyemi | `adeoyeopeyemi951@gmail.com` | `password123` |
| Toluwanimi Balogun | `tolu.balogun@tau.edu.ng` | `password123` |
| Chidinma Okafor | `chidinma.okafor@tau.edu.ng` | `password123` |

### Running tests and Postman collection

```bash
php artisan test
```

Import `docs/api_collection.json` into Postman or Bruno. Running **Login** or **Register** saves the returned JWT automatically into the `{{token}}` collection variable for all protected requests.

## Screenshots

### Web interface (desktop and mobile)

![TAU Dispatch desktop home](screenshots/web_home_desktop.png)

![TAU Dispatch single post and comments](screenshots/web_post_detail.png)

![TAU Dispatch mobile view](screenshots/web_home_mobile.png)

### Live JWT REST API verification

![TAU Dispatch live JWT API verification](screenshots/api_jwt_proof.png)
