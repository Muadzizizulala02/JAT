<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## AI Resume & Portfolio Analyzer

A Laravel application that allows users to upload PDF resumes, extract text, and receive AI-powered analysis including strengths, improvements, and skill gaps.

### Features

- **User Authentication**: Laravel Breeze (Blade stack) for secure login/register
- **Resume Upload**: Upload PDF resumes with validation
- **Text Extraction**: Automatic PDF text extraction using smalot/pdfparser
- **AI Analysis**: Integration with local Ollama server for free AI-powered resume analysis
- **Security**: Users can only access their own resumes via policies

### Prerequisites

- PHP 8.2+
- Composer
- MySQL Database
- Node.js & NPM
- Ollama (for AI analysis) - [Install Ollama](https://ollama.ai)

### Installation

1. **Clone the repository and install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Configure Ollama (optional, for AI analysis):**
   ```env
   OLLAMA_API_URL=http://localhost:11434
   OLLAMA_MODEL=llama2
   ```
   *Default: http://localhost:11434 (Ollama default port)*

5. **Run migrations:**
   ```bash
   php artisan migrate
   ```

6. **Build assets:**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

7. **Start the development server:**
   ```bash
   php artisan serve
   ```

### Setting Up Ollama (AI Analysis)

1. **Install Ollama**: Visit [ollama.ai](https://ollama.ai) and follow installation instructions

2. **Start Ollama server:**
   ```bash
   ollama serve
   ```

3. **Pull a model** (choose one):
   ```bash
   ollama pull llama2
   # or
   ollama pull llama3
   # or
   ollama pull mistral
   ```

4. **Update `.env`** with your model name if different from `llama2`

### Usage

1. Register a new account or login
2. Upload a PDF resume
3. View your resume details
4. Click "Analyze Resume" to get AI-powered feedback
5. Review strengths, improvements, and skill gaps

### Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ResumeController.php    # Handles resume CRUD and analysis
│   └── Requests/
│       └── StoreResumeRequest.php  # Validation for resume uploads
├── Models/
│   ├── Resume.php                  # Resume model with relationships
│   └── User.php                    # User model (extended with resumes)
├── Policies/
│   └── ResumePolicy.php            # Authorization policies
└── Services/
    └── AiAnalysisService.php       # Ollama integration service

database/migrations/
└── *_create_resumes_table.php      # Resumes table schema

resources/views/resumes/
├── index.blade.php                 # List of user's resumes
├── create.blade.php                # Upload form
└── show.blade.php                  # Resume details & analysis
```

### Security Features

- Users can only view/update their own resumes (via ResumePolicy)
- File upload validation (PDF only, 10MB max)
- CSRF protection on all forms
- Authentication required for all resume routes

### Notes

- Resume files are stored in `storage/app/resumes`
- Extracted text is stored in the database for analysis
- AI analysis requires Ollama to be running locally
- The application works without AI analysis, but analysis features won't be available

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
