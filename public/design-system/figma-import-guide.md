# 📦 Figma Import Guide - Calapan Heritage System

## Quick Import Instructions

This guide will help you import the Calapan Heritage design system into Figma for rapid prototyping.

---

## Step 1: Setup Google Fonts

Before designing, add these fonts to your Figma font menu:

1. **Playfair Display** (Weights: 400, 600, 700)
2. **Outfit** (Weights: 300, 400, 500, 600, 700)
3. **Cinzel** (Weights: 400, 600, 700)

All fonts are available on Google Fonts and should auto-sync to Figma.

---

## Step 2: Create Color Styles

### In Figma:
1. Click **Assets** panel (left sidebar)
2. Click **+** next to **Local styles**
3. Select **Create color style**

### Import These Colors:

#### Primary Colors
- **Primary/Emerald Green** → `#284139`
- **Primary/Wasabi** → `#809076`

#### Accent Colors
- **Accent/Pale Gold** → `#F8D794`
- **Accent/Gold Medium** → `#E0B873`
- **Accent/Egyptian Earth** → `#BB6830`
- **Accent/Caramel** → `#8F6336`

#### Neutral Colors
- **Neutral/Noir** → `#111A19`
- **Neutral/Cream** → `#FAF8F3`
- **Neutral/Off White** → `#FFFFFF`
- **Neutral/Light Gray** → `#E8E6E1`
- **Neutral/Medium Gray** → `#A8A39D`
- **Neutral/Dark Gray** → `#4A4945`

---

## Step 3: Create Text Styles

### Display Styles
1. **Display/H1 Hero**
   - Font: Playfair Display Bold
   - Size: 64
   - Line height: 120%
   - Letter spacing: -2%

2. **Display/H1 Page**
   - Font: Playfair Display Bold
   - Size: 48
   - Line height: 120%
   - Letter spacing: -1%

3. **Display/H2**
   - Font: Playfair Display SemiBold
   - Size: 36
   - Line height: 130%
   - Letter spacing: -1%

4. **Display/H3**
   - Font: Playfair Display SemiBold
   - Size: 28
   - Line height: 140%

### Body Styles
5. **Body/Large**
   - Font: Outfit Regular
   - Size: 18
   - Line height: 160%

6. **Body/Regular**
   - Font: Outfit Regular
   - Size: 16
   - Line height: 160%

7. **Body/Small**
   - Font: Outfit Regular
   - Size: 14
   - Line height: 160%

8. **Body/Caption**
   - Font: Outfit Regular
   - Size: 12
   - Line height: 150%
   - Letter spacing: 1%

### UI Styles
9. **UI/Button Large**
   - Font: Outfit SemiBold
   - Size: 18
   - Line height: 120%
   - Letter spacing: 2%

10. **UI/Button**
    - Font: Outfit SemiBold
    - Size: 16
    - Line height: 120%
    - Letter spacing: 2%

11. **UI/Label**
    - Font: Outfit Medium
    - Size: 14
    - Line height: 140%
    - Letter spacing: 1%

12. **UI/Overline**
    - Font: Outfit Bold
    - Size: 12
    - Line height: 150%
    - Letter spacing: 10%
    - Transform: UPPERCASE

### Accent Styles
13. **Accent/Title**
    - Font: Cinzel SemiBold
    - Size: 36
    - Line height: 130%

14. **Accent/Subtitle**
    - Font: Cinzel Regular
    - Size: 20
    - Line height: 140%

---

## Step 4: Create Effect Styles (Shadows)

### In Figma:
1. Select any shape/frame
2. Add **Drop shadow** effect
3. Save as style

### Shadow Styles to Create:

1. **Shadow/Small**
   - X: 0, Y: 1
   - Blur: 2
   - Color: #000000, 5% opacity

2. **Shadow/Medium**
   - X: 0, Y: 4
   - Blur: 6
   - Color: #000000, 7% opacity

3. **Shadow/Large**
   - X: 0, Y: 10
   - Blur: 15
   - Color: #000000, 10% opacity

4. **Shadow/XL**
   - X: 0, Y: 20
   - Blur: 25
   - Color: #000000, 15% opacity

5. **Shadow/Heritage**
   - X: 0, Y: 4
   - Blur: 16
   - Color: #BB6830, 15% opacity

6. **Shadow/Heritage Large**
   - X: 0, Y: 10
   - Blur: 30
   - Color: #BB6830, 20% opacity

---

## Step 5: Setup Grid System

### Desktop Grid (1440px container)
1. Create frame: 1440px width
2. Add **Layout Grid**:
   - Type: **Columns**
   - Count: **12**
   - Margin: **48px**
   - Gutter: **24px**
   - Color: Pink/Red (for visibility)

### Tablet Grid (768px)
1. Create frame: 768px width
2. Add Layout Grid:
   - Columns: **8**
   - Margin: **32px**
   - Gutter: **24px**

### Mobile Grid (375px)
1. Create frame: 375px width
2. Add Layout Grid:
   - Columns: **4**
   - Margin: **24px**
   - Gutter: **16px**

---

## Step 6: Create Component Library

### Button Components

#### Primary Button
1. Create rectangle: Auto width × 48px height
2. Apply styles:
   - Fill: **Accent/Egyptian Earth**
   - Border radius: 24px
   - Shadow: **Shadow/Heritage**
3. Add text: **UI/Button**
4. Padding: 16px horizontal, 12px vertical
5. Create component (⌘/Ctrl + Alt + K)
6. Name: **Button/Primary**

#### States:
- Default
- Hover (lighter background)
- Active (darker background)
- Disabled (gray)

#### Secondary Button
Same steps, but:
- Fill: Transparent
- Stroke: 2px, **Primary/Emerald Green**
- Text color: **Primary/Emerald Green**

### Card Components

#### Artifact Card
1. Create frame: 360px × 480px
2. Apply:
   - Fill: **Neutral/Off White**
   - Border radius: 16px
   - Shadow: **Shadow/Medium**
   - Stroke: 1px, **Neutral/Light Gray**
3. Add image placeholder (16:9)
4. Add text layers with proper styles
5. Create component
6. Name: **Card/Artifact**

#### Stats Card
1. Create frame: 320px × 180px
2. Apply gradient fill:
   - Type: Linear
   - Angle: 135°
   - Start: **Primary/Emerald Green**
   - End: **Primary/Wasabi**
3. Add icon, number, label
4. Create component
5. Name: **Card/Stats**

---

## Step 7: Create Auto Layout Components

### Navigation Bar
1. Create frame: 1440px × 72px
2. Enable **Auto Layout** (Shift + A)
3. Settings:
   - Direction: Horizontal
   - Spacing: 32px
   - Padding: 0px 48px
4. Fill: **Primary/Emerald Green**
5. Add logo, nav links, icons
6. Create component
7. Name: **Navigation/Top Bar**

### Modal
1. Create frame: 600px × Auto
2. Enable Auto Layout
3. Settings:
   - Direction: Vertical
   - Spacing: 24px
   - Padding: 40px
4. Fill: **Neutral/Off White**
5. Border radius: 24px
6. Shadow: **Shadow/XL**
7. Add header, content, footer sections
8. Create component
9. Name: **Modal/Standard**

---

## Step 8: Create Master Component Pages

### Organize Your Figma File:

```
📄 Calapan Heritage - Design System
├── 📃 Cover (Design system overview)
├── 🎨 Colors (All color swatches with codes)
├── ✍️ Typography (Text style showcase)
├── 🔘 Buttons (All button variants)
├── 📇 Cards (Card components)
├── 📝 Forms (Input fields, dropdowns, etc.)
├── 🧭 Navigation (Nav bars, sidebars)
├── 🎯 Modals & Overlays
├── 🏷️ Badges & Tags
├── 📊 Tables & Lists
├── 🎨 Icons (Recommended: Lucide or Feather)
└── 📱 Templates (Full page designs)
```

---

## Step 9: Design Page Templates

### Landing Page Template

**Frame Size**: 1440px width × Auto height

**Structure**:
1. **Hero Section** (100vh)
   - Background: Gradient or hero image
   - H1 Hero text
   - Subtitle
   - Primary CTA button
   - Secondary button

2. **Featured Artifacts** (Grid)
   - 3-column grid
   - Artifact cards
   - Section title (H2)

3. **About Section**
   - 2-column layout
   - Text content + image
   - Info cards

4. **Footer**
   - Background: **Neutral/Noir**
   - Links in gold
   - Social icons

### Artifact Info Page

**Frame Size**: 1440px × Auto

**Structure**:
1. **Navigation Bar**

2. **Content Section** (2-column)
   - Left: Large artifact image
   - Right:
     - H2: Artifact name
     - Body: Description
     - Metadata labels
     - Primary button: "View in AR"
     - Secondary button: "Download Info"

3. **Related Artifacts**
   - Horizontal scroll
   - 4 artifact cards

### Admin Dashboard

**Frame Size**: 1440px × 1024px

**Structure**:
1. **Sidebar** (280px fixed)
   - Logo
   - Navigation menu
   - Logout button

2. **Main Content** (Remaining width)
   - Header: H1 + breadcrumbs
   - Stats row: 3-4 stat cards
   - Chart section
   - Recent activity table

---

## Step 10: Add Interactions (Prototype)

### Button Hover
1. Select button component
2. Click **Prototype** tab
3. Add **While hovering** trigger
4. Action: **Change to** → Hover variant
5. Animation: **Smart animate**, 150ms

### Modal Open
1. Select button that opens modal
2. Add **On click** trigger
3. Action: **Open overlay** → Modal component
4. Position: Center
5. Background: Dark overlay (80% opacity)
6. Animation: **Dissolve**, 300ms

### Page Navigation
1. Select nav link
2. Add **On click** trigger
3. Action: **Navigate to** → Target frame
4. Animation: **Move in**, 500ms

---

## Quick Tips for Figma

### Shortcuts
- **Create component**: `⌘/Ctrl + Alt + K`
- **Auto layout**: `Shift + A`
- **Toggle UI**: `⌘/Ctrl + \`
- **Zoom to fit**: `Shift + 1`
- **Duplicate**: `⌘/Ctrl + D`

### Plugins to Install
1. **Iconify** - For icons (Lucide or Feather sets)
2. **Unsplash** - For placeholder images
3. **Lorem Ipsum** - For text placeholders
4. **Color Shades** - For color variations
5. **Auto Layout Tricks** - For advanced layouts

### Best Practices
- Use **constraints** for responsive design
- Create **variants** for component states
- Use **boolean properties** for toggles
- Organize with **sections** and **frames**
- Name layers descriptively

---

## Export Settings

### For Development
1. Select component/frame
2. Click **Export** (bottom right)
3. Settings:
   - Format: **PNG** (for images), **SVG** (for icons)
   - Scale: **2x** (for retina)
4. Name: `component-name@2x.png`

### For Handoff
Use **Figma Dev Mode** or plugins:
- **Anima** - Generate React/HTML code
- **Zeplin** - Design handoff
- **Figma to Code** - Export CSS

---

## Sample Component Naming Convention

```
Components/
├── Button/
│   ├── Primary
│   ├── Secondary
│   ├── Icon
│   └── Ghost
├── Card/
│   ├── Artifact
│   ├── Stats
│   └── Info
├── Navigation/
│   ├── Top Bar
│   ├── Sidebar
│   └── Breadcrumb
├── Form/
│   ├── Input
│   ├── Select
│   ├── Checkbox
│   └── Radio
└── Modal/
    ├── Standard
    ├── Confirm
    └── Alert
```

---

## JSON Style Export (For Developers)

Save this file to share with developers:

```json
{
  "designSystem": "Calapan Heritage System",
  "version": "1.0",
  "colors": {
    "primary": {
      "emeraldGreen": "#284139",
      "wasabi": "#809076"
    },
    "accent": {
      "paleGold": "#F8D794",
      "goldMedium": "#E0B873",
      "egyptianEarth": "#BB6830",
      "caramel": "#8F6336"
    },
    "neutral": {
      "noir": "#111A19",
      "cream": "#FAF8F3",
      "offWhite": "#FFFFFF",
      "lightGray": "#E8E6E1",
      "mediumGray": "#A8A39D",
      "darkGray": "#4A4945"
    }
  },
  "typography": {
    "fontFamilies": {
      "display": "Playfair Display",
      "body": "Outfit",
      "accent": "Cinzel"
    },
    "fontSize": {
      "h1Hero": "64px",
      "h1": "48px",
      "h2": "36px",
      "h3": "28px",
      "body": "16px",
      "small": "14px",
      "caption": "12px"
    }
  },
  "spacing": {
    "xs": "4px",
    "sm": "8px",
    "md": "16px",
    "lg": "24px",
    "xl": "32px",
    "2xl": "48px",
    "3xl": "64px"
  },
  "borderRadius": {
    "sm": "8px",
    "md": "12px",
    "lg": "16px",
    "xl": "20px",
    "2xl": "24px",
    "full": "9999px"
  }
}
```

---

## Resources

### Design Inspiration
- **Awwwards** - Modern museum websites
- **Dribbble** - Heritage UI designs
- **Behance** - Cultural app designs

### Figma Community Files
Search for:
- Museum UI kits
- Heritage design systems
- AR interface components

### Icon Sets (Install via Iconify)
- **Lucide** - Clean, modern icons
- **Feather** - Minimal line icons
- **Phosphor** - Versatile icon family

---

## Next Steps

1. ✅ Import all color and text styles
2. ✅ Create component library
3. ✅ Design 3 key pages (Landing, Artifact, Dashboard)
4. ✅ Add interactions and prototyping
5. ✅ Share with developers for feedback
6. ✅ Export assets and CSS

**Your Figma prototype should now match the exact specifications of the Calapan Heritage System design!** 🎨✨
