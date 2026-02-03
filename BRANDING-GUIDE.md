# Branding Configuration Guide

This theme uses a simple file-based branding system that allows you to customize all design elements without touching SCSS files directly.

## Quick Start

1. Open `branding-config.php` in your theme root
2. Edit the color values, fonts, and layout settings
3. Save the file
4. Run `npm start` to recompile your CSS
5. Refresh your browser to see the changes

## How It Works

The `branding-config.php` file contains all your branding settings organized in PHP arrays. When you save this file, it automatically generates a `_branding-variables.scss` file that your theme uses for styling.

**Important:** Always edit `branding-config.php`, never edit `_branding-variables.scss` directly, as it will be overwritten.

## Color Configuration

### Available Color Variables

```php
$branding_colors = array(
    'primary'           => '#0073aa',  // Links, buttons, accents
    'secondary'         => '#23282d',  // Headings, navigation
    'accent'            => '#00a0d2',  // Highlights, special elements
    'text'              => '#333333',  // Main body text
    'text_light'        => '#666666',  // Meta info, secondary text
    'background'        => '#ffffff',  // Main background
    'background_light'  => '#f7f7f7',  // Alternate sections
    'border'            => '#dddddd',  // Borders and dividers
);
```

### Usage Examples

**Primary Color:**
- All links
- Primary buttons
- Active navigation items
- Hover states
- Focus indicators

**Secondary Color:**
- Headings (h1-h6)
- Navigation backgrounds
- Footer background
- Dark sections

**Accent Color:**
- Special callouts
- Badges and labels
- Secondary buttons (on dark backgrounds)
- Icons and decorative elements

### Choosing Brand Colors

**Tips for picking colors:**
1. **Primary:** Your main brand color (usually from your logo)
2. **Secondary:** A complementary dark color for text and headers
3. **Accent:** A lighter or brighter version for highlights

**Color harmony:**
- **Monochromatic:** Use shades of the same color
- **Complementary:** Use opposite colors on the color wheel
- **Analogous:** Use adjacent colors on the color wheel

**Accessibility:**
- Ensure sufficient contrast (4.5:1 for body text, 3:1 for large text)
- Test colors with tools like [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)

## Typography Configuration

### Font Settings

```php
$branding_typography = array(
    'body_font' => array(
        'family'      => 'Font stack here',
        'weight'      => '400',
        'google_font' => false,
        'font_name'   => '',
    ),
    'heading_font' => array(
        'family'      => 'Font stack here',
        'weight'      => '700',
        'google_font' => false,
        'font_name'   => '',
    ),
    'base_size'    => '16px',
    'line_height'  => '1.6',
    'h1_size'      => '2.5rem',
    'h2_size'      => '2rem',
    'h3_size'      => '1.75rem',
    'h4_size'      => '1.5rem',
    'h5_size'      => '1.25rem',
    'h6_size'      => '1rem',
);
```

### Using System Fonts (Default)

System fonts load instantly and look native on each platform:

```php
'family' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif',
```

### Using Web Safe Fonts

These fonts are available on most systems:

**Sans-serif:**
```php
'family' => 'Arial, Helvetica, sans-serif',
'family' => 'Verdana, Geneva, sans-serif',
'family' => '"Trebuchet MS", Helvetica, sans-serif',
```

**Serif:**
```php
'family' => 'Georgia, "Times New Roman", serif',
'family' => '"Times New Roman", Times, serif',
```

**Monospace:**
```php
'family' => '"Courier New", Courier, monospace',
```

### Using Google Fonts

**The theme automatically handles Google Fonts loading for you!**

**Step 1:** Choose fonts from [Google Fonts](https://fonts.google.com/)

**Step 2:** Configure in branding-config.php:

```php
'body_font' => array(
    'family'      => '"Open Sans", sans-serif',
    'weight'      => '400',
    'google_font' => true,        // Enable Google Font
    'font_name'   => 'Open Sans',  // Exact font name from Google Fonts
),
'heading_font' => array(
    'family'      => '"Montserrat", sans-serif',
    'weight'      => '700',
    'google_font' => true,
    'font_name'   => 'Montserrat',
),
```

**Step 3:** (Optional) Add multiple font weights:

Uncomment and configure the $google_fonts array for additional weights:

```php
$google_fonts = array(
    'Open Sans:400,600,700',      // Regular, Semi-bold, Bold
    'Montserrat:400,700,900',     // Regular, Bold, Black
);
```

**That's it!** The fonts will automatically:
- Load from Google Fonts CDN
- Be enqueued in the correct order
- Include font-display: swap for performance
- Update immediately when you change fonts in branding-config.php

**No need to manually enqueue or add link tags - it's all automatic!**

### Popular Font Combinations

**Modern & Clean:**
- Headings: Montserrat
- Body: Open Sans

**Classic & Elegant:**
- Headings: Playfair Display
- Body: Lato

**Bold & Impactful:**
- Headings: Oswald
- Body: Roboto

**Professional:**
- Headings: Merriweather
- Body: Open Sans

**Friendly & Approachable:**
- Headings: Nunito
- Body: Source Sans Pro

### Font Size Guidelines

**Base font size:**
- Desktop: 16-18px (recommended)
- Smaller screens: 14-16px

**Heading hierarchy:**
The theme uses a modular scale for headings. The default values work well for most sites, but you can adjust them:

```php
'h1_size' => '2.5rem',   // Page titles (40px at 16px base)
'h2_size' => '2rem',     // Section headings (32px)
'h3_size' => '1.75rem',  // Subsection headings (28px)
'h4_size' => '1.5rem',   // Minor headings (24px)
'h5_size' => '1.25rem',  // Small headings (20px)
'h6_size' => '1rem',     // Smallest headings (16px)
```

**Line height:**
- Body text: 1.6 (default, good for readability)
- Headings: 1.2 (tighter for impact)
- Small text: 1.4

## Layout Configuration

### Container Settings

```php
$branding_layout = array(
    'container_max_width' => '1200px',
    'content_width'       => '800px',
    'spacing_unit'        => '1rem',
    'border_radius_small' => '3px',
    'border_radius_base'  => '5px',
    'border_radius_large' => '8px',
    'breakpoint_mobile'   => '480px',
    'breakpoint_tablet'   => '768px',
    'breakpoint_desktop'  => '1024px',
    'breakpoint_wide'     => '1200px',
);
```

### Container Width

**container_max_width:**
- Standard: 1200px (default)
- Narrow: 1000-1100px (better for reading)
- Wide: 1400-1600px (more content, modern layouts)

**content_width:**
Used for full-width content layouts (blog posts, single pages):
- Standard: 800px (optimal reading width)
- Narrow: 700px (easier reading)
- Wide: 900-1000px (more content)

### Spacing System

The theme uses a consistent spacing scale based on `spacing_unit`:

- **spacing-small:** 0.5rem (8px)
- **spacing-unit:** 1rem (16px) - base unit
- **spacing-medium:** 1.5rem (24px)
- **spacing-large:** 2rem (32px)
- **spacing-xlarge:** 3rem (48px)

**Adjusting the spacing unit:**
```php
'spacing_unit' => '1rem',    // Comfortable (default)
'spacing_unit' => '0.875rem', // Tighter
'spacing_unit' => '1.25rem',  // More spacious
```

### Border Radius

Controls the roundness of buttons, cards, and images:

```php
'border_radius_small' => '3px',   // Subtle rounding
'border_radius_base'  => '5px',   // Standard rounding (default)
'border_radius_large' => '8px',   // Prominent rounding
```

**Style variations:**
- **0px:** Sharp, modern, corporate
- **3-5px:** Balanced, professional (default)
- **8-12px:** Friendly, approachable
- **20px+:** Playful, organic

### Breakpoints

Define when your layout changes for different screen sizes:

```php
'breakpoint_mobile'   => '480px',   // Small phones
'breakpoint_tablet'   => '768px',   // Tablets and large phones
'breakpoint_desktop'  => '1024px',  // Laptops and desktops
'breakpoint_wide'     => '1200px',  // Large desktops
```

## Advanced Settings

```php
$branding_advanced = array(
    'transition_speed_base' => '0.3s',  // Standard animations
    'transition_speed_fast' => '0.15s', // Quick animations
    'box_shadow_small'      => '0 2px 4px rgba(0, 0, 0, 0.1)',
    'box_shadow_base'       => '0 2px 8px rgba(0, 0, 0, 0.08)',
    'box_shadow_large'      => '0 8px 20px rgba(0, 0, 0, 0.12)',
);
```

### Transition Speeds

- **Fast (0.15s):** Hover effects, small animations
- **Base (0.3s):** Most interactions, smooth feel
- **Slow (0.5s+):** Major layout changes, complex animations

### Box Shadows

Shadows add depth and hierarchy to your design:

- **Small:** Subtle elevation (buttons, inputs)
- **Base:** Standard cards and containers
- **Large:** Prominent elements, modals, dropdowns

## Workflow

### How the Automatic System Works

The branding system is fully automated:

1. **On every page load**, WordPress runs `genesis_starter_init_branding()`
2. This function reads your `branding-config.php` settings
3. It automatically generates/updates `_branding-variables.scss`
4. Google Fonts (if configured) are automatically enqueued

**This means:**
- ✅ Font changes take effect immediately (no manual enqueuing needed)
- ✅ SCSS variables are always in sync with branding-config.php
- ✅ Just edit branding-config.php and recompile CSS - that's it!

### Making Changes

1. **Edit branding-config.php**
   ```php
   'primary' => '#FF6B6B',  // Change primary color to coral
   ```

2. **The file auto-generates _branding-variables.scss**
   This happens automatically when the file is loaded by WordPress

3. **Recompile CSS**
   ```bash
   npm start
   ```

4. **View changes**
   Refresh your browser to see the updates

### Changing Fonts (Complete Workflow)

**Switching to Google Fonts:**

1. **Choose your fonts** at [Google Fonts](https://fonts.google.com/)
   
2. **Update branding-config.php:**
   ```php
   'body_font' => array(
       'family'      => '"Roboto", sans-serif',
       'weight'      => '400',
       'google_font' => true,          // Set to true
       'font_name'   => 'Roboto',      // Font name from Google Fonts
   ),
   'heading_font' => array(
       'family'      => '"Montserrat", sans-serif',
       'weight'      => '700',
       'google_font' => true,
       'font_name'   => 'Montserrat',
   ),
   ```

3. **Optional - Add multiple weights:**
   ```php
   $google_fonts = array(
       'Roboto:400,500,700',
       'Montserrat:600,700,900',
   );
   ```

4. **Recompile CSS:**
   ```bash
   npm start
   ```

5. **Refresh browser** - Fonts load automatically!

**The theme automatically:**
- ✅ Detects Google Font settings
- ✅ Enqueues the correct font URLs
- ✅ Generates proper SCSS variables
- ✅ Updates on every page load

**No manual font enqueuing required!**

### Development Tips

**Iterative design:**
1. Make small changes
2. Recompile and review
3. Adjust as needed
4. Repeat

**Version control:**
- Commit `branding-config.php` to git
- Add `_branding-variables.scss` to `.gitignore` (it's auto-generated)

**Testing:**
- Test on multiple devices
- Check color contrast for accessibility
- Verify font loading
- Test with real content

## Common Customizations

### Example 1: Tech Startup (Modern & Bold)

```php
$branding_colors = array(
    'primary'           => '#6C5CE7',  // Purple
    'secondary'         => '#2D3436',  // Dark gray
    'accent'            => '#00B894',  // Teal
    'text'              => '#2D3436',
    'text_light'        => '#636E72',
    'background'        => '#FFFFFF',
    'background_light'  => '#F8F9FA',
    'border'            => '#DFE6E9',
);

$branding_typography = array(
    'body_font' => array(
        'family'      => '"Inter", sans-serif',
        'google_font' => true,
        'font_name'   => 'Inter',
    ),
    'heading_font' => array(
        'family'      => '"Poppins", sans-serif',
        'google_font' => true,
        'font_name'   => 'Poppins',
    ),
    'base_size'    => '16px',
    'line_height'  => '1.7',
);

$branding_layout = array(
    'container_max_width' => '1400px',
    'border_radius_base'  => '8px',
);
```

### Example 2: Law Firm (Professional & Traditional)

```php
$branding_colors = array(
    'primary'           => '#1C3D5A',  // Navy blue
    'secondary'         => '#2C2C2C',  // Charcoal
    'accent'            => '#C19A6B',  // Gold
    'text'              => '#333333',
    'text_light'        => '#666666',
    'background'        => '#FFFFFF',
    'background_light'  => '#F5F5F5',
    'border'            => '#D4D4D4',
);

$branding_typography = array(
    'body_font' => array(
        'family' => 'Georgia, "Times New Roman", serif',
    ),
    'heading_font' => array(
        'family'      => '"Merriweather", serif',
        'google_font' => true,
        'font_name'   => 'Merriweather',
    ),
    'base_size'    => '17px',
    'line_height'  => '1.8',
);

$branding_layout = array(
    'container_max_width' => '1100px',
    'content_width'       => '750px',
    'border_radius_base'  => '2px',
);
```

### Example 3: Creative Agency (Bold & Colorful)

```php
$branding_colors = array(
    'primary'           => '#FF6B6B',  // Coral
    'secondary'         => '#4ECDC4',  // Turquoise
    'accent'            => '#FFE66D',  // Yellow
    'text'              => '#2C3E50',
    'text_light'        => '#7F8C8D',
    'background'        => '#FFFFFF',
    'background_light'  => '#FAFAFA',
    'border'            => '#ECECEC',
);

$branding_typography = array(
    'body_font' => array(
        'family'      => '"Work Sans", sans-serif',
        'google_font' => true,
        'font_name'   => 'Work Sans',
    ),
    'heading_font' => array(
        'family'      => '"Montserrat", sans-serif',
        'google_font' => true,
        'font_name'   => 'Montserrat',
    ),
    'base_size'    => '16px',
    'line_height'  => '1.6',
);

$branding_layout = array(
    'container_max_width' => '1300px',
    'border_radius_base'  => '12px',
);
```

## Troubleshooting

### Changes not appearing

1. Make sure you saved `branding-config.php`
2. Run `npm start` to recompile SCSS
3. Hard refresh browser (Ctrl+Shift+R or Cmd+Shift+R)
4. Clear browser cache
5. Check browser console for errors

### Google Fonts not loading

1. Verify `google_font` is set to `true`
2. Check `font_name` matches exactly (case-sensitive)
3. Ensure font family includes quotes: `'"Font Name", sans-serif'`
4. Check `$google_fonts` array is uncommented and configured
5. View page source to verify font URL is present

### SCSS compilation errors

1. Check for syntax errors in `branding-config.php`
2. Ensure all color values are valid hex codes (#RRGGBB)
3. Verify font sizes include units (px, rem, em)
4. Check that numeric values don't have quotes

### Colors look wrong

1. Verify hex codes are complete 6-digit values
2. Check color contrast for accessibility
3. Test in different browsers
4. Ensure you're not caching old CSS

## Best Practices

1. **Start with defaults:** Use the included default values as a baseline
2. **Test thoroughly:** Check all pages, components, and sections
3. **Consider accessibility:** Maintain sufficient color contrast
4. **Keep it simple:** Don't overcomplicate your color palette
5. **Document changes:** Comment why you chose specific values
6. **Mobile first:** Test on small screens regularly
7. **Performance:** Use system fonts when possible for faster loading

## Resources

- [Google Fonts](https://fonts.google.com/)
- [Color Contrast Checker](https://webaim.org/resources/contrastchecker/)
- [Coolors (Color Palette Generator)](https://coolors.co/)
- [Adobe Color](https://color.adobe.com/)
- [Font Pair (Font Combinations)](https://www.fontpair.co/)
- [Type Scale (Typography)](https://type-scale.com/)
