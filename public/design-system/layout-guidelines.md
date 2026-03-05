# 📐 Layout Guidelines - Calapan Heritage System

## Spacing System

### Base Unit: 8px
All spacing follows an 8px grid system for consistency.

**Spacing Scale:**
```
--space-xs: 4px      (0.25rem)
--space-sm: 8px      (0.5rem)
--space-md: 16px     (1rem)
--space-lg: 24px     (1.5rem)
--space-xl: 32px     (2rem)
--space-2xl: 48px    (3rem)
--space-3xl: 64px    (4rem)
--space-4xl: 96px    (6rem)
```

---

## Grid System

### 12-Column Grid
- **Container Max Width**: 1440px
- **Gutter**: 24px (Desktop), 16px (Mobile)
- **Margin**: 48px (Desktop), 24px (Mobile)

**CSS:**
```css
.container {
  max-width: 1440px;
  margin: 0 auto;
  padding: 0 48px;
}

@media (max-width: 768px) {
  .container {
    padding: 0 24px;
  }
}

.grid {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: 24px;
}

@media (max-width: 768px) {
  .grid {
    gap: 16px;
  }
}
```

---

## Page Layouts

### Visitor Module Layout

#### Landing Page
```
┌────────────────────────────────────────┐
│           Navigation Bar                │ 72px
├────────────────────────────────────────┤
│                                         │
│         Hero Section                    │ 100vh
│      [Image + Title + CTA]              │
│                                         │
├────────────────────────────────────────┤
│                                         │
│      Featured Artifacts (Grid)          │
│                                         │
├────────────────────────────────────────┤
│                                         │
│         About Section                   │
│                                         │
├────────────────────────────────────────┤
│              Footer                     │
└────────────────────────────────────────┘
```

#### Artifact Info Page
```
┌────────────────────────────────────────┐
│           Navigation Bar                │
├────────────────────────────────────────┤
│  ┌──────────┐  ┌──────────────────┐   │
│  │          │  │  Artifact Name   │   │
│  │  Image   │  │  Description     │   │
│  │          │  │  Metadata        │   │
│  │          │  │  [AR View]       │   │
│  └──────────┘  └──────────────────┘   │
├────────────────────────────────────────┤
│         Related Artifacts               │
├────────────────────────────────────────┤
│              Footer                     │
└────────────────────────────────────────┘
```

---

### Admin Module Layout

#### Dashboard
```
┌────────────────────────────────────────┐
│  ┌──────┐                              │
│  │      │    Dashboard Header          │
│  │Side  ├──────────────────────────────┤
│  │bar   │  ┌─────┐ ┌─────┐ ┌─────┐   │
│  │      │  │Stat │ │Stat │ │Stat │   │
│  │      │  │Card │ │Card │ │Card │   │
│  │      │  └─────┘ └─────┘ └─────┘   │
│  │      ├──────────────────────────────┤
│  │      │                              │
│  │      │    Chart/Analytics          │
│  │      │                              │
│  │      ├──────────────────────────────┤
│  │      │    Recent Activity           │
│  └──────┘                              │
└────────────────────────────────────────┘
```

#### Artifact Management
```
┌────────────────────────────────────────┐
│  ┌──────┐                              │
│  │      │  Artifacts  [+ Add] [Filter] │
│  │Side  ├──────────────────────────────┤
│  │bar   │                              │
│  │      │     Data Table               │
│  │      │                              │
│  │      │  [Edit] [Delete] actions     │
│  │      │                              │
│  │      │     Pagination               │
│  └──────┘                              │
└────────────────────────────────────────┘
```

---

## Component Spacing

### Card Spacing
- **Internal Padding**: 24px (Desktop), 16px (Mobile)
- **Between Elements**: 16px
- **Grid Gap**: 24px
- **Margin Bottom**: 32px

### Section Spacing
- **Top/Bottom Padding**: 96px (Desktop), 64px (Mobile)
- **Between Sections**: 0 (use padding)
- **Container**: 48px sides (Desktop), 24px (Mobile)

### Form Spacing
- **Between Fields**: 20px
- **Label to Input**: 8px
- **Helper Text**: 6px from input
- **Button Groups**: 16px gap

---

## Elevation (Shadows)

```css
:root {
  /* Shadows */
  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
  --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
  --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.15);
  --shadow-2xl: 0 25px 50px rgba(0, 0, 0, 0.25);
  
  /* Heritage Shadows (with gold tint) */
  --shadow-heritage: 0 4px 16px rgba(187, 104, 48, 0.15);
  --shadow-heritage-lg: 0 10px 30px rgba(187, 104, 48, 0.2);
  
  /* Dark Shadows */
  --shadow-dark: 0 4px 16px rgba(17, 26, 25, 0.3);
}
```

**Usage:**
- **Level 1** (Cards): `--shadow-md`
- **Level 2** (Hover Cards): `--shadow-lg`
- **Level 3** (Modals): `--shadow-2xl`
- **Level 4** (CTA Buttons): `--shadow-heritage`

---

## Border Radius

```css
:root {
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-xl: 20px;
  --radius-2xl: 24px;
  --radius-full: 9999px;
}
```

**Usage:**
- **Small Elements** (badges, tags): 8px
- **Input Fields**: 12px
- **Cards**: 16px
- **Large Cards**: 20px
- **Modals**: 24px
- **Buttons**: 24px
- **Pills/Rounded**: 9999px

---

## Breakpoints

```css
:root {
  --breakpoint-xs: 375px;
  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;
  --breakpoint-xl: 1280px;
  --breakpoint-2xl: 1440px;
}
```

**Media Queries:**
```css
/* Mobile First */
/* Mobile: Base styles */

/* Small Mobile */
@media (min-width: 375px) {
  /* ... */
}

/* Tablet */
@media (min-width: 768px) {
  /* ... */
}

/* Desktop */
@media (min-width: 1024px) {
  /* ... */
}

/* Large Desktop */
@media (min-width: 1440px) {
  /* ... */
}
```

---

## Z-Index Scale

```css
:root {
  --z-base: 0;
  --z-dropdown: 1000;
  --z-sticky: 1100;
  --z-fixed: 1200;
  --z-modal-backdrop: 9000;
  --z-modal: 9001;
  --z-ar-overlay: 9100;
  --z-toast: 9999;
}
```

---

## Animations & Transitions

### Standard Transitions
```css
:root {
  /* Duration */
  --transition-fast: 150ms;
  --transition-base: 300ms;
  --transition-slow: 500ms;
  
  /* Easing */
  --ease-in: cubic-bezier(0.4, 0, 1, 1);
  --ease-out: cubic-bezier(0, 0, 0.2, 1);
  --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
  --ease-spring: cubic-bezier(0.68, -0.55, 0.265, 1.55);
}
```

### Common Animations
```css
/* Fade In */
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

/* Slide Up */
@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Scale In */
@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

/* Pulse (AR Elements) */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
}
```

**Usage:**
```css
.fade-in {
  animation: fadeIn var(--transition-base) var(--ease-out);
}

.slide-up {
  animation: slideUp var(--transition-base) var(--ease-out);
}

.scale-in {
  animation: scaleIn var(--transition-fast) var(--ease-spring);
}
```

---

## Accessibility

### Focus States
```css
:focus-visible {
  outline: 2px solid var(--color-egyptian-earth);
  outline-offset: 2px;
}

.button:focus-visible {
  outline: 2px solid var(--color-pale-gold);
  outline-offset: 4px;
}
```

### Skip Links
```css
.skip-link {
  position: absolute;
  top: -40px;
  left: 0;
  background: var(--color-emerald-green);
  color: var(--color-off-white);
  padding: 8px 16px;
  text-decoration: none;
  z-index: 100;
}

.skip-link:focus {
  top: 0;
}
```

---

## Mobile-First Approach

### Base Mobile Styles
```css
/* Mobile: 375px - 767px */
.hero-title {
  font-size: 2.5rem;
  padding: 48px 24px;
}

.grid {
  grid-template-columns: 1fr;
}
```

### Tablet Overrides
```css
/* Tablet: 768px - 1023px */
@media (min-width: 768px) {
  .hero-title {
    font-size: 3rem;
    padding: 64px 32px;
  }
  
  .grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
```

### Desktop Overrides
```css
/* Desktop: 1024px+ */
@media (min-width: 1024px) {
  .hero-title {
    font-size: 4rem;
    padding: 96px 48px;
  }
  
  .grid {
    grid-template-columns: repeat(3, 1fr);
  }
}
```

---

## Complete CSS Variables

```css
:root {
  /* Colors (from colors.md) */
  --color-emerald-green: #284139;
  --color-wasabi: #809076;
  --color-pale-gold: #F8D794;
  --color-gold-medium: #E0B873;
  --color-egyptian-earth: #BB6830;
  --color-caramel: #8F6336;
  --color-noir: #111A19;
  --color-cream: #FAF8F3;
  --color-off-white: #FFFFFF;
  --color-light-gray: #E8E6E1;
  --color-medium-gray: #A8A39D;
  --color-dark-gray: #4A4945;
  
  /* Typography */
  --font-display: 'Playfair Display', Georgia, serif;
  --font-body: 'Outfit', -apple-system, sans-serif;
  --font-accent: 'Cinzel', Georgia, serif;
  
  /* Spacing */
  --space-xs: 0.25rem;
  --space-sm: 0.5rem;
  --space-md: 1rem;
  --space-lg: 1.5rem;
  --space-xl: 2rem;
  --space-2xl: 3rem;
  --space-3xl: 4rem;
  --space-4xl: 6rem;
  
  /* Shadows */
  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
  --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
  --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.15);
  --shadow-2xl: 0 25px 50px rgba(0, 0, 0, 0.25);
  --shadow-heritage: 0 4px 16px rgba(187, 104, 48, 0.15);
  
  /* Border Radius */
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-xl: 20px;
  --radius-2xl: 24px;
  --radius-full: 9999px;
  
  /* Transitions */
  --transition-fast: 150ms;
  --transition-base: 300ms;
  --transition-slow: 500ms;
  --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
  
  /* Z-Index */
  --z-base: 0;
  --z-dropdown: 1000;
  --z-sticky: 1100;
  --z-modal: 9001;
  --z-ar-overlay: 9100;
}
```
