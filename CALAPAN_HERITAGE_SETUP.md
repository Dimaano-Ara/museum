# Calapan Heritage - Museum Information System

## Setup Instructions

### 1. Configure Base URL

Edit `app/config/config.php` and set your base URL:

```php
$config['base_url'] = 'http://localhost/app-dev%20hihi/';
```

Or if using a virtual host:
```php
$config['base_url'] = 'http://calapan-heritage.local/';
```

### 2. Enable Clean URLs (Optional)

The `.htaccess` file has been created for you. To remove `index.php` from URLs:

1. Make sure Apache's `mod_rewrite` module is enabled
2. In `app/config/config.php`, set:
   ```php
   $config['index_page'] = '';
   ```

### 3. Access the System

**Visitor Pages:**
- Homepage: `http://localhost/app-dev%20hihi/` or `http://localhost/app-dev%20hihi/index.php`
- Artifacts: `http://localhost/app-dev%20hihi/artifacts`
- Artifact Detail: `http://localhost/app-dev%20hihi/artifact/1`

**Admin Pages:**
- Dashboard: `http://localhost/app-dev%20hihi/admin`
- Manage Artifacts: `http://localhost/app-dev%20hihi/admin/artifacts`
- Add Artifact: `http://localhost/app-dev%20hihi/admin/add-artifact`
- Daily Remarks: `http://localhost/app-dev%20hihi/admin/remarks`
- QR Codes: `http://localhost/app-dev%20hihi/admin/qr-codes`

## Features Implemented

### ✅ Working Features

1. **Visitor Interface**
   - Landing page with hero section and featured artifacts
   - Complete artifacts catalog
   - Detailed artifact pages with image gallery
   - Two QR code system display
   - "Locate Me" button (placeholder for AR)
   - Responsive navigation

2. **Admin Dashboard**
   - Stats cards (Total Artifacts, Active QR Codes, Pending Remarks)
   - Quick actions panel
   - Recent artifacts table
   - Full CRUD interface for artifacts
   - Daily Remarks system
   - QR Code management
   - Two QR codes per artifact (Information + AR Navigation)

3. **Design System**
   - Heritage-inspired color palette
   - Custom typography (Playfair Display, Outfit, Cinzel)
   - Comprehensive component library
   - Responsive layouts
   - Accessible form elements

### 🔄 Features with Placeholders

1. **AR Navigation** - "Locate Me" button shows alert (AR implementation pending)
2. **Database Integration** - Currently using sample data arrays (database models pending)
3. **Form Submissions** - Forms have structure but need backend processing
4. **File Uploads** - Image upload interface ready (needs upload handler)
5. **QR Code Generation** - Interface ready (needs QR library integration)

## File Structure

```
app/
├── controllers/
│   ├── Admin.php          # Admin panel controller
│   ├── Home.php           # Visitor pages controller
│   └── Welcome.php        # Original default controller
├── views/
│   ├── includes/
│   │   ├── header.php           # Visitor header & navigation
│   │   ├── footer.php           # Visitor footer
│   │   ├── admin_header.php     # Admin header & sidebar
│   │   └── admin_footer.php     # Admin footer
│   ├── visitor/
│   │   ├── landing.php          # Homepage
│   │   ├── artifacts.php        # Artifacts catalog
│   │   └── artifact_detail.php  # Single artifact page
│   └── admin/
│       ├── dashboard.php        # Admin dashboard
│       ├── artifacts.php        # Manage artifacts
│       ├── add_artifact.php     # Add new artifact
│       ├── remarks.php          # View remarks
│       ├── add_remark.php       # Add remark
│       ├── qr_codes.php         # QR management
│       └── generate_qr.php      # QR code display
└── config/
    └── routes.php         # URL routing configuration

public/
└── design-system/
    ├── css/
    │   ├── variables.css  # CSS custom properties
    │   ├── typography.css # Typography system
    │   └── components.css # UI components
    └── examples/          # Original HTML examples
```

## Next Steps for Full Implementation

1. **Database Setup**
   - Create artifacts table
   - Create remarks table
   - Create models (scheme/models/)

2. **File Upload**
   - Implement image upload handling
   - Store artifact images
   - Create thumbnails

3. **QR Code Generation**
   - Install QR code library
   - Generate actual QR codes
   - Provide download functionality

4. **AR Navigation**
   - Integrate AR library
   - Set up location mapping
   - Implement navigation logic

5. **Authentication**
   - Add admin login system
   - Implement session management
   - Protect admin routes

6. **Form Validation**
   - Add server-side validation
   - Implement CSRF protection
   - Handle form submissions

## Design System

The design system is fully documented in the `design-system/` folder:
- Color palette inspired by heritage themes
- Typography using Google Fonts
- Complete component library
- Responsive layouts
- Example HTML pages

## Technology Stack

- **Framework:** LavaLust 4.4.0 (PHP MVC)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Typography:** Google Fonts (Playfair Display, Outfit, Cinzel)
- **Server:** Apache with mod_rewrite
- **PHP Version:** 7.4+

## Support

For questions or issues, refer to:
- LavaLust Documentation: https://github.com/ronmarasigan/LavaLust
- Design System Guide: `design-system/README.md`
