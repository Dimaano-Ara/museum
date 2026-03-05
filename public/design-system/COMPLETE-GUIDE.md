# 🎨 Calapan Heritage System - Complete Design Guide

**Project Title:** Calapan Heritage: An Augmented Reality and Smart QR–Driven Artifact Inventory and Museum Information System for the Museum of Calapan City

## 📋 Table of Contents

1. [Project Overview](#project-overview)
2. [Quick Start](#quick-start)
3. [Design Philosophy](#design-philosophy)
4. [File Structure](#file-structure)
5. [Implementation Guide](#implementation-guide)
6. [Figma Workflow](#figma-workflow)
7. [Development Workflow](#development-workflow)
8. [Best Practices](#best-practices)

---

## 📖 Project Overview

### System Description

The Calapan Heritage System modernizes the Museum of Calapan City by integrating QR code technology and Augmented Reality (AR) to enhance visitor experience and museum management.

### Key Features

**Two QR Code System:**
1. **Artifact Information QR Code** - Displays artifact name, description, and date of arrival
2. **AR Navigation QR Code** - Activates AR-based directional guidance

**Visitor Module:**
- Scan QR codes to access artifact information
- Click "Locate Me" button to enable AR navigation
- AR displays directional guides on screen to locate artifacts or museum sections
- Mobile-friendly, responsive interface
- Multi-language support (Filipino and English)

**Admin Module:**
- Secure login and authentication
- Add, edit, delete artifact records
- Manage artifact details (name, description, date of arrival)
- **Remarks feature** for daily checking (complete or missing)
- Generate summary and inventory reports
- Dashboard for monitoring all artifacts

### Objectives

**General Objective:**
Develop an AR and Smart QR-Driven system that improves museum operations, visitor navigation, and artifact record management.

**Specific Objectives:**
- Design a web-based system displaying artifact information
- Implement two QR codes (information + AR navigation)
- Integrate AR navigation with "Locate Me" functionality
- Allow administrators to manage artifact records efficiently
- Include Remarks feature for daily artifact status tracking

---

## 🚀 Quick Start

### For Designers (Figma)

1. **Read the documentation:**
   - `colors.md` - Complete color palette
   - `typography.md` - Font system
   - `components.md` - UI components
   - `figma-import-guide.md` - Step-by-step Figma setup

2. **Import into Figma:**
   - Use `figma-styles.json` as reference
   - Follow the import guide to create color and text styles
   - Build components using specifications

3. **View examples:**
   - Open `examples/landing-page.html` in browser
   - Open `examples/artifact-info.html` in browser
   - Open `examples/dashboard.html` in browser

### For Developers (Code)

1. **Include CSS files:**
   ```html
   <link rel="stylesheet" href="design-system/css/variables.css">
   <link rel="stylesheet" href="design-system/css/typography.css">
   <link rel="stylesheet" href="design-system/css/components.css">
   ```

2. **Use CSS variables:**
   ```css
   .my-component {
     background-color: var(--color-emerald-green);
     padding: var(--space-lg);
     border-radius: var(--radius-lg);
   }
   ```

3. **Use utility classes:**
   ```html
   <h1 class="h1">Page Title</h1>
   <p class="body-large">Large body text</p>
   <button class="btn btn-primary">Click Me</button>
   ```

---

## 🎯 Design Philosophy

### Core Principles

**Heritage meets Technology**
- Blend cultural sophistication with digital innovation
- Respect traditional aesthetics while embracing modern UI/UX
- Create timeless designs that honor the past and embrace the future

**User-Centered Design**
- Prioritize accessibility (WCAG 2.1 AA minimum)
- Ensure intuitive navigation for all user types
- Design for both museum visitors and administrators

**Visual Hierarchy**
- Use the display font (Playfair Display) for important headings
- Use the body font (Outfit) for readability
- Create clear visual separation between sections

### Color Strategy

- **Emerald Green (#284139)**: Authority, heritage, trust - Used for navigation and primary actions
- **Egyptian Earth (#BB6830)**: Action, warmth, emphasis - Used for CTA buttons like "Locate Me"
- **Pale Gold (#F8D794)**: Highlight, success, luxury - Used for AR guides and success states
- **Wasabi (#809076)**: Calm, natural, supporting - Used for section backgrounds
- **Noir (#111A19)**: Sophistication, elegance, depth - Used for admin dashboard

### Key System Requirements

**Two QR Codes:**
1. Artifact Information - Displays name, description, date of arrival
2. AR Navigation - Activates "Locate Me" feature with camera-based AR guidance

**AR Navigation Feature:**
- Requires camera permission
- Displays directional guides on screen
- Helps locate specific artifacts or museum sections

**Remarks System:**
- Daily checking feature for administrators
- Track artifact status: Complete or Missing
- Maintain proper monitoring and preservation

---

## 📁 File Structure

```
design-system/
├── README.md                      # This file
├── colors.md                      # Color palette documentation
├── typography.md                  # Typography system
├── components.md                  # Component specifications
├── layout-guidelines.md           # Layout & spacing
├── figma-import-guide.md         # Figma setup instructions
├── figma-styles.json             # JSON reference for developers
│
├── css/
│   ├── variables.css             # CSS custom properties
│   ├── typography.css            # Typography styles
│   └── components.css            # Component styles
│
└── examples/
    ├── landing-page.html         # Visitor landing page
    ├── artifact-info.html        # Artifact detail page
    └── dashboard.html            # Admin dashboard
```

---

## 🛠️ Implementation Guide

### Step 1: Setup Base Styles

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calapan Heritage System</title>
  
  <!-- Design System CSS -->
  <link rel="stylesheet" href="design-system/css/variables.css">
  <link rel="stylesheet" href="design-system/css/typography.css">
  <link rel="stylesheet" href="design-system/css/components.css">
</head>
<body>
  <!-- Your content here -->
</body>
</html>
```

### Step 2: Use the Container System

```html
<section class="section">
  <div class="container">
    <!-- Content automatically centered with max-width: 1440px -->
    <h2 class="h2 section-title">Section Title</h2>
    <!-- Grid or content here -->
  </div>
</section>
```

### Step 3: Build with Components

```html
<!-- Navigation -->
<nav class="navbar">
  <a href="#" class="navbar-logo">Calapan Heritage</a>
  <ul class="navbar-links">
    <li><a href="#" class="navbar-link active">Home</a></li>
    <li><a href="#" class="navbar-link">Artifacts</a></li>
  </ul>
</nav>

<!-- Buttons -->
<button class="btn btn-primary">Primary Action</button>
<button class="btn btn-secondary">Secondary Action</button>

<!-- Cards -->
<div class="artifact-card">
  <img src="..." class="artifact-card-image">
  <div class="artifact-card-body">
    <h3 class="artifact-card-title">Artifact Name</h3>
    <p class="artifact-card-category">Category</p>
    <p class="artifact-card-date">Added: Date</p>
    <button class="btn btn-primary btn-sm">View Details</button>
  </div>
</div>
```

### Step 4: Responsive Design

All components are mobile-first and responsive by default:

```css
/* Mobile: Base styles (default) */
.hero-title {
  font-size: 2.5rem;
}

/* Tablet: 768px+ */
@media (min-width: 768px) {
  .hero-title {
    font-size: 3rem;
  }
}

/* Desktop: 1024px+ */
@media (min-width: 1024px) {
  .hero-title {
    font-size: 4rem;
  }
}
```

---

## 🎨 Figma Workflow

### Phase 1: Setup (1-2 hours)

1. **Create new Figma file:**
   - Name: "Calapan Heritage System"
   - Create pages: Cover, Colors, Typography, Components, Templates

2. **Import Google Fonts:**
   - Playfair Display (400, 600, 700)
   - Outfit (300, 400, 500, 600, 700)
   - Cinzel (400, 600, 700)

3. **Create Color Styles:**
   - Follow `figma-import-guide.md` section 2
   - Create 12 color styles from the palette

4. **Create Text Styles:**
   - Follow `figma-import-guide.md` section 3
   - Create 14 text styles

5. **Create Effect Styles (Shadows):**
   - Follow `figma-import-guide.md` section 4
   - Create 6 shadow styles

### Phase 2: Components (2-3 hours)

1. **Build button components:**
   - Primary, Secondary, Ghost, Icon variants
   - Create states: Default, Hover, Active, Disabled

2. **Build card components:**
   - Artifact Card
   - Stats Card
   - Info Card

3. **Build navigation components:**
   - Top Navigation Bar
   - Sidebar
   - Breadcrumb

4. **Build form components:**
   - Input Field
   - Select Dropdown
   - Checkbox/Radio
   - Textarea

### Phase 3: Page Templates (3-4 hours)

1. **Landing Page (Visitor):**
   - Hero section (100vh)
   - Featured artifacts grid
   - About section (2-column)
   - Features grid
   - Footer

2. **Artifact Info Page:**
   - Navigation
   - 2-column layout (image + details)
   - Metadata cards
   - Related artifacts

3. **Admin Dashboard:**
   - Sidebar navigation
   - Stats cards row
   - Charts section
   - Recent activity
   - Data table

### Phase 4: Prototyping (1-2 hours)

1. **Add interactions:**
   - Button hover states
   - Modal open/close
   - Page transitions

2. **Create flows:**
   - Visitor journey: Home → Artifact → AR View
   - Admin flow: Dashboard → Add Artifact → Save

---

## 💻 Development Workflow

### For LavaLust Framework Integration

1. **Place design system in public folder:**
   ```
   public/
   └── design-system/
       ├── css/
       └── examples/
   ```

2. **Include in views:**
   ```php
   <!-- app/views/layouts/header.php -->
   <!DOCTYPE html>
   <html lang="en">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title><?= $title ?? 'Calapan Heritage' ?></title>
       
       <link rel="stylesheet" href="<?= base_url() ?>design-system/css/variables.css">
       <link rel="stylesheet" href="<?= base_url() ?>design-system/css/typography.css">
       <link rel="stylesheet" href="<?= base_url() ?>design-system/css/components.css">
   </head>
   <body>
   ```

3. **Create reusable components:**
   ```php
   <!-- app/views/components/navbar.php -->
   <nav class="navbar">
       <a href="<?= base_url() ?>" class="navbar-logo">Calapan Heritage</a>
       <ul class="navbar-links">
           <li><a href="<?= base_url() ?>" class="navbar-link">Home</a></li>
           <li><a href="<?= base_url('artifacts') ?>" class="navbar-link">Artifacts</a></li>
           <li><a href="<?= base_url('about') ?>" class="navbar-link">About</a></li>
       </ul>
   </nav>
   ```

### Custom CSS Organization

```
public/
├── design-system/          # Never modify these files
│   └── css/
└── css/
    ├── custom.css         # Your custom styles
    └── pages/
        ├── home.css       # Page-specific styles
        └── dashboard.css
```

---

## ✅ Best Practices

### Design Best Practices

1. **Maintain Consistency:**
   - Always use design system colors
   - Stick to the typography scale
   - Use standard spacing values

2. **Accessibility First:**
   - Ensure 4.5:1 contrast ratio minimum
   - Provide focus states for all interactive elements
   - Use semantic HTML
   - Include alt text for images

3. **Performance:**
   - Optimize images (use WebP when possible)
   - Minimize custom CSS
   - Use system fonts as fallbacks

4. **Responsive Design:**
   - Design mobile-first
   - Test on multiple devices
   - Use flexible layouts (Grid/Flexbox)

### Development Best Practices

1. **CSS Variables:**
   ```css
   /* ✅ Good */
   .my-button {
     background-color: var(--color-egyptian-earth);
     padding: var(--space-md);
   }
   
   /* ❌ Avoid */
   .my-button {
     background-color: #BB6830;
     padding: 16px;
   }
   ```

2. **Utility Classes:**
   ```html
   <!-- ✅ Good -->
   <h1 class="h1">Page Title</h1>
   <p class="body-large">Introduction text</p>
   
   <!-- ❌ Avoid -->
   <h1 style="font-size: 48px;">Page Title</h1>
   ```

3. **Component Classes:**
   ```html
   <!-- ✅ Good -->
   <button class="btn btn-primary">Click Me</button>
   
   <!-- ❌ Avoid -->
   <button class="my-custom-button">Click Me</button>
   ```

4. **Semantic HTML:**
   ```html
   <!-- ✅ Good -->
   <nav class="navbar">
     <ul class="navbar-links">
       <li><a href="#">Link</a></li>
     </ul>
   </nav>
   
   <!-- ❌ Avoid -->
   <div class="navbar">
     <div class="navbar-links">
       <div><a href="#">Link</a></div>
     </div>
   </div>
   ```

---

## 🎓 Learning Resources

### Design Resources

- **Figma Learn**: https://help.figma.com/
- **Material Design**: https://material.io/ (for component behavior)
- **Laws of UX**: https://lawsofux.com/
- **Inclusive Components**: https://inclusive-components.design/

### Development Resources

- **MDN Web Docs**: https://developer.mozilla.org/
- **CSS Tricks**: https://css-tricks.com/
- **A11y Project**: https://www.a11yproject.com/
- **Can I Use**: https://caniuse.com/

### Inspiration

- **Awwwards**: https://www.awwwards.com/ (award-winning designs)
- **Dribbble**: https://dribbble.com/ (design community)
- **Museum Websites**: Browse successful museum websites for inspiration

---

## 🐛 Troubleshooting

### Fonts Not Loading

**Problem:** Google Fonts not displaying correctly

**Solution:**
1. Check internet connection
2. Verify font URL in `variables.css`
3. Clear browser cache
4. Use fallback fonts: `font-family: 'Outfit', sans-serif;`

### Colors Not Applying

**Problem:** CSS variables not working

**Solution:**
1. Ensure `variables.css` is loaded first
2. Check browser support (IE11 doesn't support CSS variables)
3. Verify variable name: `var(--color-emerald-green)`

### Layout Breaking on Mobile

**Problem:** Components not responsive

**Solution:**
1. Add viewport meta tag: `<meta name="viewport" content="width=device-width, initial-scale=1.0">`
2. Test with browser DevTools
3. Check media queries in your custom CSS

---

## 📞 Support

For questions or issues with this design system:

1. Review the documentation files
2. Check the example HTML files
3. Refer to `figma-styles.json` for specifications
4. Contact the design system maintainer

---

## 📝 Version History

**Version 1.0** (November 2024)
- Initial release
- Complete color palette
- Typography system
- Component library
- Figma import guide
- Example templates

---

## 🎉 You're Ready!

You now have everything you need to:

✅ Design in Figma with the complete style guide  
✅ Develop with ready-to-use CSS  
✅ Reference example implementations  
✅ Maintain consistency across the project

**Happy designing and developing!** 🚀

---

*Calapan Heritage: AR & Smart QR–Driven Artifact Inventory and Museum Information System*  
*A Capstone Project • 2024*
