# 🎯 Authentication System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                    CALAPAN HERITAGE AUTH SYSTEM                 │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                         USER INTERFACES                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐         │
│  │  login.php   │  │ signup.php   │  │forgot_pass.  │         │
│  │              │  │              │  │    .php      │         │
│  │ ✓ Email      │  │ ✓ Username   │  │ ✓ Email      │         │
│  │ ✓ Password   │  │ ✓ Email      │  │   Input      │         │
│  │ ✓ Remember   │  │ ✓ Password   │  │              │         │
│  │ ✓ Google Btn │  │ ✓ Google Btn │  │ 🔒 Lock Icon │         │
│  └──────────────┘  └──────────────┘  └──────────────┘         │
│                                                                  │
│                    ┌──────────────┐                             │
│                    │reset_pass.   │                             │
│                    │    .php      │                             │
│                    │              │                             │
│                    │ ✓ New Pass   │                             │
│                    │ ✓ Confirm    │                             │
│                    │ 🔑 Key Icon  │                             │
│                    └──────────────┘                             │
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                      ROUTING LAYER                               │
├─────────────────────────────────────────────────────────────────┤
│                      app/config/routes.php                       │
│                                                                  │
│  POST /auth/login              → Auth::login()                  │
│  POST /auth/signup             → Auth::signup()                 │
│  GET  /auth/google             → Auth::google()                 │
│  GET  /auth/google/callback    → Auth::google_callback()        │
│  POST /auth/forgot-password    → Auth::forgot_password()        │
│  POST /auth/reset-password/{token} → Auth::reset_password()     │
│  GET  /auth/logout             → Auth::logout()                 │
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                     CONTROLLER LAYER                             │
├─────────────────────────────────────────────────────────────────┤
│                    app/controllers/Auth.php                      │
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐│
│  │ login()                                                     ││
│  │  • Validate credentials                                    ││
│  │  • Create session                                          ││
│  │  • Handle remember me                                      ││
│  │  • Redirect to dashboard                                   ││
│  └────────────────────────────────────────────────────────────┘│
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐│
│  │ google() / google_callback()                               ││
│  │  • Redirect to Google OAuth                                ││
│  │  • Exchange code for token                                 ││
│  │  • Get user info                                           ││
│  │  • Create/update user                                      ││
│  │  • Login user                                              ││
│  └────────────────────────────────────────────────────────────┘│
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐│
│  │ forgot_password()                                          ││
│  │  • Generate random token                                   ││
│  │  • Save to database                                        ││
│  │  • Send email with link                                    ││
│  └────────────────────────────────────────────────────────────┘│
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐│
│  │ reset_password($token)                                     ││
│  │  • Verify token validity                                   ││
│  │  • Check expiration                                        ││
│  │  • Update password                                         ││
│  │  • Delete token                                            ││
│  └────────────────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                       MODEL LAYER                                │
├─────────────────────────────────────────────────────────────────┤
│                    app/models/User_model.php                     │
│                                                                  │
│  • login($email, $password)                                     │
│  • create_user($data)                                           │
│  • get_by_email($email)                                         │
│  • email_exists($email)                                         │
│  • save_reset_token($user_id, $token, $expires)                │
│  • verify_reset_token($token)                                   │
│  • delete_reset_token($user_id)                                 │
│  • save_remember_token($user_id, $token, $expires)             │
│  • verify_remember_token($token)                                │
│  • delete_remember_token($user_id)                              │
│  • update_role($user_id, $role)                                 │
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                      DATABASE LAYER                              │
├─────────────────────────────────────────────────────────────────┤
│                MySQL Database: calapan_heritage                  │
│                                                                  │
│  ┌─────────────────────┐     ┌──────────────────────────┐     │
│  │       users         │     │  password_reset_tokens   │     │
│  ├─────────────────────┤     ├──────────────────────────┤     │
│  │ id                  │     │ id                       │     │
│  │ username            │     │ user_id (FK)             │     │
│  │ email               │◄────┤ token                    │     │
│  │ password            │     │ expires_at               │     │
│  │ role                │     │ created_at               │     │
│  │ google_id           │     └──────────────────────────┘     │
│  │ mfa_enabled         │                                       │
│  │ mfa_secret          │     ┌──────────────────────────┐     │
│  │ created_at          │     │   remember_tokens        │     │
│  └─────────────────────┘     ├──────────────────────────┤     │
│            △                 │ id                       │     │
│            │                 │ user_id (FK)             │     │
│            └─────────────────┤ token                    │     │
│                              │ expires_at               │     │
│                              │ created_at               │     │
│                              └──────────────────────────┘     │
│                                                                 │
│  ┌──────────────────────┐    ┌──────────────────────────┐    │
│  │   backup_codes       │    │    login_history         │    │
│  ├──────────────────────┤    ├──────────────────────────┤    │
│  │ id                   │    │ id                       │    │
│  │ user_id (FK)         │    │ user_id (FK)             │    │
│  │ code                 │    │ ip_address               │    │
│  │ used                 │    │ user_agent               │    │
│  │ created_at           │    │ login_time               │    │
│  │ used_at              │    │ login_method             │    │
│  └──────────────────────┘    └──────────────────────────┘    │
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                    AUTHORIZATION LAYER                           │
├─────────────────────────────────────────────────────────────────┤
│                  app/libraries/Permissions.php                   │
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐│
│  │ ROLE HIERARCHY                                             ││
│  │                                                            ││
│  │  Admin (Level 3)    →  Full Access                        ││
│  │     │                                                      ││
│  │     ▼                                                      ││
│  │  Curator (Level 2)  →  Edit/Add/Delete Content            ││
│  │     │                                                      ││
│  │     ▼                                                      ││
│  │  Viewer (Level 1)   →  Read-Only Access                   ││
│  └────────────────────────────────────────────────────────────┘│
│                                                                  │
│  Methods:                                                        │
│  • check($required_role) → bool                                 │
│  • require($role, $redirect_to)                                 │
│  • can($action) → bool                                          │
│  • isAdmin() / isCurator() / isViewer()                         │
│  • getRoleBadge($role) → HTML                                   │
└─────────────────────────────────────────────────────────────────┘

                              ▼

┌─────────────────────────────────────────────────────────────────┐
│                      SESSION LAYER                               │
├─────────────────────────────────────────────────────────────────┤
│                       PHP $_SESSION                              │
│                                                                  │
│  $_SESSION['user_id']           → 3                             │
│  $_SESSION['email']             → 'admin@example.com'           │
│  $_SESSION['username']          → 'admin-kevin'                 │
│  $_SESSION['role']              → 'Admin'                       │
│  $_SESSION['admin_logged_in']   → true                          │
│                                                                  │
│  Cookie: remember_token         → 64-char random token          │
│          HttpOnly: true                                         │
│          Expires: 30 days                                       │
└─────────────────────────────────────────────────────────────────┘

═══════════════════════════════════════════════════════════════════

                      AUTHENTICATION FLOWS

═══════════════════════════════════════════════════════════════════

┌─────────────────────────────────────────────────────────────────┐
│                    NORMAL LOGIN FLOW                             │
└─────────────────────────────────────────────────────────────────┘

  User                Browser            Auth.php         User_model
   │                    │                    │                │
   │  Enter Email/Pass  │                    │                │
   ├──────────────────►│ POST /auth/login   │                │
   │                    ├───────────────────►│                │
   │                    │                    │ login($email)  │
   │                    │                    ├───────────────►│
   │                    │                    │                │
   │                    │                    │ verify_password│
   │                    │                    │◄───────────────┤
   │                    │                    │                │
   │                    │  Create Session    │                │
   │                    │◄───────────────────┤                │
   │                    │                    │                │
   │  Redirect to       │  Set Cookie        │                │
   │    Dashboard       │  (if remember me)  │                │
   │◄───────────────────┤                    │                │
   │                    │                    │                │

┌─────────────────────────────────────────────────────────────────┐
│                   GOOGLE OAUTH FLOW                              │
└─────────────────────────────────────────────────────────────────┘

  User          Browser       Auth.php      Google        User_model
   │               │              │             │              │
   │ Click Google  │              │             │              │
   │     Button    │              │             │              │
   ├──────────────►│ GET /auth/   │             │              │
   │               │    google    │             │              │
   │               ├─────────────►│ Redirect to │              │
   │               │              │   Google    │              │
   │               │              ├────────────►│              │
   │               │              │             │              │
   │               │  Google Login Page         │              │
   │◄──────────────┴──────────────┴─────────────┤              │
   │                                             │              │
   │ Authorize App                               │              │
   ├────────────────────────────────────────────►│              │
   │                                             │              │
   │               │              │  Callback    │              │
   │               │              │  with code   │              │
   │               │              │◄─────────────┤              │
   │               │              │              │              │
   │               │              │ Exchange code│              │
   │               │              │ for token    │              │
   │               │              ├─────────────►│              │
   │               │              │              │              │
   │               │              │ Get user info│              │
   │               │              │◄─────────────┤              │
   │               │              │              │              │
   │               │              │ Create/find user            │
   │               │              ├─────────────────────────────►│
   │               │              │                              │
   │               │              │ Create session               │
   │               │◄─────────────┤                              │
   │               │              │                              │
   │  Redirect to Dashboard       │                              │
   │◄──────────────┤              │                              │

┌─────────────────────────────────────────────────────────────────┐
│                  PASSWORD RESET FLOW                             │
└─────────────────────────────────────────────────────────────────┘

  User         Browser      Auth.php     User_model    Email Service
   │              │             │             │               │
   │ Click Forgot │             │             │               │
   │   Password   │             │             │               │
   ├─────────────►│ GET forgot  │             │               │
   │              │   -password │             │               │
   │              ├────────────►│             │               │
   │              │             │             │               │
   │ Enter Email  │             │             │               │
   ├─────────────►│ POST forgot │             │               │
   │              │   -password │             │               │
   │              ├────────────►│             │               │
   │              │             │ Generate    │               │
   │              │             │  token      │               │
   │              │             │             │               │
   │              │             │ Save token  │               │
   │              │             ├────────────►│               │
   │              │             │             │               │
   │              │             │ Send email with link        │
   │              │             ├─────────────────────────────►│
   │              │             │                              │
   │              │  Success    │                              │
   │◄─────────────┴─────────────┤                              │
   │                            │                              │
   │ Check Email                │                              │
   ├────────────────────────────┴──────────────────────────────┤
   │                                                            │
   │ Click Reset Link (with token)                             │
   ├───────────────────────────────────────────────────────────►│
   │                            │                              │
   │              │ GET reset-  │                              │
   │              │ password/   │                              │
   │              │  {token}    │                              │
   │              ├────────────►│ Verify token                 │
   │              │             ├────────────►│                │
   │              │             │             │                │
   │ Enter New    │             │ Token valid │                │
   │  Password    │             │◄────────────┤                │
   │              │             │             │                │
   ├─────────────►│ POST reset  │             │                │
   │              │  -password  │             │                │
   │              ├────────────►│ Update pass │                │
   │              │             ├────────────►│                │
   │              │             │             │                │
   │              │             │ Delete token│                │
   │              │             ├────────────►│                │
   │              │             │             │                │
   │              │  Redirect   │             │                │
   │              │  to login   │             │                │
   │◄─────────────┴─────────────┤             │                │

┌─────────────────────────────────────────────────────────────────┐
│                   REMEMBER ME FLOW                               │
└─────────────────────────────────────────────────────────────────┘

  User          Browser        Auth.php       User_model    Database
   │               │               │               │             │
   │ Login with    │               │               │             │
   │ Remember Me   │               │               │             │
   ├──────────────►│ POST login    │               │             │
   │               ├──────────────►│               │             │
   │               │               │ Verify login  │             │
   │               │               ├──────────────►│             │
   │               │               │               │             │
   │               │               │ Generate token│             │
   │               │               │               │             │
   │               │               │ Save token    │             │
   │               │               ├──────────────►│ INSERT      │
   │               │               │               ├────────────►│
   │               │               │               │             │
   │               │ Set cookie    │               │             │
   │               │ (30 days)     │               │             │
   │◄──────────────┴───────────────┤               │             │
   │                               │               │             │
   │ Close Browser                 │               │             │
   │                               │               │             │
   │ [30 days later]               │               │             │
   │                               │               │             │
   │ Visit Site    │               │               │             │
   ├──────────────►│ GET /admin    │               │             │
   │               │ (cookie sent) │               │             │
   │               ├──────────────►│               │             │
   │               │               │ Verify token  │             │
   │               │               ├──────────────►│ SELECT      │
   │               │               │               ├────────────►│
   │               │               │               │             │
   │               │               │ Token valid   │             │
   │               │               │◄──────────────┤             │
   │               │               │               │             │
   │               │ Create session│               │             │
   │               │ Auto-login    │               │             │
   │◄──────────────┴───────────────┤               │             │
   │                               │               │             │
   │ Dashboard     │               │               │             │
   │  (logged in)  │               │               │             │

═══════════════════════════════════════════════════════════════════

                      ROLE PERMISSIONS

═══════════════════════════════════════════════════════════════════

┌─────────────────────────────────────────────────────────────────┐
│  ACTION                    │ Viewer │ Curator │ Admin           │
├────────────────────────────┼────────┼─────────┼─────────────────┤
│  View Dashboard            │   ✅   │   ✅    │   ✅            │
│  View Artifacts            │   ✅   │   ✅    │   ✅            │
│  Add Artifact              │   ❌   │   ✅    │   ✅            │
│  Edit Artifact             │   ❌   │   ✅    │   ✅            │
│  Delete Artifact           │   ❌   │   ✅    │   ✅            │
│  Add Remark                │   ❌   │   ✅    │   ✅            │
│  Edit Remark               │   ❌   │   ✅    │   ✅            │
│  Generate QR Code          │   ❌   │   ✅    │   ✅            │
│  View Reports              │   ❌   │   ✅    │   ✅            │
│  Manage Users              │   ❌   │   ❌    │   ✅            │
│  Change Roles              │   ❌   │   ❌    │   ✅            │
│  Delete Users              │   ❌   │   ❌    │   ✅            │
│  System Settings           │   ❌   │   ❌    │   ✅            │
└─────────────────────────────────────────────────────────────────┘

═══════════════════════════════════════════════════════════════════

This architecture provides:
• Multiple authentication methods (password, OAuth)
• Secure token-based password reset
• Persistent login via cookies
• Role-based access control
• Comprehensive audit trail
• MFA-ready infrastructure

