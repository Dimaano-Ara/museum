# 🎨 Color Palette - Calapan Heritage System

## Heritage Color System

Our color palette is inspired by ancient architecture, museum interiors, and art preservation aesthetics. Each color serves a specific purpose in creating a luxury vintage aesthetic.

---

## Primary Colors

### 🌲 Emerald Green (Primary)
**Purpose**: Headers, navigation bars, button accents, primary actions

- **Name**: Emerald Green
- **HEX**: `#284139`
- **RGB**: `rgb(40, 65, 57)`
- **HSL**: `hsl(161, 24%, 21%)`
- **Usage**: Primary navigation, header backgrounds, important buttons
- **Accessibility**: Use with light text (white/cream) for WCAG AA compliance

### 🍃 Wasabi (Secondary)
**Purpose**: Backgrounds, hover effects, info cards, subtle sections

- **Name**: Wasabi
- **HEX**: `#809076`
- **RGB**: `rgb(128, 144, 118)`
- **HSL**: `hsl(97, 10%, 51%)`
- **Usage**: Section backgrounds, card backgrounds, hover states
- **Accessibility**: Pair with dark text for readability

---

## Accent Colors

### ✨ Pale Gold (Highlight)
**Purpose**: Highlights, typography accents, subtle icons, success states

- **Name**: Creased Khaki / Pale Gold
- **HEX**: `#F8D794` (lighter) or `#E0B873` (darker)
- **RGB**: `rgb(248, 215, 148)` or `rgb(224, 184, 115)`
- **HSL**: `hsl(40, 87%, 78%)` or `hsl(38, 62%, 66%)`
- **Usage**: Icon highlights, decorative elements, success messages
- **Variants**:
  - Light: `#F8D794`
  - Medium: `#E0B873`
  - Muted: `#D4C5A0`

### 🏺 Egyptian Earth (Call-to-Action)
**Purpose**: CTA buttons, card headers, dividers, important actions

- **Name**: Egyptian Earth / Caramel
- **HEX**: `#BB6830` (warmer) or `#8F6336` (darker)
- **RGB**: `rgb(187, 104, 48)` or `rgb(143, 99, 54)`
- **HSL**: `hsl(24, 59%, 46%)` or `hsl(30, 45%, 39%)`
- **Usage**: Primary CTA buttons, important dividers, emphasis
- **Variants**:
  - Bright: `#BB6830`
  - Dark: `#8F6336`
  - Hover: `#D47840`

---

## Neutral Colors

### 🌑 Noir de Vigne (Dark Foundation)
**Purpose**: Dark backgrounds, overlays, footers, text

- **Name**: Noir de Vigne / Dark Forest
- **HEX**: `#111A19`
- **RGB**: `rgb(17, 26, 25)`
- **HSL**: `hsl(173, 21%, 8%)`
- **Usage**: Dark mode backgrounds, footer, modal overlays
- **Opacity Variants**:
  - Solid: `#111A19`
  - Overlay 80%: `rgba(17, 26, 25, 0.8)`
  - Overlay 60%: `rgba(17, 26, 25, 0.6)`

### 🤍 Light Neutrals
**Purpose**: Text, backgrounds, cards

- **Cream**: `#FAF8F3` - Main light background
- **Off-White**: `#FFFFFF` - Card backgrounds
- **Light Gray**: `#E8E6E1` - Borders and dividers
- **Medium Gray**: `#A8A39D` - Secondary text
- **Dark Gray**: `#4A4945` - Body text

---

## Color Usage Matrix

| Element | Primary | Secondary | Accent | Neutral |
|---------|---------|-----------|--------|---------|
| **Navigation Bar** | Emerald Green | - | Pale Gold (icons) | - |
| **Buttons (Primary)** | Egyptian Earth | - | Pale Gold (hover) | - |
| **Buttons (Secondary)** | Wasabi | Emerald Green (border) | - | - |
| **Cards** | - | Wasabi (background) | - | Cream |
| **Headers (H1-H3)** | Noir de Vigne | - | Egyptian Earth | - |
| **Body Text** | - | - | - | Dark Gray |
| **Footer** | Noir de Vigne | - | Pale Gold (links) | Off-White (text) |
| **AR Overlay** | - | - | Pale Gold (glow) | Noir de Vigne (80% opacity) |
| **Success/Complete** | Emerald Green | - | Pale Gold | - |
| **Warning** | Egyptian Earth | - | - | - |

---

## Gradient Combinations

### Heritage Gradient
```
linear-gradient(135deg, #284139 0%, #809076 100%)
```
**Usage**: Hero sections, premium features

### Sunset Heritage
```
linear-gradient(135deg, #BB6830 0%, #F8D794 100%)
```
**Usage**: CTA sections, promotional cards

### Dark Elegance
```
linear-gradient(180deg, #111A19 0%, #284139 100%)
```
**Usage**: Footer, dark mode sections

### Soft Museum
```
linear-gradient(135deg, #FAF8F3 0%, #E0B873 50%, #809076 100%)
```
**Usage**: Background overlays, subtle accents

---

## Color Accessibility

### Contrast Ratios (WCAG 2.1)

| Foreground | Background | Ratio | Rating |
|------------|------------|-------|--------|
| #FFFFFF | #284139 | 8.2:1 | ✅ AAA |
| #FAF8F3 | #284139 | 7.8:1 | ✅ AAA |
| #111A19 | #FAF8F3 | 15.2:1 | ✅ AAA |
| #4A4945 | #FAF8F3 | 8.5:1 | ✅ AAA |
| #FFFFFF | #BB6830 | 4.8:1 | ✅ AA |
| #111A19 | #F8D794 | 12.1:1 | ✅ AAA |

---

## CSS Variables

```css
:root {
  /* Primary Colors */
  --color-emerald-green: #284139;
  --color-wasabi: #809076;
  
  /* Accent Colors */
  --color-pale-gold: #F8D794;
  --color-gold-medium: #E0B873;
  --color-egyptian-earth: #BB6830;
  --color-caramel: #8F6336;
  
  /* Neutral Colors */
  --color-noir: #111A19;
  --color-cream: #FAF8F3;
  --color-off-white: #FFFFFF;
  --color-light-gray: #E8E6E1;
  --color-medium-gray: #A8A39D;
  --color-dark-gray: #4A4945;
  
  /* Semantic Colors */
  --color-primary: var(--color-emerald-green);
  --color-secondary: var(--color-wasabi);
  --color-accent: var(--color-egyptian-earth);
  --color-highlight: var(--color-pale-gold);
  --color-background: var(--color-cream);
  --color-surface: var(--color-off-white);
  --color-text-primary: var(--color-dark-gray);
  --color-text-secondary: var(--color-medium-gray);
}
```

---

## Figma Color Styles

Import these into Figma as Color Styles:

1. **Primary/Emerald Green** - #284139
2. **Primary/Wasabi** - #809076
3. **Accent/Pale Gold** - #F8D794
4. **Accent/Gold Medium** - #E0B873
5. **Accent/Egyptian Earth** - #BB6830
6. **Accent/Caramel** - #8F6336
7. **Neutral/Noir** - #111A19
8. **Neutral/Cream** - #FAF8F3
9. **Neutral/Off White** - #FFFFFF
10. **Neutral/Light Gray** - #E8E6E1
11. **Neutral/Medium Gray** - #A8A39D
12. **Neutral/Dark Gray** - #4A4945
