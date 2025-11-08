# 🗳️ LEMS - Lebanon Election Management System

**A comprehensive digital platform for managing Lebanese parliamentary elections**

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Database Schema](#database-schema)
- [Installation](#installation)
- [API Documentation](#api-documentation)
- [Frontend Pages](#frontend-pages)
- [Authentication & Roles](#authentication--roles)
- [Development](#development)
- [What's Been Completed](#whats-been-completed)
- [Contributing](#contributing)
- [License](#license)

---

## 🎯 Overview

LEMS (Lebanon Election Management System) is a full-stack election management platform built with Laravel 11 and modern web technologies. The system handles every aspect of the Lebanese electoral process, from voter registration and candidate management to real-time result tracking and party campaign analytics.

**Built for the Lebanese context:**
- Multi-confession seat allocation
- Electoral zone management across governorates and districts  
- Proportional representation with preferential voting
- Bilingual support (English & Arabic)
- Party/alliance coalition tracking
- Observer mission management

---

## ✨ Features

### Core Functionality

#### 🗳️ **Election Management**
- Create and manage multiple elections (Parliamentary, Municipal, etc.)
- Electoral zone configuration with community seat allocations
- Multi-phase election workflow (Registration → Campaign → Voting → Count → Results)

#### 👥 **Voter Management**
- Comprehensive voter database with demographic data
- Voting eligibility verification
- Polling station assignment
- Registration tracking

#### 🎭 **Candidate & List Management**
- Candidate profiles with party affiliations
- Electoral list creation and management
- List-candidate assignments
- Party alliance coalitions

#### 📊 **Results & Analytics**
- Real-time vote counting
- Preferential vote tracking
- List and candidate result calculation
- Geographic result breakdown
- Statistical dashboards

#### 🏛️ **Party Dashboard (Makina)**
- Voter sentiment tracking
- Door-to-door campaign management
- Demographic analysis of supporters
- Turnout monitoring by zone
- Mobilization target identification
- Delegate performance tracking

#### 🔍 **Observer Management**
- International and domestic observer missions
- Accreditation system
- Incident reporting
- Real-time observation tracking

#### ⚖️ **Complaints & Adjudication**
- Complaint filing system
- Investigation workflow
- Adjudication records
- Resolution tracking

#### 🛠️ **Admin Panel**
- User management with role-based access
- System health monitoring
- Audit logs
- Comprehensive statistics

---

## 🗄️ Database Schema

The system uses a comprehensive relational database with **50+ tables** covering all aspects of election management.

### Core Tables

#### Geographic & Administrative
- `governorate` - Lebanon's 8 governorates
- `district` - Electoral districts  
- `city` - Cities and towns
- `electoral_zone` - Electoral zones with seat allocations
- `zone_community_seat` - Confession-based seat allocation
- `zone_district` - Zone-district mappings

#### Election Management
- `election` - Election records
- `election_phase` - Election stages and timelines

#### Participants
- `party` - Political parties
- `alliance` - Party alliances
- `party_alliance` - Party-alliance memberships
- `candidate` - Candidate profiles
- `candidate_party` - Candidate party affiliations
- `list` - Electoral lists
- `list_candidate` - List members and order

#### Voters
- `voter` - Voter database (ID, demographics, residence)
- `voting_eligibility` - Eligibility determinations
- `registration` - Polling station registrations
- `voter_opinion` - Campaign sentiment tracking

#### Polling
- `polling_center` - Polling center locations
- `polling_station` - Stations within centers
- `staff` - Election staff
- `staff_assignment` - Staff-station assignments

#### Voting & Counting
- `ballot` - Ballot definitions
- `vote_batch` - Vote batches
- `vote` - Individual votes (list + preferential candidate)
- `count_record` - Count audit trail
- `count_list_total` - List vote totals
- `count_candidate_total` - Candidate vote totals
- `result` - Official published results

#### Campaign
- `campaign_material` - Posters, ads, videos
- `campaign_event` - Rallies, meetings, debates
- `debate` - Televised debates
- `debate_participant` - Debate participants
- `media_report` - Media coverage tracking
- `tags` & `media_tag` - Content tagging

#### Finance
- `donor` - Campaign donors
- `donation` - Donation records

#### Monitoring
- `survey` - Opinion polls
- `survey_result` - Poll responses
- `complaint` - Complaints filed
- `adjudication` - Complaint resolutions
- `observer_mission` - Observer missions
- `observer_accreditation` - Observer credentials
- `observer_report` - Field reports

#### System
- `user` - System users (custom table, not Laravel default)
- `role` - Custom role system (SUPER_ADMIN, ELECTION_MANAGER, PARTY_MANAGER, VOTER, etc.)
- `role_assignment` - User-role mappings
- `notification` - System notifications

### Database Features

- **Custom user authentication** (not Spatie permissions)
- **UUID primary keys** for distributed systems
- **Bilingual fields** (_en / _ar suffix)
- **Soft deletes** where appropriate
- **Timestamps** for audit trails
- **Foreign key constraints** with cascading deletes
- **Indexed fields** for performance

### Sample Data

The database is pre-seeded with:
- ✅ 2 Elections (2022 & 2025 Parliamentary)
- ✅ 15 Electoral zones
- ✅ 45 Electoral lists
- ✅ 675 Candidates
- ✅ 1,200 Polling centers
- ✅ 50 Sample voters
- ✅ 1,861 Cast votes
- ✅ 9 System users (admin, managers, observers)
- ✅ Complete geographic hierarchy (governorates → districts → cities)

---

## 🚀 Installation

### Requirements

- PHP 8.2 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)
- Node.js & NPM (for frontend assets)

### Setup Steps

1. **Clone the repository**
```bash
git clone https://github.com/Elio-barbar/L-E-M-S.git
cd L-E-M-S
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Set up database**

For SQLite (default):
```bash
touch database/database.sqlite
```

Update `.env`:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

5. **Run migrations and seeders**
```bash
php artisan migrate --seed
```

This will create all tables and populate with sample data.

6. **Start the development server**
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

7. **Access the application**

- **API Base:** `http://127.0.0.1:8000/api`
- **Login/Registration:** `http://127.0.0.1:8000/auth.html`
- **Statistics Dashboard:** `http://127.0.0.1:8000/statistics.html`
- **Database Explorer:** `http://127.0.0.1:8000/dashboard.html`

### Default Credentials

```
Super Admin:
Email: admin@lems.test
Password: password

Election Manager:
Email: manager@lems.test  
Password: password

Observer:
Email: observer@lems.test
Password: password
```

---

## 📚 API Documentation

Complete API documentation is available at:

**[📖 docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md)**

### Quick Reference

**Base URL:** `http://127.0.0.1:8000/api`

#### Authentication
- `POST /v1/auth/register` - Register new user
- `POST /v1/auth/login` - Login and get token
- `GET /v1/auth/me` - Get current user
- `POST /v1/auth/logout` - Logout

#### Statistics
- `GET /v1/statistics` - Complete election statistics for dashboards

#### Elections & Results
- `GET /v1/elections` - List elections
- `GET /v1/results/elections/{id}` - Get election results

#### Candidates & Lists
- `GET /v1/candidates` - List all candidates
- `GET /v1/lists` - List all electoral lists

#### Voters
- `GET /v1/voters` - List voters
- `POST /v1/registrations` - Register voter to station

#### Party Dashboard
- `GET /v1/party` - Voter sentiment data
- `POST /v1/party/voters/{id}/opinions` - Record voter opinion
- `GET /v1/party/sentiment/summary` - Sentiment analytics
- `GET /v1/party/turnout` - Turnout monitoring

#### Direct Table Access (for dashboard.html)
- `GET /api/{table_name}` - Get all records from any table
- `GET /api/user` - Get all users
- `GET /api/vote` - Get all votes
- `GET /api/candidate` - Get all candidates
- *(50+ table endpoints available)*

---

## 🎨 Frontend Pages

### 1. **auth.html** - Login & Registration
- User registration (auto-assigned Voter role)
- Login with email/password
- Sanctum token management

**Access:** `http://127.0.0.1:8000/auth.html`

### 2. **statistics.html** - Election Statistics Dashboard
- Interactive charts powered by Chart.js
- Vote distribution by list
- Demographic breakdowns (age, gender, religion)
- Party performance analytics
- Turnout metrics
- Result summaries

**Access:** `http://127.0.0.1:8000/statistics.html`

**Charts included:**
- 🎯 Vote Distribution (Pie chart)
- 📊 Votes by Electoral Zone (Bar chart)
- 👥 Voter Age Distribution (Bar chart)
- ⚧️ Voter Gender Distribution (Doughnut chart)
- 🕌 Religious Distribution (Bar chart)
- 🎭 Party Performance (Horizontal bar chart)
- ✅ Vote Validity (Doughnut chart)
- 🗳️ Preferential Voting Stats (Bar chart)
- 📋 Audit Status (Doughnut chart)

### 3. **dashboard.html** - Database Explorer
- Browse all database tables
- View table data with pagination
- Search within tables
- Real-time record counts
- Table schema information

**Access:** `http://127.0.0.1:8000/dashboard.html`

---

## 🔐 Authentication & Roles

### Authentication System

LEMS uses **Laravel Sanctum** for API token authentication with a **custom user/role system** (not Laravel's default users table or Spatie permissions).

**Custom Tables:**
- `user` - User accounts (UUID-based)
- `role` - Available roles
- `role_assignment` - User-role mappings

**Password Storage:** `password_hash` column (bcrypt)

### Available Roles

| Role Code | Name | Permissions |
|-----------|------|-------------|
| `SUPER_ADMIN` | Super Administrator | Full system access |
| `ELECTION_MANAGER` | Election Manager | Manage elections, candidates, lists, results |
| `COMMISSION_STAFF` | Commission Staff | Election operations |
| `PARTY_MANAGER` | Party Manager | Party dashboard, sentiment tracking |
| `PARTY_DELEGATE` | Party Delegate | Field operations, voter contact |
| `OBSERVER` | Observer | Submit observation reports |
| `VOTER` | Voter | Basic public access (default) |

### Role Assignment

New registrations are automatically assigned the `VOTER` role. Admins can assign additional roles via:
- `POST /v1/admin/users/{id}/roles`

---

## 🛠️ Development

### Technology Stack

**Backend:**
- Laravel 11.x
- PHP 8.2+
- SQLite / MySQL / PostgreSQL
- Laravel Sanctum (API authentication)
- Custom CORS middleware

**Frontend:**
- Vanilla JavaScript
- Chart.js 4.x (data visualization)
- Modern CSS with gradients & animations
- Responsive design

### Project Structure

```
L-E-M-S/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── API/
│   │   │       ├── V1/
│   │   │       │   ├── Auth/
│   │   │       │   │   └── AuthController.php
│   │   │       │   ├── StatisticsController.php
│   │   │       │   ├── ElectionController.php
│   │   │       │   ├── Candidate/
│   │   │       │   ├── Voter/
│   │   │       │   ├── Party/
│   │   │       │   ├── Polling/
│   │   │       │   └── ...
│   │   │       └── DatabaseVisualizerController.php
│   │   └── Middleware/
│   │       └── Cors.php (Custom CORS handler)
│   ├── Models/
│   │   ├── User.php (Custom user model)
│   │   ├── Role.php
│   │   ├── Election.php
│   │   ├── Candidate.php
│   │   ├── Voter.php
│   │   └── ...
│   └── Policies/ (Authorization policies)
├── database/
│   ├── migrations/ (50+ migration files)
│   ├── seeders/ (Complete sample data)
│   └── database.sqlite
├── docs/
│   └── API_DOCUMENTATION.md (Complete API reference)
├── public/
│   ├── auth.html (Login/Register page)
│   ├── statistics.html (Charts dashboard)
│   └── dashboard.html (Database explorer)
├── routes/
│   ├── api.php (API endpoints)
│   └── web.php
└── README.md (This file)
```

### Key Components

#### CORS Middleware
Custom CORS handler at `app/Http/Middleware/Cors.php`:
- Handles OPTIONS preflight requests
- Attaches CORS headers to all responses (including errors)
- Echoes request Origin header
- Catches exceptions to ensure headers on error responses

#### Statistics Controller
Pre-aggregates complex election statistics:
- Joins `vote` → `voter` for demographics
- Falls back to full `voter` table if needed
- Returns party performance, turnout, validity stats
- Provides summary metrics (turnout %, total candidates, etc.)

#### Authentication Controller
- Custom `register()` - inserts into `user` + `role_assignment` tables
- Custom `login()` - checks `password_hash` column
- Token creation via Sanctum
- No Spatie permissions dependencies

---

## ✅ What's Been Completed

### Backend

- [x] **Complete database schema** (50+ tables)
- [x] **All migrations** created and tested
- [x] **Comprehensive seeders** with realistic sample data
- [x] **Custom authentication system** (Sanctum + custom user/role tables)
- [x] **CORS middleware** (handles preflight + error responses)
- [x] **Statistics API endpoint** with pre-aggregated analytics
- [x] **Direct table access routes** for all 50+ tables
- [x] **RESTful API** for all major resources:
  - Elections
  - Candidates & Lists
  - Voters & Registration
  - Polling Centers & Stations
  - Staff Management
  - Party Dashboard (Makina)
  - Results & Reports
  - Admin Panel
  - Complaints & Adjudication
  - Observer Management
- [x] **Role-based authorization** policies
- [x] **Database visualizer controller**

### Frontend

- [x] **auth.html** - Complete login/registration UI
- [x] **statistics.html** - 9 interactive charts with Chart.js
- [x] **dashboard.html** - Database explorer with search
- [x] **Responsive design** with modern CSS
- [x] **API integration** with fetch() and token management
- [x] **Error handling** and user feedback
- [x] **Empty state handling** for charts
- [x] **Color-coded visual system**

### Documentation

- [x] **Complete API documentation** (100+ endpoints documented)
- [x] **README.md** with setup instructions
- [x] **Inline code comments**
- [x] **Database schema documentation**

### Testing & Debugging

- [x] **Manual API testing** (curl/PowerShell)
- [x] **CORS verified** (OPTIONS + error responses)
- [x] **Auth flow tested** (register → login → me → logout)
- [x] **Statistics endpoint tested** with sample data
- [x] **Database queries optimized**
- [x] **9 users in database** (verified via tinker)
- [x] **1,861 votes** in database
- [x] **675 candidates** across 45 lists

### Fixes Applied (Recent Session)

- [x] Fixed Spatie permissions conflict (removed `HasRoles` trait)
- [x] Fixed CORS on error responses (middleware try/catch)
- [x] Fixed `AuthController` (removed non-existent method calls)
- [x] Fixed `/api/user` endpoint (was querying wrong table name)
- [x] Fixed `statistics` aggregation SQL (no abbreviation column)
- [x] Demographic data now joins `vote` → `voter` correctly
- [x] Login validates against `password_hash` column
- [x] Registration assigns `VOTER` role automatically
- [x] Frontend uses relative `/api` base to avoid CORS mismatches

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Standards

- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add comments for complex logic
- Update documentation when adding features

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- **Laravel Framework** - Elegant PHP framework
- **Chart.js** - Beautiful, responsive charts
- **Lebanon Electoral Commission** - Domain expertise and requirements
- **Contributors** - Thank you to all who have contributed to this project

---

## 📞 Support & Contact

- **GitHub:** [Elio-barbar/L-E-M-S](https://github.com/Elio-barbar/L-E-M-S)
- **Issues:** [Report a bug](https://github.com/Elio-barbar/L-E-M-S/issues)
- **Documentation:** [docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md)

---

## 🗺️ Roadmap

### Phase 1: Core System ✅
- [x] Database schema
- [x] Authentication
- [x] Basic CRUD APIs
- [x] Statistics dashboard

### Phase 2: Advanced Features (In Progress)
- [ ] Real-time result updates (WebSockets)
- [ ] Mobile application
- [ ] Result certification workflow
- [ ] Advanced security features
- [ ] Automated testing suite

### Phase 3: Production Deployment
- [ ] Performance optimization
- [ ] Production database migration
- [ ] Server deployment
- [ ] Monitoring & logging
- [ ] Backup & disaster recovery

---

**Built with ❤️ for Lebanon's democratic process**

Last Updated: November 9, 2025
