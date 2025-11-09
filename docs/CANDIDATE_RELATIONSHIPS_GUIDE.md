# 🔗 Candidate Relationships Guide

## Overview

This guide explains how candidates are linked to parties and electoral lists in the LEMS database, and how to fetch this data in your frontend application.

---

## 📊 Database Relationships

### Candidate ↔ Party (Many-to-Many)

**Junction Table:** `candidate_party`

```
candidate          candidate_party           party
-----------        ----------------         -------
candidate_id  ←→   candidate_id             party_id
                   party_id            ←→   name
                   start_date                acronym
                   end_date                  logo_url
```

**Key Points:**
- A candidate can belong to multiple parties over time
- `start_date` = when they joined the party
- `end_date` = when they left (NULL = still a member)
- Use `is_current` flag to identify current party affiliation

---

### Candidate ↔ List (Many-to-Many)

**Junction Table:** `list_candidate`

```
candidate          list_candidate           list
-----------        --------------          ------
candidate_id  ←→   candidate_id            list_id
                   list_id            ←→   name
                   order_on_list            list_no
                   eligibility_checked      zone_id
```

**Key Points:**
- A candidate can be on multiple electoral lists (different elections/zones)
- `order_on_list` = their position/ranking on the list
- `eligibility_checked` = whether their eligibility was verified

---

## 🔧 API Endpoints

### 1. Basic Candidate Info (No Relationships)

```http
GET /api/v1/candidates
GET /api/v1/candidates/{id}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "full_name_en": "Jane Smith",
    "full_name_ar": "جين سميث",
    "status": "Approved",
    "religion_community": "Sunni",
    "contact_email": "jane@example.com",
    "phone": "+9611234567"
    // ... other basic fields
    // NO parties or lists included
  }
}
```

---

### 2. Complete Candidate Info (WITH Relationships) ⭐ NEW

```http
GET /api/v1/candidates/{id}/full
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": "25a2f60a-6fcd-48b4-b191-b7eecabb86ad",
    "full_name_en": "Georges Ahmad Aoun",
    "full_name_ar": "جورج أحمد عون",
    "status": "Approved",
    "religion_community": "Druze",
    "contact_email": "georges.aoun@example.com",
    "phone": "+96178897021",
    "website": "https://www.georgesaoun.com",
    
    "parties": [
      {
        "id": "b17ff8eb-7d53-4229-9ac5-fddf5cc7bd32",
        "name": "Free Patriotic Movement",
        "acronym": "FPM",
        "logo_url": "https://example.com/logos/fpm.png",
        "website": "https://www.tayyar.org",
        "start_date": "2018-03-02",
        "end_date": null,
        "is_current": true
      }
    ],
    
    "lists": [
      {
        "id": "182590d9-afe9-4b0b-bfbe-09caafdceca2",
        "name": "Lebanese Forces List - Beirut I",
        "list_no": 1,
        "order_on_list": 3,
        "eligibility_checked": true
      }
    ]
  }
}
```

---

### 3. Direct Table Access (For Custom Queries)

```http
GET /api/candidate          # All candidates
GET /api/party             # All parties
GET /api/list              # All electoral lists
GET /api/candidate_party   # Candidate-party relationships
GET /api/list_candidate    # List-candidate relationships
```

**When to use:**
- Building custom dashboards with complex filtering
- Need to join data in specific ways
- Batch processing or analytics

---

## 💻 Frontend Examples

### Example 1: Display Candidate with Current Party

```javascript
async function getCandidateWithParty(candidateId) {
    const response = await fetch(`/api/v1/candidates/${candidateId}/full`, {
        headers: {
            'Accept': 'application/json'
        }
    });
    
    const result = await response.json();
    const candidate = result.data;
    
    // Find current party (where end_date is null)
    const currentParty = candidate.parties.find(p => p.is_current);
    
    console.log(`${candidate.full_name_en} is with ${currentParty?.name || 'No Party'}`);
    
    return { candidate, currentParty };
}
```

### Example 2: Display Candidate on Electoral Lists

```javascript
async function getCandidateWithLists(candidateId) {
    const response = await fetch(`/api/v1/candidates/${candidateId}/full`);
    const result = await response.json();
    const candidate = result.data;
    
    // Sort lists by list number
    const sortedLists = candidate.lists.sort((a, b) => a.list_no - b.list_no);
    
    console.log(`${candidate.full_name_en} is on ${sortedLists.length} list(s):`);
    sortedLists.forEach(list => {
        console.log(`- ${list.name} (List #${list.list_no}) - Position: ${list.order_on_list || 'N/A'}`);
    });
    
    return { candidate, lists: sortedLists };
}
```

### Example 3: Display Candidate Card in HTML

```javascript
async function displayCandidateCard(candidateId) {
    const response = await fetch(`/api/v1/candidates/${candidateId}/full`);
    const { data: candidate } = await response.json();
    
    const currentParty = candidate.parties.find(p => p.is_current);
    
    const html = `
        <div class="candidate-card">
            <img src="${candidate.photo_url}" alt="${candidate.full_name_en}">
            <h2>${candidate.full_name_en}</h2>
            <p class="arabic">${candidate.full_name_ar}</p>
            
            ${currentParty ? `
                <div class="party-badge">
                    <img src="${currentParty.logo_url}" alt="${currentParty.name}">
                    <span>${currentParty.acronym || currentParty.name}</span>
                </div>
            ` : '<p>Independent</p>'}
            
            <div class="lists">
                <h3>Electoral Lists:</h3>
                ${candidate.lists.map(list => `
                    <div class="list-item">
                        <strong>${list.name}</strong> - List #${list.list_no}
                        ${list.order_on_list ? `(Position: #${list.order_on_list})` : ''}
                    </div>
                `).join('')}
            </div>
        </div>
    `;
    
    document.getElementById('candidate-container').innerHTML = html;
}
```

### Example 4: Fetch Multiple Candidates with Details

```javascript
async function getAllCandidatesWithDetails() {
    // First get list of candidates
    const listResponse = await fetch('/api/v1/candidates');
    const { data: candidates } = await listResponse.json();
    
    // Then fetch full details for each (with rate limiting)
    const detailedCandidates = [];
    
    for (const candidate of candidates) {
        const fullResponse = await fetch(`/api/v1/candidates/${candidate.id}/full`);
        const { data } = await fullResponse.json();
        detailedCandidates.push(data);
        
        // Add small delay to avoid overwhelming the server
        await new Promise(resolve => setTimeout(resolve, 100));
    }
    
    return detailedCandidates;
}
```

---

## 🎨 UI Patterns

### Pattern 1: Candidate with Party Badge

```html
<div class="candidate">
    <img src="photo.jpg" alt="Candidate">
    <h3>Jane Smith</h3>
    <div class="party-badge">
        <img src="party-logo.png" class="party-logo">
        <span>FPM</span>
    </div>
</div>
```

### Pattern 2: Candidate List with Parties

```html
<ul class="candidate-list">
    <li v-for="candidate in candidates">
        <div class="candidate-info">
            <strong>{{ candidate.full_name_en }}</strong>
            <span class="arabic">{{ candidate.full_name_ar }}</span>
        </div>
        <div class="party-info" v-if="candidate.currentParty">
            {{ candidate.currentParty.acronym }}
        </div>
    </li>
</ul>
```

### Pattern 3: Electoral List with Candidates

```html
<div class="electoral-list">
    <h2>{{ listName }} - List #{{ listNo }}</h2>
    <ol>
        <li v-for="candidate in candidates" :key="candidate.id">
            <span class="name">{{ candidate.full_name_en }}</span>
            <span class="religion">{{ candidate.religion_community }}</span>
            <span class="party">{{ candidate.currentParty?.acronym }}</span>
        </li>
    </ol>
</div>
```

---

## 🔍 Common Use Cases

### Use Case 1: Show Candidate Profile Page

**Endpoint:** `GET /api/v1/candidates/{id}/full`

**Display:**
- Name, photo, bio
- Current party affiliation with logo
- All electoral lists they're on
- Contact information

---

### Use Case 2: List All Candidates by Party

**Approach:**
1. Fetch all candidates: `GET /api/candidate`
2. Fetch candidate-party relationships: `GET /api/candidate_party`
3. Filter by `party_id` where `end_date IS NULL`
4. Join with candidate data

**Or simpler:** Create backend endpoint `/api/v1/parties/{id}/candidates`

---

### Use Case 3: Show Electoral List with Candidates

**Approach:**
1. Fetch list-candidate relationships: `GET /api/list_candidate?list_id={id}`
2. For each candidate, fetch full details: `GET /api/v1/candidates/{id}/full`
3. Display in order based on `order_on_list`

**Or simpler:** Create backend endpoint `/api/v1/lists/{id}/candidates`

---

## 🚀 Performance Tips

1. **Use `/full` endpoint only when needed**
   - For list views, use basic endpoint
   - For detail views, use `/full` endpoint

2. **Cache party logos and data**
   - Parties don't change often
   - Cache in localStorage or state management

3. **Paginate candidate lists**
   - Don't load all 675 candidates at once
   - Use pagination on list endpoint

4. **Batch fetch when possible**
   - Use direct table access for dashboards
   - Join data in frontend for flexibility

---

## 📝 Notes

- **Party Affiliations:** A candidate can have multiple party records in their history. Use `is_current: true` or check `end_date === null` to find current affiliation.

- **Electoral Lists:** A candidate can be on multiple lists across different elections or electoral zones.

- **Independent Candidates:** Will have empty `parties` array.

- **List Order:** Use `order_on_list` to display candidates in the correct sequence on their electoral list.

---

## 🎯 Live Demo

Visit: **http://127.0.0.1:8000/candidate-details.html**

This demo page shows:
- How to call the `/full` endpoint
- How to display candidate with parties
- How to display candidate with lists
- Proper error handling
- Loading states

---

## 📚 Related Documentation

- [API_DOCUMENTATION.md](./API_DOCUMENTATION.md) - Complete API reference
- [README.md](../README.md) - Project overview and setup

---

**Last Updated:** November 9, 2025
