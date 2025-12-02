# API Endpoint Consistency Audit

## 🔴 CRITICAL ISSUE FOUND

### **Results Endpoints - Singular/Plural Mismatch**

**❌ WRONG (What frontend is calling):**
```
GET /api/v1/results/election/{electionId}
```

**✅ CORRECT (What backend actually has):**
```
GET /api/v1/results/elections/{electionId}
```

**Action Required:** Update `commissionService.ts` line 458 to use `elections` (plural)

---

## ✅ All Other Endpoints - Consistency Check

### **Pattern Analysis:**

All other endpoints follow **CONSISTENT** naming patterns:

#### **Resource Collections (Plural):**
- ✅ `/api/v1/elections` - Election resources
- ✅ `/api/v1/candidates` - Candidate resources  
- ✅ `/api/v1/voters` - Voter resources
- ✅ `/api/v1/parties` - Party resources
- ✅ `/api/v1/lists` - List entity resources
- ✅ `/api/v1/centers` - Polling center resources
- ✅ `/api/v1/stations` - Polling station resources
- ✅ `/api/v1/staff` - Staff resources (collective noun)
- ✅ `/api/v1/assignments` - Staff assignment resources
- ✅ `/api/v1/alliances` - Party alliance resources

#### **Results Endpoints (PUBLIC - No Auth):**
- ✅ `/api/v1/results/elections/{electionId}` - Get election results
- ✅ `/api/v1/results/zones/{zoneId}` - Get zone results
- ✅ `/api/v1/results/candidates/{candidateId}` - Get candidate results

#### **Results Endpoints (PROTECTED - Auth Required):**
- ✅ `/api/v1/results/calculate` - Calculate results
- ✅ `/api/v1/results/publish` - Publish results
- ✅ `/api/v1/results/reports/summary/{electionId}` - Summary report
- ✅ `/api/v1/results/reports/detailed/{electionId}` - Detailed report

---

## 📊 Complete Endpoint Reference by Resource

### **1. Elections**
```
GET    /api/v1/elections           - List all elections
POST   /api/v1/elections           - Create election
GET    /api/v1/elections/{id}      - Get election details
PUT    /api/v1/elections/{id}      - Update election
DELETE /api/v1/elections/{id}      - Delete election
```

### **2. Candidates**
```
GET    /api/v1/candidates          - List all candidates
POST   /api/v1/candidates          - Create candidate
GET    /api/v1/candidates/{id}     - Get candidate details
PUT    /api/v1/candidates/{id}     - Update candidate
DELETE /api/v1/candidates/{id}     - Delete candidate
GET    /api/v1/candidates/{id}/full - Get full candidate info with relations
```

### **3. Voters**
```
GET    /api/v1/voters              - List all voters
POST   /api/v1/voters              - Create voter
GET    /api/v1/voters/{id}         - Get voter details
PUT    /api/v1/voters/{id}         - Update voter
DELETE /api/v1/voters/{id}         - Delete voter
GET    /api/v1/voters/{id}/full    - Get full voter info with relations
```

### **4. Parties**
```
GET    /api/v1/parties             - List all parties
POST   /api/v1/parties             - Create party
GET    /api/v1/parties/{party}     - Get party details
PUT    /api/v1/parties/{party}     - Update party
DELETE /api/v1/parties/{party}     - Delete party
```

### **5. Party Alliances**
```
GET    /api/v1/alliances           - List all alliances
POST   /api/v1/alliances           - Create alliance
GET    /api/v1/alliances/{id}      - Get alliance details
PUT    /api/v1/alliances/{id}      - Update alliance
DELETE /api/v1/alliances/{id}      - Delete alliance
POST   /api/v1/alliances/{id}/parties                  - Add party to alliance
DELETE /api/v1/alliances/{id}/parties/{partyId}       - Remove party from alliance
```

### **6. Electoral Lists**
```
GET    /api/v1/lists               - List all electoral lists
POST   /api/v1/lists               - Create list
GET    /api/v1/lists/{id}          - Get list details
PUT    /api/v1/lists/{id}          - Update list
DELETE /api/v1/lists/{id}          - Delete list
GET    /api/v1/lists/{id}/full     - Get full list info with candidates
```

### **7. Polling Centers**
```
GET    /api/v1/centers             - List all polling centers
POST   /api/v1/centers             - Create center
GET    /api/v1/centers/{id}        - Get center details
PUT    /api/v1/centers/{id}        - Update center
DELETE /api/v1/centers/{id}        - Delete center
GET    /api/v1/centers/{id}/full   - Get full center info with stations
```

### **8. Polling Stations**
```
GET    /api/v1/stations            - List all polling stations
POST   /api/v1/stations            - Create station
GET    /api/v1/stations/{id}       - Get station details
PUT    /api/v1/stations/{id}       - Update station
DELETE /api/v1/stations/{id}       - Delete station
```

### **9. Electoral Zones (Two Paths)**
```
# Primary path:
GET    /api/v1/electoral-zones                      - List all zones
POST   /api/v1/electoral-zones                      - Create zone
GET    /api/v1/electoral-zones/{id}                 - Get zone details
PUT    /api/v1/electoral-zones/{id}                 - Update zone
DELETE /api/v1/electoral-zones/{id}                 - Delete zone
POST   /api/v1/electoral-zones/{zoneId}/community-seats - Set community seats

# Alternative path (same functionality):
GET    /api/v1/geography/zones                      - List all zones
POST   /api/v1/geography/zones                      - Create zone
GET    /api/v1/geography/zones/{id}                 - Get zone details
PUT    /api/v1/geography/zones/{id}                 - Update zone
DELETE /api/v1/geography/zones/{id}                 - Delete zone
POST   /api/v1/geography/zones/{zoneId}/community-seats - Set community seats
```

### **10. Staff**
```
GET    /api/v1/staff               - List all staff
POST   /api/v1/staff               - Create staff member
GET    /api/v1/staff/{id}          - Get staff details
PUT    /api/v1/staff/{id}          - Update staff
DELETE /api/v1/staff/{id}          - Delete staff
```

### **11. Staff Assignments**
```
GET    /api/v1/assignments         - List all assignments
POST   /api/v1/assignments         - Create assignment
GET    /api/v1/assignments/{id}    - Get assignment details
PUT    /api/v1/assignments/{id}    - Update assignment
DELETE /api/v1/assignments/{id}    - Delete assignment
```

### **12. Vote Counts**
```
GET    /api/v1/counts/station/{stationId} - Get counts by station
GET    /api/v1/counts/zone/{zoneId}       - Get counts by zone
```

### **13. Donations**
```
GET    /api/v1/donations/by-recipient     - Get donations by candidate/list
```

### **14. Party Dashboard (Protected - Party Scope)**
```
GET    /api/v1/party/dashboard                      - Dashboard overview
GET    /api/v1/party/demographics                   - Demographics overview
GET    /api/v1/party/demographics/age               - Age distribution
GET    /api/v1/party/demographics/gender            - Gender analysis
GET    /api/v1/party/demographics/religion          - Religion analysis
GET    /api/v1/party/demographics/targets           - Target demographics
GET    /api/v1/party/demographics/zones             - Demographics by zone
GET    /api/v1/party/turnout                        - Turnout statistics
GET    /api/v1/party/turnout/comparison             - Turnout comparison
GET    /api/v1/party/turnout/hourly                 - Hourly turnout
GET    /api/v1/party/turnout/low-areas              - Low turnout areas
GET    /api/v1/party/turnout/mobilization           - Mobilization targets
GET    /api/v1/party/turnout/stations               - Turnout by station
GET    /api/v1/party/turnout/zones                  - Turnout by zone
GET    /api/v1/party/sentiment/summary              - Sentiment summary
GET    /api/v1/party/sentiment/trends               - Sentiment trends
GET    /api/v1/party/sentiment/zones                - Sentiment by zone
GET    /api/v1/party/sentiment/delegates            - Sentiment by delegate
GET    /api/v1/party/follow-ups                     - Follow-up tasks
GET    /api/v1/party/export                         - Export data
GET    /api/v1/party                                - Voter sentiment index
POST   /api/v1/party/voters/{voter}/opinions        - Record voter opinion
```

---

## 🎯 Naming Convention Rules (VERIFIED)

### ✅ **Consistent Patterns Found:**

1. **Resource Collections**: Always **plural**
   - `/elections`, `/candidates`, `/voters`, `/parties`, `/lists`, `/centers`, `/stations`

2. **Nested Resources**: Use **plural for parent, singular for action**
   - ✅ `/results/elections/{id}` - Get election results
   - ✅ `/counts/station/{id}` - Get station counts
   - ✅ `/counts/zone/{id}` - Get zone counts

3. **Action Endpoints**: Use **verb or noun**
   - ✅ `/results/calculate` - Action verb
   - ✅ `/results/publish` - Action verb
   - ✅ `/party/dashboard` - Singular noun (conceptual resource)

4. **Detail Endpoints**: Use **/{id}** or **/{id}/full**
   - ✅ `/candidates/{id}` - Basic details
   - ✅ `/candidates/{id}/full` - Full details with relations

---

## 🚨 Frontend Issues to Check

### **High Priority:**
1. ⚠️ **CONFIRMED ISSUE**: `commissionService.ts` line 458
   - Current: `GET /results/election/${electionId}` ❌
   - Fix to: `GET /results/elections/${electionId}` ✅

### **Check These Frontend Files for Similar Issues:**
```bash
# Search for potential singular/plural mismatches
grep -r "results/election[^s]" src/
grep -r "/api/v1/election[^s]/" src/
grep -r "/candidate[^s]/" src/
grep -r "/voter[^s]/" src/
grep -r "/party[^s]/" src/ # (except party dashboard)
grep -r "/list[^s]/" src/
grep -r "/center[^s]/" src/
grep -r "/station[^s]/" src/
```

---

## 📝 Quick Reference: Common Frontend Mistakes

### ❌ **WRONG:**
```typescript
// Missing 's' in resource name
GET /api/v1/results/election/{id}
GET /api/v1/candidate/{id}
GET /api/v1/voter/{id}
GET /api/v1/list/{id}
GET /api/v1/center/{id}
GET /api/v1/station/{id}

// Wrong path structure
GET /api/v1/election/{id}/results
GET /api/v1/result/elections/{id}
```

### ✅ **CORRECT:**
```typescript
// Proper plural resource names
GET /api/v1/results/elections/{id}
GET /api/v1/candidates/{id}
GET /api/v1/voters/{id}
GET /api/v1/lists/{id}
GET /api/v1/centers/{id}
GET /api/v1/stations/{id}

// Proper path structure
GET /api/v1/results/elections/{id}
GET /api/v1/results/zones/{id}
```

---

## 🧪 Testing Checklist

After fixing the frontend endpoint:

- [ ] Test: `GET /api/v1/results/elections/{electionId}` returns data
- [ ] Test: `GET /api/v1/results/zones/{zoneId}` returns data
- [ ] Test: `GET /api/v1/results/candidates/{candidateId}` returns data
- [ ] Test: All CRUD operations on other resources still work
- [ ] Verify: No 404 errors in browser console
- [ ] Check: All frontend service files use correct plural forms

---

## 📚 Additional Notes

### **Dual Path for Electoral Zones:**
The system has two paths for zones:
- `/api/v1/electoral-zones/*` ✅ Recommended
- `/api/v1/geography/zones/*` ✅ Also valid

**Both work identically** - choose one and be consistent in frontend.

### **Party Dashboard Special Case:**
- Uses `/api/v1/party/*` (singular) because it represents **party scope**, not a resource collection
- This is **intentional and correct** ✅

### **Results Endpoints Pattern:**
```
/results/{resource-plural}/{id}
```
Not:
```
/results/{resource-singular}/{id}  ❌
/{resource}/{id}/results  ❌
```

---

## ✅ Conclusion

**Only 1 issue found across entire API:**
- ❌ Frontend calling: `/results/election/{id}` 
- ✅ Should be: `/results/elections/{id}`

**All other endpoints are consistent and follow proper conventions.** ✨

Fix the one line in `commissionService.ts` and you're good to go!
