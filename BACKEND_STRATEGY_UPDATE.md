# Backend Strategy Update & Party Portal Architecture

**Date:** December 4, 2025
**Context:** Lebanese Election Management System (LEMS)

---

## 1. Results Calculation Logic (Current State)

The system currently implements **Lebanese Law 44/2017** (Proportional Representation with Preferential Voting) in `App\Services\ResultsService.php`.

### The Algorithm:
1.  **Data Source**: It does **not** count individual `Vote` rows (too slow). It uses `CountRecord` (the official tally sheet from each polling station).
2.  **Aggregation**:
    *   Sum `count_list_total` -> Total votes per List.
    *   Sum `count_candidate_total` -> Total preferential votes per Candidate.
3.  **Threshold (Electoral Quotient)**:
    $$ \text{Quotient} = \frac{\text{Total Valid Votes}}{\text{Number of Seats}} $$
4.  **Qualification**: Any list with votes < Quotient is disqualified.
5.  **Seat Allocation (Lists)**:
    *   Seats = Floor(List Votes / Quotient).
    *   Remaining seats distributed by "Largest Remainder".
6.  **Winning Candidates**:
    *   Candidates in each winning list are ranked by **Preferential Votes**.
    *   **Confessional Filter**: The top candidate wins *only if* their sect's seat in that district is not yet full. If full, we skip to the next candidate.

### ⚠️ The Missing Link for Frontend
The current calculation stores results by **Candidate** and **List**. It does **not** store "Party Results".
*   **Problem**: The frontend wants to show "Party X won 5 seats".
*   **Fix**: We need a new aggregation step in `ResultsService` to group List results by their parent Party.

---

## 2. Party Portal Architecture (The "Private Room")

You requested a system where each party manages its own data privately.

### A. Authentication & Authorization
*   **Role**: `PARTY_MANAGER` (exists).
*   **Relationship**: A `User` with this role must be linked to a `Party`.
    *   *Action*: Add `party_id` column to `users` table (nullable) or a `user_party` pivot table.

### B. Data Isolation (The "Wall")
We cannot rely on the frontend to filter data. We need a **Global Scope** or a **Service Layer** filter.

**Recommended Approach: The `PartyContext` Middleware**
Create a middleware that runs on `/api/v1/party/*` routes:
1.  Checks if user is `PARTY_MANAGER`.
2.  Finds their `party_id`.
3.  Injects this ID into a Singleton service or Request object.
4.  All Controllers in this namespace use `where('party_id', $id)`.

### C. Required Endpoints for Party Portal
These endpoints are **exclusive** to the logged-in party manager.

| Feature | Endpoint | Method | Purpose |
| :--- | :--- | :--- | :--- |
| **Dashboard** | `/api/v1/party/dashboard` | `GET` | Stats specific to *their* party (not global). |
| **My Candidates** | `/api/v1/party/candidates` | `GET` | List only candidates belonging to this party. |
| **My Lists** | `/api/v1/party/lists` | `GET` | Lists supported by this party in various zones. |
| **My Delegates** | `/api/v1/party/delegates` | `CRUD` | Create/Manage accounts for their street delegates. |
| **Voter Database** | `/api/v1/party/voters` | `GET` | Access the voter list (filtered by zones where they run). |
| **Analytics** | `/api/v1/party/analytics/swings` | `GET` | "Where are we losing votes compared to 2018?" |

---

## 3. Seeder Overhaul Plan (Fixing Inconsistency)

Your current seeders are "disconnected". `ResultSeeder` picks random candidates who might not even be running in that zone. This creates "garbage data" that confuses the frontend.

### The "Simulation" Strategy
Instead of faking the *output* (Results), we must fake the *input* (Votes) and let the system generate the output.

#### Step 1: Strict Hierarchy Seeding
1.  **Create Election**: "Parliamentary 2026".
2.  **Create Geography**: Lebanon -> Beirut -> Beirut I.
3.  **Create Parties**: "Party A", "Party B".
4.  **Create Lists (Crucial)**:
    *   Create "List Alpha" in "Beirut I" -> Linked to "Party A".
    *   Create "List Beta" in "Beirut I" -> Linked to "Party B".
5.  **Create Candidates (Crucial)**:
    *   Create "Candidate John" -> Assign to "List Alpha".
    *   *Constraint*: John MUST be linked to "Beirut I" (or a district within it).

#### Step 2: The "Virtual Voter" (Replacing ResultSeeder)
Do not use `ResultSeeder`. Create a `VoteSimulationSeeder`:
1.  Fetch all `PollingStations` in "Beirut I".
2.  For each station:
    *   Create a `VoteBatch`.
    *   Create a `CountRecord`.
    *   **Logic**:
        *   Randomly decide: List Alpha gets 60% of votes, List Beta gets 40%.
        *   Distribute preferential votes among candidates of those lists.
    *   Save to `count_list_total` and `count_candidate_total`.

#### Step 3: Run the Calculator
Call `ResultsService->calculateResults('Beirut I')` at the end of the seeder.
*   **Result**: The `result` table is now populated with **mathematically correct** data that matches the lists and candidates perfectly.

### Action Items for You
1.  **Delete** `ResultSeeder.php`.
2.  **Create** `VoteSimulationSeeder.php` that generates `CountRecords`.
3.  **Update** `User` table to include `party_id` for Party Managers.
4.  **Implement** the `PartyContext` logic for the portal.
