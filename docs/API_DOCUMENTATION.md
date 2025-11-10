# LEMS API Documentation

**Lebanon Election Management System - Complete API Reference**

Version: 1.0  
Base URL: `http://127.0.0.1:8000/api`  
API Version Prefix: `/v1`

---

## 🔗 New: Relationship Endpoints (Full Data)

**Special `/full` endpoints** return complete data with all relationships in a single API call:

- `GET /v1/candidates/{id}/full` - Candidate with parties and lists
- `GET /v1/lists/{id}/full` - List with candidates, election, and zone
- `GET /v1/voters/{id}/full` - Voter with registrations, eligibilities, and opinions
- `GET /v1/centers/{id}/full` - Center with district and stations

**📖 Detailed documentation:** [RELATIONSHIP_ENDPOINTS_SUMMARY.md](./RELATIONSHIP_ENDPOINTS_SUMMARY.md)  
**📖 Candidate relationships guide:** [CANDIDATE_RELATIONSHIPS_GUIDE.md](./CANDIDATE_RELATIONSHIPS_GUIDE.md)

---

## Table of Contents

1. [Authentication](#authentication)
2. [Database Visualizer](#database-visualizer)
3. [Global Search](#global-search)
4. [Statistics](#statistics)
5. [Elections](#elections)
6. [Candidates & Lists](#candidates--lists)
7. [Voters & Registration](#voters--registration)
8. [Polling Centers & Stations](#polling-centers--stations)
9. [Staff Management](#staff-management)
10. [Party Dashboard](#party-dashboard)
11. [Results & Reports](#results--reports)
12. [Admin Panel](#admin-panel)
13. [Complaints & Adjudication](#complaints--adjudication)
14. [Observer Management](#observer-management)
15. [Direct Table Access](#direct-table-access)

---

## Authentication

All authenticated routes require a Bearer token in the `Authorization` header:
```
Authorization: Bearer {token}
```

### Register
**POST** `/v1/auth/register`

Create a new user account. New users are automatically assigned the "Voter" role.

**Request Body:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john.doe@example.com",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "phone_number": "+96170123456"
}
```

**Response (201):**
```json
{
  "success": true,
  "token": "1|abcdef123456...",
  "data": {
    "user_id": "uuid-here",
    "email": "john.doe@example.com",
    "name": "John Doe",
    "status": "Active"
  }
}
```

### Login
**POST** `/v1/auth/login`

Authenticate and receive an access token.

**Request Body:**
```json
{
  "email": "john.doe@example.com",
  "password": "Password123!"
}
```

**Response (200):**
```json
{
  "success": true,
  "token": "2|xyz789...",
  "data": {
    "user_id": "uuid",
    "username": "john.doe@example.com",
    "first_name_en": "John",
    "last_name_en": "Doe",
    "email": "john.doe@example.com",
    "phone": "+96170123456",
    "status": "Active"
  }
}
```

### Get Current User
**GET** `/v1/auth/me` 🔒

Get authenticated user profile with roles.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "user_id": "uuid",
    "email": "john.doe@example.com",
    "roles": [
      {
        "role_id": "uuid",
        "code": "VOTER",
        "name": "Voter"
      }
    ]
  }
}
```

### Logout
**POST** `/v1/auth/logout` 🔒

Revoke current access token.

**Response (200):**
```json
{
  "success": true,
  "message": "Logged out"
}
```

---

## Database Visualizer

For dashboard.html - direct database exploration.

### List All Tables
**GET** `/db/tables`

Returns list of all database tables.

**Response:**
```json
{
  "tables": ["election", "voter", "candidate", ...]
}
```

### Get Database Summary
**GET** `/db/summary`

Returns counts for all tables.

**Response:**
```json
{
  "election": 2,
  "voter": 50,
  "candidate": 120,
  ...
}
```

### Get Table Data
**GET** `/db/table/{tableName}`

Returns all records from specified table with pagination.

**Query Parameters:**
- `page` - Page number (default: 1)
- `per_page` - Records per page (default: 50)

**Response:**
```json
{
  "data": [...],
  "total": 100,
  "current_page": 1,
  "per_page": 50
}
```

### Get Table Info
**GET** `/db/table/{tableName}/info`

Returns table schema information.

### Search Table
**GET** `/db/table/{tableName}/search`

Search within a specific table.

**Query Parameters:**
- `q` - Search query
- `field` - Field to search in

---

## Global Search

### Search Across All Entities
**GET** `/v1/search`

Search across all entities in the system (parties, candidates, elections, lists, voters, staff, polling centers, etc.). This is a powerful unified search endpoint.

**Query Parameters:**
- `q` **(required)** - Search query (minimum 2 characters)
- `types` *(optional)* - Array of entity types to search. Default: `['parties', 'candidates', 'elections', 'lists', 'voters', 'staff', 'polling_centers', 'polling_stations']`
  - Available types: `parties`, `candidates`, `elections`, `lists`, `voters`, `staff`, `polling_centers`, `polling_stations`, `zones`, `districts`, `governorates`, `campaign_events`, `campaign_materials`, `donors`, `surveys`, `media_reports`, `debates`
- `limit` *(optional)* - Maximum results per entity type (1-100). Default: `10`
- `election_id` *(optional)* - Filter candidates, lists, and campaign data by election

**Example Request:**
```
GET /v1/search?q=bassil&types[]=parties&types[]=candidates&limit=5
```

**Response (200):**
```json
{
  "success": true,
  "query": "bassil",
  "total_results": 3,
  "results": {
    "parties": [
      {
        "id": 1,
        "type": "party",
        "name_en": "Free Patriotic Movement",
        "name_ar": "التيار الوطني الحر",
        "abbreviation": "FPM",
        "logo_url": "https://upload.wikimedia.org/...",
        "founded_date": "2005-08-18",
        "website": "https://www.fpm.org.lb"
      }
    ],
    "candidates": [
      {
        "id": "uuid-1234",
        "type": "candidate",
        "full_name_en": "Gebran Gerge Bassil",
        "full_name_ar": "جبران جرج باسيل",
        "photo_url": "https://upload.wikimedia.org/...",
        "religion_community": "Maronite",
        "status": "Approved",
        "party": {
          "name_en": "Free Patriotic Movement",
          "name_ar": "التيار الوطني الحر",
          "abbreviation": "FPM"
        }
      }
    ],
    "lists": [],
    "elections": []
  }
}
```

**Search by National ID (Voters/Staff):**
```
GET /v1/search?q=10123456&types[]=voters&types[]=staff
```

**Search Specific Entity Type:**
```
GET /v1/search?q=beirut&types[]=zones&types[]=polling_centers
```

**Filter by Election:**
```
GET /v1/search?q=hasbani&types[]=candidates&types[]=lists&election_id=1
```

**Error Response (422):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "q": ["The q field is required."]
  }
}
```

### Entity-Specific Search Results

Each entity type returns different fields optimized for display:

**Parties:** `id`, `type`, `name`, `acronym`, `logo_url`, `founded_date`, `website`

**Candidates:** `id`, `type`, `full_name_en`, `full_name_ar`, `photo_url`, `religion_community`, `status`, `party` (object with `name`, `acronym`)

**Elections:** `id`, `type`, `name`, `date`, `election_type`, `status`

**Lists:** `id`, `type`, `name`, `slogan`, `color_hex`, `logo_url`, `election_id`, `zone_id`, `candidate_count`

**Voters:** `id`, `type`, `national_id`, `full_name_en`, `full_name_ar`, `religion_community`, `registration_center_id`

**Staff:** `id`, `type`, `national_id`, `full_name_en`, `full_name_ar`, `role`, `contact_email`, `phone`

**Polling Centers:** `id`, `type`, `name_en`, `name_ar`, `address`, `city_id`, `capacity`

**Polling Stations:** `id`, `type`, `station_number`, `center_id`, `center_name_en`, `center_name_ar`, `capacity`

**Electoral Zones:** `id`, `type`, `name_en`, `name_ar`, `governorate_id`, `total_seats`

**Districts:** `id`, `type`, `name_en`, `name_ar`, `governorate_id`

**Governorates:** `id`, `type`, `name_en`, `name_ar`

**Campaign Events:** `id`, `type`, `title`, `event_type`, `date`, `location`, `election_id`, `organizer_id`

**Campaign Materials:** `id`, `type`, `title`, `material_type`, `content_url`, `publish_date`, `election_id`, `creator_id`

**Donors:** `id`, `type`, `name`, `donor_type`, `contact_email`, `phone`, `country`

**Surveys:** `id`, `type`, `title`, `conducted_by`, `date`, `sample_size`, `methodology`

**Media Reports:** `id`, `type`, `title`, `author`, `publish_date`, `source`, `url`, `content_type`

**Debates:** `id`, `type`, `title`, `date`, `location`, `organizer`, `broadcast_channel`, `participant_count`

---

## Statistics

### Get Election Statistics
**GET** `/v1/statistics`

Returns comprehensive election statistics for dashboard charts.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "elections": [...],
    "zones": [...],
    "results": [...],
    "lists": [...],
    "votesByList": [
      {
        "list_id": "uuid",
        "list_name": "List Name",
        "vote_count": 1234
      }
    ],
    "demographics": {
      "age": {
        "18-25": 150,
        "26-35": 320,
        "36-50": 450,
        "51+": 280
      },
      "gender": {
        "Male": 600,
        "Female": 600
      },
      "religious": {
        "Maronite": 400,
        "Sunni": 300,
        "Shia": 300,
        ...
      }
    },
    "partyPerformance": [...],
    "voteValidity": {
      "valid": 1800,
      "invalid": 61
    },
    "preferentialVoting": {...},
    "auditStatus": {...},
    "summary": {
      "total_elections": 2,
      "total_zones": 15,
      "total_lists": 45,
      "total_candidates": 675,
      "total_polling_centers": 1200,
      "total_voters": 3000000,
      "votes_cast": 1861,
      "turnout_percent": 0.062
    }
  }
}
```

---

## Elections

### List Elections
**GET** `/v1/elections`

Get paginated list of elections.

**Query Parameters:**
- `page` - Page number
- `per_page` - Records per page

**Response (200):**
```json
{
  "data": [
    {
      "election_id": "uuid",
      "name_en": "2025 Parliamentary Elections",
      "election_date": "2025-05-15",
      "status": "Planned"
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 2
  }
}
```

### Get Single Election
**GET** `/v1/elections/{id}`

Get detailed election information.

### Create Election
**POST** `/v1/elections` 🔒 *Requires: Election Manager | Admin*

Create a new election.

**Request Body:**
```json
{
  "name_en": "2025 Parliamentary Elections",
  "name_ar": "انتخابات نيابية 2025",
  "election_date": "2025-05-15",
  "type": "Parliamentary",
  "status": "Planned"
}
```

### Update Election
**PUT** `/v1/elections/{id}` 🔒 *Requires: Election Manager | Admin*

### Delete Election
**DELETE** `/v1/elections/{id}` 🔒 *Requires: Election Manager | Admin*

---

## Candidates & Lists

### Candidates

#### List Candidates
**GET** `/v1/candidates`

Get all candidates with optional filters.

**Query Parameters:**
- `election_id` - Filter by election
- `zone_id` - Filter by electoral zone
- `list_id` - Filter by list
- `page` - Page number

#### Get Candidate
**GET** `/v1/candidates/{id}`

Get detailed candidate information with party affiliations and list memberships.

#### Get Candidate (Full Data with Relationships) 🆕
**GET** `/v1/candidates/{id}/full`

Get complete candidate information including **all party affiliations** (with dates) and **all list memberships** (with order positions). This is a single-call endpoint that eagerly loads all relationships.

**Response includes:**
- Basic candidate info (name, biography, photo, status)
- Full party history with pivot data (start_date, end_date, is_current)
- All list memberships with position info (order_on_list, eligibility_checked)

📖 **See detailed examples:** [RELATIONSHIP_ENDPOINTS_SUMMARY.md](./RELATIONSHIP_ENDPOINTS_SUMMARY.md#1-candidates-full-endpoint)

#### Create Candidate
**POST** `/v1/candidates` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "voter_id": "uuid",
  "biography_en": "Candidate bio...",
  "biography_ar": "السيرة الذاتية...",
  "photo_url": "https://example.com/photo.jpg"
}
```

#### Update Candidate
**PUT** `/v1/candidates/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Candidate
**DELETE** `/v1/candidates/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Electoral Lists

#### List All Lists
**GET** `/v1/lists`

Get all electoral lists.

**Query Parameters:**
- `election_id` - Filter by election
- `zone_id` - Filter by zone

#### Get List Details
**GET** `/v1/lists/{id}`

Get list with all candidates.

#### Get List (Full Data with Relationships) 🆕
**GET** `/v1/lists/{id}/full`

Get complete electoral list information including **all candidates** (sorted by order_on_list), **election details**, **zone info**, and **submitting agent**. Perfect for displaying full list pages with complete context.

**Response includes:**
- Basic list info (name, slogan, color, logo)
- Complete candidates array with full names, religions, photos, order positions
- Election details (name, type, date, status)
- Electoral zone information
- Submitting agent (voter) details

📖 **See detailed examples:** [RELATIONSHIP_ENDPOINTS_SUMMARY.md](./RELATIONSHIP_ENDPOINTS_SUMMARY.md#2-lists-full-endpoint)

#### Create List
**POST** `/v1/lists` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "election_id": "uuid",
  "zone_id": "uuid",
  "name": "Unity List",
  "slogan": "For a Better Tomorrow",
  "list_no": 1,
  "color": "#FF5733",
  "logo_url": "https://example.com/logo.png"
}
```

#### Update List
**PUT** `/v1/lists/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete List
**DELETE** `/v1/lists/{id}` 🔒 *Requires: Election Manager | Admin*

---

## Voters & Registration

### Voters

#### List Voters
**GET** `/v1/voters`

Get paginated list of voters.

**Query Parameters:**
- `search` - Search by name, ID number
- `zone_id` - Filter by electoral zone
- `city_id` - Filter by city
- `page` - Page number

#### Get Voter
**GET** `/v1/voters/{id}`

Get detailed voter information including registration and eligibility.

#### Get Voter (Full Data with Relationships) 🆕
**GET** `/v1/voters/{id}/full`

Get complete voter information including **domicile district**, **all registrations**, **voting eligibilities**, and **voter opinions**. This provides a comprehensive voter profile with complete history.

**Response includes:**
- Basic voter info (name, ID, DOB, religion, contact)
- Domicile district information
- Complete registration history (all elections)
- Voting eligibility records across elections
- All voter opinions/surveys submitted

📖 **See detailed examples:** [RELATIONSHIP_ENDPOINTS_SUMMARY.md](./RELATIONSHIP_ENDPOINTS_SUMMARY.md#3-voters-full-endpoint)

#### Create Voter
**POST** `/v1/voters` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "id_no": "1234567890",
  "first_name_en": "Jane",
  "middle_name_en": "Marie",
  "last_name_en": "Smith",
  "first_name_ar": "جين",
  "last_name_ar": "سميث",
  "dob": "1990-01-15",
  "gender": "Female",
  "religion_community": "Maronite",
  "residence_city_id": "uuid",
  "phone": "+96170123456",
  "email": "jane@example.com"
}
```

#### Update Voter
**PUT** `/v1/voters/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Voter
**DELETE** `/v1/voters/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Registrations

#### List Registrations
**GET** `/v1/registrations`

Get all voter registrations.

**Query Parameters:**
- `election_id` - Filter by election
- `voter_id` - Filter by voter
- `station_id` - Filter by polling station

#### Get Registration
**GET** `/v1/registrations/{id}`

#### Create Registration
**POST** `/v1/registrations` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "election_id": "uuid",
  "voter_id": "uuid",
  "station_id": "uuid",
  "sequence_no": 123
}
```

#### Update Registration
**PUT** `/v1/registrations/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Registration
**DELETE** `/v1/registrations/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Voting Eligibility

#### List Eligibility Records
**GET** `/v1/eligibility`

#### Get Eligibility
**GET** `/v1/eligibility/{id}`

#### Create Eligibility
**POST** `/v1/eligibility` 🔒 *Requires: Election Manager | Admin*

#### Update Eligibility
**PUT** `/v1/eligibility/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Eligibility
**DELETE** `/v1/eligibility/{id}` 🔒 *Requires: Election Manager | Admin*

---

## Polling Centers & Stations

### Polling Centers

#### List Centers
**GET** `/v1/centers`

**Query Parameters:**
- `city_id` - Filter by city
- `zone_id` - Filter by electoral zone

#### Get Center
**GET** `/v1/centers/{id}`

#### Get Center (Full Data with Relationships) 🆕
**GET** `/v1/centers/{id}/full`

Get complete polling center information including **district details** and **all polling stations**. Perfect for operational dashboards and station management.

**Response includes:**
- Basic center info (name, address, capacity, accessibility)
- District information (governorate, name, code)
- Complete list of all polling stations at this center
- Station-level details (codes, capacities, equipment)

📖 **See detailed examples:** [RELATIONSHIP_ENDPOINTS_SUMMARY.md](./RELATIONSHIP_ENDPOINTS_SUMMARY.md#4-polling-centers-full-endpoint)

#### Create Center
**POST** `/v1/centers` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "name_en": "Central School",
  "name_ar": "المدرسة المركزية",
  "city_id": "uuid",
  "address_en": "Main Street",
  "address_ar": "الشارع الرئيسي",
  "capacity": 500,
  "is_accessible": true
}
```

#### Update Center
**PUT** `/v1/centers/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Center
**DELETE** `/v1/centers/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Polling Stations

#### List Stations
**GET** `/v1/stations`

**Query Parameters:**
- `center_id` - Filter by polling center
- `election_id` - Filter by election

#### Get Station
**GET** `/v1/stations/{id}`

#### Create Station
**POST** `/v1/stations` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "election_id": "uuid",
  "center_id": "uuid",
  "station_no": 1,
  "capacity": 600
}
```

#### Update Station
**PUT** `/v1/stations/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Station
**DELETE** `/v1/stations/{id}` 🔒 *Requires: Election Manager | Admin*

---

## Staff Management

### Staff Records

#### List Staff
**GET** `/v1/staff`

**Query Parameters:**
- `role` - Filter by staff role
- `election_id` - Filter by election

#### Get Staff Member
**GET** `/v1/staff/{id}`

#### Create Staff
**POST** `/v1/staff` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "user_id": "uuid",
  "staff_role": "Poll Worker",
  "training_completed": true,
  "certification_date": "2025-04-01"
}
```

#### Update Staff
**PUT** `/v1/staff/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Staff
**DELETE** `/v1/staff/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Staff Assignments

#### List Assignments
**GET** `/v1/assignments`

**Query Parameters:**
- `staff_id` - Filter by staff member
- `station_id` - Filter by polling station
- `election_id` - Filter by election

#### Get Assignment
**GET** `/v1/assignments/{id}`

#### Create Assignment
**POST** `/v1/assignments` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "staff_id": "uuid",
  "station_id": "uuid",
  "shift_start": "2025-05-15 07:00:00",
  "shift_end": "2025-05-15 19:00:00",
  "role": "Station Manager"
}
```

#### Update Assignment
**PUT** `/v1/assignments/{id}` 🔒 *Requires: Election Manager | Admin*

#### Delete Assignment
**DELETE** `/v1/assignments/{id}` 🔒 *Requires: Election Manager | Admin*

---

## Party Dashboard

*All party dashboard endpoints require authentication and Party Manager or Party Delegate role.*

### Voter Sentiment

#### List Voter Opinions
**GET** `/v1/party` 🔒

Get all voter opinion records for party analysis.

#### Record Voter Opinion
**POST** `/v1/party/voters/{voterId}/opinions` 🔒

Record sentiment about a specific voter.

**Request Body:**
```json
{
  "sentiment": "Supportive",
  "likelihood_score": 8,
  "notes": "Enthusiastic about economic policies",
  "contact_method": "Door-to-door",
  "follow_up_required": false
}
```

---

### Party Analytics

#### Dashboard Overview
**GET** `/v1/party/dashboard` 🔒

Get main party dashboard metrics.

---

### Sentiment Analysis

#### Get Sentiment Summary
**GET** `/v1/party/sentiment/summary` 🔒

Overall sentiment breakdown.

#### Get Sentiment Trends
**GET** `/v1/party/sentiment/trends` 🔒

Sentiment trends over time.

#### Get Sentiment by Zone
**GET** `/v1/party/sentiment/zones` 🔒

Sentiment breakdown per electoral zone.

#### Get Sentiment by Delegate
**GET** `/v1/party/sentiment/delegates` 🔒

Performance of each party delegate.

---

### Demographics Analysis

#### Get Demographics Overview
**GET** `/v1/party/demographics` 🔒

Overall demographic breakdown of supporters.

#### Get Demographics by Zone
**GET** `/v1/party/demographics/zones` 🔒

#### Get Age Distribution
**GET** `/v1/party/demographics/age` 🔒

#### Get Gender Analysis
**GET** `/v1/party/demographics/gender` 🔒

#### Get Religion Analysis
**GET** `/v1/party/demographics/religion` 🔒

#### Get Target Demographics
**GET** `/v1/party/demographics/targets` 🔒

Identify key demographic segments to target.

---

### Turnout Tracking

#### Get Turnout Overview
**GET** `/v1/party/turnout` 🔒

Real-time turnout statistics.

#### Get Turnout by Zone
**GET** `/v1/party/turnout/zones` 🔒

#### Get Hourly Turnout
**GET** `/v1/party/turnout/hourly` 🔒

Turnout by hour of election day.

#### Get Turnout by Station
**GET** `/v1/party/turnout/stations` 🔒

#### Get Low Turnout Areas
**GET** `/v1/party/turnout/low-areas` 🔒

Identify areas with low turnout for mobilization.

#### Get Mobilization Targets
**GET** `/v1/party/turnout/mobilization` 🔒

List of voters to mobilize.

#### Get Turnout Comparison
**GET** `/v1/party/turnout/comparison` 🔒

Compare with previous elections.

---

### Follow-ups

#### Get Required Follow-ups
**GET** `/v1/party/follow-ups` 🔒

List of voters requiring follow-up contact.

---

### Export

#### Export Party Data
**GET** `/v1/party/export` 🔒

Export party analytics data to CSV/Excel.

**Query Parameters:**
- `format` - `csv` or `excel`
- `data_type` - `sentiment`, `demographics`, `turnout`

---

## Results & Reports

### Get Results

#### Get Election Results
**GET** `/v1/results/elections/{electionId}`

Get complete results for an election.

#### Get Zone Results
**GET** `/v1/results/zones/{zoneId}`

Get results for a specific electoral zone.

#### Get Candidate Results
**GET** `/v1/results/candidates/{candidateId}`

Get vote count and ranking for a candidate.

---

### Manage Results

*Requires: Election Manager | Admin*

#### Calculate Results
**POST** `/v1/results/operations/calculate` 🔒

Trigger result calculation process.

**Request Body:**
```json
{
  "election_id": "uuid"
}
```

#### Publish Results
**POST** `/v1/results/operations/publish` 🔒

Officially publish election results.

**Request Body:**
```json
{
  "election_id": "uuid",
  "publish_level": "preliminary" // or "final"
}
```

---

### Reports

#### Get Summary Report
**GET** `/v1/results/operations/reports/summary/{electionId}` 🔒

High-level election summary report.

#### Get Detailed Report
**GET** `/v1/results/operations/reports/detailed/{electionId}` 🔒

Comprehensive detailed results report.

---

## Admin Panel

*All admin endpoints require Super Admin role.*

### System Management

#### Get System Health
**GET** `/v1/admin/system-health` 🔒

Server health metrics and status.

**Response:**
```json
{
  "status": "healthy",
  "database": "connected",
  "disk_usage": "45%",
  "memory_usage": "62%",
  "uptime": "72 hours"
}
```

#### Get Statistics
**GET** `/v1/admin/statistics` 🔒

Admin-level statistics dashboard.

#### Get Audit Logs
**GET** `/v1/admin/audit-logs` 🔒

System audit trail.

**Query Parameters:**
- `user_id` - Filter by user
- `action` - Filter by action type
- `from` - Start date
- `to` - End date

---

### User Management

#### List Users
**GET** `/v1/admin/users` 🔒

Get all system users.

**Query Parameters:**
- `role` - Filter by role
- `status` - Filter by status
- `search` - Search by name/email

#### Get User
**GET** `/v1/admin/users/{id}` 🔒

#### Create User
**POST** `/v1/admin/users` 🔒

**Request Body:**
```json
{
  "username": "manager1",
  "first_name_en": "Ahmad",
  "last_name_en": "Hassan",
  "email": "ahmad.hassan@lems.gov.lb",
  "password": "SecurePass123!",
  "phone": "+96170123456",
  "status": "Active"
}
```

#### Update User
**PUT** `/v1/admin/users/{id}` 🔒

#### Delete User
**DELETE** `/v1/admin/users/{id}` 🔒

#### Assign Roles
**POST** `/v1/admin/users/{id}/roles` 🔒

**Request Body:**
```json
{
  "role_codes": ["ELECTION_MANAGER", "OBSERVER"]
}
```

#### Remove Role
**DELETE** `/v1/admin/users/{id}/roles/{roleCode}` 🔒

---

### Role Management

#### List Roles
**GET** `/v1/admin/roles` 🔒

Get all available roles.

#### Get Role Details
**GET** `/v1/admin/roles/{id}` 🔒

Get role with assigned users.

#### Get Permissions
**GET** `/v1/admin/permissions` 🔒

List all system permissions.

---

## Complaints & Adjudication

### Complaints

#### List Complaints
**GET** `/v1/complaints` 🔒

Get all complaints.

**Query Parameters:**
- `status` - Filter by status
- `election_id` - Filter by election
- `type` - Filter by complaint type

#### Get Complaint Statistics
**GET** `/v1/complaints/statistics` 🔒

Complaint analytics.

#### Get Complaint
**GET** `/v1/complaints/{id}` 🔒

#### File Complaint
**POST** `/v1/complaints` 🔒 *Requires: Any Authenticated User*

**Request Body:**
```json
{
  "election_id": "uuid",
  "subject_type": "Candidate",
  "subject_id": "uuid",
  "complaint_type": "Campaign Violation",
  "description": "Detailed complaint description",
  "evidence_url": "https://example.com/evidence.pdf"
}
```

---

### Manage Complaints

*Requires: Election Manager | Admin*

#### Update Complaint Status
**PUT** `/v1/complaints/{id}/status` 🔒

**Request Body:**
```json
{
  "status": "Under Review",
  "notes": "Assigned to investigation team"
}
```

#### Adjudicate Complaint
**POST** `/v1/complaints/{id}/adjudicate` 🔒

**Request Body:**
```json
{
  "decision": "Upheld",
  "resolution": "Candidate fined 5000 LBP",
  "adjudicator_notes": "Clear violation of campaign spending limits"
}
```

#### Delete Complaint
**DELETE** `/v1/complaints/{id}` 🔒

---

## Observer Management

### Observer Analytics

#### Get Observer Statistics
**GET** `/v1/observers/statistics` 🔒

Observer mission analytics.

---

### Missions

*Public read access, Election Manager/Admin for write*

#### List Missions
**GET** `/v1/observers/data/missions` 🔒

#### Get Mission
**GET** `/v1/observers/data/missions/{id}` 🔒

#### Create Mission
**POST** `/v1/observers/operations/missions` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "election_id": "uuid",
  "organization_name": "International Election Watch",
  "mission_type": "International",
  "start_date": "2025-05-01",
  "end_date": "2025-05-20",
  "observer_count": 50
}
```

#### Update Mission
**PUT** `/v1/observers/operations/missions/{id}` 🔒 *Requires: Election Manager | Admin*

---

### Accreditations

#### List Accreditations
**GET** `/v1/observers/data/accreditations` 🔒

#### Create Accreditation
**POST** `/v1/observers/operations/accreditations` 🔒 *Requires: Election Manager | Admin*

**Request Body:**
```json
{
  "mission_id": "uuid",
  "observer_name_en": "John Observer",
  "observer_name_ar": "جون المراقب",
  "passport_no": "AB1234567",
  "nationality": "French",
  "accreditation_no": "OBS2025-001",
  "valid_from": "2025-05-01",
  "valid_to": "2025-05-20"
}
```

---

### Reports

#### List Observer Reports
**GET** `/v1/observers/data/reports` 🔒

#### Submit Report
**POST** `/v1/observers/operations/reports` 🔒 *Requires: Observer Role*

**Request Body:**
```json
{
  "mission_id": "uuid",
  "station_id": "uuid",
  "report_type": "Incident",
  "observation_time": "2025-05-15 10:30:00",
  "description": "Minor procedural irregularity observed...",
  "severity": "Low",
  "photo_urls": ["https://example.com/photo1.jpg"]
}
```

---

## Direct Table Access

*For dashboard.html and development - returns raw table data*

All these endpoints return data in format:
```json
{
  "data": [...],
  "total": 123
}
```

### Geographic & Administrative

- **GET** `/api/governorate` - All governorates
- **GET** `/api/district` - All districts
- **GET** `/api/city` - All cities
- **GET** `/api/electoral_zone` - All electoral zones
- **GET** `/api/zone_community_seat` - Zone community seat allocations
- **GET** `/api/zone_district` - Zone-district mappings

### Elections & Phases

- **GET** `/api/election` - All elections
- **GET** `/api/election_phase` - Election phases/stages

### Parties & Alliances

- **GET** `/api/party` - All political parties
- **GET** `/api/alliance` - All alliances
- **GET** `/api/party_alliance` - Party-alliance memberships

### Candidates & Lists

- **GET** `/api/candidate` - All candidates
- **GET** `/api/candidate_party` - Candidate party affiliations
- **GET** `/api/list` - All electoral lists
- **GET** `/api/list_candidate` - List-candidate memberships

### Voters

- **GET** `/api/voter` - All voters
- **GET** `/api/voting_eligibility` - Voter eligibility records
- **GET** `/api/registration` - Voter registrations
- **GET** `/api/voter_opinion` - Voter sentiment opinions

### Polling

- **GET** `/api/polling_center` - All polling centers
- **GET** `/api/polling_station` - All polling stations

### Voting & Counting

- **GET** `/api/ballot` - All ballots
- **GET** `/api/vote_batch` - Vote batches
- **GET** `/api/vote` - All cast votes
- **GET** `/api/count_record` - Vote count records
- **GET** `/api/count_list_total` - List vote totals
- **GET** `/api/count_candidate_total` - Candidate vote totals
- **GET** `/api/result` - Official results

### Campaign

- **GET** `/api/campaign_material` - Campaign materials
- **GET** `/api/campaign_event` - Campaign events
- **GET** `/api/debate` - Debates
- **GET** `/api/debate_participant` - Debate participants
- **GET** `/api/media_report` - Media coverage reports
- **GET** `/api/tags` - Media tags
- **GET** `/api/media_tag` - Media report tags

### Donations

- **GET** `/api/donor` - All donors
- **GET** `/api/donation` - All donations

### Surveys

- **GET** `/api/survey` - All surveys
- **GET** `/api/survey_result` - Survey responses

### Complaints & Observers

- **GET** `/api/complaint` - All complaints
- **GET** `/api/adjudication` - Adjudication records
- **GET** `/api/observer_mission` - Observer missions
- **GET** `/api/observer_accreditation` - Observer accreditations
- **GET** `/api/observer_report` - Observer reports

### Staff

- **GET** `/api/staff` - All staff members
- **GET** `/api/staff_assignment` - Staff assignments

### System

- **GET** `/api/user` - All users
- **GET** `/api/role` - All roles
- **GET** `/api/role_assignment` - User role assignments
- **GET** `/api/notification` - All notifications

---

## Response Format

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "meta": {
    "current_page": 1,
    "total": 100,
    "per_page": 20
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

---

## Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized (missing or invalid token)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

---

## Rate Limiting

- General endpoints: 60 requests/minute
- Result calculation: 5 requests/minute (throttled)

---

## CORS

CORS is enabled for all origins in development. Production should restrict to specific domains.

Headers included:
- `Access-Control-Allow-Origin`
- `Access-Control-Allow-Methods`
- `Access-Control-Allow-Headers`
- `Access-Control-Allow-Credentials`

---

## Authentication Flow Example

1. **Register or Login** to get token
2. **Store token** in localStorage/sessionStorage
3. **Send token** in Authorization header:
   ```javascript
   headers: {
     'Authorization': `Bearer ${token}`,
     'Content-Type': 'application/json',
     'Accept': 'application/json'
   }
   ```

---

## Role Codes

- `SUPER_ADMIN` - Full system access
- `ELECTION_MANAGER` - Manage elections, candidates, results
- `PARTY_MANAGER` - Party dashboard access, sentiment tracking
- `PARTY_DELEGATE` - Field operations, voter contact
- `OBSERVER` - Submit observation reports
- `VOTER` - Basic public access (default for new registrations)

---

## Frontend Integration Examples

### Register a User

```javascript
const response = await fetch('/api/v1/auth/register', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    first_name: 'John',
    last_name: 'Doe',
    email: 'john@example.com',
    password: 'Password123!',
    password_confirmation: 'Password123!',
    phone_number: '+96170123456'
  })
});

const data = await response.json();
if (data.success) {
  localStorage.setItem('token', data.token);
}
```

### Fetch Statistics

```javascript
const response = await fetch('/api/v1/statistics');
const { data } = await response.json();

// Use data.demographics.age, data.votesByList, etc.
```

### Authenticated Request

```javascript
const token = localStorage.getItem('token');

const response = await fetch('/api/v1/auth/me', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});

const { data } = await response.json();
console.log('User:', data);
```

---

## Support

For issues or questions:
- GitHub: [Elio-barbar/L-E-M-S](https://github.com/Elio-barbar/L-E-M-S)
- Email: support@lems.gov.lb

**Last Updated:** November 9, 2025  
**Version:** 1.0
