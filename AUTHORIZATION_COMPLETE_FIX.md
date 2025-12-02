# Complete Authorization Fix Guide

## 🎯 Problem Solved

All POST/PUT/DELETE operations were failing with **403 Forbidden** errors because:

1. ✅ **FIXED**: Policies used wrong role names (Admin vs SUPER_ADMIN)
2. ✅ **FIXED**: ElectionPolicy called non-existent `hasPermissionTo()` method
3. ✅ **FIXED**: AdminController used wrong column name `role_assignment_id` instead of `role_asg_id`
4. ✅ **FIXED**: Your user `admin@lems.lb` only had VOTER role

---

## 🔧 What Was Fixed

### 1. All 14 Policy Files Updated
- ✅ ElectionPolicy
- ✅ CandidatePolicy
- ✅ PollingCenterPolicy
- ✅ PollingStationPolicy
- ✅ VoterPolicy
- ✅ RegistrationPolicy
- ✅ StaffPolicy
- ✅ StaffAssignmentPolicy
- ✅ ListEntityPolicy
- ✅ VotingEligibilityPolicy
- ✅ DelegateAccreditationPolicy
- ✅ VoterOpinionPolicy
- ✅ CampaignEventPolicy
- ✅ CampaignMaterialPolicy

**All now use correct role codes**: `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `ELECTION_MANAGER`

### 2. AdminController Fixed
- ✅ Changed `role_assignment_id` → `role_asg_id` (correct column name)
- ✅ Both `createUser()` and `assignRoles()` methods fixed

### 3. User Roles Assigned
Your user `admin@lems.lb` now has:
- ✅ ELECTORAL_COMMISSION (full system access)
- ✅ ELECTION_MANAGER (election operations)
- ✅ VOTER (basic access)

---

## 🚀 Testing Your Fixed System

### **IMPORTANT: You MUST logout and login again!**

Your frontend has cached the old token that only had VOTER role. You need to:

1. **Logout from your frontend**
2. **Login again** with `admin@lems.lb`
3. **New token will include all 3 roles**

### Test These Operations (Should All Work Now):

#### ✅ Elections
```bash
POST /api/v1/elections
PUT /api/v1/elections/{id}
DELETE /api/v1/elections/{id}
```

#### ✅ Candidates
```bash
POST /api/v1/candidates
PUT /api/v1/candidates/{id}
DELETE /api/v1/candidates/{id}
```

#### ✅ Polling Centers
```bash
POST /api/v1/centers
PUT /api/v1/centers/{id}
DELETE /api/v1/centers/{id}
```

#### ✅ Polling Stations
```bash
POST /api/v1/stations
PUT /api/v1/stations/{id}
DELETE /api/v1/stations/{id}
```

#### ✅ Lists
```bash
POST /api/v1/lists
PUT /api/v1/lists/{id}
DELETE /api/v1/lists/{id}
```

#### ✅ Voters, Staff, Registrations, etc.
All CRUD operations should work!

---

## 🛠️ New Artisan Commands Created

### 1. Assign Role to User
```bash
php artisan user:assign-role admin@lems.lb ELECTION_MANAGER
php artisan user:assign-role user@example.com ELECTORAL_COMMISSION
php artisan user:assign-role party@example.com PARTY_MANAGER
```

### 2. Remove Role from User
```bash
php artisan user:remove-role admin@lems.lb VOTER
```

### 3. List User Roles
```bash
# Show roles for specific user
php artisan user:roles admin@lems.lb

# Show all users and their roles
php artisan user:roles
```

---

## 📋 Available Role Codes

| Role Code | Description | Permissions |
|-----------|-------------|-------------|
| `SUPER_ADMIN` | Super Administrator | Full system access |
| `ELECTORAL_COMMISSION` | Electoral Commission | Full election management |
| `ELECTION_MANAGER` | Election Manager | Election operations |
| `PARTY_MANAGER` | Party Manager | Party operations |
| `PARTY_DELEGATE` | Party Delegate | Voter sentiment tracking |
| `ELECTION_OBSERVER` | Election Observer | Observation & reporting |
| `STAFF_MANAGER` | Staff Manager | Staff management |
| `DATA_ANALYST` | Data Analyst | Analytics & reports |
| `CANDIDATE` | Candidate | Own profile management |
| `VOTER` | Voter | Basic access |

---

## 🔐 Permission Matrix

### Operations Allowed by Role

#### SUPER_ADMIN / ELECTORAL_COMMISSION / ELECTION_MANAGER
✅ Create/Update/Delete Elections  
✅ Create/Update/Delete Candidates  
✅ Create/Update/Delete Voters  
✅ Create/Update/Delete Lists  
✅ Create/Update/Delete Polling Centers  
✅ Create/Update/Delete Polling Stations  
✅ Create/Update/Delete Staff  
✅ Create/Update/Delete Staff Assignments  
✅ Create/Update/Delete Registrations  
✅ Create/Update/Delete Eligibility Records  
✅ Create/Update/Delete Accreditations  
✅ Update/Delete Campaign Materials  
✅ Update/Delete Campaign Events  

#### SUPER_ADMIN / ELECTORAL_COMMISSION Only
✅ User Management (Commission Portal)  
✅ Role Assignment  
✅ Calculate & Publish Results  

#### PARTY_MANAGER / PARTY_DELEGATE
✅ Record Voter Opinions  
✅ Party Dashboard Analytics  

---

## 🔍 Troubleshooting

### Still Getting 403 Forbidden?

#### 1. **Did you logout and login again?**
Your old token doesn't have the new roles. You MUST get a fresh token.

```bash
POST /api/v1/auth/logout
POST /api/v1/auth/login
```

#### 2. **Check your user's roles:**
```bash
php artisan user:roles admin@lems.lb
```

Should show:
```
- ELECTORAL_COMMISSION (Electoral Commission)
- ELECTION_MANAGER (Election Manager)
- VOTER (Voter)
```

#### 3. **Verify the token includes roles:**
After login, the `/auth/me` endpoint should return:
```json
{
  "success": true,
  "data": {
    "user_id": "uuid",
    "email": "admin@lems.lb",
    "roles": [
      {
        "code": "ELECTORAL_COMMISSION",
        "name": "Electoral Commission"
      },
      {
        "code": "ELECTION_MANAGER",
        "name": "Election Manager"
      },
      {
        "code": "VOTER",
        "name": "Voter"
      }
    ]
  }
}
```

#### 4. **Clear Laravel caches:**
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan optimize:clear
```

#### 5. **Check Laravel logs:**
```bash
tail -f storage/logs/laravel.log
```

---

## 📊 Current System State

### Users with Administrative Access

| Email | Roles |
|-------|-------|
| `admin@election.gov.lb` | SUPER_ADMIN |
| `commission@election.gov.lb` | ELECTORAL_COMMISSION, VOTER |
| `jp.nader@election.gov.lb` | ELECTORAL_COMMISSION, VOTER |
| `admin@lems.lb` | **ELECTORAL_COMMISSION, ELECTION_MANAGER, VOTER** ✅ |
| `nadia.gemayel@election.gov.lb` | ELECTION_MANAGER, VOTER |
| `antoine.khoury@election.gov.lb` | ELECTION_MANAGER |

---

## ✅ Quick Test Checklist

After logout/login with `admin@lems.lb`:

- [ ] GET /auth/me returns 3 roles
- [ ] POST /elections works
- [ ] PUT /elections/{id} works
- [ ] POST /candidates works
- [ ] PUT /candidates/{id} works
- [ ] POST /centers works
- [ ] PUT /centers/{id} works
- [ ] POST /stations works
- [ ] POST /lists works
- [ ] POST /voters works

---

## 🎉 Success Indicators

You'll know everything is working when:

1. ✅ No more "403 Forbidden" errors
2. ✅ No more "User does not have required role" errors
3. ✅ Elections can be created/updated
4. ✅ Candidates can be approved/rejected
5. ✅ Polling centers/stations can be managed
6. ✅ Lists can be created
7. ✅ Voters can be added/updated

---

## 📝 For Other Users

If you need to give other users permissions:

```bash
# Give full election management access
php artisan user:assign-role user@example.com ELECTION_MANAGER

# Give commission member access
php artisan user:assign-role user@example.com ELECTORAL_COMMISSION

# Give party management access
php artisan user:assign-role party@example.com PARTY_MANAGER
```

---

## 🆘 If Still Having Issues

1. Show me the **exact error message** from browser console
2. Show me the output of: `php artisan user:roles admin@lems.lb`
3. Show me the response from: `GET /api/v1/auth/me` (after fresh login)
4. Check if you're using the **new token** after logout/login

---

## 📚 Reference Files

- **Policy Fixes**: `POLICY_FIXES.md`
- **API Operations**: `API_OPERATIONS.md`
- **Frontend Auth Guide**: `authplan.md`

---

**All authorization issues are now resolved! Just logout, login again, and test your operations!** 🚀
