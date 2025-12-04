# Updated Backend Strategy & Party Portal Architecture

**Date:** December 4, 2025
**Context:** Lebanese Election Management System (LEMS)
**Status:** "Delegate" system removed. Custom Role-Based Auth.

---

## 1. Current System Overview

### Authentication & Authorization
*   **Authentication**: You are using **Laravel Sanctum** for API Tokens (`Bearer` token). This is confirmed by your `composer.json` and `User` model (`HasApiTokens`).
    *   *Note*: Even if you don't use Sanctum's *features* like abilities, you are using it for *login/logout*.
*   **Authorization**: You use a **Custom Role System**.
    *   **Tables**: `role` (defines roles), `role_assignment` (links user to role).
    *   **Logic**: Middleware checks `role_assignment` to grant access.
    *   **Roles**: `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `PARTY_MANAGER`, `CANDIDATE`, etc.

### The "No Delegate" Reality
With the removal of the "Delegate" system, the **Party Portal** shifts from a "Field Operations Tool" (tracking voters at the door) to a **"Strategic Command Center"**.
*   **Users**: `PARTY_MANAGER` (and potentially `CANDIDATE`).
*   **Data Source**:
    1.  **Official Results**: From `count_record` (entered by Election Staff).
    2.  **Surveys/Sentiment**: From `voter_opinion` (entered centrally or via call centers).
    3.  **Static Data**: Lists, Candidates, Voters.

---

## 2. Party Portal Implementation (The "Private Room")

To allow each party to manage their data privately without breaking the existing frontend:

### A. Data Isolation Strategy
We need to link a **User** (Party Manager) to a **Party**.
*   **Current Gap**: The `user` table has no `party_id`. The `role_assignment` tells us *that* they are a manager, but not *for which party*.
*   **Solution (Non-breaking)**:
    1.  Add a nullable `party_id` column to the `user` table.
    2.  **Middleware**: Create `CheckPartyAccess` middleware.
        *   When a `PARTY_MANAGER` logs in, the API filters all responses to show *only* data related to `Auth::user()->party_id`.

### B. Party Portal Endpoints
These endpoints are specific to the `PARTY_MANAGER` role.

| Feature | Endpoint | Method | Description |
| :--- | :--- | :--- | :--- |
| **Dashboard** | `/api/v1/party/dashboard` | `GET` | High-level stats (Seats won, Total Votes) for *their* party. |
| **My Candidates** | `/api/v1/party/candidates` | `GET` | List of candidates belonging to this party. |
| **My Lists** | `/api/v1/party/lists` | `GET` | Electoral lists supported by this party. |
| **Voter Database** | `/api/v1/party/voters` | `GET` | Searchable list of voters in zones where the party runs. |
| **Sentiment** | `/api/v1/party/sentiment` | `GET` | Aggregated `voter_opinion` data (e.g., "60% of Beirut I favors us"). |
| **Update Sentiment**| `/api/v1/party/voters/{id}/opinion` | `POST` | Manually update a voter's leaning (e.g., from Call Center). |

---

## 3. Results Calculation & Distribution

Since we don't have delegates counting live, we rely on **Official Counts**.

### How Results are Calculated (The "Black Box")
1.  **Input**: `CountRecord` (Tally Sheet) created by `POLLING_STATION_MANAGER`.
2.  **Process** (`ResultsService`):
    *   Sum `count_list_total` -> **List Votes**.
    *   Sum `count_candidate_total` -> **Preferential Votes**.
    *   Calculate **Electoral Quotient** (Total Votes / Seats).
    *   Eliminate Lists < Quotient.
    *   Allocate Seats to Lists (Largest Remainder).
    *   Assign Seats to Candidates (Highest Preferential + Sectarian Quota).
3.  **Output**: `Result` table.

### How to Display "Party Results" (The Missing Link)
The frontend needs to show "Party A: 5 Seats". Currently, we only have "List A: 2 Seats".
*   **Fix**: We must aggregate Lists by Party.
*   **New Endpoint**: `GET /api/v1/results/elections/{id}/parties`
    *   Logic: `Party` -> `PartyAlliance` -> `List` -> `Result`.
    *   Returns: `{ "party": "LF", "seats": 5, "votes": 12000 }`.

---

## 4. Seeding Strategy (Consistency Fix)

To ensure the frontend looks professional, the data must be consistent. Random data looks broken.

### The "Simulation" Seeder Plan
We will **re-seed** the database with a coherent story.

1.  **Story**: "2026 Mount Lebanon Elections".
2.  **Parties**: Create 3 main parties (e.g., "Reform", "Tradition", "Unity").
3.  **Lists**: Create 1 List per Party in each Zone.
    *   *Crucial*: Link `List` -> `PartyAlliance` -> `Party`.
4.  **Candidates**: Create 5 candidates per list.
    *   *Crucial*: Link `Candidate` -> `Party`.
5.  **Votes (The Simulation)**:
    *   Instead of random results, we generate `CountRecord` entries.
    *   **Scenario**:
        *   "Reform" gets 40% of votes.
        *   "Tradition" gets 35%.
        *   "Unity" gets 25%.
    *   We programmatically insert these counts into `count_list_total`.
6.  **Calculation**: Run `ResultsService::calculate()` at the end of seeding.
    *   This fills the `result` table with mathematically correct winners.

---

## 5. Full List of Current Endpoints

### Public / General
*   `GET /api/v1/elections` - List elections
*   `GET /api/v1/candidates` - List all candidates
*   `GET /api/v1/lists` - List all electoral lists
*   `GET /api/v1/parties` - List all parties
*   `GET /api/v1/geography/*` - Governorates, Districts, Zones

### Results (Public)
*   `GET /api/v1/results/elections/{id}` - Full election results (Candidates/Lists)
*   `GET /api/v1/results/zones/{id}` - Results by zone

### Party Portal (Protected: PARTY_MANAGER)
*   `GET /api/v1/party/dashboard` - Analytics
*   `GET /api/v1/party/sentiment/*` - Sentiment stats
*   `GET /api/v1/party/demographics/*` - Voter demographics
*   `GET /api/v1/party/turnout/*` - Turnout stats

### Admin / Management (Protected: SUPER_ADMIN)
*   `POST /api/v1/admin/users` - Create users
*   `POST /api/v1/admin/users/{id}/roles` - Assign roles
*   `POST /api/v1/results/calculate` - Trigger result calculation
*   `POST /api/v1/results/publish` - Publish results

---

## 6. Immediate Action Items

1.  **Migration**: Add `party_id` to `user` table.
2.  **Seeder**: Create `VoteSimulationSeeder` to generate consistent `CountRecord` data.
3.  **Endpoint**: Implement `GET /api/v1/results/elections/{id}/parties` for the frontend.
