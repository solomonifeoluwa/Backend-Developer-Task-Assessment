✅ 1. README.md for GitHub Repo
This README shows your project structure, setup, endpoints, and tech decisions clearly.

📄 README.md
markdown
Copy
Edit
# 💼 Losode Micro Job Board API

This is a Laravel-based REST API built as part of the Losode Backend Developer Assessment. The API powers a micro job board, enabling businesses to post jobs and users to browse and apply for them.

---

## 🚀 Features

- Business authentication (login)
- CRUD for job postings
- Guest job listing, search, and detail view
- Job applications (with CV upload)
- Form validation via Form Requests
- Clean architecture using SOLID principles
- Repository & Service pattern
- API Resources for consistent JSON responses
- Sanctum API token authentication

---

## 🛠️ Tech Stack

- PHP 8.3+
- Laravel 12
- Sanctum (auth)
- PgSQL (database)
- API Resources & Form Requests
- Repositories & Interfaces

---

## 📦 Installation

```bash
git clone https://github.com/your-username/losode-job-board.git
cd losode-job-board

composer install
cp .env.example .env
php artisan key:generate

# Configure DB (e.g., sqlite)
touch database/database.sqlite
php artisan migrate --seed

php artisan serve
👤 Sample Business Credentials
bash
Copy
Edit
Email: business@example.com
Password: password
📌 API Endpoints
🔐 Auth
Method	Endpoint	Description
POST	/api/login	Business login

📄 Jobs (Guest)
Method	Endpoint	Description
GET	/api/jobs	List all jobs
GET	/api/jobs/{id}	View single job
GET	/api/jobs/search?q=...&location=...	Search jobs
POST	/api/jobs/{id}/apply	Submit job application

🧑‍💼 Business (Authenticated)
Method	Endpoint	Description
GET	/api/business/jobs	List my jobs
POST	/api/business/jobs	Create new job
PUT	/api/business/jobs/{id}	Update job
DELETE	/api/business/jobs/{id}	Delete job

📁 Project Structure (SOLID)
Copy
Edit
app/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Interfaces/
├── Models/
├── Repositories/
🧪 Testing
Use Postman or any REST client to test:

Login and save the Bearer token

Use token for business job routes

Test guest endpoints without token

📄 License
MIT – for assessment/demo purposes.

yaml
Copy
Edit

---

### ✅ SOLID Application

| Principle        | Implementation Example |
|------------------|-------------------------|
| Single Responsibility | FormRequest validates input; Repositories handle data logic |
| Open/Closed | Easily extendable via interfaces |
| Liskov Substitution | Interfaces like `JobRepositoryInterface` ensure flexibility |
| Interface Segregation | Small, targeted interfaces for jobs only |
| Dependency Inversion | Controllers depend on interfaces, not models directly |

---

### ✅ API Tools & Libraries

- **Laravel 12**
- **Sanctum** for API token auth
- **SQLite** for development
- **Form Requests**, **Resources**, **Seeders**, **Repository Pattern**

---

### ✅ Setup Instructions

1. Clone repo
2. Configure `.env`
3. Run `php artisan migrate --seed`
4. Use `/api/login` with:
   - `business@example.com / password`
5. Access other endpoints

---

### ✅ Additional Notes

- All API responses are structured using Laravel Resources
- CV uploads stored under `/storage/app/public/cvs`
- Project uses `job_posts` table to avoid conflict with Laravel queue `jobs` table

---

### ✅ Screenshots (optional)

- Include Postman screenshots or terminal login
- Include JSON response samples

---

### ✅ GitHub Link

https://github.com/solomonifeoluwa/Backend-Developer-Task-Assessment.git

---

### ✅ Postman Collection**

https://documenter.getpostman.com/view/30633719/2sB3BDKB3D
