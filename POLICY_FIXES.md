# Policy Authorization Fixes

## Problem Summary

All POST/PUT/DELETE operations were failing with **500 Internal Server Error** or **403 Forbidden** errors because:

1. **Policies were calling Spatie methods**: `hasPermissionTo()` method doesn't exist in custom role system
2. **Policies used role NAMES instead of CODES**: 
   - ❌ `'Admin'` → ✅ `'SUPER_ADMIN'`
   - ❌ `'Election Manager'` → ✅ `'ELECTION_MANAGER'`
   - ❌ `'Super Admin'` → ✅ `'SUPER_ADMIN'`

## Error Messages You Were Seeing

```
Call to undefined method App\Models\User::hasPermissionTo()
Access forbidden: User does not have required role.
```

## What Was Fixed

### 14 Policy Files Updated

All policies now use the correct **role codes** from your custom `role` table:

| Policy File | Fixed Methods | Allowed Roles |
|------------|---------------|---------------|
| `ElectionPolicy.php` | manage() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `CandidatePolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `PollingCenterPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `PollingStationPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `VoterPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `RegistrationPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `StaffPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `StaffAssignmentPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `ListEntityPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `VotingEligibilityPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `DelegateAccreditationPolicy.php` | create(), update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `VoterOpinionPolicy.php` | view() | SUPER_ADMIN, ELECTORAL_COMMISSION |
| `CampaignEventPolicy.php` | update(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |
| `CampaignMaterialPolicy.php` | update(), approve(), delete() | SUPER_ADMIN, ELECTORAL_COMMISSION, ELECTION_MANAGER |

## Example: Before vs After

### Before (BROKEN)
```php
public function manage(User $user): bool
{
    return $user->hasRole('Super Admin') || $user->hasPermissionTo('manage-elections');
    // ❌ Role name incorrect
    // ❌ hasPermissionTo() doesn't exist
}
```

### After (FIXED)
```php
public function manage(User $user): bool
{
    return $user->hasRole('SUPER_ADMIN') 
        || $user->hasRole('ELECTORAL_COMMISSION') 
        || $user->hasRole('ELECTION_MANAGER');
    // ✅ Correct role codes
    // ✅ Uses existing hasRole() method
}
```

## Testing Your Fixes

### 1. Test Election Update
```bash
# Login as electoral commission user
POST http://127.0.0.1:8000/api/v1/auth/login
{
  "email": "commission@election.gov.lb",
  "password": "password"
}

# Update election (should work now)
PUT http://127.0.0.1:8000/api/v1/elections/{election_id}
Authorization: Bearer {token}
{
  "name": "Updated Election Name",
  "status": "Active"
}
```

### 2. Test Candidate Update
```bash
# Update candidate status (should work now)
PUT http://127.0.0.1:8000/api/v1/candidates/{candidate_id}
Authorization: Bearer {token}
{
  "status": "Approved"
}
```

### 3. Test Polling Center Update
```bash
# Update polling center (should work now)
PUT http://127.0.0.1:8000/api/v1/centers/{center_id}
Authorization: Bearer {token}
{
  "capacity": 600,
  "contact_person": "Updated Contact"
}
```

### 4. Test Polling Station Create
```bash
# Create polling station (should work now)
POST http://127.0.0.1:8000/api/v1/stations
Authorization: Bearer {token}
{
  "polling_center_id": "uuid",
  "station_number": "5",
  "capacity": 100
}
```

## Role Code Reference

Your custom role system uses these **10 role codes**:

| Role Code | Description | Access Level |
|-----------|-------------|--------------|
| `SUPER_ADMIN` | Super Administrator | Full system access |
| `ELECTORAL_COMMISSION` | Electoral Commission Member | Full election management |
| `ELECTION_MANAGER` | Election Manager | Election operations |
| `PARTY_MANAGER` | Party Manager | Party operations |
| `PARTY_DELEGATE` | Party Delegate | Voter sentiment tracking |
| `ELECTION_OBSERVER` | Election Observer | Observation & reporting |
| `STAFF_MANAGER` | Staff Manager | Staff management |
| `DATA_ANALYST` | Data Analyst | Analytics & reports |
| `CANDIDATE` | Candidate | Own profile management |
| `VOTER` | Voter | Basic voter access |

## What Should Work Now

✅ **Commission Portal**:
- User management (create, update, delete)
- Role assignment
- System administration

✅ **Election Management**:
- Elections (create, update, delete)
- Candidates (create, update, delete, status changes)
- Voters (create, update, delete)
- Lists (create, update, delete)
- Registrations (create, update, delete)

✅ **Polling Management**:
- Polling centers (create, update, delete)
- Polling stations (create, update, delete)

✅ **Staff Management**:
- Staff (create, update, delete)
- Staff assignments (create, update, delete)

✅ **Eligibility & Accreditation**:
- Voting eligibility (create, update, delete)
- Delegate accreditation (create, update, delete)

✅ **Campaign Operations**:
- Campaign materials (create, update, delete, approve)
- Campaign events (create, update, delete)

## User Role Assignment Issue

You mentioned: "I got a success that the user was updated with a new role but nothing changed"

**This is a frontend display issue**, not a backend problem. The backend is correctly:
1. Accepting the role assignment
2. Storing it in `role_assignment` table
3. Returning the user with roles loaded

**Frontend should**:
1. After successful role assignment, reload the user list
2. Display the roles array from the API response
3. Show role codes or map them to friendly names

Example response structure:
```json
{
  "success": true,
  "message": "User updated successfully",
  "data": {
    "user_id": "uuid",
    "email": "admin@lems.lb",
    "roles": [
      {
        "role_id": "uuid",
        "code": "ELECTORAL_COMMISSION",
        "name": "Electoral Commission",
        "description": "Electoral commission member"
      }
    ]
  }
}
```

## Next Steps

1. ✅ **Backend Fixed** - All policies now use correct role codes
2. ✅ **Caches Cleared** - Route, config, and application caches cleared
3. 🔄 **Test Operations** - Try your POST/PUT/DELETE operations from frontend
4. 📋 **Check Logs** - Monitor `storage/logs/laravel.log` for any remaining errors

## Common Issues to Watch For

### 1. User Doesn't Have Required Role
**Error:** `403 Forbidden - User does not have required role`
**Solution:** Assign proper role using Commission Portal:
```bash
POST /api/v1/admin/users/{user_id}/roles
{
  "roles": ["ELECTION_MANAGER"]
}
```

### 2. Token Expired
**Error:** `401 Unauthenticated`
**Solution:** Login again to get fresh token

### 3. Validation Errors
**Error:** `422 Validation failed`
**Solution:** Check required fields in API_OPERATIONS.md

## Cache Commands (if needed)

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan optimize:clear
```

## Files Modified

```
app/Policies/
├── CampaignEventPolicy.php          ✅ Fixed
├── CampaignMaterialPolicy.php       ✅ Fixed
├── CandidatePolicy.php              ✅ Fixed
├── DelegateAccreditationPolicy.php  ✅ Fixed
├── ElectionPolicy.php               ✅ Fixed (removed hasPermissionTo)
├── ListEntityPolicy.php             ✅ Fixed
├── PollingCenterPolicy.php          ✅ Fixed
├── PollingStationPolicy.php         ✅ Fixed
├── RegistrationPolicy.php           ✅ Fixed
├── StaffAssignmentPolicy.php        ✅ Fixed
├── StaffPolicy.php                  ✅ Fixed
├── VoterOpinionPolicy.php           ✅ Fixed
├── VoterPolicy.php                  ✅ Fixed
└── VotingEligibilityPolicy.php      ✅ Fixed
```

---

**All POST/PUT/DELETE operations should now work correctly with proper role-based authorization!**

Test each operation from your frontend and verify that users with `ELECTORAL_COMMISSION` or `ELECTION_MANAGER` roles can now perform all intended operations.
