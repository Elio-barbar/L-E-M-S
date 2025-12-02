# Authentication & Role-Based Access Control Implementation Plan

## Overview
This document provides a complete implementation guide for integrating authentication and role-based access control (RBAC) in the Lebanese Election Management System (LEMS) frontend.

---

## 1. Authentication Endpoints Reference

### 1.1 Login
**Endpoint:** `POST /api/v1/auth/login`

**Request:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "token": "21|xxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "data": {
    "user_id": "8371ec0f-3297-4a9e-afd5-11110b6a4b36",
    "username": "admin",
    "email": "admin@election.gov.lb",
    "first_name_en": "Admin",
    "middle_name_en": null,
    "last_name_en": "User",
    "first_name_ar": "مسؤول",
    "middle_name_ar": null,
    "last_name_ar": "النظام",
    "phone": "+96170123456",
    "status": "Active",
    "roles": [
      {
        "role_id": "5fb77b50-f69a-4b9e-bcd8-22b4800267a9",
        "code": "SUPER_ADMIN",
        "name": "Super Administrator",
        "description": "Full system access with all privileges"
      }
    ]
  }
}
```

> **Note:** The roles array is now included in the login response. If you see a response without roles, the backend has been updated to include them automatically.

**Error Response (401):**
```json
{
  "success": false,
  "message": "The provided credentials are incorrect.",
  "errors": {
    "email": ["The provided credentials are incorrect."]
  }
}
```

### 1.2 Get Current User Profile
**Endpoint:** `GET /api/v1/auth/me`

**Headers:**
```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user_id": "da660d20-4de0-4027-98bb-25e23921dfc8",
    "username": "commission",
    "email": "commission@election.gov.lb",
    "first_name_en": "Electoral",
    "middle_name_en": null,
    "last_name_en": "Commission",
    "first_name_ar": "هيئة",
    "middle_name_ar": "الإشراف",
    "last_name_ar": "على الإنتخابات",
    "phone": "+96170000002",
    "status": "Active",
    "roles": [
      {
        "role_id": "23be0df3-69e4-49c7-9738-63dd830e4a19",
        "code": "ELECTORAL_COMMISSION",
        "name": "Electoral Commission",
        "description": "Full election management and oversight"
      },
      {
        "role_id": "95d8ec74-6c09-4d02-8ec9-69b9a23b2023",
        "code": "VOTER",
        "name": "Voter",
        "description": "Registered voter with basic access"
      }
    ]
  }
}
```

> **Note:** The roles array is automatically included in the response with full role details (role_id, code, name, description). The pivot data is also included but typically not needed in the frontend.

### 1.3 Logout
**Endpoint:** `POST /api/v1/auth/logout`

**Headers:**
```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## 2. Role-Based Access Control (RBAC)

### 2.1 Available Role Codes

Use these **exact codes** for role checking (case-sensitive):

| Role Code | Role Name | Access Level |
|-----------|-----------|--------------|
| `SUPER_ADMIN` | Super Administrator | Full system access |
| `ELECTORAL_COMMISSION` | Electoral Commission | Commission portal, system oversight |
| `ELECTION_MANAGER` | Election Manager | Election management, voter management |
| `PARTY_MANAGER` | Party Manager | Party management, candidate management |
| `PARTY_DELEGATE` | Party Delegate | Party operations, list management |
| `ELECTION_OBSERVER` | Election Observer | Observation, reporting |
| `STAFF_MANAGER` | Staff Manager | Staff management, assignments |
| `DATA_ANALYST` | Data Analyst | Reports, analytics |
| `CANDIDATE` | Candidate | Candidate profile, campaign materials |
| `VOTER` | Voter | Voter registration, information |

### 2.2 Route Protection Matrix

| Route/Feature | Required Roles | Endpoint Pattern |
|---------------|----------------|------------------|
| Commission Portal | `SUPER_ADMIN`, `ELECTORAL_COMMISSION` | `/api/v1/admin/*` |
| Election Management | `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `ELECTION_MANAGER` | `/api/v1/elections/*` |
| Voter Management | `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `ELECTION_MANAGER` | `/api/v1/voters/*` |
| Candidate Management | `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `ELECTION_MANAGER` | `/api/v1/candidates/*` |
| Party Management | `PARTY_MANAGER`, `PARTY_DELEGATE` | `/api/v1/party/*` |
| Staff Management | `SUPER_ADMIN`, `ELECTORAL_COMMISSION`, `ELECTION_MANAGER` | `/api/v1/staff/*` |
| Observer Reports | `ELECTION_OBSERVER`, `ELECTORAL_COMMISSION`, `SUPER_ADMIN` | `/api/v1/observers/*` |
| Results Calculation | `ELECTORAL_COMMISSION`, `SUPER_ADMIN` | `/api/v1/results/calculate` |
| System Health | `SUPER_ADMIN`, `ELECTORAL_COMMISSION` | `/api/v1/admin/system-health` |

---

## 3. Frontend Implementation Guide

### 3.1 Step 1: Create Authentication Service

**File:** `src/services/authService.js` (or similar)

```javascript
const API_BASE_URL = 'http://localhost:8000/api/v1';

const authService = {
  /**
   * Login user and store authentication data
   */
  login: async (email, password) => {
    try {
      const response = await fetch(`${API_BASE_URL}/auth/login`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Login failed');
      }

      if (data.success) {
        // Store authentication token
        localStorage.setItem('auth_token', data.token);
        
        // Store user data including roles
        localStorage.setItem('user_data', JSON.stringify(data.data));
        
        return {
          success: true,
          user: data.data,
          token: data.token
        };
      }

      throw new Error('Login failed');
    } catch (error) {
      console.error('Login error:', error);
      throw error;
    }
  },

  /**
   * Logout user and clear storage
   */
  logout: async () => {
    const token = authService.getToken();
    
    if (token) {
      try {
        await fetch(`${API_BASE_URL}/auth/logout`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        });
      } catch (error) {
        console.error('Logout error:', error);
      }
    }

    // Clear all authentication data
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user_data');
  },

  /**
   * Get stored authentication token
   */
  getToken: () => {
    return localStorage.getItem('auth_token');
  },

  /**
   * Get current user data from storage
   */
  getCurrentUser: () => {
    const userData = localStorage.getItem('user_data');
    return userData ? JSON.parse(userData) : null;
  },

  /**
   * Check if user is authenticated
   */
  isAuthenticated: () => {
    return !!authService.getToken() && !!authService.getCurrentUser();
  },

  /**
   * Check if user has a specific role
   * @param {string} roleCode - Role code to check (e.g., 'SUPER_ADMIN')
   */
  hasRole: (roleCode) => {
    const user = authService.getCurrentUser();
    if (!user || !user.roles) return false;
    
    return user.roles.some(role => role.code === roleCode);
  },

  /**
   * Check if user has any of the specified roles
   * @param {Array<string>} roleCodes - Array of role codes
   */
  hasAnyRole: (roleCodes) => {
    const user = authService.getCurrentUser();
    if (!user || !user.roles) return false;
    
    return user.roles.some(role => roleCodes.includes(role.code));
  },

  /**
   * Check if user has all of the specified roles
   * @param {Array<string>} roleCodes - Array of role codes
   */
  hasAllRoles: (roleCodes) => {
    const user = authService.getCurrentUser();
    if (!user || !user.roles) return false;
    
    const userRoleCodes = user.roles.map(role => role.code);
    return roleCodes.every(code => userRoleCodes.includes(code));
  },

  /**
   * Get user's role names
   */
  getUserRoleNames: () => {
    const user = authService.getCurrentUser();
    if (!user || !user.roles) return [];
    
    return user.roles.map(role => role.name);
  },

  /**
   * Refresh current user data from server
   */
  refreshUserData: async () => {
    const token = authService.getToken();
    if (!token) return null;

    try {
      const response = await fetch(`${API_BASE_URL}/auth/me`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json'
        }
      });

      const data = await response.json();

      if (data.success) {
        localStorage.setItem('user_data', JSON.stringify(data.data));
        return data.data;
      }

      return null;
    } catch (error) {
      console.error('Error refreshing user data:', error);
      return null;
    }
  }
};

export default authService;
```

### 3.2 Step 2: Create API Client with Interceptor

**File:** `src/services/apiClient.js`

```javascript
import authService from './authService';

const API_BASE_URL = 'http://localhost:8000/api/v1';

/**
 * API client with automatic token injection and error handling
 */
const apiClient = {
  /**
   * Make an authenticated API request
   */
  request: async (endpoint, options = {}) => {
    const token = authService.getToken();
    
    const headers = {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      ...options.headers
    };

    // Add authorization header if token exists
    if (token) {
      headers['Authorization'] = `Bearer ${token}`;
    }

    const url = endpoint.startsWith('http') 
      ? endpoint 
      : `${API_BASE_URL}${endpoint}`;

    try {
      const response = await fetch(url, {
        ...options,
        headers
      });

      // Handle 401 Unauthorized - token expired or invalid
      if (response.status === 401) {
        authService.logout();
        window.location.href = '/login';
        throw new Error('Session expired. Please login again.');
      }

      // Handle 403 Forbidden - insufficient permissions
      if (response.status === 403) {
        throw new Error('You do not have permission to access this resource.');
      }

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || `HTTP ${response.status}`);
      }

      return data;
    } catch (error) {
      console.error('API request error:', error);
      throw error;
    }
  },

  // Convenience methods
  get: (endpoint) => apiClient.request(endpoint, { method: 'GET' }),
  
  post: (endpoint, data) => apiClient.request(endpoint, {
    method: 'POST',
    body: JSON.stringify(data)
  }),
  
  put: (endpoint, data) => apiClient.request(endpoint, {
    method: 'PUT',
    body: JSON.stringify(data)
  }),
  
  delete: (endpoint) => apiClient.request(endpoint, { method: 'DELETE' }),

  patch: (endpoint, data) => apiClient.request(endpoint, {
    method: 'PATCH',
    body: JSON.stringify(data)
  })
};

export default apiClient;
```

### 3.3 Step 3: Create Route Guards (React Example)

**File:** `src/components/ProtectedRoute.jsx`

```javascript
import React from 'react';
import { Navigate } from 'react-router-dom';
import authService from '../services/authService';

/**
 * Protected Route Component
 * Redirects to login if not authenticated
 * Redirects to unauthorized if user lacks required roles
 */
const ProtectedRoute = ({ 
  children, 
  requiredRoles = [], 
  requireAll = false 
}) => {
  const isAuthenticated = authService.isAuthenticated();
  const user = authService.getCurrentUser();

  // Not authenticated - redirect to login
  if (!isAuthenticated) {
    return <Navigate to="/login" replace />;
  }

  // Check role requirements
  if (requiredRoles.length > 0) {
    const hasAccess = requireAll
      ? authService.hasAllRoles(requiredRoles)
      : authService.hasAnyRole(requiredRoles);

    if (!hasAccess) {
      return <Navigate to="/unauthorized" replace />;
    }
  }

  return children;
};

export default ProtectedRoute;
```

**Usage in Routes:**

```javascript
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import ProtectedRoute from './components/ProtectedRoute';

function App() {
  return (
    <BrowserRouter>
      <Routes>
        {/* Public routes */}
        <Route path="/login" element={<Login />} />
        <Route path="/unauthorized" element={<Unauthorized />} />

        {/* Commission Portal - SUPER_ADMIN or ELECTORAL_COMMISSION */}
        <Route 
          path="/commission-portal/*" 
          element={
            <ProtectedRoute requiredRoles={['SUPER_ADMIN', 'ELECTORAL_COMMISSION']}>
              <CommissionPortal />
            </ProtectedRoute>
          } 
        />

        {/* Election Management */}
        <Route 
          path="/elections/*" 
          element={
            <ProtectedRoute requiredRoles={['SUPER_ADMIN', 'ELECTORAL_COMMISSION', 'ELECTION_MANAGER']}>
              <ElectionManagement />
            </ProtectedRoute>
          } 
        />

        {/* Party Management */}
        <Route 
          path="/party/*" 
          element={
            <ProtectedRoute requiredRoles={['PARTY_MANAGER', 'PARTY_DELEGATE']}>
              <PartyManagement />
            </ProtectedRoute>
          } 
        />

        {/* Dashboard - any authenticated user */}
        <Route 
          path="/dashboard" 
          element={
            <ProtectedRoute>
              <Dashboard />
            </ProtectedRoute>
          } 
        />
      </Routes>
    </BrowserRouter>
  );
}
```

### 3.4 Step 4: Create Login Component

**File:** `src/pages/Login.jsx`

```javascript
import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import authService from '../services/authService';

const Login = () => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const result = await authService.login(email, password);
      
      if (result.success) {
        // Redirect based on user role
        const user = result.user;
        
        if (authService.hasAnyRole(['SUPER_ADMIN', 'ELECTORAL_COMMISSION'])) {
          navigate('/commission-portal');
        } else if (authService.hasRole('ELECTION_MANAGER')) {
          navigate('/elections');
        } else if (authService.hasAnyRole(['PARTY_MANAGER', 'PARTY_DELEGATE'])) {
          navigate('/party');
        } else {
          navigate('/dashboard');
        }
      }
    } catch (err) {
      setError(err.message || 'Login failed. Please check your credentials.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="login-container">
      <form onSubmit={handleSubmit}>
        <h2>Login to LEMS</h2>
        
        {error && <div className="error-message">{error}</div>}
        
        <div className="form-group">
          <label>Email</label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            required
            disabled={loading}
          />
        </div>
        
        <div className="form-group">
          <label>Password</label>
          <input
            type="password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
            disabled={loading}
          />
        </div>
        
        <button type="submit" disabled={loading}>
          {loading ? 'Logging in...' : 'Login'}
        </button>
      </form>
    </div>
  );
};

export default Login;
```

### 3.5 Step 5: Role-Based UI Components

**File:** `src/components/RoleBasedAccess.jsx`

```javascript
import authService from '../services/authService';

/**
 * Component that renders children only if user has required roles
 */
export const RequireRole = ({ roles, requireAll = false, children, fallback = null }) => {
  const hasAccess = requireAll
    ? authService.hasAllRoles(roles)
    : authService.hasAnyRole(roles);

  return hasAccess ? children : fallback;
};

/**
 * Component that renders children only if user does NOT have specified roles
 */
export const RequireNoRole = ({ roles, children, fallback = null }) => {
  const hasRole = authService.hasAnyRole(roles);
  return !hasRole ? children : fallback;
};

/**
 * Hook for accessing auth state in components
 */
export const useAuth = () => {
  const user = authService.getCurrentUser();
  const isAuthenticated = authService.isAuthenticated();

  return {
    user,
    isAuthenticated,
    hasRole: authService.hasRole,
    hasAnyRole: authService.hasAnyRole,
    hasAllRoles: authService.hasAllRoles,
    logout: authService.logout
  };
};
```

**Usage Example:**

```javascript
import { RequireRole, useAuth } from '../components/RoleBasedAccess';

const Dashboard = () => {
  const { user, logout } = useAuth();

  return (
    <div>
      <h1>Welcome, {user.first_name_en} {user.last_name_en}</h1>
      <p>Roles: {user.roles.map(r => r.name).join(', ')}</p>

      {/* Only show to admins and commission */}
      <RequireRole roles={['SUPER_ADMIN', 'ELECTORAL_COMMISSION']}>
        <section>
          <h2>Commission Portal</h2>
          <a href="/commission-portal">Access Commission Portal</a>
        </section>
      </RequireRole>

      {/* Show to election managers */}
      <RequireRole roles={['ELECTION_MANAGER', 'ELECTORAL_COMMISSION', 'SUPER_ADMIN']}>
        <section>
          <h2>Election Management</h2>
          <a href="/elections">Manage Elections</a>
        </section>
      </RequireRole>

      {/* Show to party managers */}
      <RequireRole roles={['PARTY_MANAGER', 'PARTY_DELEGATE']}>
        <section>
          <h2>Party Management</h2>
          <a href="/party">Manage Party</a>
        </section>
      </RequireRole>

      <button onClick={logout}>Logout</button>
    </div>
  );
};
```

---

## 4. Commission Portal Endpoints

Once authenticated with `SUPER_ADMIN` or `ELECTORAL_COMMISSION` role:

### 4.1 System Statistics
```
GET /api/v1/admin/statistics

Response:
{
  "success": true,
  "data": {
    "users": {
      "total": 10,
      "active": 10,
      "by_role": {
        "Super Administrator": 1,
        "Election Manager": 2,
        ...
      }
    },
    "audit_logs": {
      "total": 0,
      "last_24h": 0,
      "last_week": 0
    },
    "system": {
      "roles": 11,
      "elections": 2,
      "voters": 104,
      "candidates": 30
    }
  }
}
```

### 4.2 User Management

**Get all users:**
```
GET /api/v1/admin/users?search=john&role=ELECTION_MANAGER&per_page=20
```

**Get specific user:**
```
GET /api/v1/admin/users/{user_id}
```

**Create user:**
```
POST /api/v1/admin/users
{
  "username": "john_doe",
  "email": "john@lems.gov.lb",
  "password": "SecurePass123!",
  "first_name_en": "John",
  "last_name_en": "Doe",
  "phone": "+96170123456",
  "roles": ["ELECTION_MANAGER"]
}
```

**Update user:**
```
PUT /api/v1/admin/users/{user_id}
{
  "first_name_en": "John",
  "last_name_en": "Smith",
  "status": "Active"
}
```

**Delete user:**
```
DELETE /api/v1/admin/users/{user_id}
```

### 4.3 Role Management

**Get all roles:**
```
GET /api/v1/admin/roles
```

**Assign roles to user:**
```
POST /api/v1/admin/users/{user_id}/roles
{
  "roles": ["ELECTION_MANAGER", "DATA_ANALYST"]
}
```

**Remove role from user:**
```
DELETE /api/v1/admin/users/{user_id}/roles/{role_code}
```

### 4.4 Audit Logs

```
GET /api/v1/admin/audit-logs?user_id=xxx&action=create_user&per_page=50
```

### 4.5 System Health

```
GET /api/v1/admin/system-health

Response:
{
  "success": true,
  "data": {
    "total_users": 10,
    "total_voters": 104,
    "total_candidates": 30,
    "active_elections": 0,
    "pending_complaints": 0,
    "system_status": "healthy"
  }
}
```

---

## 5. Testing & Validation

### 5.1 Test Accounts

**Super Administrator:**
```
Email: admin@election.gov.lb
Password: Password123!
Roles: SUPER_ADMIN
Access: Full system access, commission portal
```

### 5.2 Testing Checklist

- [ ] **Login Flow**
  - [ ] Successful login stores token and user data
  - [ ] Failed login shows appropriate error message
  - [ ] Invalid credentials are rejected
  - [ ] User status "Active" is required for login

- [ ] **Token Management**
  - [ ] Token is sent in Authorization header
  - [ ] 401 responses clear token and redirect to login
  - [ ] Token persists across page refreshes
  - [ ] Logout clears token and user data

- [ ] **Role-Based Access**
  - [ ] Routes are protected based on role requirements
  - [ ] UI elements show/hide based on roles
  - [ ] 403 errors handled gracefully
  - [ ] Role codes match exactly (case-sensitive)

- [ ] **Commission Portal**
  - [ ] Only SUPER_ADMIN and ELECTORAL_COMMISSION can access
  - [ ] Statistics endpoint returns data
  - [ ] User management CRUD operations work
  - [ ] Role assignment works correctly
  - [ ] Audit logs display properly

- [ ] **Security**
  - [ ] Passwords are never stored in localStorage
  - [ ] Token is cleared on logout
  - [ ] Unauthorized access redirects properly
  - [ ] Backend validation is in place (frontend is just UX)

---

## 6. Common API Patterns

### 6.1 Making Authenticated Requests

```javascript
import apiClient from './services/apiClient';

// Get statistics
const getStatistics = async () => {
  const data = await apiClient.get('/admin/statistics');
  return data;
};

// Get users with filters
const getUsers = async (filters) => {
  const queryString = new URLSearchParams(filters).toString();
  const data = await apiClient.get(`/admin/users?${queryString}`);
  return data;
};

// Create user
const createUser = async (userData) => {
  const data = await apiClient.post('/admin/users', userData);
  return data;
};

// Update user
const updateUser = async (userId, updates) => {
  const data = await apiClient.put(`/admin/users/${userId}`, updates);
  return data;
};

// Delete user
const deleteUser = async (userId) => {
  const data = await apiClient.delete(`/admin/users/${userId}`);
  return data;
};
```

### 6.2 Error Handling Pattern

```javascript
const handleApiCall = async (apiFunction) => {
  try {
    const result = await apiFunction();
    return { success: true, data: result };
  } catch (error) {
    console.error('API Error:', error);
    
    // Handle specific error types
    if (error.message.includes('Session expired')) {
      // Already handled by apiClient, user redirected to login
      return { success: false, error: 'Session expired' };
    }
    
    if (error.message.includes('permission')) {
      return { success: false, error: 'Insufficient permissions' };
    }
    
    return { 
      success: false, 
      error: error.message || 'An unexpected error occurred' 
    };
  }
};

// Usage
const result = await handleApiCall(() => apiClient.get('/admin/statistics'));
if (result.success) {
  console.log('Data:', result.data);
} else {
  console.error('Error:', result.error);
}
```

---

## 7. Security Best Practices

### 7.1 Frontend Security
- ✅ Never store passwords in localStorage
- ✅ Always use HTTPS in production
- ✅ Clear all storage on logout
- ✅ Validate on both frontend and backend
- ✅ Use secure, httpOnly cookies for tokens (if implementing)
- ✅ Implement CSRF protection if using cookies
- ✅ Sanitize user input before displaying
- ✅ Don't expose sensitive data in console logs

### 7.2 Token Management
- ✅ Store token in localStorage (or httpOnly cookie)
- ✅ Send token in Authorization header
- ✅ Clear token on 401 responses
- ✅ Implement token refresh if needed
- ✅ Set reasonable token expiration times
- ✅ Never send token in URL parameters

### 7.3 Role Validation
- ✅ Always validate roles on backend
- ✅ Frontend role checks are for UX only
- ✅ Use exact role codes (case-sensitive)
- ✅ Don't trust frontend role data
- ✅ Backend enforces all access controls

---

## 8. Troubleshooting Guide

### Issue: 401 Unauthorized on all requests
**Solution:** Check that token is being sent correctly in Authorization header

### Issue: User can see UI but gets 403 on API calls
**Solution:** Verify role codes match exactly. Backend uses codes like `SUPER_ADMIN` not names like `Super Administrator`

### Issue: Login succeeds but user data is null
**Solution:** Check that response structure matches and you're accessing `data.data` not just `data`

### Issue: Role checking not working
**Solution:** Ensure you're checking `role.code` not `role.name`. Codes are used for authorization.

### Issue: Token persists but user is redirected to login
**Solution:** Check that both token AND user data exist. If user data is missing, authentication fails.

### Issue: Can't access commission portal
**Solution:** Verify user has `SUPER_ADMIN` or `ELECTORAL_COMMISSION` role code

---

## 9. Implementation Timeline

### Phase 1: Authentication (Day 1-2)
- [ ] Create authService
- [ ] Create apiClient
- [ ] Implement login page
- [ ] Implement logout functionality
- [ ] Test authentication flow

### Phase 2: Route Protection (Day 2-3)
- [ ] Create ProtectedRoute component
- [ ] Implement route guards
- [ ] Add role-based routing
- [ ] Test unauthorized access

### Phase 3: Role-Based UI (Day 3-4)
- [ ] Create RequireRole components
- [ ] Implement conditional rendering
- [ ] Add role-based navigation
- [ ] Test different user roles

### Phase 4: Commission Portal (Day 4-5)
- [ ] Implement statistics dashboard
- [ ] Create user management UI
- [ ] Add role assignment UI
- [ ] Test all admin endpoints

### Phase 5: Testing & Polish (Day 5-6)
- [ ] End-to-end testing
- [ ] Error handling improvements
- [ ] UI/UX refinements
- [ ] Security review

---

## 10. API Quick Reference

| Endpoint | Method | Role Required | Description |
|----------|--------|---------------|-------------|
| `/auth/login` | POST | None | Login |
| `/auth/logout` | POST | Any | Logout |
| `/auth/me` | GET | Any | Current user |
| `/admin/statistics` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | System stats |
| `/admin/users` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | List users |
| `/admin/users/{id}` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | Get user |
| `/admin/users` | POST | SUPER_ADMIN, ELECTORAL_COMMISSION | Create user |
| `/admin/users/{id}` | PUT | SUPER_ADMIN, ELECTORAL_COMMISSION | Update user |
| `/admin/users/{id}` | DELETE | SUPER_ADMIN, ELECTORAL_COMMISSION | Delete user |
| `/admin/users/{id}/roles` | POST | SUPER_ADMIN, ELECTORAL_COMMISSION | Assign roles |
| `/admin/roles` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | List roles |
| `/admin/audit-logs` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | Audit logs |
| `/admin/system-health` | GET | SUPER_ADMIN, ELECTORAL_COMMISSION | System health |

---

## Support

For backend API issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Verify database schema matches expected structure
- Test endpoints with Postman/Thunder Client before frontend integration

For frontend integration issues:
- Check browser console for errors
- Verify token is being sent in requests
- Confirm role codes match backend expectations
- Test with provided test account first
