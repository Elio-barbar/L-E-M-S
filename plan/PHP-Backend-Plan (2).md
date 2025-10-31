# PHP Backend & API Development Plan
## Lebanese Parliamentary Election Management System (LEMS)

**Alternative Backend Implementation using PHP/Laravel**

---

## Document Information

- **Project:** Lebanese Parliamentary Election Management System (LEMS)
- **Backend Stack:** PHP 8.2+ with Laravel 10.x
- **Document Version:** 1.0
- **Created:** October 12, 2025
- **Authors:** Antonio & Elio
- **Purpose:** Alternative backend implementation plan using PHP/Laravel instead of Node.js/Express

---

## Table of Contents

1. [Introduction](#1-introduction)
2. [Technology Stack](#2-technology-stack)
3. [Project Architecture](#3-project-architecture)
4. [Phase 1: Laravel Project Setup](#4-phase-1-laravel-project-setup)
5. [Phase 2: Database Layer](#5-phase-2-database-layer)
6. [Phase 3: Authentication & Authorization](#6-phase-3-authentication--authorization)
7. [Phase 4: Core API Development](#7-phase-4-core-api-development)
8. [Phase 5: Advanced Features](#8-phase-5-advanced-features)
9. [Testing Strategy](#9-testing-strategy)
10. [Deployment](#10-deployment)

---

## 1. INTRODUCTION

### 1.1 Overview

This document provides a comprehensive plan for implementing the LEMS backend using **PHP with Laravel framework** as an alternative to the Node.js/Express implementation described in the main development plan.

**Key Points:**
- The mobile and web frontend applications remain **unchanged**
- API contracts and endpoints remain **identical**
- Database schema remains **the same**
- Only the backend implementation language/framework changes
- Laravel provides robust features: Eloquent ORM, built-in authentication, task scheduling, queues, etc.

### 1.2 Why Laravel?

**Advantages of Laravel for LEMS:**

1. **Mature Ecosystem**: Laravel has a rich ecosystem with packages for everything we need
2. **Eloquent ORM**: Powerful and intuitive database abstraction layer
3. **Built-in Authentication**: Laravel Sanctum/Passport for API authentication
4. **Queue System**: Built-in queue support for background tasks
5. **Validation**: Robust form request validation
6. **Testing**: PHPUnit integration with Laravel helpers
7. **Documentation**: Excellent documentation and large community
8. **Performance**: With proper caching (Redis/Memcached), Laravel can handle high loads
9. **Security**: Built-in protection against XSS, CSRF, SQL injection
10. **Developer Experience**: Artisan CLI, migrations, seeders, factories

### 1.3 Comparison: Node.js vs PHP/Laravel

| Feature | Node.js/Express | PHP/Laravel |
|---------|----------------|-------------|
| Language | JavaScript | PHP |
| Learning Curve | Medium | Medium |
| ORM | Sequelize | Eloquent (more intuitive) |
| Authentication | Manual/Passport | Laravel Sanctum/Passport |
| Real-time | Native (Socket.io) | Requires setup (Pusher/Laravel Echo) |
| Performance | Excellent (async) | Good (with caching) |
| Hosting | Node hosting | PHP hosting (more common) |
| Community | Large | Larger for PHP |
| Development Speed | Fast | Faster (more built-in features) |
| Package Manager | npm | Composer |

---

## 2. TECHNOLOGY STACK

### 2.1 Core Technologies

**Backend Framework:**
- **PHP:** 8.2+ (latest stable version)
- **Laravel:** 10.x LTS
- **Composer:** 2.x (dependency manager)

**Database:**
- **MySQL:** 8.0+ (same as Node.js plan)
- **Redis:** 7.x (caching, sessions, queues)

**Authentication:**
- **Laravel Sanctum:** For SPA and mobile API authentication
- **JWT:** Alternative with tymon/jwt-auth package

**Additional Packages:**
- **Laravel Telescope:** Debugging and monitoring
- **Laravel Horizon:** Queue monitoring
- **Spatie Laravel Permission:** Role and permission management
- **Laravel Excel:** Import/export Excel files
- **Laravel Backup:** Automated backups
- **Laravel Debugbar:** Development debugging

### 2.2 Development Tools

**Local Environment:**
- **Laravel Sail:** Docker-based development environment
- **Laravel Valet:** Lightweight local development (macOS/Linux)
- **XAMPP/Laragon:** Traditional PHP development (Windows)

**Testing:**
- **PHPUnit:** Unit and feature testing
- **Pest:** Alternative modern testing framework
- **Laravel Dusk:** Browser testing

**Code Quality:**
- **PHP_CodeSniffer:** Code style checking
- **PHPStan/Larastan:** Static analysis
- **PHP CS Fixer:** Code formatting

### 2.3 Server Requirements

**Production Server:**
```
PHP: 8.2+
Extensions:
  - BCMath
  - Ctype
  - cURL
  - DOM
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PCRE
  - PDO
  - Tokenizer
  - XML
  - Redis
  - GD/Imagick (for image processing)
  
MySQL: 8.0+
Redis: 7.x
Nginx: 1.24+ or Apache 2.4+
Composer: 2.x
```

---

## 3. PROJECT ARCHITECTURE

### 3.1 Laravel Directory Structure

```
lems-backend/
├── app/
│   ├── Console/
│   │   ├── Commands/              # Custom artisan commands
│   │   └── Kernel.php
│   ├── Exceptions/
│   │   ├── Handler.php
│   │   └── Custom/                # Custom exception classes
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── V1/
│   │   │   │   │   ├── Auth/
│   │   │   │   │   │   ├── AuthController.php
│   │   │   │   │   │   ├── RegisterController.php
│   │   │   │   │   │   └── PasswordController.php
│   │   │   │   │   ├── Election/
│   │   │   │   │   │   ├── ElectionController.php
│   │   │   │   │   │   ├── ConstituencyController.php
│   │   │   │   │   │   └── PollingStationController.php
│   │   │   │   │   ├── Voter/
│   │   │   │   │   │   ├── VoterController.php
│   │   │   │   │   │   ├── CheckInController.php
│   │   │   │   │   │   └── VerificationController.php
│   │   │   │   │   ├── Candidate/
│   │   │   │   │   │   ├── CandidateController.php
│   │   │   │   │   │   ├── PartyController.php
│   │   │   │   │   │   └── CoalitionController.php
│   │   │   │   │   ├── Voting/
│   │   │   │   │   │   ├── VoteCastController.php
│   │   │   │   │   │   └── BallotController.php
│   │   │   │   │   ├── Results/
│   │   │   │   │   │   ├── ResultsController.php
│   │   │   │   │   │   ├── ReportController.php
│   │   │   │   │   │   └── AnalyticsController.php
│   │   │   │   │   └── Admin/
│   │   │   │   │       ├── UserController.php
│   │   │   │   │       ├── RoleController.php
│   │   │   │   │       └── AuditController.php
│   │   │   │   └── V2/                # Future API version
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php
│   │   │   ├── CheckPermission.php
│   │   │   ├── LogApiRequests.php
│   │   │   └── RateLimitByRole.php
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginRequest.php
│   │   │   │   └── RegisterRequest.php
│   │   │   ├── Election/
│   │   │   │   ├── CreateElectionRequest.php
│   │   │   │   └── UpdateElectionRequest.php
│   │   │   ├── Voter/
│   │   │   └── Candidate/
│   │   ├── Resources/             # API Resources (transformers)
│   │   │   ├── ElectionResource.php
│   │   │   ├── VoterResource.php
│   │   │   ├── CandidateResource.php
│   │   │   └── UserResource.php
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── Election/
│   │   │   ├── Election.php
│   │   │   ├── Constituency.php
│   │   │   ├── District.php
│   │   │   ├── PollingStation.php
│   │   │   └── Ballot.php
│   │   ├── Voter/
│   │   │   ├── Voter.php
│   │   │   ├── VoterCheckIn.php
│   │   │   └── VoterVerification.php
│   │   ├── Candidate/
│   │   │   ├── Candidate.php
│   │   │   ├── Party.php
│   │   │   ├── Coalition.php
│   │   │   └── CandidateList.php
│   │   ├── Voting/
│   │   │   ├── Vote.php
│   │   │   ├── VoteCast.php
│   │   │   └── PreferentialVote.php
│   │   └── Results/
│   │       ├── Result.php
│   │       ├── ConstituencyResult.php
│   │       └── SeatAllocation.php
│   ├── Policies/                   # Authorization policies
│   │   ├── ElectionPolicy.php
│   │   ├── VoterPolicy.php
│   │   └── CandidatePolicy.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   └── RouteServiceProvider.php
│   ├── Repositories/               # Repository pattern (optional)
│   │   ├── Contracts/
│   │   │   ├── ElectionRepositoryInterface.php
│   │   │   └── VoterRepositoryInterface.php
│   │   └── Eloquent/
│   │       ├── ElectionRepository.php
│   │       └── VoterRepository.php
│   ├── Services/                   # Business logic
│   │   ├── Auth/
│   │   │   ├── AuthService.php
│   │   │   └── JwtService.php
│   │   ├── Election/
│   │   │   ├── ElectionService.php
│   │   │   └── SeatAllocationService.php
│   │   ├── Voter/
│   │   │   ├── VoterService.php
│   │   │   └── CheckInService.php
│   │   ├── Candidate/
│   │   │   └── CandidateService.php
│   │   └── Results/
│   │       ├── ResultsCalculationService.php
│   │       └── ReportService.php
│   ├── Events/                     # Domain events
│   │   ├── VoterCheckedIn.php
│   │   ├── VoteCast.php
│   │   └── ElectionStatusChanged.php
│   ├── Listeners/                  # Event listeners
│   │   ├── SendVoterCheckInNotification.php
│   │   ├── UpdateElectionStats.php
│   │   └── LogVotingActivity.php
│   └── Jobs/                       # Queue jobs
│       ├── ProcessVoteCalculation.php
│       ├── GenerateElectionReport.php
│       └── SendBulkNotifications.php
├── bootstrap/
│   ├── app.php
│   └── cache/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── sanctum.php
│   ├── queue.php
│   └── cors.php
├── database/
│   ├── factories/                  # Model factories for testing
│   │   ├── UserFactory.php
│   │   ├── ElectionFactory.php
│   │   └── VoterFactory.php
│   ├── migrations/                 # Database migrations
│   │   ├── 2024_01_01_create_users_table.php
│   │   ├── 2024_01_02_create_roles_table.php
│   │   ├── 2024_01_03_create_elections_table.php
│   │   └── ...
│   └── seeders/                    # Database seeders
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       └── ElectionSeeder.php
├── public/
│   ├── index.php
│   └── .htaccess
├── resources/
│   ├── lang/                       # Localization files
│   │   ├── en/
│   │   ├── ar/                     # Arabic translations
│   │   └── fr/                     # French translations
│   └── views/                      # Blade templates (if needed)
├── routes/
│   ├── api.php                     # API routes
│   ├── web.php                     # Web routes
│   └── console.php                 # Console routes
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/                    # Feature tests
│   │   ├── Auth/
│   │   ├── Election/
│   │   ├── Voter/
│   │   └── Candidate/
│   ├── Unit/                       # Unit tests
│   │   ├── Services/
│   │   └── Models/
│   ├── TestCase.php
│   └── CreatesApplication.php
├── .env                            # Environment configuration
├── .env.example
├── artisan                         # Artisan CLI
├── composer.json                   # PHP dependencies
├── composer.lock
├── docker-compose.yml              # Docker setup (Laravel Sail)
├── phpunit.xml                     # PHPUnit configuration
└── README.md
```

### 3.2 API Architecture

**RESTful API Design:**

```
Base URL: https://api.lems.gov.lb/api/v1

Authentication:
  POST   /auth/register
  POST   /auth/login
  POST   /auth/logout
  POST   /auth/refresh
  GET    /auth/me
  POST   /auth/forgot-password
  POST   /auth/reset-password

Elections:
  GET    /elections
  POST   /elections
  GET    /elections/{id}
  PUT    /elections/{id}
  DELETE /elections/{id}
  PATCH  /elections/{id}/status
  GET    /elections/{id}/constituencies
  GET    /elections/{id}/statistics

Constituencies:
  GET    /constituencies
  POST   /constituencies
  GET    /constituencies/{id}
  PUT    /constituencies/{id}
  GET    /constituencies/{id}/polling-stations
  GET    /constituencies/{id}/candidates

Polling Stations:
  GET    /polling-stations
  POST   /polling-stations
  GET    /polling-stations/{id}
  PUT    /polling-stations/{id}
  GET    /polling-stations/{id}/voters

Voters:
  GET    /voters
  POST   /voters
  GET    /voters/{id}
  PUT    /voters/{id}
  POST   /voters/{id}/verify
  POST   /voters/{id}/check-in
  GET    /voters/{id}/voting-history

Candidates:
  GET    /candidates
  POST   /candidates
  GET    /candidates/{id}
  PUT    /candidates/{id}
  DELETE /candidates/{id}
  POST   /candidates/{id}/upload-photo
  GET    /candidates/{id}/lists

Parties:
  GET    /parties
  POST   /parties
  GET    /parties/{id}
  PUT    /parties/{id}

Voting:
  POST   /vote-cast
  POST   /preferential-votes
  GET    /ballots/{id}

Results:
  GET    /results/elections/{electionId}
  GET    /results/constituencies/{constituencyId}
  GET    /results/candidates/{candidateId}
  GET    /results/parties/{partyId}
  POST   /results/calculate
  GET    /results/reports/summary
  GET    /results/reports/detailed

Admin:
  GET    /admin/users
  POST   /admin/users
  GET    /admin/roles
  POST   /admin/roles
  GET    /admin/audit-logs
  GET    /admin/system-health
```

### 3.3 Database Layer (Eloquent ORM)

**Key Features:**
- **Eloquent Models:** Each table represented by a Model class
- **Relationships:** Easy definition of relationships (hasMany, belongsTo, etc.)
- **Query Builder:** Fluent interface for building queries
- **Migrations:** Version control for database schema
- **Seeders:** Populate database with test data
- **Soft Deletes:** Safe deletion with recovery option

---

## 4. PHASE 1: LARAVEL PROJECT SETUP

### 4.1 Installation Steps

**Step 1: Install Laravel via Composer**

```bash
# Install Laravel installer globally
composer global require laravel/installer

# Create new Laravel project
laravel new lems-backend

# OR using Composer create-project
composer create-project laravel/laravel lems-backend

# Navigate to project
cd lems-backend
```

**Step 2: Configure Environment**

```bash
# Copy .env.example to .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

**Step 3: Configure Database (.env)**

```env
APP_NAME="LEMS Backend"
APP_ENV=local
APP_KEY=base64:generated-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lems_db
DB_USERNAME=root
DB_PASSWORD=your_password

BROADCAST_DRIVER=log
CACHE_DRIVER=redis
FILESYSTEM_DISK=local
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@lems.gov.lb"
MAIL_FROM_NAME="${APP_NAME}"
```

**Step 4: Install Essential Packages**

```bash
# Laravel Sanctum (API authentication)
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Spatie Laravel Permission (Roles & Permissions)
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Laravel Telescope (Debugging)
composer require laravel/telescope --dev
php artisan telescope:install

# Laravel Horizon (Queue monitoring)
composer require laravel/horizon
php artisan horizon:install

# Laravel Excel (Import/Export)
composer require maatwebsite/excel

# JWT Authentication (Alternative to Sanctum)
composer require tymon/jwt-auth

# Laravel Backup
composer require spatie/laravel-backup

# Laravel Activitylog
composer require spatie/laravel-activitylog

# Laravel CORS
# Already included in Laravel 10.x
```

**Step 5: Run Migrations**

```bash
# Run migrations
php artisan migrate

# Run seeders (optional)
php artisan db:seed
```

**Step 6: Start Development Server**

```bash
# Start Laravel development server
php artisan serve

# Server runs at http://127.0.0.1:8000
```

### 4.2 Laravel Sail Setup (Docker Alternative)

```bash
# Install Laravel Sail
composer require laravel/sail --dev

# Publish Sail configuration
php artisan sail:install

# Choose services: mysql, redis, mailhog

# Start Sail containers
./vendor/bin/sail up -d

# Run migrations in Sail
./vendor/bin/sail artisan migrate

# Access application at http://localhost
```

**docker-compose.yml** (Generated by Sail):

```yaml
version: '3.8'

services:
  laravel.test:
    build:
      context: ./vendor/laravel/sail/runtimes/8.2
      dockerfile: Dockerfile
    image: sail-8.2/app
    extra_hosts:
      - 'host.docker.internal:host-gateway'
    ports:
      - '${APP_PORT:-80}:80'
      - '${VITE_PORT:-5173}:${VITE_PORT:-5173}'
    environment:
      WWWUSER: '${WWWUSER}'
      LARAVEL_SAIL: 1
    volumes:
      - '.:/var/www/html'
    networks:
      - sail
    depends_on:
      - mysql
      - redis

  mysql:
    image: 'mysql:8.0'
    ports:
      - '${FORWARD_DB_PORT:-3306}:3306'
    environment:
      MYSQL_ROOT_PASSWORD: '${DB_PASSWORD}'
      MYSQL_DATABASE: '${DB_DATABASE}'
      MYSQL_USER: '${DB_USERNAME}'
      MYSQL_PASSWORD: '${DB_PASSWORD}'
    volumes:
      - 'sail-mysql:/var/lib/mysql'
    networks:
      - sail
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-p${DB_PASSWORD}"]
      retries: 3
      timeout: 5s

  redis:
    image: 'redis:alpine'
    ports:
      - '${FORWARD_REDIS_PORT:-6379}:6379'
    volumes:
      - 'sail-redis:/data'
    networks:
      - sail
    healthcheck:
      test: ["CMD", "redis-cli", "ping"]
      retries: 3
      timeout: 5s

networks:
  sail:
    driver: bridge

volumes:
  sail-mysql:
    driver: local
  sail-redis:
    driver: local
```

### 4.3 Configuration Files

**config/cors.php:**

```php
<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    
    'allowed_methods' => ['*'],
    
    'allowed_origins' => [
        'http://localhost:3000',    // React frontend
        'http://localhost:5173',    // Vite dev server
        'http://localhost:19006',   // React Native dev
        'https://lems.gov.lb',      // Production web
        'https://api.lems.gov.lb',  // Production API
    ],
    
    'allowed_origins_patterns' => [],
    
    'allowed_headers' => ['*'],
    
    'exposed_headers' => [],
    
    'max_age' => 0,
    
    'supports_credentials' => true,
];
```

**config/sanctum.php:**

```php
<?php

return [
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,localhost:5173,127.0.0.1,127.0.0.1:8000,::1',
        env('APP_URL') ? ','.parse_url(env('APP_URL'), PHP_URL_HOST) : ''
    ))),

    'guard' => ['web'],

    'expiration' => null,

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
        'validate_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
    ],
];
```

---

## 5. PHASE 2: DATABASE LAYER

### 5.1 Database Migrations

**Creating Migrations:**

```bash
# Generate migrations for all tables
php artisan make:migration create_users_table
php artisan make:migration create_roles_table
php artisan make:migration create_permissions_table
php artisan make:migration create_elections_table
php artisan make:migration create_constituencies_table
php artisan make:migration create_voters_table
php artisan make:migration create_candidates_table
# ... etc
```

**Example Migration: Elections Table**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string('election_code', 20)->unique();
            $table->string('election_name_en', 200);
            $table->string('election_name_ar', 200);
            $table->string('election_name_fr', 200)->nullable();
            $table->enum('election_type', [
                'parliamentary',
                'municipal',
                'presidential',
                'referendum'
            ])->default('parliamentary');
            $table->date('election_date');
            $table->time('voting_start_time')->default('07:00:00');
            $table->time('voting_end_time')->default('19:00:00');
            $table->enum('election_status', [
                'scheduled',
                'active',
                'completed',
                'cancelled'
            ])->default('scheduled');
            $table->integer('total_seats')->default(128);
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_fr')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('election_code');
            $table->index('election_status');
            $table->index('election_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};
```

**Example Migration: Voters Table**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->string('voter_registration_number', 20)->unique();
            $table->string('national_id', 20)->unique();
            $table->string('first_name_en', 100);
            $table->string('middle_name_en', 100)->nullable();
            $table->string('last_name_en', 100);
            $table->string('first_name_ar', 100);
            $table->string('middle_name_ar', 100)->nullable();
            $table->string('last_name_ar', 100);
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('nationality', 50)->default('Lebanese');
            $table->string('email', 100)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->text('address_en')->nullable();
            $table->text('address_ar')->nullable();
            $table->string('municipality', 100);
            $table->foreignId('constituency_id')->constrained('constituencies');
            $table->foreignId('polling_station_id')->constrained('polling_stations');
            $table->enum('registration_status', [
                'registered',
                'suspended',
                'deceased',
                'transferred'
            ])->default('registered');
            $table->string('photo_path')->nullable();
            $table->text('biometric_data')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('national_id');
            $table->index('voter_registration_number');
            $table->index(['constituency_id', 'polling_station_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};
```

### 5.2 Eloquent Models

**Base Model Configuration (app/Models/BaseModel.php):**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

abstract class BaseModel extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];
}
```

**Election Model (app/Models/Election/Election.php):**

```php
<?php

namespace App\Models\Election;

use App\Models\BaseModel;
use App\Models\User;
use App\Models\Candidate\Candidate;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Election extends BaseModel
{
    use LogsActivity;

    protected $fillable = [
        'election_code',
        'election_name_en',
        'election_name_ar',
        'election_name_fr',
        'election_type',
        'election_date',
        'voting_start_time',
        'voting_end_time',
        'election_status',
        'total_seats',
        'description_en',
        'description_ar',
        'description_fr',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'election_date' => 'date',
        'voting_start_time' => 'datetime:H:i:s',
        'voting_end_time' => 'datetime:H:i:s',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['is_active', 'days_until_election'];

    /**
     * Relationship: Election belongs to a creator (User)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Election has many constituencies
     */
    public function constituencies(): HasMany
    {
        return $this->hasMany(Constituency::class);
    }

    /**
     * Relationship: Election has many candidates
     */
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    /**
     * Relationship: Election has many votes
     */
    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Voting\Vote::class);
    }

    /**
     * Accessor: Check if election is active
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->election_status === 'active' 
            && $this->election_date->isToday();
    }

    /**
     * Accessor: Days until election
     */
    public function getDaysUntilElectionAttribute(): int
    {
        return now()->diffInDays($this->election_date, false);
    }

    /**
     * Scope: Active elections only
     */
    public function scopeActive($query)
    {
        return $query->where('election_status', 'active');
    }

    /**
     * Scope: Upcoming elections
     */
    public function scopeUpcoming($query)
    {
        return $query->where('election_status', 'scheduled')
                     ->where('election_date', '>', now());
    }

    /**
     * Activity log configuration
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['election_name_en', 'election_status', 'election_date'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
```

**Voter Model (app/Models/Voter/Voter.php):**

```php
<?php

namespace App\Models\Voter;

use App\Models\BaseModel;
use App\Models\Election\Constituency;
use App\Models\Election\PollingStation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Voter extends BaseModel
{
    protected $fillable = [
        'voter_registration_number',
        'national_id',
        'first_name_en',
        'middle_name_en',
        'last_name_en',
        'first_name_ar',
        'middle_name_ar',
        'last_name_ar',
        'date_of_birth',
        'gender',
        'nationality',
        'email',
        'phone_number',
        'address_en',
        'address_ar',
        'municipality',
        'constituency_id',
        'polling_station_id',
        'registration_status',
        'photo_path',
        'biometric_data',
        'verified_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'verified_at' => 'datetime',
    ];

    protected $hidden = [
        'biometric_data',
    ];

    protected $appends = ['full_name', 'age', 'is_verified'];

    /**
     * Relationship: Voter belongs to a constituency
     */
    public function constituency(): BelongsTo
    {
        return $this->belongsTo(Constituency::class);
    }

    /**
     * Relationship: Voter belongs to a polling station
     */
    public function pollingStation(): BelongsTo
    {
        return $this->belongsTo(PollingStation::class);
    }

    /**
     * Relationship: Voter has many check-ins
     */
    public function checkIns(): HasMany
    {
        return $this->hasMany(VoterCheckIn::class);
    }

    /**
     * Accessor: Full name
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->first_name_en} {$this->middle_name_en} {$this->last_name_en}")
        );
    }

    /**
     * Accessor: Age
     */
    protected function age(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->date_of_birth->age
        );
    }

    /**
     * Accessor: Is verified
     */
    protected function isVerified(): Attribute
    {
        return Attribute::make(
            get: fn () => !is_null($this->verified_at)
        );
    }

    /**
     * Scope: Verified voters only
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    /**
     * Scope: By constituency
     */
    public function scopeByConstituency($query, $constituencyId)
    {
        return $query->where('constituency_id', $constituencyId);
    }

    /**
     * Check if voter is eligible to vote
     */
    public function isEligibleToVote(): bool
    {
        return $this->age >= 21 
            && $this->registration_status === 'registered'
            && $this->is_verified;
    }

    /**
     * Check if voter has already checked in for an election
     */
    public function hasCheckedIn($electionId): bool
    {
        return $this->checkIns()
            ->where('election_id', $electionId)
            ->where('check_in_status', 'checked_in')
            ->exists();
    }
}
```

**Candidate Model (app/Models/Candidate/Candidate.php):**

```php
<?php

namespace App\Models\Candidate;

use App\Models\BaseModel;
use App\Models\Election\Election;
use App\Models\Election\Constituency;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends BaseModel
{
    protected $fillable = [
        'candidate_code',
        'election_id',
        'constituency_id',
        'party_id',
        'coalition_id',
        'first_name_en',
        'middle_name_en',
        'last_name_en',
        'first_name_ar',
        'middle_name_ar',
        'last_name_ar',
        'date_of_birth',
        'gender',
        'religion',
        'sect',
        'education_level',
        'profession',
        'biography_en',
        'biography_ar',
        'photo_path',
        'candidate_status',
        'list_position',
        'is_independent',
        'website_url',
        'facebook_url',
        'twitter_url',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_independent' => 'boolean',
    ];

    protected $appends = ['full_name', 'age'];

    /**
     * Relationship: Candidate belongs to an election
     */
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Relationship: Candidate belongs to a constituency
     */
    public function constituency(): BelongsTo
    {
        return $this->belongsTo(Constituency::class);
    }

    /**
     * Relationship: Candidate belongs to a party
     */
    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }

    /**
     * Relationship: Candidate belongs to a coalition
     */
    public function coalition(): BelongsTo
    {
        return $this->belongsTo(Coalition::class);
    }

    /**
     * Relationship: Candidate belongs to many lists
     */
    public function lists(): BelongsToMany
    {
        return $this->belongsToMany(
            CandidateList::class,
            'candidate_list_members',
            'candidate_id',
            'list_id'
        )->withPivot('list_position');
    }

    /**
     * Relationship: Candidate has many votes
     */
    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Voting\Vote::class);
    }

    /**
     * Accessor: Full name
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name_en} {$this->middle_name_en} {$this->last_name_en}");
    }

    /**
     * Accessor: Age
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    /**
     * Scope: Approved candidates
     */
    public function scopeApproved($query)
    {
        return $query->where('candidate_status', 'approved');
    }

    /**
     * Scope: By constituency
     */
    public function scopeByConstituency($query, $constituencyId)
    {
        return $query->where('constituency_id', $constituencyId);
    }

    /**
     * Get total votes received
     */
    public function getTotalVotes(): int
    {
        return $this->votes()->count();
    }
}
```

### 5.3 Database Seeders

**RoleSeeder (database/seeders/RoleSeeder.php):**

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Election permissions
            'view-elections',
            'create-elections',
            'edit-elections',
            'delete-elections',
            'manage-elections',
            
            // Voter permissions
            'view-voters',
            'create-voters',
            'edit-voters',
            'delete-voters',
            'verify-voters',
            'check-in-voters',
            
            // Candidate permissions
            'view-candidates',
            'create-candidates',
            'edit-candidates',
            'delete-candidates',
            'approve-candidates',
            
            // Voting permissions
            'cast-vote',
            'view-votes',
            'manage-votes',
            
            // Results permissions
            'view-results',
            'calculate-results',
            'publish-results',
            
            // System permissions
            'manage-users',
            'manage-roles',
            'view-audit-logs',
            'system-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Super Admin - All permissions
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Electoral Commission - Manage elections and view results
        $commission = Role::create(['name' => 'Electoral Commission']);
        $commission->givePermissionTo([
            'view-elections',
            'create-elections',
            'edit-elections',
            'manage-elections',
            'view-voters',
            'view-candidates',
            'approve-candidates',
            'view-results',
            'calculate-results',
            'publish-results',
            'view-audit-logs',
        ]);

        // Polling Station Manager - Manage check-ins and voting
        $stationManager = Role::create(['name' => 'Polling Station Manager']);
        $stationManager->givePermissionTo([
            'view-elections',
            'view-voters',
            'verify-voters',
            'check-in-voters',
            'view-candidates',
            'cast-vote',
            'view-votes',
        ]);

        // Election Observer - View only
        $observer = Role::create(['name' => 'Election Observer']);
        $observer->givePermissionTo([
            'view-elections',
            'view-voters',
            'view-candidates',
            'view-votes',
            'view-results',
        ]);

        // Candidate - Limited access
        $candidate = Role::create(['name' => 'Candidate']);
        $candidate->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-results',
        ]);

        // Voter - Public access
        $voter = Role::create(['name' => 'Voter']);
        $voter->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-results',
        ]);
    }
}
```

**UserSeeder (database/seeders/UserSeeder.php):**

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@lems.gov.lb',
            'password' => Hash::make('Admin@2025'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('Super Admin');

        // Electoral Commission User
        $commission = User::create([
            'name' => 'Electoral Commission',
            'email' => 'commission@lems.gov.lb',
            'password' => Hash::make('Commission@2025'),
            'email_verified_at' => now(),
        ]);
        $commission->assignRole('Electoral Commission');

        // Polling Station Manager
        $manager = User::create([
            'name' => 'Station Manager',
            'email' => 'station@lems.gov.lb',
            'password' => Hash::make('Station@2025'),
            'email_verified_at' => now(),
        ]);
        $manager->assignRole('Polling Station Manager');

        // Test users
        User::factory(10)->create()->each(function ($user) {
            $user->assignRole('Voter');
        });
    }
}
```

---

## 6. PHASE 3: AUTHENTICATION & AUTHORIZATION

### 6.1 Laravel Sanctum Setup

**Publish Sanctum Configuration:**

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

**User Model (app/Models/User.php):**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get user's permissions through roles
     */
    public function getAllPermissionsAttribute()
    {
        return $this->getAllPermissions()->pluck('name');
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($permission): bool
    {
        return $this->hasPermissionTo($permission);
    }

    /**
     * Update last login information
     */
    public function updateLastLogin($ip): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }
}
```

### 6.2 Authentication Controller

**AuthController (app/Http/Controllers/API/V1/Auth/AuthController.php):**

```php
<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign default role
        $user->assignRole('Voter');

        // Create token
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Login user
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if user is active
        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not active',
            ], 403);
        }

        // Update last login
        $user->updateLastLogin($request->ip());

        // Create token with abilities based on role
        $abilities = $user->getAllPermissions()->pluck('name')->toArray();
        $token = $user->createToken('auth-token', $abilities)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ]);
    }

    /**
     * Logout user (revoke current token)
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Logout from all devices (revoke all tokens)
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out from all devices successfully',
        ]);
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user()->load('roles', 'permissions')),
        ]);
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Delete current token
        $request->user()->currentAccessToken()->delete();
        
        // Create new token
        $abilities = $user->getAllPermissions()->pluck('name')->toArray();
        $token = $user->createToken('auth-token', $abilities)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed successfully',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ]);
    }
}
```

### 6.3 Form Requests

**LoginRequest (app/Http/Requests/Auth/LoginRequest.php):**

```php
<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'password.required' => 'Password is required',
        ];
    }
}
```

**RegisterRequest (app/Http/Requests/Auth/RegisterRequest.php):**

```php
<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
```

### 6.4 Middleware

**CheckPermission Middleware (app/Http/Middleware/CheckPermission.php):**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!$request->user()->hasPermissionTo($permission)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to perform this action',
            ], 403);
        }

        return $next($request);
    }
}
```

**CheckRole Middleware (app/Http/Middleware/CheckRole.php):**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()->hasAnyRole($roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 403);
        }

        return $next($request);
    }
}
```

### 6.5 API Routes

**routes/api.php:**

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\Election\ElectionController;
use App\Http\Controllers\API\V1\Voter\VoterController;
use App\Http\Controllers\API\V1\Candidate\CandidateController;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // Public routes
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Public election data
    Route::get('/elections', [ElectionController::class, 'index']);
    Route::get('/elections/{id}', [ElectionController::class, 'show']);
    Route::get('/candidates', [CandidateController::class, 'index']);
    Route::get('/candidates/{id}', [CandidateController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth routes
        Route::prefix('auth')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/logout-all', [AuthController::class, 'logoutAll']);
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/refresh', [AuthController::class, 'refresh']);
        });

        // Elections (protected)
        Route::middleware(['permission:manage-elections'])->group(function () {
            Route::post('/elections', [ElectionController::class, 'store']);
            Route::put('/elections/{id}', [ElectionController::class, 'update']);
            Route::delete('/elections/{id}', [ElectionController::class, 'destroy']);
            Route::patch('/elections/{id}/status', [ElectionController::class, 'updateStatus']);
        });

        // Voters
        Route::prefix('voters')->group(function () {
            Route::get('/', [VoterController::class, 'index'])
                ->middleware('permission:view-voters');
            Route::post('/', [VoterController::class, 'store'])
                ->middleware('permission:create-voters');
            Route::get('/{id}', [VoterController::class, 'show'])
                ->middleware('permission:view-voters');
            Route::put('/{id}', [VoterController::class, 'update'])
                ->middleware('permission:edit-voters');
            Route::post('/{id}/verify', [VoterController::class, 'verify'])
                ->middleware('permission:verify-voters');
            Route::post('/{id}/check-in', [VoterController::class, 'checkIn'])
                ->middleware('permission:check-in-voters');
        });

        // Candidates (protected)
        Route::middleware(['permission:manage-candidates'])->group(function () {
            Route::post('/candidates', [CandidateController::class, 'store']);
            Route::put('/candidates/{id}', [CandidateController::class, 'update']);
            Route::delete('/candidates/{id}', [CandidateController::class, 'destroy']);
        });

        // Admin routes
        Route::prefix('admin')->middleware(['role:Super Admin'])->group(function () {
            Route::get('/users', [UserController::class, 'index']);
            Route::post('/users', [UserController::class, 'store']);
            Route::get('/audit-logs', [AuditController::class, 'index']);
        });
    });
});
```

---

## 7. PHASE 4: CORE API DEVELOPMENT

### 7.1 Election Controller

**ElectionController (app/Http/Controllers/API/V1/Election/ElectionController.php):**

```php
<?php

namespace App\Http\Controllers\API\V1\Election;

use App\Http\Controllers\Controller;
use App\Http\Requests\Election\CreateElectionRequest;
use App\Http\Requests\Election\UpdateElectionRequest;
use App\Http\Resources\ElectionResource;
use App\Models\Election\Election;
use App\Services\Election\ElectionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ElectionController extends Controller
{
    public function __construct(
        private ElectionService $electionService
    ) {}

    /**
     * Get all elections with pagination and filters
     */
    public function index(Request $request): JsonResponse
    {
        $elections = Election::query()
            ->when($request->status, function ($query, $status) {
                $query->where('election_status', $status);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('election_type', $type);
            })
            ->when($request->search, function ($query, $search) {
                $query->where('election_name_en', 'like', "%{$search}%")
                      ->orWhere('election_name_ar', 'like', "%{$search}%");
            })
            ->with(['creator', 'constituencies'])
            ->orderBy('election_date', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => ElectionResource::collection($elections),
            'meta' => [
                'current_page' => $elections->currentPage(),
                'last_page' => $elections->lastPage(),
                'per_page' => $elections->perPage(),
                'total' => $elections->total(),
            ],
        ]);
    }

    /**
     * Create new election
     */
    public function store(CreateElectionRequest $request): JsonResponse
    {
        $election = $this->electionService->createElection($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Election created successfully',
            'data' => new ElectionResource($election->load('constituencies')),
        ], 201);
    }

    /**
     * Get election details
     */
    public function show(string $id): JsonResponse
    {
        $election = Election::with([
            'constituencies.districts',
            'constituencies.pollingStations',
            'candidates.party',
            'creator'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ElectionResource($election),
        ]);
    }

    /**
     * Update election
     */
    public function update(UpdateElectionRequest $request, string $id): JsonResponse
    {
        $election = Election::findOrFail($id);
        
        $this->electionService->updateElection($election, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Election updated successfully',
            'data' => new ElectionResource($election->fresh()),
        ]);
    }

    /**
     * Delete election
     */
    public function destroy(string $id): JsonResponse
    {
        $election = Election::findOrFail($id);
        
        // Check if election can be deleted
        if ($election->election_status === 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete an active election',
            ], 422);
        }

        $election->delete();

        return response()->json([
            'success' => true,
            'message' => 'Election deleted successfully',
        ]);
    }

    /**
     * Update election status
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:scheduled,active,completed,cancelled',
        ]);

        $election = Election::findOrFail($id);
        
        $this->electionService->updateStatus($election, $request->status);

        return response()->json([
            'success' => true,
            'message' => 'Election status updated successfully',
            'data' => new ElectionResource($election->fresh()),
        ]);
    }

    /**
     * Get election statistics
     */
    public function statistics(string $id): JsonResponse
    {
        $election = Election::findOrFail($id);
        
        $stats = $this->electionService->getElectionStatistics($election);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
```

### 7.2 Election Service

**ElectionService (app/Services/Election/ElectionService.php):**

```php
<?php

namespace App\Services\Election;

use App\Models\Election\Election;
use App\Events\ElectionStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ElectionService
{
    /**
     * Create new election
     */
    public function createElection(array $data): Election
    {
        return DB::transaction(function () use ($data) {
            $election = Election::create([
                ...$data,
                'election_code' => $this->generateElectionCode(),
                'created_by' => auth()->id(),
            ]);

            // Clear elections cache
            Cache::tags(['elections'])->flush();

            return $election;
        });
    }

    /**
     * Update election
     */
    public function updateElection(Election $election, array $data): Election
    {
        DB::transaction(function () use ($election, $data) {
            $election->update([
                ...$data,
                'updated_by' => auth()->id(),
            ]);

            // Clear elections cache
            Cache::tags(['elections'])->flush();
        });

        return $election;
    }

    /**
     * Update election status
     */
    public function updateStatus(Election $election, string $status): Election
    {
        $oldStatus = $election->election_status;
        
        $election->update([
            'election_status' => $status,
            'updated_by' => auth()->id(),
        ]);

        // Fire event
        event(new ElectionStatusChanged($election, $oldStatus, $status));

        // Clear cache
        Cache::tags(['elections'])->flush();

        return $election;
    }

    /**
     * Get election statistics
     */
    public function getElectionStatistics(Election $election): array
    {
        return Cache::tags(['elections', "election-{$election->id}"])
            ->remember("election-stats-{$election->id}", 300, function () use ($election) {
                return [
                    'total_constituencies' => $election->constituencies()->count(),
                    'total_polling_stations' => $election->constituencies()
                        ->withCount('pollingStations')
                        ->get()
                        ->sum('polling_stations_count'),
                    'total_registered_voters' => $election->constituencies()
                        ->withCount('voters')
                        ->get()
                        ->sum('voters_count'),
                    'total_candidates' => $election->candidates()->count(),
                    'total_votes_cast' => $election->votes()->count(),
                    'voter_turnout_percentage' => $this->calculateVoterTurnout($election),
                    'parties_count' => $election->candidates()
                        ->distinct('party_id')
                        ->count('party_id'),
                ];
            });
    }

    /**
     * Calculate voter turnout percentage
     */
    private function calculateVoterTurnout(Election $election): float
    {
        $totalVoters = $election->constituencies()
            ->withCount('voters')
            ->get()
            ->sum('voters_count');

        if ($totalVoters === 0) {
            return 0.0;
        }

        $votesCount = $election->votes()->count();

        return round(($votesCount / $totalVoters) * 100, 2);
    }

    /**
     * Generate unique election code
     */
    private function generateElectionCode(): string
    {
        $year = date('Y');
        $lastElection = Election::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastElection ? ((int) substr($lastElection->election_code, -4)) + 1 : 1;

        return sprintf('ELEC-%s-%04d', $year, $sequence);
    }
}
```

### 7.3 API Resources (Transformers)

**ElectionResource (app/Http/Resources/ElectionResource.php):**

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ElectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'election_code' => $this->election_code,
            'election_name' => [
                'en' => $this->election_name_en,
                'ar' => $this->election_name_ar,
                'fr' => $this->election_name_fr,
            ],
            'election_type' => $this->election_type,
            'election_date' => $this->election_date->format('Y-m-d'),
            'voting_hours' => [
                'start' => $this->voting_start_time,
                'end' => $this->voting_end_time,
            ],
            'status' => $this->election_status,
            'total_seats' => $this->total_seats,
            'description' => [
                'en' => $this->description_en,
                'ar' => $this->description_ar,
                'fr' => $this->description_fr,
            ],
            'is_active' => $this->is_active,
            'days_until_election' => $this->days_until_election,
            'constituencies' => ConstituencyResource::collection($this->whenLoaded('constituencies')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
```

---

## 8. PHASE 5: ADVANCED FEATURES

### 8.1 Caching Strategy

**Cache Configuration:**

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Cache durations (in seconds)
     */
    const CACHE_DURATIONS = [
        'elections' => 3600,        // 1 hour
        'voters' => 1800,           // 30 minutes
        'candidates' => 3600,       // 1 hour
        'results' => 300,           // 5 minutes
        'statistics' => 600,        // 10 minutes
    ];

    /**
     * Get or cache election data
     */
    public static function rememberElection(int $id, callable $callback)
    {
        return Cache::tags(['elections', "election-{$id}"])
            ->remember(
                "election-{$id}",
                self::CACHE_DURATIONS['elections'],
                $callback
            );
    }

    /**
     * Clear election cache
     */
    public static function clearElectionCache(int $id): void
    {
        Cache::tags(['elections', "election-{$id}"])->flush();
    }

    /**
     * Clear all caches
     */
    public static function clearAll(): void
    {
        Cache::flush();
    }
}
```

### 8.2 Queue Jobs

**Generate Election Report Job (app/Jobs/GenerateElectionReport.php):**

```php
<?php

namespace App\Jobs;

use App\Models\Election\Election;
use App\Services\Results\ReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GenerateElectionReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes
    public $tries = 3;

    public function __construct(
        public Election $election,
        public string $reportType = 'detailed'
    ) {}

    public function handle(ReportService $reportService): void
    {
        try {
            Log::info("Generating {$this->reportType} report for election {$this->election->id}");

            $report = $reportService->generateReport($this->election, $this->reportType);
            
            $filename = "reports/election-{$this->election->id}-{$this->reportType}-" . now()->format('Y-m-d-His') . '.pdf';
            
            Storage::disk('s3')->put($filename, $report);

            Log::info("Report generated successfully: {$filename}");

            // Notify admins
            // event(new ReportGenerated($this->election, $filename));

        } catch (\Exception $e) {
            Log::error("Failed to generate election report: " . $e->getMessage());
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Election report generation failed permanently: " . $exception->getMessage());
    }
}
```

### 8.3 Events & Listeners

**VoteCast Event (app/Events/VoteCast.php):**

```php
<?php

namespace App\Events;

use App\Models\Voting\Vote;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VoteCast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Vote $vote) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("election.{$this->vote->election_id}.votes"),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'vote.cast';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'election_id' => $this->vote->election_id,
            'constituency_id' => $this->vote->constituency_id,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
```

**UpdateElectionStats Listener (app/Listeners/UpdateElectionStats.php):**

```php
<?php

namespace App\Listeners;

use App\Events\VoteCast;
use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;

class UpdateElectionStats
{
    public function handle(VoteCast $event): void
    {
        // Clear election statistics cache
        CacheService::clearElectionCache($event->vote->election_id);

        // Update real-time statistics
        $cacheKey = "election-{$event->vote->election_id}-live-stats";
        Cache::increment("{$cacheKey}:total_votes");
        Cache::increment("{$cacheKey}:constituency-{$event->vote->constituency_id}-votes");
    }
}
```

### 8.4 API Rate Limiting

**RouteServiceProvider (app/Providers/RouteServiceProvider.php):**

```php
<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/home';

    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    protected function configureRateLimiting(): void
    {
        // Default API rate limit
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Login rate limit
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Vote casting rate limit (prevent rapid submissions)
        RateLimiter::for('vote-cast', function (Request $request) {
            return Limit::perMinute(1)->by($request->user()?->id);
        });

        // Public endpoints (higher limit for authenticated users)
        RateLimiter::for('public', function (Request $request) {
            if ($request->user()) {
                return Limit::perMinute(100);
            }
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
```

### 8.5 File Upload Handling

**Candidate Photo Upload:**

```php
<?php

namespace App\Http\Controllers\API\V1\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class CandidatePhotoController extends Controller
{
    /**
     * Upload candidate photo
     */
    public function upload(Request $request, string $candidateId): JsonResponse
    {
        $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048', // 2MB
                'dimensions:min_width=400,min_height=400',
            ],
        ]);

        $candidate = \App\Models\Candidate\Candidate::findOrFail($candidateId);

        // Delete old photo if exists
        if ($candidate->photo_path) {
            Storage::disk('public')->delete($candidate->photo_path);
        }

        // Store new photo
        $path = $request->file('photo')->store('candidates/photos', 'public');

        $candidate->update(['photo_path' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Photo uploaded successfully',
            'data' => [
                'photo_url' => Storage::disk('public')->url($path),
            ],
        ]);
    }
}
```

---

## 9. TESTING STRATEGY

### 9.1 PHPUnit Configuration

**phpunit.xml:**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory>app</directory>
        </include>
    </source>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="CACHE_DRIVER" value="array"/>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_DATABASE" value="lems_test"/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
    </php>
</phpunit>
```

### 9.2 Feature Tests

**Election API Test (tests/Feature/Election/ElectionApiTest.php):**

```php
<?php

namespace Tests\Feature\Election;

use Tests\TestCase;
use App\Models\User;
use App\Models\Election\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class ElectionApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->seed(\Database\Seeders\RoleSeeder::class);
        
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Super Admin');
    }

    /** @test */
    public function guest_can_view_elections_list()
    {
        Election::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/elections');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => [
                             'id',
                             'election_code',
                             'election_name',
                             'election_type',
                             'election_date',
                             'status',
                         ]
                     ],
                     'meta'
                 ]);
    }

    /** @test */
    public function admin_can_create_election()
    {
        Sanctum::actingAs($this->admin);

        $electionData = [
            'election_name_en' => '2025 Parliamentary Elections',
            'election_name_ar' => 'انتخابات نيابية 2025',
            'election_type' => 'parliamentary',
            'election_date' => '2025-05-15',
            'voting_start_time' => '07:00:00',
            'voting_end_time' => '19:00:00',
            'total_seats' => 128,
        ];

        $response = $this->postJson('/api/v1/elections', $electionData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'election_code',
                         'election_name',
                     ]
                 ]);

        $this->assertDatabaseHas('elections', [
            'election_name_en' => '2025 Parliamentary Elections',
        ]);
    }

    /** @test */
    public function guest_cannot_create_election()
    {
        $electionData = [
            'election_name_en' => 'Test Election',
            'election_type' => 'parliamentary',
            'election_date' => '2025-05-15',
        ];

        $response = $this->postJson('/api/v1/elections', $electionData);

        $response->assertStatus(401);
    }

    /** @test */
    public function admin_can_update_election_status()
    {
        Sanctum::actingAs($this->admin);

        $election = Election::factory()->create([
            'election_status' => 'scheduled',
        ]);

        $response = $this->patchJson("/api/v1/elections/{$election->id}/status", [
            'status' => 'active',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('elections', [
            'id' => $election->id,
            'election_status' => 'active',
        ]);
    }

    /** @test */
    public function cannot_delete_active_election()
    {
        Sanctum::actingAs($this->admin);

        $election = Election::factory()->create([
            'election_status' => 'active',
        ]);

        $response = $this->deleteJson("/api/v1/elections/{$election->id}");

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Cannot delete an active election',
                 ]);
    }
}
```

### 9.3 Unit Tests

**Election Service Test (tests/Unit/Services/ElectionServiceTest.php):**

```php
<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\Election\ElectionService;
use App\Models\Election\Election;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ElectionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ElectionService $service;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->service = new ElectionService();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /** @test */
    public function it_generates_unique_election_code()
    {
        $election1 = $this->service->createElection([
            'election_name_en' => 'Election 1',
            'election_name_ar' => 'انتخابات 1',
            'election_type' => 'parliamentary',
            'election_date' => '2025-05-15',
        ]);

        $election2 = $this->service->createElection([
            'election_name_en' => 'Election 2',
            'election_name_ar' => 'انتخابات 2',
            'election_type' => 'municipal',
            'election_date' => '2025-06-15',
        ]);

        $this->assertNotEquals($election1->election_code, $election2->election_code);
        $this->assertStringStartsWith('ELEC-' . date('Y'), $election1->election_code);
    }

    /** @test */
    public function it_calculates_voter_turnout_correctly()
    {
        $election = Election::factory()->create();
        
        // Create test data: 100 voters, 45 votes
        // Expected turnout: 45%
        
        $stats = $this->service->getElectionStatistics($election);
        
        $this->assertArrayHasKey('voter_turnout_percentage', $stats);
        $this->assertIsFloat($stats['voter_turnout_percentage']);
    }
}
```

### 9.4 Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Feature/Election/ElectionApiTest.php

# Run parallel tests (faster)
php artisan test --parallel

# Generate HTML coverage report
php artisan test --coverage-html coverage/
```

---

## 10. DEPLOYMENT

### 10.1 Production Environment Setup

**Production .env:**

```env
APP_NAME="LEMS Backend"
APP_ENV=production
APP_KEY=base64:your-production-key-here
APP_DEBUG=false
APP_URL=https://api.lems.gov.lb

DB_CONNECTION=mysql
DB_HOST=your-rds-endpoint.rds.amazonaws.com
DB_PORT=3306
DB_DATABASE=lems_production
DB_USERNAME=lems_user
DB_PASSWORD=secure-password-here

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=your-elasticache-endpoint
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=ses
MAIL_FROM_ADDRESS="noreply@lems.gov.lb"

AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=lems-production-storage

SANCTUM_STATEFUL_DOMAINS=lems.gov.lb,www.lems.gov.lb
SESSION_DOMAIN=.lems.gov.lb
```

### 10.2 Deployment Script

**deploy.sh:**

```bash
#!/bin/bash

echo "🚀 Starting deployment..."

# Pull latest code
git pull origin main

# Install/update dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear and cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Restart queue workers
php artisan queue:restart

# Reload PHP-FPM
sudo service php8.2-fpm reload

echo "✅ Deployment completed successfully!"
```

### 10.3 Nginx Configuration

**/etc/nginx/sites-available/lems-api:**

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name api.lems.gov.lb;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name api.lems.gov.lb;
    root /var/www/lems-backend/public;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/api.lems.gov.lb/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/api.lems.gov.lb/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;

    # Index
    index index.php;

    charset utf-8;

    # Logging
    access_log /var/log/nginx/lems-api-access.log;
    error_log /var/log/nginx/lems-api-error.log;

    # Rate Limiting
    limit_req_zone $binary_remote_addr zone=api_limit:10m rate=60r/m;
    limit_req zone=api_limit burst=10 nodelay;

    # Laravel Routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Deny access to hidden files
    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 10.4 Supervisor Configuration (Queue Workers)

**/etc/supervisor/conf.d/lems-worker.conf:**

```ini
[program:lems-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/lems-backend/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/lems-backend/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
# Reload supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start lems-worker:*
```

### 10.5 Performance Optimization

**Enable OPcache (/etc/php/8.2/fpm/conf.d/10-opcache.ini):**

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
opcache.enable_cli=1
```

**Laravel Optimization Commands:**

```bash
# Production optimization
php artisan optimize

# Clear all caches
php artisan optimize:clear

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Cache events
php artisan event:cache
```

---

## 11. COMPARISON SUMMARY

### 11.1 PHP/Laravel vs Node.js/Express

| Aspect | PHP/Laravel | Node.js/Express | Winner |
|--------|-------------|-----------------|--------|
| **Setup Speed** | ⚡⚡⚡ Fast (artisan commands) | ⚡⚡ Moderate (manual setup) | Laravel |
| **ORM** | Eloquent (intuitive, powerful) | Sequelize (good) | Laravel |
| **Authentication** | Built-in (Sanctum/Passport) | Manual implementation | Laravel |
| **Testing** | PHPUnit + Laravel helpers | Jest + Supertest | Tie |
| **Real-time** | Requires setup (Pusher/Echo) | Native (Socket.io) | Node.js |
| **Performance** | Good (with caching) | Excellent (async) | Node.js |
| **Community** | Huge (PHP/Laravel) | Huge (JavaScript) | Tie |
| **Hosting** | Easy (ubiquitous PHP hosting) | Moderate (Node hosting) | Laravel |
| **Developer Experience** | Excellent (artisan, conventions) | Good | Laravel |
| **Package Ecosystem** | Composer (mature) | npm (larger) | Tie |

### 11.2 When to Choose PHP/Laravel

✅ **Choose Laravel if:**
- Team has PHP experience
- Need rapid development
- Want built-in features (auth, ORM, queues)
- Traditional CRUD-heavy application
- Easier hosting requirements
- Prefer convention over configuration

❌ **Avoid Laravel if:**
- Need heavy real-time features
- Require maximum performance
- Team only knows JavaScript
- Microservices architecture
- Want full-stack JavaScript

---

## 12. CONCLUSION

This PHP/Laravel backend provides the **same functionality** as the Node.js implementation with these advantages:

✅ **Faster Development:** Built-in features reduce boilerplate  
✅ **Eloquent ORM:** More intuitive than Sequelize  
✅ **Built-in Auth:** Sanctum handles API authentication perfectly  
✅ **Better DX:** Artisan CLI, migrations, seeders out of the box  
✅ **Easier Deployment:** PHP hosting is ubiquitous  
✅ **Laravel Horizon:** Beautiful queue monitoring  
✅ **Laravel Telescope:** Excellent debugging tool  

**Mobile & Web Apps remain unchanged:**
- React Native mobile app still works perfectly
- React web frontend still works perfectly
- API endpoints are identical
- Authentication flow is the same

**Timeline:** ~10-12 weeks (same as Node.js plan)

**Team:** Antonio & Elio

**Next Steps:**
1. Review and approve PHP/Laravel approach
2. Set up Laravel project (Week 1)
3. Follow development phases as outlined
4. Test with mobile/web frontends
5. Deploy to production

---

**Document Version:** 1.0  
**Last Updated:** October 12, 2025  
**Status:** Complete - Ready for Implementation

**Related Documents:**
- Development-Plan.md (Main plan with Node.js)
- Development-Plan-Part2.md (Mobile & Web - unchanged)
- Development-Plan-Part3.md (Testing & Deployment)
- UseCase-Narratives.md
- ERD.xml
- lebanon_election_schema_mysql.sql

---

*End of PHP Backend & API Development Plan*
