# LEMS API Operations Reference

Complete reference of all POST, PUT, PATCH, and DELETE operations available in the Lebanese Election Management System API.

---

## Table of Contents

1. [Authentication Operations](#authentication-operations)
2. [Commission Portal Operations](#commission-portal-operations)
3. [Election Management Operations](#election-management-operations)
4. [Voter Management Operations](#voter-management-operations)
5. [Candidate Management Operations](#candidate-management-operations)
6. [Party Portal Operations](#party-portal-operations)
7. [Geography Management Operations](#geography-management-operations)
8. [Polling Management Operations](#polling-management-operations)
9. [Staff Management Operations](#staff-management-operations)
10. [Results Management Operations](#results-management-operations)
11. [Campaign Operations](#campaign-operations)
12. [Finance Operations](#finance-operations)
13. [Count & Vote Operations](#count--vote-operations)
14. [Observer Operations](#observer-operations)
15. [Complaint Management Operations](#complaint-management-operations)
16. [Media & Survey Operations](#media--survey-operations)
17. [Debate Operations](#debate-operations)
18. [Notification Operations](#notification-operations)

---

## Authentication Operations

### Register New User
```http
POST /api/v1/auth/register
Content-Type: application/json

{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "SecurePassword123!",
  "password_confirmation": "SecurePassword123!",
  "phone_number": "+96170123456"
}
```
**Access:** Public  
**Returns:** Token + User data with VOTER role

### Login
```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```
**Access:** Public  
**Returns:** Token + User data with roles

### Logout
```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```
**Access:** Authenticated users  
**Returns:** Success message

---

## Commission Portal Operations

**Required Roles:** `SUPER_ADMIN` or `ELECTORAL_COMMISSION`

### User Management

#### Create User
```http
POST /api/v1/admin/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "username": "john_doe",
  "email": "john@lems.gov.lb",
  "password": "SecurePass123!",
  "first_name_en": "John",
  "last_name_en": "Doe",
  "first_name_ar": "جون",
  "last_name_ar": "دو",
  "phone": "+96170123456",
  "roles": ["ELECTION_MANAGER"]
}
```
**Returns:** Created user with assigned roles

#### Update User
```http
PUT /api/v1/admin/users/{user_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "first_name_en": "John",
  "last_name_en": "Smith",
  "email": "john.smith@lems.gov.lb",
  "phone": "+96170999999",
  "status": "Active"
}
```
**Returns:** Updated user data

#### Delete User
```http
DELETE /api/v1/admin/users/{user_id}
Authorization: Bearer {token}
```
**Returns:** Success message

#### Assign Roles to User
```http
POST /api/v1/admin/users/{user_id}/roles
Authorization: Bearer {token}
Content-Type: application/json

{
  "roles": ["ELECTION_MANAGER", "DATA_ANALYST"]
}
```
**Returns:** User with updated roles

#### Remove Role from User
```http
DELETE /api/v1/admin/users/{user_id}/roles/{role_code}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Election Management Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Election
```http
POST /api/v1/elections
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Parliamentary Elections 2026",
  "type": "Parliamentary",
  "scheduled_date": "2026-05-15",
  "registration_deadline": "2026-03-01",
  "description": "Lebanese Parliamentary Elections"
}
```
**Returns:** Created election data

### Update Election
```http
PUT /api/v1/elections/{election_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Election Name",
  "status": "Active",
  "scheduled_date": "2026-05-20"
}
```
**Returns:** Updated election data

### Delete Election
```http
DELETE /api/v1/elections/{election_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Voter Management Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Voter
```http
POST /api/v1/voters
Authorization: Bearer {token}
Content-Type: application/json

{
  "national_id": "12345678901234",
  "first_name": "Ahmad",
  "father_name": "Hassan",
  "last_name": "Ali",
  "mother_name": "Fatima",
  "date_of_birth": "1990-05-15",
  "place_of_birth": "Beirut",
  "gender": "Male",
  "civil_status": "Single",
  "religion": "Muslim",
  "sect": "Sunni",
  "address": "Beirut, Hamra Street",
  "phone": "+96170123456",
  "email": "ahmad@example.com",
  "registration_location": "Beirut Central"
}
```
**Returns:** Created voter data

### Update Voter
```http
PUT /api/v1/voters/{voter_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "address": "New Address",
  "phone": "+96170999999",
  "email": "newemail@example.com"
}
```
**Returns:** Updated voter data

### Delete Voter
```http
DELETE /api/v1/voters/{voter_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Candidate Management Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Candidate
```http
POST /api/v1/candidates
Authorization: Bearer {token}
Content-Type: application/json

{
  "election_id": "uuid",
  "first_name": "Kamal",
  "middle_name": "Ahmad",
  "last_name": "Hassan",
  "date_of_birth": "1975-03-10",
  "gender": "Male",
  "religion": "Muslim",
  "sect": "Shia",
  "party_id": "uuid",
  "electoral_zone_id": "uuid",
  "biography": "Experienced politician...",
  "education": "PhD in Political Science",
  "profession": "Lawyer",
  "status": "Approved"
}
```
**Returns:** Created candidate data

### Update Candidate
```http
PUT /api/v1/candidates/{candidate_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "Approved",
  "biography": "Updated biography",
  "campaign_website": "https://example.com"
}
```
**Returns:** Updated candidate data

### Delete Candidate
```http
DELETE /api/v1/candidates/{candidate_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Party Portal Operations

**Required Roles:** `PARTY_MANAGER` or `PARTY_DELEGATE`

### Record Voter Opinion/Sentiment
```http
POST /api/v1/party/voters/{voter_id}/opinions
Authorization: Bearer {token}
Content-Type: application/json

{
  "sentiment": "Positive",
  "notes": "Strong supporter",
  "follow_up_required": true,
  "follow_up_date": "2025-12-01",
  "contact_method": "Phone",
  "recorded_by_delegate_id": "uuid"
}
```
**Returns:** Created opinion record

---

## Geography Management Operations

**Required Roles:** Authenticated users (typically `SUPER_ADMIN` or `ELECTORAL_COMMISSION`)

### Create Governorate
```http
POST /api/v1/governorates
Authorization: Bearer {token}
Content-Type: application/json

{
  "name_en": "Beirut",
  "name_ar": "بيروت",
  "code": "BEI"
}
```
**Returns:** Created governorate

### Update Governorate
```http
PUT /api/v1/governorates/{governorate_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name_en": "Beirut Updated",
  "code": "BEI"
}
```
**Returns:** Updated governorate

### Delete Governorate
```http
DELETE /api/v1/governorates/{governorate_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create District
```http
POST /api/v1/districts
Authorization: Bearer {token}
Content-Type: application/json

{
  "governorate_id": "uuid",
  "name_en": "Achrafieh",
  "name_ar": "الأشرفية",
  "code": "ACH"
}
```
**Returns:** Created district

### Update District
```http
PUT /api/v1/districts/{district_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name_en": "Achrafieh Updated"
}
```
**Returns:** Updated district

### Delete District
```http
DELETE /api/v1/districts/{district_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Electoral Zone
```http
POST /api/v1/electoral-zones
Authorization: Bearer {token}
Content-Type: application/json

{
  "name_en": "Beirut I",
  "name_ar": "بيروت الأولى",
  "election_id": "uuid",
  "total_seats": 11
}
```
**Returns:** Created electoral zone

### Update Electoral Zone
```http
PUT /api/v1/electoral-zones/{zone_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "total_seats": 12
}
```
**Returns:** Updated electoral zone

### Delete Electoral Zone
```http
DELETE /api/v1/electoral-zones/{zone_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Assign Community Seats to Zone
```http
POST /api/v1/electoral-zones/{zone_id}/community-seats
Authorization: Bearer {token}
Content-Type: application/json

{
  "community_seats": [
    {"community": "Maronite", "seats": 5},
    {"community": "Sunni", "seats": 3},
    {"community": "Shia", "seats": 3}
  ]
}
```
**Returns:** Created community seat assignments

### Create Community Seat
```http
POST /api/v1/community-seats
Authorization: Bearer {token}
Content-Type: application/json

{
  "zone_id": "uuid",
  "community": "Maronite",
  "seats": 5
}
```
**Returns:** Created community seat

### Update Community Seat
```http
PUT /api/v1/community-seats/{seat_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "seats": 6
}
```
**Returns:** Updated community seat

### Delete Community Seat
```http
DELETE /api/v1/community-seats/{seat_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Polling Management Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Polling Center
```http
POST /api/v1/centers
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Beirut Central School",
  "address": "Hamra Street, Beirut",
  "district_id": "uuid",
  "capacity": 500,
  "accessibility_features": "Wheelchair accessible, ground floor",
  "contact_person": "John Doe",
  "phone": "+96170123456"
}
```
**Returns:** Created polling center

### Update Polling Center
```http
PUT /api/v1/centers/{center_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "capacity": 600,
  "contact_person": "Jane Smith"
}
```
**Returns:** Updated polling center

### Delete Polling Center
```http
DELETE /api/v1/centers/{center_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Polling Station
```http
POST /api/v1/stations
Authorization: Bearer {token}
Content-Type: application/json

{
  "polling_center_id": "uuid",
  "station_number": "1",
  "capacity": 100,
  "assigned_voters_count": 95
}
```
**Returns:** Created polling station

### Update Polling Station
```http
PUT /api/v1/stations/{station_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "capacity": 120,
  "assigned_voters_count": 100
}
```
**Returns:** Updated polling station

### Delete Polling Station
```http
DELETE /api/v1/stations/{station_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Staff Management Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Staff Member
```http
POST /api/v1/staff
Authorization: Bearer {token}
Content-Type: application/json

{
  "first_name": "Hassan",
  "last_name": "Ali",
  "national_id": "12345678901234",
  "role": "Poll Observer",
  "phone": "+96170123456",
  "email": "hassan@election.gov.lb",
  "training_completed": true,
  "availability": "Full-time"
}
```
**Returns:** Created staff member

### Update Staff Member
```http
PUT /api/v1/staff/{staff_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "role": "Senior Poll Observer",
  "training_completed": true
}
```
**Returns:** Updated staff member

### Delete Staff Member
```http
DELETE /api/v1/staff/{staff_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Staff Assignment
```http
POST /api/v1/assignments
Authorization: Bearer {token}
Content-Type: application/json

{
  "staff_id": "uuid",
  "polling_station_id": "uuid",
  "election_id": "uuid",
  "role": "Poll Observer",
  "shift_start": "2026-05-15 07:00:00",
  "shift_end": "2026-05-15 19:00:00"
}
```
**Returns:** Created staff assignment

### Update Staff Assignment
```http
PUT /api/v1/assignments/{assignment_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "shift_start": "2026-05-15 06:00:00",
  "shift_end": "2026-05-15 20:00:00"
}
```
**Returns:** Updated staff assignment

### Delete Staff Assignment
```http
DELETE /api/v1/assignments/{assignment_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Results Management Operations

**Required Roles:** `SUPER_ADMIN` or `ELECTORAL_COMMISSION`

### Calculate Results
```http
POST /api/v1/results/calculate
Authorization: Bearer {token}
Content-Type: application/json

{
  "election_id": "uuid"
}
```
**Access:** Rate limited  
**Returns:** Calculated results summary

### Publish Results
```http
POST /api/v1/results/publish
Authorization: Bearer {token}
Content-Type: application/json

{
  "election_id": "uuid"
}
```
**Returns:** Publication confirmation

---

## Campaign Operations

**Required Roles:** Authenticated users

### Create Campaign Material
```http
POST /api/v1/campaign-materials
Authorization: Bearer {token}
Content-Type: application/json

{
  "candidate_id": "uuid",
  "type": "Poster",
  "title": "Vote for Change",
  "description": "Campaign poster for parliamentary elections",
  "content_url": "https://example.com/poster.jpg",
  "approval_status": "Pending",
  "created_date": "2025-11-20"
}
```
**Returns:** Created campaign material

### Update Campaign Material
```http
PUT /api/v1/campaign-materials/{material_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "approval_status": "Approved"
}
```
**Returns:** Updated campaign material

### Delete Campaign Material
```http
DELETE /api/v1/campaign-materials/{material_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Campaign Event
```http
POST /api/v1/campaign-events
Authorization: Bearer {token}
Content-Type: application/json

{
  "candidate_id": "uuid",
  "event_type": "Rally",
  "title": "Campaign Rally in Beirut",
  "description": "Public gathering to discuss platform",
  "location": "Martyrs' Square, Beirut",
  "event_date": "2025-12-15 18:00:00",
  "expected_attendees": 500
}
```
**Returns:** Created campaign event

### Update Campaign Event
```http
PUT /api/v1/campaign-events/{event_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "event_date": "2025-12-16 18:00:00",
  "expected_attendees": 700
}
```
**Returns:** Updated campaign event

### Delete Campaign Event
```http
DELETE /api/v1/campaign-events/{event_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Finance Operations

**Required Roles:** Authenticated users

### Create Donor
```http
POST /api/v1/donors
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "John Donor",
  "type": "Individual",
  "national_id": "12345678901234",
  "contact_info": "+96170123456",
  "email": "donor@example.com",
  "address": "Beirut, Lebanon"
}
```
**Returns:** Created donor

### Update Donor
```http
PUT /api/v1/donors/{donor_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "contact_info": "+96170999999",
  "email": "newemail@example.com"
}
```
**Returns:** Updated donor

### Delete Donor
```http
DELETE /api/v1/donors/{donor_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Donation
```http
POST /api/v1/donations
Authorization: Bearer {token}
Content-Type: application/json

{
  "donor_id": "uuid",
  "candidate_id": "uuid",
  "amount": 5000.00,
  "currency": "USD",
  "donation_date": "2025-11-20",
  "payment_method": "Bank Transfer",
  "is_in_kind": false,
  "notes": "Campaign contribution"
}
```
**Returns:** Created donation

### Update Donation
```http
PUT /api/v1/donations/{donation_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "amount": 6000.00,
  "notes": "Updated amount"
}
```
**Returns:** Updated donation

### Delete Donation
```http
DELETE /api/v1/donations/{donation_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Count & Vote Operations

**Required Roles:** Authenticated users

### Create Count Record
```http
POST /api/v1/counts
Authorization: Bearer {token}
Content-Type: application/json

{
  "election_id": "uuid",
  "polling_station_id": "uuid",
  "ballot_type": "Candidate",
  "total_votes_cast": 95,
  "valid_votes": 92,
  "invalid_votes": 3,
  "recorded_by_staff_id": "uuid",
  "verification_status": "Pending"
}
```
**Returns:** Created count record

### Batch Upload Counts
```http
POST /api/v1/counts/batch-upload
Authorization: Bearer {token}
Content-Type: application/json

{
  "counts": [
    {
      "polling_station_id": "uuid",
      "total_votes_cast": 95,
      "valid_votes": 92
    },
    {
      "polling_station_id": "uuid2",
      "total_votes_cast": 87,
      "valid_votes": 85
    }
  ]
}
```
**Returns:** Batch upload results

### Update Count Record
```http
PUT /api/v1/counts/{count_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "total_votes_cast": 96,
  "valid_votes": 93,
  "invalid_votes": 3
}
```
**Returns:** Updated count record

### Verify Count Record
```http
POST /api/v1/counts/{count_id}/verify
Authorization: Bearer {token}
Content-Type: application/json

{
  "verified_by_staff_id": "uuid",
  "verification_notes": "Count verified and accurate"
}
```
**Returns:** Verified count record

### Dispute Count Record
```http
POST /api/v1/counts/{count_id}/dispute
Authorization: Bearer {token}
Content-Type: application/json

{
  "disputed_by_staff_id": "uuid",
  "dispute_reason": "Discrepancy in ballot count",
  "disputed_field": "total_votes_cast"
}
```
**Returns:** Disputed count record

### Create Vote Batch
```http
POST /api/v1/vote-batches
Authorization: Bearer {token}
Content-Type: application/json

{
  "polling_station_id": "uuid",
  "election_id": "uuid",
  "batch_number": "001",
  "opened_at": "2026-05-15 07:00:00",
  "opened_by_staff_id": "uuid"
}
```
**Returns:** Created vote batch

### Close Vote Batch
```http
POST /api/v1/vote-batches/{batch_id}/close
Authorization: Bearer {token}
Content-Type: application/json

{
  "closed_by_staff_id": "uuid",
  "total_votes": 95
}
```
**Returns:** Closed vote batch

### Create Ballot
```http
POST /api/v1/ballots
Authorization: Bearer {token}
Content-Type: application/json

{
  "election_id": "uuid",
  "electoral_zone_id": "uuid",
  "ballot_type": "Candidate",
  "serial_number": "B2026001"
}
```
**Returns:** Created ballot

### Update Ballot
```http
PUT /api/v1/ballots/{ballot_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "Used"
}
```
**Returns:** Updated ballot

### Delete Ballot
```http
DELETE /api/v1/ballots/{ballot_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Vote
```http
POST /api/v1/votes
Authorization: Bearer {token}
Content-Type: application/json

{
  "vote_batch_id": "uuid",
  "ballot_id": "uuid",
  "candidate_id": "uuid",
  "list_id": "uuid",
  "preference_number": 1,
  "vote_type": "Candidate",
  "timestamp": "2026-05-15 10:30:00"
}
```
**Returns:** Created vote record

---

## Observer Operations

**Required Roles:** Varies by operation

### Create Observer Mission
```http
POST /api/v1/observers/missions
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

```json
{
  "name": "International Election Monitoring 2026",
  "organization": "UN Electoral Assistance",
  "start_date": "2026-05-01",
  "end_date": "2026-05-20",
  "mission_type": "International",
  "lead_observer": "John Smith",
  "contact_email": "observers@un.org"
}
```
**Returns:** Created observer mission

### Update Observer Mission
```http
PUT /api/v1/observers/missions/{mission_id}
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

```json
{
  "status": "Active",
  "lead_observer": "Jane Doe"
}
```
**Returns:** Updated observer mission

### Create Observer Accreditation
```http
POST /api/v1/observers/accreditations
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

```json
{
  "observer_mission_id": "uuid",
  "observer_name": "John Observer",
  "national_id": "12345678901234",
  "nationality": "American",
  "accreditation_number": "OBS2026001",
  "valid_from": "2026-05-01",
  "valid_until": "2026-05-20",
  "assigned_zones": ["zone_uuid_1", "zone_uuid_2"]
}
```
**Returns:** Created accreditation

### Submit Observer Report
```http
POST /api/v1/observers/reports
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `ELECTION_OBSERVER`, `ELECTORAL_COMMISSION`, or `SUPER_ADMIN`

```json
{
  "observer_accreditation_id": "uuid",
  "polling_station_id": "uuid",
  "report_date": "2026-05-15",
  "report_time": "10:30:00",
  "observation_type": "Polling Process",
  "findings": "Smooth voting process, no irregularities observed",
  "issues_noted": [],
  "severity": "None",
  "recommendations": "Continue current procedures"
}
```
**Returns:** Created observer report

---

## Complaint Management Operations

**Required Roles:** Varies by operation

### File Complaint
```http
POST /api/v1/complaints
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** Any authenticated user

```json
{
  "complainant_name": "Ahmad Hassan",
  "complainant_contact": "+96170123456",
  "election_id": "uuid",
  "complaint_type": "Irregularity",
  "polling_station_id": "uuid",
  "description": "Observed unauthorized personnel in polling area",
  "incident_date": "2026-05-15",
  "incident_time": "10:00:00",
  "evidence": "Photo evidence attached",
  "priority": "High"
}
```
**Returns:** Created complaint

### Update Complaint Status
```http
PUT /api/v1/complaints/{complaint_id}/status
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

```json
{
  "status": "Under Investigation",
  "notes": "Investigation team assigned"
}
```
**Returns:** Updated complaint

### Adjudicate Complaint
```http
POST /api/v1/complaints/{complaint_id}/adjudicate
Authorization: Bearer {token}
Content-Type: application/json
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

```json
{
  "decision": "Upheld",
  "adjudicator_notes": "Complaint validated, corrective action taken",
  "remedial_action": "Staff member removed from station",
  "adjudication_date": "2026-05-16"
}
```
**Returns:** Adjudication result

### Delete Complaint
```http
DELETE /api/v1/complaints/{complaint_id}
Authorization: Bearer {token}
```
**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`  
**Returns:** Success message

---

## Media & Survey Operations

**Required Roles:** Authenticated users

### Create Media Report
```http
POST /api/v1/media/reports
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Election Campaign Coverage",
  "source": "National TV",
  "report_date": "2025-11-20",
  "report_type": "TV Coverage",
  "content": "Analysis of campaign activities",
  "url": "https://example.com/report",
  "candidates_mentioned": ["uuid1", "uuid2"],
  "sentiment": "Neutral"
}
```
**Returns:** Created media report

### Update Media Report
```http
PUT /api/v1/media/reports/{report_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "sentiment": "Positive"
}
```
**Returns:** Updated media report

### Delete Media Report
```http
DELETE /api/v1/media/reports/{report_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Media Tag
```http
POST /api/v1/media/tags
Authorization: Bearer {token}
Content-Type: application/json

{
  "tag_name": "Campaign2026",
  "category": "Election"
}
```
**Returns:** Created tag

### Update Media Tag
```http
PUT /api/v1/media/tags/{tag_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "tag_name": "UpdatedTag"
}
```
**Returns:** Updated tag

### Delete Media Tag
```http
DELETE /api/v1/media/tags/{tag_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Survey
```http
POST /api/v1/surveys
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Pre-Election Opinion Poll",
  "description": "Survey of voter intentions",
  "start_date": "2025-12-01",
  "end_date": "2025-12-15",
  "sample_size": 1000,
  "methodology": "Random sampling",
  "conducted_by": "Research Institute"
}
```
**Returns:** Created survey

### Update Survey
```http
PUT /api/v1/surveys/{survey_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "sample_size": 1200
}
```
**Returns:** Updated survey

### Delete Survey
```http
DELETE /api/v1/surveys/{survey_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Create Survey Result
```http
POST /api/v1/surveys/{survey_id}/results
Authorization: Bearer {token}
Content-Type: application/json

{
  "candidate_id": "uuid",
  "percentage": 35.5,
  "response_count": 355,
  "demographic": "All respondents"
}
```
**Returns:** Created survey result

### Update Survey Result
```http
PUT /api/v1/surveys/{survey_id}/results/{result_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "percentage": 36.2,
  "response_count": 362
}
```
**Returns:** Updated survey result

### Delete Survey Result
```http
DELETE /api/v1/surveys/{survey_id}/results/{result_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Debate Operations

**Required Roles:** Authenticated users

### Create Debate
```http
POST /api/v1/debates
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Parliamentary Candidates Debate",
  "description": "Live debate on economic policies",
  "scheduled_date": "2026-04-20 20:00:00",
  "location": "National TV Studio",
  "moderator": "Famous Journalist",
  "format": "Panel discussion",
  "duration_minutes": 120,
  "broadcast_channel": "National TV"
}
```
**Returns:** Created debate

### Update Debate
```http
PUT /api/v1/debates/{debate_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "scheduled_date": "2026-04-21 20:00:00"
}
```
**Returns:** Updated debate

### Delete Debate
```http
DELETE /api/v1/debates/{debate_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Add Debate Participant
```http
POST /api/v1/debates/{debate_id}/participants
Authorization: Bearer {token}
Content-Type: application/json

{
  "candidate_id": "uuid",
  "invitation_status": "Invited"
}
```
**Returns:** Added participant

### Confirm Debate Participant
```http
POST /api/v1/debates/{debate_id}/participants/{candidate_id}/confirm
Authorization: Bearer {token}
Content-Type: application/json

{
  "confirmation_status": "Confirmed"
}
```
**Returns:** Confirmed participant

### Remove Debate Participant
```http
DELETE /api/v1/debates/{debate_id}/participants/{candidate_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Notification Operations

**Required Roles:** Authenticated users

### Create Notification
```http
POST /api/v1/notifications
Authorization: Bearer {token}
Content-Type: application/json

{
  "recipient_id": "uuid",
  "type": "Election Reminder",
  "title": "Election Day Reminder",
  "message": "Tomorrow is election day. Don't forget to vote!",
  "priority": "High",
  "scheduled_send_time": "2026-05-14 18:00:00"
}
```
**Returns:** Created notification

### Update Notification
```http
PUT /api/v1/notifications/{notification_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "scheduled_send_time": "2026-05-14 19:00:00"
}
```
**Returns:** Updated notification

### Delete Notification
```http
DELETE /api/v1/notifications/{notification_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Send Notification
```http
POST /api/v1/notifications/{notification_id}/send
Authorization: Bearer {token}
```
**Returns:** Send confirmation

### Mark Notification as Read
```http
POST /api/v1/notifications/{notification_id}/read
Authorization: Bearer {token}
```
**Returns:** Read confirmation

---

## Registration Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Registration
```http
POST /api/v1/registrations
Authorization: Bearer {token}
Content-Type: application/json

{
  "voter_id": "uuid",
  "election_id": "uuid",
  "polling_station_id": "uuid",
  "registration_date": "2025-11-20",
  "status": "Active"
}
```
**Returns:** Created registration

### Update Registration
```http
PUT /api/v1/registrations/{registration_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "polling_station_id": "new_uuid",
  "status": "Updated"
}
```
**Returns:** Updated registration

### Delete Registration
```http
DELETE /api/v1/registrations/{registration_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Voting Eligibility Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Eligibility Record
```http
POST /api/v1/eligibility
Authorization: Bearer {token}
Content-Type: application/json

{
  "voter_id": "uuid",
  "election_id": "uuid",
  "is_eligible": true,
  "eligibility_reason": "Meets all requirements",
  "verification_date": "2025-11-20"
}
```
**Returns:** Created eligibility record

### Update Eligibility Record
```http
PUT /api/v1/eligibility/{eligibility_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "is_eligible": false,
  "eligibility_reason": "Address verification failed"
}
```
**Returns:** Updated eligibility record

### Delete Eligibility Record
```http
DELETE /api/v1/eligibility/{eligibility_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Delegate Accreditation Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create Delegate Accreditation
```http
POST /api/v1/accreditations
Authorization: Bearer {token}
Content-Type: application/json

{
  "party_id": "uuid",
  "delegate_name": "Party Delegate Name",
  "national_id": "12345678901234",
  "role": "Party Observer",
  "polling_station_id": "uuid",
  "election_id": "uuid",
  "accreditation_number": "ACC2026001",
  "valid_from": "2026-05-15",
  "valid_until": "2026-05-15"
}
```
**Returns:** Created accreditation

### Update Delegate Accreditation
```http
PUT /api/v1/accreditations/{accreditation_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "Active",
  "polling_station_id": "new_uuid"
}
```
**Returns:** Updated accreditation

### Delete Delegate Accreditation
```http
DELETE /api/v1/accreditations/{accreditation_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## List Entity Operations

**Required Roles:** `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, or `ELECTION_MANAGER`

### Create List
```http
POST /api/v1/lists
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Progressive Reform List",
  "election_id": "uuid",
  "electoral_zone_id": "uuid",
  "party_id": "uuid",
  "list_number": "1",
  "color": "#FF0000",
  "logo_url": "https://example.com/logo.png"
}
```
**Returns:** Created list

### Update List
```http
PUT /api/v1/lists/{list_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated List Name",
  "color": "#0000FF"
}
```
**Returns:** Updated list

### Delete List
```http
DELETE /api/v1/lists/{list_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Party Operations

**Required Roles:** Authenticated users

### Create Party
```http
POST /api/v1/parties
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Progressive Party",
  "abbreviation": "PP",
  "founding_date": "2020-01-15",
  "ideology": "Progressive",
  "leader": "Party Leader Name",
  "headquarters": "Beirut",
  "website": "https://progressiveparty.lb",
  "logo_url": "https://example.com/logo.png"
}
```
**Returns:** Created party

### Update Party
```http
PUT /api/v1/parties/{party_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "leader": "New Leader Name",
  "website": "https://newwebsite.lb"
}
```
**Returns:** Updated party

### Delete Party
```http
DELETE /api/v1/parties/{party_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Alliance Operations

**Required Roles:** Authenticated users

### Create Alliance
```http
POST /api/v1/alliances
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "National Unity Alliance",
  "formation_date": "2025-10-01",
  "election_id": "uuid",
  "description": "Alliance of progressive parties"
}
```
**Returns:** Created alliance

### Update Alliance
```http
PUT /api/v1/alliances/{alliance_id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Alliance Name"
}
```
**Returns:** Updated alliance

### Delete Alliance
```http
DELETE /api/v1/alliances/{alliance_id}
Authorization: Bearer {token}
```
**Returns:** Success message

### Add Party to Alliance
```http
POST /api/v1/alliances/{alliance_id}/parties
Authorization: Bearer {token}
Content-Type: application/json

{
  "party_id": "uuid",
  "role": "Member"
}
```
**Returns:** Success message

### Remove Party from Alliance
```http
DELETE /api/v1/alliances/{alliance_id}/parties/{party_id}
Authorization: Bearer {token}
```
**Returns:** Success message

---

## Summary by Role

### SUPER_ADMIN / ELECTORAL_COMMISSION
Can perform ALL operations in the system including:
- User management (create, update, delete, role assignment)
- Election management (create, update, delete)
- Voter management (create, update, delete)
- Candidate management (create, update, delete)
- Results calculation and publishing
- System administration
- All resource management

### ELECTION_MANAGER
Can perform operations related to:
- Election data management
- Voter management
- Candidate management
- Registration management
- Polling center/station management
- Staff management
- Complaint management

### PARTY_MANAGER / PARTY_DELEGATE
Can perform operations related to:
- Voter sentiment tracking
- Campaign management
- Party dashboard analytics

### ELECTION_OBSERVER
Can perform operations related to:
- Observer report submission

### CANDIDATE
Can perform operations related to:
- Own profile management
- Campaign materials
- Campaign events

### VOTER
Can perform operations related to:
- Complaint filing
- Voter profile viewing

---

## Rate Limiting

Some critical endpoints are rate-limited:
- `POST /api/v1/results/calculate` - Rate limited to prevent abuse

---

## Authentication Required

All POST, PUT, PATCH, and DELETE operations require authentication via Bearer token:
```
Authorization: Bearer {your_token_here}
```

Get your token from the login endpoint:
```http
POST /api/v1/auth/login
```

---

## Error Responses

All operations return standard error responses:

**401 Unauthorized:**
```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

**403 Forbidden:**
```json
{
  "success": false,
  "message": "You do not have permission to perform this action"
}
```

**422 Validation Error:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

---

## Complete Endpoint Count

**Total POST Operations:** 80+  
**Total PUT/PATCH Operations:** 60+  
**Total DELETE Operations:** 50+

**Grand Total:** 190+ write operations available across the system

---

## Testing Recommendations

1. Test with Postman or Thunder Client
2. Start with authentication to get token
3. Test role-based access control
4. Verify validation rules
5. Test error handling
6. Check cascade deletions

---

## Next Steps

1. Review operations for your specific role
2. Test endpoints in your development environment
3. Implement frontend forms for data entry
4. Add proper validation and error handling
5. Implement audit logging for sensitive operations
6. Add confirmation dialogs for delete operations

---

For detailed request/response formats and additional parameters, refer to the API documentation or OpenAPI/Swagger documentation if available.
