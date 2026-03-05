# ✍️ Typography - Calapan Heritage System

## Font Philosophy

Our typography system combines **elegant serif fonts** for cultural depth with **clean sans-serif fonts** for digital readability. This creates a sophisticated hierarchy that respects heritage while ensuring modern usability.

---

## Font Families

### 🎭 Display & Headings (Serif)

#### Primary: Playfair Display
**Purpose**: Main headings, hero titles, important page headers

- **Family**: Playfair Display
- **Weights**: 400 (Regular), 600 (SemiBold), 700 (Bold)
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap`
- **Characteristics**: Elegant, museum-like, high contrast
- **Usage**: H1, H2, landing page titles

#### Alternative: Cormorant Garamond
**Purpose**: Alternative serif for variety

- **Family**: Cormorant Garamond
- **Weights**: 400, 600, 700
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&display=swap`
- **Usage**: Subheadings, artifact descriptions, quotes

---

### 📝 Body & Interface (Sans-Serif)

#### Primary: Outfit
**Purpose**: Main body text, UI elements, navigation

- **Family**: Outfit
- **Weights**: 300 (Light), 400 (Regular), 500 (Medium), 600 (SemiBold), 700 (Bold)
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap`
- **Characteristics**: Clean, modern, highly readable
- **Usage**: Body text, buttons, forms, navigation

#### Alternative: Inter
**Purpose**: Alternative sans-serif for data-heavy interfaces

- **Family**: Inter
- **Weights**: 400, 500, 600, 700
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap`
- **Usage**: Tables, dashboards, admin panels

---

### 🏛️ Accent & Cultural (Decorative Serif)

#### Cinzel
**Purpose**: Special headings, logo, cultural emphasis

- **Family**: Cinzel
- **Weights**: 400, 600, 700
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&display=swap`
- **Characteristics**: Classical, Roman-inspired, architectural
- **Usage**: Logo text, section dividers, special announcements

#### Alternative: Libre Baskerville
**Purpose**: Elegant body alternative

- **Family**: Libre Baskerville
- **Weights**: 400, 700
- **Google Fonts**: `https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&display=swap`
- **Usage**: Artifact stories, historical descriptions

---

## Type Scale

### Desktop (Base: 16px)

| Element | Font | Size | Weight | Line Height | Letter Spacing |
|---------|------|------|--------|-------------|----------------|
| **H1 - Hero** | Playfair Display | 64px (4rem) | 700 | 1.2 | -0.02em |
| **H1 - Page** | Playfair Display | 48px (3rem) | 700 | 1.2 | -0.01em |
| **H2** | Playfair Display | 36px (2.25rem) | 600 | 1.3 | -0.01em |
| **H3** | Playfair Display | 28px (1.75rem) | 600 | 1.4 | 0 |
| **H4** | Outfit | 24px (1.5rem) | 600 | 1.4 | 0 |
| **H5** | Outfit | 20px (1.25rem) | 600 | 1.5 | 0 |
| **H6** | Outfit | 18px (1.125rem) | 600 | 1.5 | 0 |
| **Body Large** | Outfit | 18px (1.125rem) | 400 | 1.6 | 0 |
| **Body** | Outfit | 16px (1rem) | 400 | 1.6 | 0 |
| **Body Small** | Outfit | 14px (0.875rem) | 400 | 1.6 | 0 |
| **Caption** | Outfit | 12px (0.75rem) | 400 | 1.5 | 0.01em |
| **Button Large** | Outfit | 18px (1.125rem) | 600 | 1.2 | 0.02em |
| **Button** | Outfit | 16px (1rem) | 600 | 1.2 | 0.02em |
| **Button Small** | Outfit | 14px (0.875rem) | 600 | 1.2 | 0.02em |
| **Label** | Outfit | 14px (0.875rem) | 500 | 1.4 | 0.01em |
| **Overline** | Outfit | 12px (0.75rem) | 700 | 1.5 | 0.1em (uppercase) |

### Mobile (Base: 16px)

| Element | Font | Size | Weight | Line Height |
|---------|------|------|--------|-------------|
| **H1 - Hero** | Playfair Display | 40px (2.5rem) | 700 | 1.2 |
| **H1 - Page** | Playfair Display | 32px (2rem) | 700 | 1.2 |
| **H2** | Playfair Display | 28px (1.75rem) | 600 | 1.3 |
| **H3** | Playfair Display | 24px (1.5rem) | 600 | 1.4 |
| **H4** | Outfit | 20px (1.25rem) | 600 | 1.4 |
| **H5** | Outfit | 18px (1.125rem) | 600 | 1.5 |
| **Body** | Outfit | 16px (1rem) | 400 | 1.6 |
| **Body Small** | Outfit | 14px (0.875rem) | 400 | 1.6 |

---

## Typography Hierarchy

### Visitor Module

```
Landing Page Hero
├── H1 (64px, Playfair Display Bold) → "Experience History"
├── Subtitle (20px, Outfit Regular) → "in a New Dimension"
└── CTA Button (18px, Outfit SemiBold)

Artifact Info Page
├── H2 (36px, Playfair Display SemiBold) → Artifact Name
├── Body Large (18px, Outfit Regular) → Description
├── Label (14px, Outfit Medium) → Metadata labels
└── Caption (12px, Outfit Regular) → Date info
```

### Admin Module

```
Dashboard
├── H1 (48px, Playfair Display Bold) → "Dashboard"
├── H3 (28px, Playfair Display SemiBold) → Section headers
├── Body (16px, Inter Regular) → Table content
└── Overline (12px, Outfit Bold, Uppercase) → Card categories

Form Labels
├── Label (14px, Outfit Medium) → Field labels
├── Body (16px, Outfit Regular) → Input text
└── Caption (12px, Outfit Regular) → Helper text
```

---

## CSS Variables

```css
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Outfit:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700&display=swap');

:root {
  /* Font Families */
  --font-display: 'Playfair Display', Georgia, serif;
  --font-body: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  --font-accent: 'Cinzel', Georgia, serif;
  --font-alt-serif: 'Cormorant Garamond', Georgia, serif;
  --font-alt-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  
  /* Font Sizes */
  --text-xs: 0.75rem;      /* 12px */
  --text-sm: 0.875rem;     /* 14px */
  --text-base: 1rem;       /* 16px */
  --text-lg: 1.125rem;     /* 18px */
  --text-xl: 1.25rem;      /* 20px */
  --text-2xl: 1.5rem;      /* 24px */
  --text-3xl: 1.75rem;     /* 28px */
  --text-4xl: 2.25rem;     /* 36px */
  --text-5xl: 3rem;        /* 48px */
  --text-6xl: 4rem;        /* 64px */
  
  /* Font Weights */
  --font-light: 300;
  --font-normal: 400;
  --font-medium: 500;
  --font-semibold: 600;
  --font-bold: 700;
  
  /* Line Heights */
  --leading-tight: 1.2;
  --leading-snug: 1.3;
  --leading-normal: 1.5;
  --leading-relaxed: 1.6;
  
  /* Letter Spacing */
  --tracking-tighter: -0.02em;
  --tracking-tight: -0.01em;
  --tracking-normal: 0;
  --tracking-wide: 0.01em;
  --tracking-wider: 0.02em;
  --tracking-widest: 0.1em;
}

/* Typography Classes */
.h1-hero {
  font-family: var(--font-display);
  font-size: var(--text-6xl);
  font-weight: var(--font-bold);
  line-height: var(--leading-tight);
  letter-spacing: var(--tracking-tighter);
}

.h1 {
  font-family: var(--font-display);
  font-size: var(--text-5xl);
  font-weight: var(--font-bold);
  line-height: var(--leading-tight);
  letter-spacing: var(--tracking-tight);
}

.h2 {
  font-family: var(--font-display);
  font-size: var(--text-4xl);
  font-weight: var(--font-semibold);
  line-height: var(--leading-snug);
  letter-spacing: var(--tracking-tight);
}

.h3 {
  font-family: var(--font-display);
  font-size: var(--text-3xl);
  font-weight: var(--font-semibold);
  line-height: 1.4;
}

.h4 {
  font-family: var(--font-body);
  font-size: var(--text-2xl);
  font-weight: var(--font-semibold);
  line-height: 1.4;
}

.body-large {
  font-family: var(--font-body);
  font-size: var(--text-lg);
  font-weight: var(--font-normal);
  line-height: var(--leading-relaxed);
}

.body {
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--font-normal);
  line-height: var(--leading-relaxed);
}

.body-small {
  font-family: var(--font-body);
  font-size: var(--text-sm);
  font-weight: var(--font-normal);
  line-height: var(--leading-relaxed);
}

.caption {
  font-family: var(--font-body);
  font-size: var(--text-xs);
  font-weight: var(--font-normal);
  line-height: var(--leading-normal);
  letter-spacing: var(--tracking-wide);
}

.button-text {
  font-family: var(--font-body);
  font-size: var(--text-base);
  font-weight: var(--font-semibold);
  line-height: var(--leading-tight);
  letter-spacing: var(--tracking-wider);
}

.label {
  font-family: var(--font-body);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  line-height: 1.4;
  letter-spacing: var(--tracking-wide);
}

.overline {
  font-family: var(--font-body);
  font-size: var(--text-xs);
  font-weight: var(--font-bold);
  line-height: var(--leading-normal);
  letter-spacing: var(--tracking-widest);
  text-transform: uppercase;
}
```

---

## Responsive Typography

```css
/* Mobile First Approach */
@media (max-width: 768px) {
  :root {
    --text-6xl: 2.5rem;   /* 40px */
    --text-5xl: 2rem;     /* 32px */
    --text-4xl: 1.75rem;  /* 28px */
    --text-3xl: 1.5rem;   /* 24px */
  }
}

/* Desktop */
@media (min-width: 1024px) {
  :root {
    --text-6xl: 4rem;     /* 64px */
    --text-5xl: 3rem;     /* 48px */
    --text-4xl: 2.25rem;  /* 36px */
    --text-3xl: 1.75rem;  /* 28px */
  }
}
```

---

## Figma Text Styles

Import these into Figma as Text Styles:

### Display
1. **Display/H1 Hero** - Playfair Display, Bold (700), 64px, Line: 1.2
2. **Display/H1 Page** - Playfair Display, Bold (700), 48px, Line: 1.2
3. **Display/H2** - Playfair Display, SemiBold (600), 36px, Line: 1.3
4. **Display/H3** - Playfair Display, SemiBold (600), 28px, Line: 1.4

### Body
5. **Body/Large** - Outfit, Regular (400), 18px, Line: 1.6
6. **Body/Regular** - Outfit, Regular (400), 16px, Line: 1.6
7. **Body/Small** - Outfit, Regular (400), 14px, Line: 1.6
8. **Body/Caption** - Outfit, Regular (400), 12px, Line: 1.5

### Interface
9. **UI/Button Large** - Outfit, SemiBold (600), 18px, Line: 1.2
10. **UI/Button** - Outfit, SemiBold (600), 16px, Line: 1.2
11. **UI/Label** - Outfit, Medium (500), 14px, Line: 1.4
12. **UI/Overline** - Outfit, Bold (700), 12px, Line: 1.5, UPPERCASE

### Accent
13. **Accent/Title** - Cinzel, SemiBold (600), 36px, Line: 1.3
14. **Accent/Subtitle** - Cinzel, Regular (400), 20px, Line: 1.4

---

## Best Practices

### Do's ✅
- Use Playfair Display for all major headings
- Use Outfit for body text and UI elements
- Maintain consistent line heights for readability
- Use Cinzel sparingly for special emphasis
- Keep paragraph width between 60-75 characters

### Don'ts ❌
- Don't mix more than 3 font families on a page
- Don't use decorative fonts for body text
- Don't set body text smaller than 14px on mobile
- Don't use all caps for long text (except overlines)
- Don't sacrifice readability for style
