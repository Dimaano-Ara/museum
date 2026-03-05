# 🧩 Component Library - Calapan Heritage System

## Overview
This document defines all UI components with specifications for implementation in Figma and code.

---

## 🔘 Buttons

### Primary Button (CTA)
**Purpose**: Main actions, important interactions

**Specifications:**
- Background: `#BB6830` (Egyptian Earth)
- Text: `#FFFFFF` (White)
- Font: Outfit, SemiBold (600), 16px
- Padding: 16px 32px
- Border Radius: 24px
- Shadow: `0 4px 12px rgba(187, 104, 48, 0.25)`
- Transition: all 0.3s ease

**States:**
- **Hover**: Background `#D47840`, Shadow `0 6px 16px rgba(187, 104, 48, 0.35)`
- **Active**: Background `#8F6336`, Scale 0.98
- **Disabled**: Background `#A8A39D`, Cursor not-allowed
- **Focus**: Outline `2px solid #F8D794`

**CSS:**
```css
.btn-primary {
  background-color: var(--color-egyptian-earth);
  color: var(--color-off-white);
  font-family: var(--font-body);
  font-weight: var(--font-semibold);
  font-size: var(--text-base);
  padding: 16px 32px;
  border-radius: 24px;
  box-shadow: 0 4px 12px rgba(187, 104, 48, 0.25);
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.btn-primary:hover {
  background-color: #D47840;
  box-shadow: 0 6px 16px rgba(187, 104, 48, 0.35);
  transform: translateY(-2px);
}

.btn-primary:active {
  background-color: var(--color-caramel);
  transform: scale(0.98);
}
```

---

### Secondary Button
**Purpose**: Secondary actions, navigation

**Specifications:**
- Background: Transparent
- Border: 2px solid `#284139` (Emerald Green)
- Text: `#284139`
- Font: Outfit, SemiBold (600), 16px
- Padding: 14px 30px
- Border Radius: 24px

**States:**
- **Hover**: Background `#284139`, Text `#FFFFFF`
- **Active**: Background `#1a2a24`

**CSS:**
```css
.btn-secondary {
  background-color: transparent;
  border: 2px solid var(--color-emerald-green);
  color: var(--color-emerald-green);
  font-family: var(--font-body);
  font-weight: var(--font-semibold);
  font-size: var(--text-base);
  padding: 14px 30px;
  border-radius: 24px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.btn-secondary:hover {
  background-color: var(--color-emerald-green);
  color: var(--color-off-white);
}
```

---

### Icon Button
**Purpose**: AR navigation, QR scan, quick actions

**Specifications:**
- Size: 48px × 48px
- Background: `#F8D794` with 50% opacity
- Icon Color: `#284139`
- Border Radius: 50% (circle)
- Shadow: `0 2px 8px rgba(0, 0, 0, 0.15)`

**States:**
- **Hover**: Background solid `#F8D794`, Scale 1.1
- **Active**: Scale 0.95

**CSS:**
```css
.btn-icon {
  width: 48px;
  height: 48px;
  background-color: rgba(248, 215, 148, 0.5);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: none;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-icon:hover {
  background-color: var(--color-pale-gold);
  transform: scale(1.1);
}

.btn-icon svg {
  width: 24px;
  height: 24px;
  color: var(--color-emerald-green);
}
```

---

## 📇 Cards

### Artifact Card
**Purpose**: Display artifact information in grid/list

**Specifications:**
- Background: `#FFFFFF`
- Border Radius: 16px
- Padding: 24px
- Shadow: `0 4px 16px rgba(0, 0, 0, 0.08)`
- Border: 1px solid `#E8E6E1`

**Structure:**
```
┌─────────────────────────┐
│  [Artifact Image]       │
├─────────────────────────┤
│  H3: Artifact Name      │
│  Body Small: Category   │
│  Caption: Date Added    │
│  [View Details Button]  │
└─────────────────────────┘
```

**CSS:**
```css
.artifact-card {
  background-color: var(--color-off-white);
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
  border: 1px solid var(--color-light-gray);
  transition: all 0.3s ease;
}

.artifact-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.artifact-card-image {
  width: 100%;
  aspect-ratio: 4/3;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 16px;
}

.artifact-card-title {
  font-family: var(--font-display);
  font-size: var(--text-2xl);
  font-weight: var(--font-semibold);
  color: var(--color-noir);
  margin-bottom: 8px;
}

.artifact-card-category {
  font-size: var(--text-sm);
  color: var(--color-medium-gray);
  margin-bottom: 4px;
}

.artifact-card-date {
  font-size: var(--text-xs);
  color: var(--color-medium-gray);
  margin-bottom: 16px;
}
```

---

### Stats Card (Dashboard)
**Purpose**: Display key metrics

**Specifications:**
- Background: Gradient `linear-gradient(135deg, #284139 0%, #809076 100%)`
- Border Radius: 20px
- Padding: 32px
- Text: `#FFFFFF`
- Shadow: `0 6px 20px rgba(40, 65, 57, 0.25)`

**Structure:**
```
┌─────────────────────────┐
│  📊 Icon                │
│  H2: 1,234              │
│  Label: Total Artifacts │
└─────────────────────────┘
```

**CSS:**
```css
.stats-card {
  background: linear-gradient(135deg, #284139 0%, #809076 100%);
  border-radius: 20px;
  padding: 32px;
  box-shadow: 0 6px 20px rgba(40, 65, 57, 0.25);
  color: var(--color-off-white);
  transition: all 0.3s ease;
}

.stats-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 28px rgba(40, 65, 57, 0.35);
}

.stats-card-icon {
  width: 48px;
  height: 48px;
  color: var(--color-pale-gold);
  margin-bottom: 16px;
}

.stats-card-value {
  font-family: var(--font-display);
  font-size: var(--text-5xl);
  font-weight: var(--font-bold);
  margin-bottom: 8px;
}

.stats-card-label {
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  opacity: 0.9;
}
```

---

### Info Card
**Purpose**: Artifact details, descriptions

**Specifications:**
- Background: `#FAF8F3` (Cream)
- Border Radius: 16px
- Padding: 32px
- Border Left: 4px solid `#E0B873` (Gold Medium)

**CSS:**
```css
.info-card {
  background-color: var(--color-cream);
  border-radius: 16px;
  padding: 32px;
  border-left: 4px solid var(--color-gold-medium);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.info-card-header {
  display: flex;
  align-items: center;
  margin-bottom: 16px;
}

.info-card-title {
  font-family: var(--font-display);
  font-size: var(--text-3xl);
  font-weight: var(--font-semibold);
  color: var(--color-noir);
}

.info-card-content {
  font-size: var(--text-lg);
  line-height: 1.6;
  color: var(--color-dark-gray);
}
```

---

## 🧭 Navigation

### Top Navigation Bar
**Purpose**: Main site navigation

**Specifications:**
- Background: `#284139` (Emerald Green)
- Height: 72px
- Padding: 0 48px
- Shadow: `0 2px 12px rgba(0, 0, 0, 0.1)`

**Structure:**
```
┌────────────────────────────────────────┐
│ [Logo] [Nav Links]     [Search] [User] │
└────────────────────────────────────────┘
```

**CSS:**
```css
.navbar {
  background-color: var(--color-emerald-green);
  height: 72px;
  padding: 0 48px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.navbar-logo {
  font-family: var(--font-accent);
  font-size: var(--text-2xl);
  font-weight: var(--font-semibold);
  color: var(--color-pale-gold);
}

.navbar-links {
  display: flex;
  gap: 32px;
  align-items: center;
}

.navbar-link {
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  color: var(--color-off-white);
  text-decoration: none;
  transition: color 0.3s ease;
  position: relative;
}

.navbar-link:hover {
  color: var(--color-pale-gold);
}

.navbar-link::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 0;
  height: 2px;
  background-color: var(--color-pale-gold);
  transition: width 0.3s ease;
}

.navbar-link:hover::after {
  width: 100%;
}

.navbar-link.active {
  color: var(--color-pale-gold);
}

.navbar-link.active::after {
  width: 100%;
}
```

---

### Admin Sidebar
**Purpose**: Dashboard navigation

**Specifications:**
- Background: `#111A19` (Noir)
- Width: 280px
- Padding: 32px 24px
- Border Right: 1px solid `rgba(248, 215, 148, 0.1)`

**CSS:**
```css
.sidebar {
  background-color: var(--color-noir);
  width: 280px;
  height: 100vh;
  padding: 32px 24px;
  border-right: 1px solid rgba(248, 215, 148, 0.1);
  position: fixed;
  left: 0;
  top: 0;
}

.sidebar-logo {
  font-family: var(--font-accent);
  font-size: var(--text-xl);
  color: var(--color-pale-gold);
  margin-bottom: 48px;
  text-align: center;
}

.sidebar-menu {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.sidebar-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  border-radius: 12px;
  color: var(--color-cream);
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: var(--text-base);
  font-weight: var(--font-medium);
}

.sidebar-item:hover {
  background-color: rgba(248, 215, 148, 0.1);
  color: var(--color-pale-gold);
}

.sidebar-item.active {
  background-color: var(--color-egyptian-earth);
  color: var(--color-off-white);
}

.sidebar-item-icon {
  width: 20px;
  height: 20px;
}
```

---

## 📝 Forms

### Input Field
**Purpose**: Text input, forms

**Specifications:**
- Background: `#FFFFFF`
- Border: 1px solid `#E8E6E1`
- Border Radius: 12px
- Padding: 14px 16px
- Font: Outfit, Regular, 16px

**States:**
- **Focus**: Border `2px solid #284139`, Shadow `0 0 0 4px rgba(40, 65, 57, 0.1)`
- **Error**: Border `2px solid #D32F2F`
- **Success**: Border `2px solid #284139`

**CSS:**
```css
.input-field {
  width: 100%;
  background-color: var(--color-off-white);
  border: 1px solid var(--color-light-gray);
  border-radius: 12px;
  padding: 14px 16px;
  font-family: var(--font-body);
  font-size: var(--text-base);
  color: var(--color-dark-gray);
  transition: all 0.3s ease;
}

.input-field:focus {
  outline: none;
  border: 2px solid var(--color-emerald-green);
  box-shadow: 0 0 0 4px rgba(40, 65, 57, 0.1);
}

.input-field::placeholder {
  color: var(--color-medium-gray);
}

.input-field.error {
  border: 2px solid #D32F2F;
}

.input-field.success {
  border: 2px solid var(--color-emerald-green);
}

.input-label {
  display: block;
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--color-dark-gray);
  margin-bottom: 8px;
}

.input-helper {
  font-size: var(--text-xs);
  color: var(--color-medium-gray);
  margin-top: 6px;
}

.input-error {
  font-size: var(--text-xs);
  color: #D32F2F;
  margin-top: 6px;
}
```

---

### Select Dropdown
**CSS:**
```css
.select-field {
  width: 100%;
  background-color: var(--color-off-white);
  border: 1px solid var(--color-light-gray);
  border-radius: 12px;
  padding: 14px 16px;
  font-family: var(--font-body);
  font-size: var(--text-base);
  color: var(--color-dark-gray);
  cursor: pointer;
  transition: all 0.3s ease;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 6L11 1' stroke='%234A4945' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 16px center;
  padding-right: 44px;
}

.select-field:focus {
  outline: none;
  border: 2px solid var(--color-emerald-green);
  box-shadow: 0 0 0 4px rgba(40, 65, 57, 0.1);
}
```

---

## 🎯 Modals

### Standard Modal
**Purpose**: Confirmations, forms, details

**Specifications:**
- Background: `#FFFFFF`
- Border Radius: 24px
- Max Width: 600px
- Padding: 40px
- Shadow: `0 20px 60px rgba(0, 0, 0, 0.3)`
- Backdrop: `rgba(17, 26, 25, 0.8)`

**CSS:**
```css
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(17, 26, 25, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  backdrop-filter: blur(4px);
}

.modal {
  background-color: var(--color-off-white);
  border-radius: 24px;
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 40px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
}

.modal-title {
  font-family: var(--font-display);
  font-size: var(--text-3xl);
  font-weight: var(--font-semibold);
  color: var(--color-noir);
}

.modal-close {
  width: 32px;
  height: 32px;
  border: none;
  background: transparent;
  cursor: pointer;
  color: var(--color-medium-gray);
  transition: color 0.3s ease;
}

.modal-close:hover {
  color: var(--color-dark-gray);
}

.modal-content {
  margin-bottom: 32px;
}

.modal-footer {
  display: flex;
  gap: 16px;
  justify-content: flex-end;
}
```

---

## 🏷️ Badges & Tags

### Status Badge
**Purpose**: Artifact status, completion indicators

**CSS:**
```css
.badge {
  display: inline-flex;
  align-items: center;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: var(--text-xs);
  font-weight: var(--font-semibold);
  letter-spacing: 0.02em;
  text-transform: uppercase;
}

.badge-complete {
  background-color: rgba(40, 65, 57, 0.15);
  color: var(--color-emerald-green);
}

.badge-missing {
  background-color: rgba(211, 47, 47, 0.15);
  color: #D32F2F;
}

.badge-pending {
  background-color: rgba(187, 104, 48, 0.15);
  color: var(--color-egyptian-earth);
}

.badge-new {
  background-color: rgba(248, 215, 148, 0.3);
  color: var(--color-caramel);
}
```

---

## 📊 Tables

### Data Table (Admin)
**CSS:**
```css
.table-container {
  background-color: var(--color-off-white);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.table {
  width: 100%;
  border-collapse: collapse;
}

.table thead {
  background-color: var(--color-emerald-green);
}

.table th {
  padding: 16px 20px;
  text-align: left;
  font-family: var(--font-body);
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
  color: var(--color-off-white);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.table td {
  padding: 16px 20px;
  font-family: var(--font-body);
  font-size: var(--text-base);
  color: var(--color-dark-gray);
  border-bottom: 1px solid var(--color-light-gray);
}

.table tbody tr:hover {
  background-color: var(--color-cream);
}

.table tbody tr:last-child td {
  border-bottom: none;
}
```

---

## 🎨 AR Overlay Components

### AR Navigation Arrow
**CSS:**
```css
.ar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: transparent;
  z-index: 9000;
}

.ar-arrow {
  position: absolute;
  width: 60px;
  height: 60px;
  background-color: rgba(248, 215, 148, 0.9);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 20px rgba(248, 215, 148, 0.6);
  animation: arPulse 2s infinite;
}

@keyframes arPulse {
  0%, 100% {
    box-shadow: 0 0 20px rgba(248, 215, 148, 0.6);
    transform: scale(1);
  }
  50% {
    box-shadow: 0 0 40px rgba(248, 215, 148, 0.8);
    transform: scale(1.05);
  }
}

.ar-arrow svg {
  width: 32px;
  height: 32px;
  color: var(--color-emerald-green);
}

.ar-label {
  position: absolute;
  background-color: rgba(17, 26, 25, 0.9);
  color: var(--color-pale-gold);
  padding: 12px 20px;
  border-radius: 12px;
  font-family: var(--font-body);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  backdrop-filter: blur(8px);
}
```

---

## 📱 Responsive Breakpoints

```css
/* Mobile */
@media (max-width: 768px) {
  .btn-primary,
  .btn-secondary {
    width: 100%;
    justify-content: center;
  }
  
  .navbar {
    padding: 0 24px;
  }
  
  .sidebar {
    width: 100%;
    height: auto;
    position: static;
  }
  
  .modal {
    padding: 24px;
  }
}

/* Tablet */
@media (min-width: 769px) and (max-width: 1024px) {
  .navbar {
    padding: 0 32px;
  }
  
  .sidebar {
    width: 240px;
  }
}

/* Desktop */
@media (min-width: 1025px) {
  .navbar {
    padding: 0 48px;
  }
  
  .sidebar {
    width: 280px;
  }
}
```
