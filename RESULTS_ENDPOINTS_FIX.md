# Results Endpoints - Complete Reference

## 🔴 CRITICAL FIX REQUIRED

### **Your Error:**
```
GET http://127.0.0.1:8000/api/v1/results/election/5df5913d-8634-4172-9585-11e8705dd8dd 404 (Not Found)
```

### **Problem:**
Frontend is calling: `GET /api/v1/results/election/{electionId}` ❌  
Correct endpoint is: `GET /api/v1/results/elections/{electionId}` ✅  

**Difference:** `election` (singular) vs **`elections`** (plural)

### **Fix Location:**
File: `commissionService.ts` (line 458 - `getElectionResults` function)

**Change from:**
```typescript
GET /results/election/${electionId}
```

**Change to:**
```typescript
GET /results/elections/${electionId}
```

---

## 📋 Complete Results API Reference

### **1. Public Endpoints (No Authentication)**

#### Get Election Results
```http
GET /api/v1/results/elections/{electionId}
```
**Description:** Retrieve complete results for a specific election  
**Parameters:**
- `electionId` (UUID, required) - Election identifier

**Response Example:**
```json
{
  "success": true,
  "data": {
    "election": {
      "election_id": "uuid",
      "election_name": "Parliamentary Elections 2024",
      "election_type": "PARLIAMENTARY"
    },
    "results": [
      {
        "zone": "Beirut I",
        "total_votes": 125000,
        "lists": [...]
      }
    ]
  }
}
```

---

#### Get Zone Results
```http
GET /api/v1/results/zones/{zoneId}
```
**Description:** Retrieve results for a specific electoral zone  
**Parameters:**
- `zoneId` (UUID, required) - Electoral zone identifier
- `election_id` (UUID, optional query param) - Filter by election

**Response Example:**
```json
{
  "success": true,
  "data": {
    "zone": {
      "zone_id": "uuid",
      "zone_name": "Beirut I",
      "total_seats": 8
    },
    "results": {
      "total_votes": 125000,
      "winning_lists": [...],
      "seat_distribution": [...]
    }
  }
}
```

---

#### Get Candidate Results
```http
GET /api/v1/results/candidates/{candidateId}
```
**Description:** Retrieve results for a specific candidate  
**Parameters:**
- `candidateId` (UUID, required) - Candidate identifier

**Response Example:**
```json
{
  "success": true,
  "data": {
    "candidate": {
      "candidate_id": "uuid",
      "candidate_name": "John Doe",
      "list_name": "Progressive List"
    },
    "results": {
      "total_preferential_votes": 8500,
      "zones": [...]
    }
  }
}
```

---

### **2. Protected Endpoints (ELECTORAL_COMMISSION | SUPER_ADMIN)**

#### Calculate Results
```http
POST /api/v1/results/calculate
```
**Authentication:** Required (Sanctum)  
**Roles:** ELECTORAL_COMMISSION, SUPER_ADMIN  
**Description:** Calculate results using Lebanese proportional representation system

**Request Body:**
```json
{
  "election_id": "550e8400-e29b-41d4-a716-446655440000",
  "electoral_zone_id": "660e8400-e29b-41d4-a716-446655440000"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Results calculated successfully",
  "data": {
    "zone": "Beirut I",
    "total_votes": 125000,
    "seat_distribution": [
      {
        "list_name": "Progressive List",
        "seats_won": 4,
        "winning_candidates": [...]
      }
    ]
  }
}
```

**Rate Limiting:** `throttle:results` middleware applied

---

#### Publish Results
```http
POST /api/v1/results/publish
```
**Authentication:** Required (Sanctum)  
**Roles:** ELECTORAL_COMMISSION, SUPER_ADMIN  
**Description:** Publish calculated results (make them official)

**Request Body:**
```json
{
  "election_id": "550e8400-e29b-41d4-a716-446655440000",
  "electoral_zone_id": "660e8400-e29b-41d4-a716-446655440000"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Results published successfully",
  "data": {
    "published_at": "2024-11-22T10:30:00Z",
    "zone": "Beirut I"
  }
}
```

---

### **3. Report Endpoints (ELECTORAL_COMMISSION | ELECTION_MANAGER | SUPER_ADMIN)**

#### Get Summary Report
```http
GET /api/v1/results/reports/summary/{electionId}
```
**Authentication:** Required (Sanctum)  
**Roles:** ELECTORAL_COMMISSION, ELECTION_MANAGER, SUPER_ADMIN  
**Description:** Generate summary report for election

**Response Example:**
```json
{
  "success": true,
  "data": {
    "election": {
      "election_id": "uuid",
      "election_name": "Parliamentary Elections 2024"
    },
    "summary": {
      "total_voters": 500000,
      "total_votes_cast": 375000,
      "turnout_percentage": 75.0,
      "zones": [
        {
          "zone_name": "Beirut I",
          "votes_cast": 125000,
          "seats_allocated": 8
        }
      ]
    }
  }
}
```

---

#### Get Detailed Report
```http
GET /api/v1/results/reports/detailed/{electionId}
```
**Authentication:** Required (Sanctum)  
**Roles:** ELECTORAL_COMMISSION, ELECTION_MANAGER, SUPER_ADMIN  
**Description:** Generate detailed report with all breakdowns

**Response Example:**
```json
{
  "success": true,
  "data": {
    "election": {
      "election_id": "uuid",
      "election_name": "Parliamentary Elections 2024"
    },
    "detailed_results": {
      "by_zone": [...],
      "by_list": [...],
      "by_candidate": [...],
      "by_seat_type": [...]
    },
    "statistics": {
      "total_votes": 375000,
      "invalid_votes": 5000,
      "blank_votes": 3000
    }
  }
}
```

---

### **4. Survey Results Endpoints (Different Context)**

#### Get Survey Results
```http
GET /api/v1/surveys/{surveyId}/results
```
**Description:** Retrieve results for voter opinion surveys

---

#### Create Survey Result
```http
POST /api/v1/surveys/{surveyId}/results
```
**Description:** Submit survey result entry

---

#### Update Survey Result
```http
PUT /api/v1/surveys/{surveyId}/results/{resultId}
```
**Description:** Update existing survey result

---

#### Delete Survey Result
```http
DELETE /api/v1/surveys/{surveyId}/results/{resultId}
```
**Description:** Remove survey result entry

---

## 🔍 Common Mistakes to Avoid

### ❌ Wrong Endpoints (Don't Use These):
1. `GET /api/v1/results/election/{id}` - Missing 's' in elections
2. `GET /api/v1/election/{id}/results` - Wrong structure
3. `GET /api/v1/result/elections/{id}` - Result should be plural
4. `POST /api/v1/calculate-results` - Wrong path structure

### ✅ Correct Endpoints (Use These):
1. `GET /api/v1/results/elections/{id}` - Correct
2. `POST /api/v1/results/calculate` - Correct
3. `POST /api/v1/results/publish` - Correct
4. `GET /api/v1/results/zones/{id}` - Correct

---

## 🚀 Quick Testing Commands

### Test Election Results (Public):
```bash
curl -X GET http://127.0.0.1:8000/api/v1/results/elections/5df5913d-8634-4172-9585-11e8705dd8dd
```

### Test Zone Results (Public):
```bash
curl -X GET http://127.0.0.1:8000/api/v1/results/zones/{zoneId}?election_id={electionId}
```

### Test Calculate Results (Protected):
```bash
curl -X POST http://127.0.0.1:8000/api/v1/results/calculate \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "election_id": "550e8400-e29b-41d4-a716-446655440000",
    "electoral_zone_id": "660e8400-e29b-41d4-a716-446655440000"
  }'
```

### Test Summary Report (Protected):
```bash
curl -X GET http://127.0.0.1:8000/api/v1/results/reports/summary/5df5913d-8634-4172-9585-11e8705dd8dd \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 📝 Frontend TypeScript Interface Examples

### TypeScript Service Method (CORRECT):
```typescript
// commissionService.ts
export const getElectionResults = async (electionId: string) => {
  try {
    // ✅ CORRECT - Note the 's' in 'elections'
    const response = await apiClient.get(`/results/elections/${electionId}`);
    return response.data;
  } catch (error) {
    console.error('Error fetching election results:', error);
    throw error;
  }
};

export const getZoneResults = async (zoneId: string, electionId?: string) => {
  try {
    const params = electionId ? { election_id: electionId } : {};
    const response = await apiClient.get(`/results/zones/${zoneId}`, { params });
    return response.data;
  } catch (error) {
    console.error('Error fetching zone results:', error);
    throw error;
  }
};

export const calculateResults = async (electionId: string, zoneId: string) => {
  try {
    const response = await apiClient.post('/results/calculate', {
      election_id: electionId,
      electoral_zone_id: zoneId
    });
    return response.data;
  } catch (error) {
    console.error('Error calculating results:', error);
    throw error;
  }
};

export const publishResults = async (electionId: string, zoneId: string) => {
  try {
    const response = await apiClient.post('/results/publish', {
      election_id: electionId,
      electoral_zone_id: zoneId
    });
    return response.data;
  } catch (error) {
    console.error('Error publishing results:', error);
    throw error;
  }
};

export const getSummaryReport = async (electionId: string) => {
  try {
    const response = await apiClient.get(`/results/reports/summary/${electionId}`);
    return response.data;
  } catch (error) {
    console.error('Error fetching summary report:', error);
    throw error;
  }
};

export const getDetailedReport = async (electionId: string) => {
  try {
    const response = await apiClient.get(`/results/reports/detailed/${electionId}`);
    return response.data;
  } catch (error) {
    console.error('Error fetching detailed report:', error);
    throw error;
  }
};
```

---

## 🔐 Authorization Summary

| Endpoint | Authentication | Required Roles |
|----------|---------------|---------------|
| GET /results/elections/{id} | ❌ No | Public |
| GET /results/zones/{id} | ❌ No | Public |
| GET /results/candidates/{id} | ❌ No | Public |
| POST /results/calculate | ✅ Yes | ELECTORAL_COMMISSION, SUPER_ADMIN |
| POST /results/publish | ✅ Yes | ELECTORAL_COMMISSION, SUPER_ADMIN |
| GET /results/reports/summary/{id} | ✅ Yes | ELECTORAL_COMMISSION, ELECTION_MANAGER, SUPER_ADMIN |
| GET /results/reports/detailed/{id} | ✅ Yes | ELECTORAL_COMMISSION, ELECTION_MANAGER, SUPER_ADMIN |

---

## 🛠️ Troubleshooting

### Getting 404 Errors?
1. **Check the endpoint spelling** - Make sure it's `elections` (plural), not `election`
2. **Verify the UUID format** - Must be valid UUID v4
3. **Check base URL** - Should be `http://127.0.0.1:8000/api/v1/`
4. **Clear route cache**: `php artisan route:clear`

### Getting 403 Forbidden?
1. **Ensure you're logged in** - Token must be in Authorization header
2. **Check your roles** - Run: `php artisan user:roles your@email.com`
3. **Get fresh token** - Logout and login again
4. **Verify middleware** - Check if route requires specific roles

### Getting 500 Internal Server Error?
1. **Check Laravel logs**: `storage/logs/laravel.log`
2. **Verify database** - Election/zone IDs must exist
3. **Check ResultsService** - Ensure calculations are working
4. **Test with simpler endpoint first** - Try public endpoints before protected ones

---

## ✅ Checklist Before Testing

- [ ] Fixed frontend endpoint: Changed `election` to `elections`
- [ ] Verified UUID format is correct
- [ ] Checked base URL configuration
- [ ] For protected routes: Added Authorization header with Bearer token
- [ ] For protected routes: Verified user has correct roles
- [ ] Cleared browser cache and Laravel route cache
- [ ] Checked that election/zone exists in database

---

## 📞 Quick Reference Card

**Most Common Endpoints:**
- 🟢 Public: `GET /results/elections/{id}`
- 🟢 Public: `GET /results/zones/{id}`
- 🔒 Calculate: `POST /results/calculate` (needs auth)
- 🔒 Reports: `GET /results/reports/summary/{id}` (needs auth)

**Remember:** Always use **`elections`** (plural) in the path! ✅
