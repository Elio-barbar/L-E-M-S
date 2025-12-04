# Implementation Details & Endpoint Reference

**Date:** December 4, 2025
**Status:** Implemented

---

## 1. Changes Implemented

### A. Database & Auth
*   **Migration**: Added `party_id` column to `user` table (Foreign Key to `party`).
*   **Models**: Updated `User` and `Party` models to link Party Managers to their Parties.
*   **Seeders**:
    *   Updated `UserSeeder` to create a `party.manager` user linked to a Party.
    *   Updated `RoleAssignmentSeeder` to assign `PARTY_MANAGER` role to this user.
    *   Created `VoteSimulationSeeder` to generate consistent voting data (Batches, Counts) instead of random results.
    *   Updated `DatabaseSeeder` to use the simulation seeder.

### B. Results System
*   **Service**: Added `getResultsByParty($electionId)` to `ResultsService`.
    *   Logic: Aggregates preferential votes and seats won by Party.
*   **Controller**: Added `getPartyResults` to `ResultsController`.

### C. Party Portal (The "Private Room")
*   **Controller**: Created `PartyPortalController`.
*   **Security**: All endpoints are protected by `auth:sanctum` AND `role:PARTY_MANAGER`.
*   **Data Isolation**: All queries are filtered by `Auth::user()->party_id`.

---

## 2. Full List of API Endpoints

### 🌍 Public / General
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/v1/elections` | List all elections |
| `GET` | `/api/v1/elections/{id}` | Get election details |
| `GET` | `/api/v1/candidates` | List all candidates |
| `GET` | `/api/v1/candidates/{id}` | Get candidate details |
| `GET` | `/api/v1/lists` | List all electoral lists |
| `GET` | `/api/v1/parties` | List all parties |
| `GET` | `/api/v1/geography/governorates` | List governorates |
| `GET` | `/api/v1/geography/districts` | List districts |
| `GET` | `/api/v1/geography/zones` | List electoral zones |

### 📊 Results (Public)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/v1/results/elections/{id}` | Full results (Candidates & Lists) |
| `GET` | `/api/v1/results/elections/{id}/parties` | **NEW**: Aggregated results by Party (Seats & Votes) |
| `GET` | `/api/v1/results/zones/{id}` | Results by zone |
| `GET` | `/api/v1/results/candidates/{id}` | Specific candidate result |

### 🏢 Party Portal (Protected: PARTY_MANAGER)
*Requires `Bearer Token` of a user with `PARTY_MANAGER` role.*

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/v1/party/dashboard` | **NEW**: Stats specific to your party |
| `GET` | `/api/v1/party/candidates` | **NEW**: List of *your* candidates |
| `GET` | `/api/v1/party/lists` | **NEW**: List of *your* supported lists |
| `GET` | `/api/v1/party/voters` | **NEW**: Voter database for your zones |
| `GET` | `/api/v1/party/` | Legacy Sentiment Analysis |
| `POST` | `/api/v1/party/voters/{id}/opinions` | Record voter sentiment |

### 🛡️ Admin (Protected: SUPER_ADMIN / COMMISSION)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/v1/results/calculate` | Trigger result calculation |
| `POST` | `/api/v1/results/publish` | Publish results to public |
| `POST` | `/api/v1/admin/users` | Create users |
| `POST` | `/api/v1/admin/users/{id}/roles` | Assign roles |

---

## 3. How to Test

1.  **Run Migration**: `php artisan migrate`
2.  **Seed Database**: `php artisan db:seed`
    *   This will create a user `party.manager` (password: `Secret123!`).
    *   It will simulate votes and calculate results.
3.  **Login**: POST `/api/v1/auth/login` with `party.manager`.
4.  **Check Portal**: GET `/api/v1/party/dashboard` with the token.
5.  **Check Results**: GET `/api/v1/results/elections/{id}/parties`.
