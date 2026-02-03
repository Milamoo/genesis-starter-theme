# Header & Navigation Layout

This theme features a modern header layout with logo on the left and navigation menu on the right.

## Desktop Layout

```
┌─────────────────────────────────────────────────────────┐
│                     SITE HEADER                         │
│  ┌──────────┐                      ┌────────────────┐  │
│  │   LOGO   │                      │  NAVIGATION    │  │
│  │  (left)  │                      │   (right)      │  │
│  └──────────┘                      │ Home About ... │  │
│                                     └────────────────┘  │
└─────────────────────────────────────────────────────────┘
```

## Mobile Layout

```
┌─────────────────────────────────┐
│        SITE HEADER              │
│  ┌──────────┐    ┌──────────┐  │
│  │   LOGO   │    │   MENU   │  │
│  │          │    │  TOGGLE  │  │
│  └──────────┘    └──────────┘  │
│                                 │
│  ┌───────────────────────────┐ │
│  │  NAVIGATION (expanded)    │ │
│  │  • Home                   │ │
│  │  • About                  │ │
│  │  • Services               │ │
│  └───────────────────────────┘ │
└─────────────────────────────────┘
```

## Features

### Logo/Site Title (Left Side)
- **Default:** Displays site title as text
- **With Logo:** Upload in **Appearance → Customize → Site Identity**
- **Max Height:** 60px (automatically sized)
- **Clickable:** Links to homepage
- **Hover Effect:** Color changes to primary brand color

### Navigation Menu (Right Side)
- **Auto-populated** with pages on theme activation
- **Horizontal layout** on desktop
- **Dropdown support** for sub-menus
- **Current page highlighting** in primary color
- **Smooth hover transitions**
- **Mobile responsive** with toggle button

## Customizing the Logo

### Option 1: Upload Logo Image

1. Go to **Appearance → Customize**
2. Click **Site Identity**
3. Click **Select Logo**
4. Upload your logo image
5. The theme will automatically:
   - Display your logo instead of text
   - Size it to max 60px height
   - Make it clickable to homepage

**Recommended logo dimensions:**
- Width: 200-300px
- Height: 50-60px
- Format: PNG with transparent background
- File size: Under 50KB for best performance

### Option 2: Text Logo (Default)

Keep the text logo and customize:

1. Go to **Settings → General**
2. Update **Site Title**
3. Update **Tagline** (optional)

Style customization in `branding-config.php`:
```php
// Changes logo/title color
'secondary' => '#your-color',
```

## Customizing Navigation

### Managing Menu Items

1. Go to **Appearance → Menus**
2. Select **Primary Navigation**
3. Add/remove/reorder pages
4. Add custom links, categories, etc.
5. Click **Save Menu**

### Creating Dropdown Menus

1. Go to **Appearance → Menus**
2. Drag menu items slightly to the right to nest them
3. Nested items become dropdown sub-menus
4. You can nest up to 2 levels deep

Example structure:
```
Home
About
Services
  ├─ Web Design
  ├─ Development
  └─ SEO
Blog
Contact
```

### Styling Navigation

Colors are controlled in `branding-config.php`:

```php
// Link colors
'secondary' => '#23282d',  // Default link color
'primary'   => '#0073aa',  // Hover & active color

// Background colors
'background' => '#ffffff',       // Header background
'background_light' => '#f7f7f7', // Dropdown background
```

## Header Variations

### Variation 1: Centered Logo (not default)

To center the logo, edit `assets/scss/partials/_header.scss`:

```scss
.site-header .wrap {
  justify-content: center;
  flex-direction: column;
  text-align: center;
}

.title-area {
  margin-bottom: $spacing-unit;
}

.nav-primary {
  width: 100%;
  text-align: center;
}
```

### Variation 2: Full-Width Navigation Bar Below Header (not default)

To move navigation to a separate bar, edit `functions.php`:

```php
// Remove this line:
// add_action( 'genesis_header', 'genesis_do_nav', 12 );

// Add this line:
add_action( 'genesis_after_header', 'genesis_do_nav' );
```

Then update `assets/scss/partials/_navigation.scss`:

```scss
.nav-primary {
  background-color: $secondary-color;
  
  .genesis-nav-menu .menu-item a {
    color: $background-color;
  }
}
```

### Variation 3: Sticky Header

Add to `assets/scss/partials/_header.scss`:

```scss
.site-header {
  position: sticky;
  top: 0;
  z-index: 999;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
```

## Mobile Responsiveness

### Breakpoint
Navigation switches to mobile mode at **480px** (phones)

### Mobile Features
- **Hamburger toggle button** appears
- Menu expands/collapses on click
- **Full-width menu items** stack vertically
- **Dropdown menus** always visible (no hover needed)
- **Touch-friendly** tap targets

### Customizing Mobile Breakpoint

Edit `branding-config.php`:

```php
'breakpoint_mobile' => '768px', // Change to tablet breakpoint
```

## Accessibility

The navigation includes:
- ✅ Keyboard navigation support
- ✅ Focus states for all links
- ✅ ARIA labels for screen readers
- ✅ Skip-to-content link
- ✅ Proper heading hierarchy

## Best Practices

### Logo
1. Use SVG or PNG with transparent background
2. Keep dimensions reasonable (200-300px wide)
3. Optimize file size (under 50KB)
4. Ensure logo is readable at small sizes
5. Test on mobile devices

### Navigation
1. Limit top-level items to 5-7 for best UX
2. Use clear, concise menu labels
3. Group related pages in dropdowns
4. Test dropdown hover states
5. Ensure mobile menu is easily tappable

### Performance
1. Optimize logo image size
2. Minimize number of menu items
3. Use CSS transitions (not JavaScript)
4. Test on slow connections

## Troubleshooting

**Logo not showing:**
- Check image was uploaded in Customizer
- Verify image path is correct
- Check browser console for errors
- Clear cache and hard refresh

**Menu not appearing:**
- Go to Appearance → Menus
- Verify "Primary Navigation" exists
- Check it's assigned to "Primary Navigation" location
- Ensure menu has items

**Mobile menu not working:**
- Verify JavaScript is loading (check browser console)
- Clear cache
- Check jQuery is enqueued
- Test in incognito/private browsing

**Dropdown not showing:**
- Check menu items are properly nested
- Verify CSS is compiled (run `npm start`)
- Test hover state
- Check z-index isn't being overridden

**Alignment issues:**
- Recompile CSS with `npm start`
- Check browser cache
- Verify flexbox support in browser
- Inspect with browser dev tools
