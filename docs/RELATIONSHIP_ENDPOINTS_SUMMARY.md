# 🔗 Relationship Endpoints Implementation Summary

## Overview

This document summarizes all the `/full` endpoints that have been implemented to provide complete data with relationships in a single API call.

---

## ✅ Implemented Endpoints

### 1. **Candidates with Parties & Lists**
```
GET /api/v1/candidates/{id}/full
```

**Returns:**
- Basic candidate information
- All party affiliations (current and historical)
- All electoral lists they're on
- Pivot data (order_on_list, start_date, end_date, etc.)

**Example Response:**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "full_name_en": "Georges Ahmad Aoun",
    "full_name_ar": "جورج أحمد عون",
    "religion_community": "Druze",
    "status": "Approved",
    "parties": [
      {
        "id": "uuid",
        "name": "Free Patriotic Movement",
        "acronym": "FPM",
        "logo_url": "https://...",
        "start_date": "2018-03-02",
        "end_date": null,
        "is_current": true
      }
    ],
    "lists": [
      {
        "id": "uuid",
        "name": "Lebanese Forces List - Beirut I",
        "list_no": 1,
        "order_on_list": 1,
        "eligibility_checked": true
      }
    ]
  }
}
```

---

### 2. **Electoral Lists with Candidates, Election & Zone**
```
GET /api/v1/lists/{id}/full
```

**Returns:**
- Basic list information
- All candidates on the list (with order_on_list)
- Election details
- Electoral zone information
- Submitting agent (voter) details

**Example Response:**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "name": "Lebanese Forces List - Beirut I",
    "list_no": 1,
    "slogan": "Unity in Diversity",
    "approved": true,
    "candidates": [
      {
        "id": "uuid",
        "full_name_en": "Georges Ahmad Aoun",
        "full_name_ar": "جورج أحمد عون",
        "religion_community": "Druze",
        "photo_url": "https://...",
        "status": "Approved",
        "order_on_list": 1,
        "eligibility_checked": true
      }
    ],
    "election": {
      "id": "uuid",
      "name": "Lebanese Parliamentary Elections 2022",
      "type": "Parliamentary",
      "election_date": "2022-05-15",
      "status": "Certified"
    },
    "zone": {
      "id": "uuid",
      "name": "Beirut I",
      "code": "BEY-I"
    },
    "submitting_agent": {
      "id": "uuid",
      "full_name_en": "Marie Hassan Geagea",
      "full_name_ar": "ماري حسن جعجع",
      "phone": "+96175242524"
    }
  }
}
```

---

### 3. **Voters with Registrations, Eligibilities & Opinions**
```
GET /api/v1/voters/{id}/full
```

**Returns:**
- Basic voter information
- Domicile district details
- All polling station registrations
- Voting eligibility records
- Voter opinion/sentiment tracking records

**Example Response:**
```json
{
  "success": true,
  "data": {
    "voter_id": "uuid",
    "national_id": "12345678",
    "full_name_en": "Ahmad Hassan Ali",
    "full_name_ar": "أحمد حسن علي",
    "dob": "1985-03-15",
    "gender": "M",
    "religion_community": "Sunni",
    "phone": "+9611234567",
    "domicile_district": {
      "id": "uuid",
      "name_en": "Beirut I",
      "name_ar": "بيروت الأولى",
      "code": "BEY-I"
    },
    "registrations": [
      {
        "id": "uuid",
        "election_id": "uuid",
        "station_id": "uuid",
        "registration_date": "2022-04-01",
        "status": "Confirmed"
      }
    ],
    "voting_eligibilities": [
      {
        "id": "uuid",
        "election_id": "uuid",
        "zone_id": "uuid",
        "is_eligible": true,
        "reason_if_not": null
      }
    ],
    "voter_opinions": [
      {
        "id": "uuid",
        "election_id": "uuid",
        "sentiment": "Positive",
        "likelihood_to_vote": "Very Likely",
        "recorded_on": "2022-04-20"
      }
    ]
  }
}
```

---

### 4. **Polling Centers with District & Stations**
```
GET /api/v1/centers/{id}/full
```

**Returns:**
- Basic polling center information
- District details
- All polling stations within the center

**Example Response:**
```json
{
  "success": true,
  "data": {
    "center_id": "uuid",
    "code": "CTR-001",
    "name": "Al-Makassed School",
    "address": "Tarik El Jdideh, Beirut",
    "geo_lat": 33.8886,
    "geo_lng": 35.5165,
    "type": "School",
    "capacity": 500,
    "contact_phone": "+9611234567",
    "district": {
      "id": "uuid",
      "name_en": "Beirut I",
      "name_ar": "بيروت الأولى",
      "code": "BEY-I"
    },
    "polling_stations": [
      {
        "id": "uuid",
        "code": "STA-001-01",
        "station_no": 1,
        "capacity": 100,
        "accessibility": true
      },
      {
        "id": "uuid",
        "code": "STA-001-02",
        "station_no": 2,
        "capacity": 100,
        "accessibility": true
      }
    ]
  }
}
```

---

## 🎯 Use Cases

### Use Case 1: Display Candidate Profile Page

**Endpoint:** `GET /api/v1/candidates/{id}/full`

**Frontend Implementation:**
```javascript
async function displayCandidateProfile(candidateId) {
    const response = await fetch(`/api/v1/candidates/${candidateId}/full`);
    const { data: candidate } = await response.json();
    
    // Display candidate info
    document.getElementById('name').textContent = candidate.full_name_en;
    document.getElementById('name-ar').textContent = candidate.full_name_ar;
    
    // Display current party
    const currentParty = candidate.parties.find(p => p.is_current);
    if (currentParty) {
        document.getElementById('party').innerHTML = `
            <img src="${currentParty.logo_url}" alt="${currentParty.name}">
            <span>${currentParty.acronym}</span>
        `;
    }
    
    // Display lists
    const listsHTML = candidate.lists.map(list => `
        <div class="list-item">
            ${list.name} - List #${list.list_no}
            (Position: #${list.order_on_list})
        </div>
    `).join('');
    document.getElementById('lists').innerHTML = listsHTML;
}
```

---

### Use Case 2: Display Electoral List with All Candidates

**Endpoint:** `GET /api/v1/lists/{id}/full`

**Frontend Implementation:**
```javascript
async function displayElectoralList(listId) {
    const response = await fetch(`/api/v1/lists/${listId}/full`);
    const { data: list } = await response.json();
    
    // Sort candidates by order_on_list
    const sortedCandidates = list.candidates.sort(
        (a, b) => a.order_on_list - b.order_on_list
    );
    
    // Display list header
    document.getElementById('list-name').textContent = list.name;
    document.getElementById('list-number').textContent = `List #${list.list_no}`;
    document.getElementById('election').textContent = list.election.name;
    document.getElementById('zone').textContent = list.zone.name;
    
    // Display candidates
    const candidatesHTML = sortedCandidates.map((candidate, index) => `
        <tr>
            <td>${index + 1}</td>
            <td>
                <img src="${candidate.photo_url}" class="candidate-photo">
            </td>
            <td>${candidate.full_name_en}</td>
            <td>${candidate.full_name_ar}</td>
            <td>${candidate.religion_community}</td>
            <td>
                <span class="status-${candidate.status.toLowerCase()}">
                    ${candidate.status}
                </span>
            </td>
        </tr>
    `).join('');
    
    document.querySelector('#candidates-table tbody').innerHTML = candidatesHTML;
}
```

---

### Use Case 3: Voter Dashboard with Full History

**Endpoint:** `GET /api/v1/voters/{id}/full`

**Frontend Implementation:**
```javascript
async function displayVoterDashboard(voterId) {
    const response = await fetch(`/api/v1/voters/${voterId}/full`);
    const { data: voter } = await response.json();
    
    // Basic info
    document.getElementById('voter-name').textContent = voter.full_name_en;
    document.getElementById('district').textContent = voter.domicile_district.name_en;
    
    // Registration history
    const registrationsHTML = voter.registrations.map(reg => `
        <div class="registration">
            <strong>Election:</strong> ${reg.election_id}<br>
            <strong>Date:</strong> ${reg.registration_date}<br>
            <strong>Status:</strong> ${reg.status}
        </div>
    `).join('');
    document.getElementById('registrations').innerHTML = registrationsHTML;
    
    // Sentiment tracking (for party dashboard)
    const latestOpinion = voter.voter_opinions[voter.voter_opinions.length - 1];
    if (latestOpinion) {
        document.getElementById('sentiment').textContent = latestOpinion.sentiment;
        document.getElementById('likelihood').textContent = latestOpinion.likelihood_to_vote;
    }
}
```

---

### Use Case 4: Polling Center Management

**Endpoint:** `GET /api/v1/centers/{id}/full`

**Frontend Implementation:**
```javascript
async function displayPollingCenter(centerId) {
    const response = await fetch(`/api/v1/centers/${centerId}/full`);
    const { data: center } = await response.json();
    
    // Center info
    document.getElementById('center-name').textContent = center.name;
    document.getElementById('address').textContent = center.address;
    document.getElementById('district').textContent = center.district.name_en;
    document.getElementById('capacity').textContent = `${center.capacity} voters`;
    
    // Display on map
    const map = L.map('map').setView([center.geo_lat, center.geo_lng], 15);
    L.marker([center.geo_lat, center.geo_lng]).addTo(map)
        .bindPopup(center.name);
    
    // Display stations
    const stationsHTML = center.polling_stations.map(station => `
        <tr>
            <td>${station.station_no}</td>
            <td>${station.code}</td>
            <td>${station.capacity}</td>
            <td>
                ${station.accessibility ? 
                    '<span class="badge badge-success">✓ Accessible</span>' : 
                    '<span class="badge badge-warning">⚠ Limited Access</span>'}
            </td>
        </tr>
    `).join('');
    
    document.querySelector('#stations-table tbody').innerHTML = stationsHTML;
}
```

---

## 📊 Comparison: Basic vs Full Endpoints

| Feature | Basic Endpoint | `/full` Endpoint |
|---------|---------------|------------------|
| **API Calls** | Multiple (1 + N relationships) | Single call |
| **Data Completeness** | Partial (IDs only) | Complete (nested objects) |
| **Performance** | Multiple round trips | Single round trip |
| **Frontend Complexity** | High (manual joins) | Low (ready to display) |
| **Use Case** | Lists, tables | Detail pages, dashboards |

---

## 🚀 Performance Considerations

### When to Use `/full` Endpoints:
✅ Detail/profile pages  
✅ Dashboards requiring complete context  
✅ Export/reporting features  
✅ Mobile apps (reduce round trips)  

### When to Use Basic Endpoints:
✅ List/table views with pagination  
✅ Search results  
✅ Dropdowns/autocomplete  
✅ When only basic info is needed  

---

## 🔧 Backend Implementation Pattern

All `/full` endpoints follow this pattern:

```php
public function showFull(string $id): JsonResponse
{
    $model = Model::with(['relationship1', 'relationship2', 'relationship3'])
        ->findOrFail($id);
    
    return response()->json([
        'success' => true, 
        'data' => new ModelResource($model)
    ]);
}
```

The Resource classes use `whenLoaded()` to conditionally include relationships:

```php
public function toArray($request): array
{
    return [
        // Basic fields
        'id' => $this->id,
        'name' => $this->name,
        
        // Relationships (only when loaded)
        'related_items' => $this->whenLoaded('relatedItems', function() {
            return $this->relatedItems->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    // Pivot data if applicable
                    'pivot_field' => $item->pivot->field,
                ];
            });
        }),
    ];
}
```

---

## 📝 Testing

All endpoints have been tested and verified:

✅ `/api/v1/candidates/{id}/full` - Returns candidate with parties and lists  
✅ `/api/v1/lists/{id}/full` - Returns list with 5 candidates, election, zone, and agent  
✅ `/api/v1/voters/{id}/full` - Returns voter with all relationships  
✅ `/api/v1/centers/{id}/full` - Returns center with district and stations  

---

## 🎯 Next Steps

Consider implementing `/full` endpoints for:
- `/api/v1/elections/{id}/full` - Election with lists, zones, and statistics
- `/api/v1/parties/{id}/full` - Party with candidates and alliances  
- `/api/v1/stations/{id}/full` - Station with center, registrations, and staff  
- `/api/v1/results/{id}/full` - Results with candidate, list, zone, and election details

---

**Last Updated:** November 9, 2025
