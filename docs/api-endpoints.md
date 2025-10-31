# API Endpoints (v1)

This file summarizes the REST API endpoints implemented in the backend, the authentication/role requirements, and short example payloads. All endpoints are prefixed with `/v1`.

## Authentication
- POST `/v1/auth/register` — register a new user
- POST `/v1/auth/login` — obtain Sanctum token
- GET `/v1/auth/me` — (auth) get current user
- POST `/v1/auth/logout` — (auth) logout

Roles used:
- `Election Manager` — used for many protected actions (create/update/delete registrations, approve campaign materials, manage events, etc.)
- `Admin` — treated as managerial (same privileges as Election Manager in policies)
- `Party Manager`, `Party Delegate` — used for party-specific endpoints (voter sentiment endpoints)

## Campaign

- GET `/v1/campaign-materials` — (auth) list materials (paginated)
- POST `/v1/campaign-materials` — (auth) create material
  - body: { election_id, subject_type, subject_id, type, url_or_hash }
- GET `/v1/campaign-materials/{id}` — (auth) show material
- PUT `/v1/campaign-materials/{id}` — (auth, approve requires Manager/Admin) update material
  - to approve: `{ approved: true }` — requires role `Election Manager` or `Admin`
- DELETE `/v1/campaign-materials/{id}` — (auth, Manager/Admin)

- GET `/v1/campaign-events` — (auth) list events
- POST `/v1/campaign-events` — (auth) create event
  - body: { election_id, subject_type, subject_id, title, start_time, end_time, location }
  - Note: controller maps API fields -> DB columns (title -> name, start_time -> start_ts, end_time -> end_ts, location -> venue)
- GET `/v1/campaign-events/{id}` — (auth) show event
- PUT `/v1/campaign-events/{id}` — (auth, Manager/Admin required to update)
- DELETE `/v1/campaign-events/{id}` — (auth, Manager/Admin)

- GET `/v1/donations` — list donations
- GET `/v1/donations/{id}` — show donation
- POST `/v1/donations` — (auth, Manager/Admin) create donation
- DELETE `/v1/donations/{id}` — (auth, Manager/Admin) delete donation

## Registration

- GET `/v1/registrations` — list registrations (public)
- GET `/v1/registrations/{id}` — show registration (public)
- POST `/v1/registrations` — (auth, `Election Manager`|`Admin`) create registration
  - body: { election_id, voter_id, station_id, sequence_no? }
- PUT `/v1/registrations/{id}` — (auth, Manager/Admin) update registration
- DELETE `/v1/registrations/{id}` — (auth, Manager/Admin) delete registration

## Voters, Candidates, Lists, Polling, Staff, Eligibility, Accreditation

The API contains additional resources implemented earlier in the project. They follow the same pattern:
- GET list (public)
- GET single (public)
- POST/PUT/DELETE protected by `auth:sanctum` and role checks (typically `Election Manager`|`Admin`)

Examples

Create a campaign material (authenticated):

{
  "election_id": "<election_id>",
  "subject_type": "Candidate",
  "subject_id": "<candidate_id>",
  "type": "Poster",
  "url_or_hash": "https://example.com/abc.jpg"
}

Create a registration (manager role):

{
  "election_id": "<election_id>",
  "voter_id": "<voter_id>",
  "station_id": "<station_id>"
}

Notes and next steps
- The `campaign_event` controller maps API field names to DB column names to avoid changing historical migrations. If you prefer to rename DB columns to API-friendly names, I can implement safe migrations to do so.
- I can generate a machine-readable OpenAPI spec next if you want SDK generation or Swagger UI.
# API Endpoints (generated)

This file lists the main API endpoints currently implemented in the application (based on `routes/api.php`).

Base path: `/api/v1`

Authentication

- POST /v1/auth/register — AuthController@register — public
- POST /v1/auth/login — AuthController@login — public
- POST /v1/auth/logout — AuthController@logout — auth:sanctum
- GET  /v1/auth/me — AuthController@me — auth:sanctum

Elections

- GET    /v1/elections — ElectionController@index — public
- GET    /v1/elections/{id} — ElectionController@show — public
- POST   /v1/elections — ElectionController@store — auth:sanctum, policy:manage
- PUT    /v1/elections/{id} — ElectionController@update — auth:sanctum, policy:manage
- DELETE /v1/elections/{id} — ElectionController@destroy — auth:sanctum, policy:manage

Party (Makina) endpoints

- GET  /v1/party — App\Http\Controllers\API\V1\Party\VoterSentimentController@index — auth:sanctum
- POST /v1/party/voters/{voter}/opinions — App\Http\Controllers\API\V1\Party\VoterSentimentController@store — auth:sanctum, policy:VoterOpinionPolicy@create

Notes

- The `policy:manage` entries indicate that a policy (`ElectionPolicy`) is used to authorize the action.
- Party endpoints are protected by Sanctum auth; additional role/permission checks should be implemented (recommended: `role:Party Manager|Party Delegate`).
