# Genesis Starter Theme

A modern Genesis child theme with SASS/SCSS compilation, Gulp workflow, and ACF Flexible Content page builder.

## Features

- Clean, semantic HTML5 markup
- **Modern header layout** - Logo left, navigation right
- **File-based branding system** for easy customization (no code required)
- **Automatic page creation** on theme activation (Home, About, Services, Blog, Contact)
- **Auto-populated navigation menu** with all pages
- SASS/SCSS for maintainable CSS
- Gulp workflow for automation
- Autoprefixer for browser compatibility
- CSS minification for production
- JavaScript concatenation and minification
- BrowserSync for live reloading
- Mobile-responsive design with hamburger menu
- Accessible markup
- Genesis Framework optimizations
- **ACF Flexible Content sections** for custom page building

## ACF Flexible Content Sections

The theme includes 6 pre-built, customizable sections:

1. **Hero Section** - Full-width banner with background image, heading, and CTA
2. **Intro Section** - Two-column layout with image and content
3. **Services Section** - Grid layout for showcasing services/features
4. **About Section** - Company info with statistics and image
5. **Latest Blog Posts** - Dynamic feed of recent blog posts
6. **Call to Action** - Conversion-focused section with dual buttons

See [ACF-SETUP.md](ACF-SETUP.md) for detailed documentation on using flexible content.

## Requirements

- WordPress 5.0+
- Genesis Framework 3.0+
- Node.js 14+ and npm
- Advanced Custom Fields PRO (for flexible content features)

## Installation

1. **Install Genesis Framework**
   - Purchase and install the Genesis Framework from StudioPress
   - Activate Genesis as your parent theme

2. **Install the Child Theme**
   - Upload the `genesis-starter` folder to `/wp-content/themes/`
   - Or install via WordPress admin: Appearance → Themes → Add New → Upload Theme

3. **Install Node Dependencies**
   ```bash
   cd wp-content/themes/genesis-starter
   npm install
   ```

4. **Configure BrowserSync** (optional)
   - Open `gulpfile.js`
   - Update the `proxy` URL in `browserSyncConfig` to match your local development URL
   ```javascript
   const browserSyncConfig = {
     proxy: 'http://yoursite.local', // Change this
     notify: false
   };
   ```

5. **Activate the Theme**
   - In WordPress admin: Appearance → Themes
   - Activate "Genesis Starter Theme"
   - **Automatic setup will run:**
     - Essential pages created (Home, About, Services, Blog, Contact)
     - Home page set as front page
     - Blog page set as posts page
     - Primary navigation menu created with all pages
   - See [PAGE-CREATION.md](PAGE-CREATION.md) for customizing default pages

## What Happens on Activation

When you activate this theme, it automatically:

1. **Creates essential pages:**
   - Home (set as front page with Flexible Content template)
   - About, Services, Contact (all with Flexible Content template)
   - Blog (set as posts page)
   - Privacy Policy (as draft)

2. **Sets up navigation:**
   - Creates "Primary Navigation" menu
   - Automatically populates menu with all created pages
   - Assigns menu to primary location (in header, right side)
   - Menu displays: Home | About | Services | Blog | Contact

3. **Configures WordPress:**
   - Sets Home as the front page
   - Sets Blog as the posts page
   - Ready for content!

You can customize which pages are created by editing `inc/theme-setup.php`. See [PAGE-CREATION.md](PAGE-CREATION.md) for details.

## Usage

### Development Mode

Start the Gulp watch task with BrowserSync:

```bash
npm start
```

This will:
- Compile SCSS to CSS
- Watch for file changes
- Automatically refresh your browser
- Generate source maps for debugging

### Production Build

Create minified, production-ready files:

```bash
npm run build
```

This will:
- Compile and minify CSS
- Concatenate and minify JavaScript
- Remove source maps

## File Structure

```
genesis-starter/
├── assets/
│   ├── scss/
│   │   ├── partials/
│   │   │   ├── _branding-variables.scss (auto-generated)
│   │   │   ├── _mixins.scss
│   │   │   ├── _base.scss
│   │   │   ├── _typography.scss
│   │   │   ├── _layout.scss
│   │   │   ├── _header.scss
│   │   │   ├── _navigation.scss
│   │   │   ├── _content.scss
│   │   │   ├── _sidebar.scss
│   │   │   ├── _footer.scss
│   │   │   ├── _widgets.scss
│   │   │   ├── _forms.scss
│   │   │   ├── _buttons.scss
│   │   │   ├── _media-queries.scss
│   │   │   ├── _block-hero.scss
│   │   │   ├── _block-intro.scss
│   │   │   ├── _block-services.scss
│   │   │   ├── _block-about.scss
│   │   │   ├── _block-blog.scss
│   │   │   └── _block-cta.scss
│   │   └── style.scss
│   └── js/
│       └── src/
│           └── scripts.js
├── inc/
│   └── theme-setup.php (automatic page creation)
├── page-templates/
│   └── flexible-content.php
├── template-parts/
│   └── blocks/
│       ├── block-hero.php
│       ├── block-intro.php
│       ├── block-services.php
│       ├── block-about.php
│       ├── block-blog.php
│       └── block-cta.php
├── acf-json/
│   └── flexible-content-fields.json
├── branding-config.php (EDIT THIS for colors/fonts/layout)
├── functions.php
├── style.css
├── gulpfile.js
├── package.json
├── README.md
├── BRANDING-GUIDE.md
├── ACF-SETUP.md
├── PAGE-CREATION.md
└── HEADER-LAYOUT.md
```

## Customization

### Branding (Colors, Fonts, Layout)

The theme includes a simple file-based branding system. Edit `branding-config.php` to customize:

**Colors:**
- Primary, secondary, and accent colors
- Text and background colors
- Border colors

**Typography:**
- Body and heading fonts (system fonts or Google Fonts)
- Font sizes for all heading levels
- Line height and base font size

**Layout:**
- Container widths
- Spacing units
- Border radius
- Responsive breakpoints

After editing `branding-config.php`, run `npm start` to recompile your CSS.

See [BRANDING-GUIDE.md](BRANDING-GUIDE.md) for detailed documentation and examples.

### Advanced Styling

For advanced customizations beyond the branding config:
### Advanced Styling

For advanced customizations beyond the branding config:

Edit SCSS partials in `assets/scss/partials/`:
- `_mixins.scss` - Reusable SCSS mixins
- `_base.scss` - Base HTML element styles
- `_typography.scss` - Advanced typography settings
- `_layout.scss` - Layout structure
- `_navigation.scss` - Menu and navigation styles
- Block-specific styles (`_block-hero.scss`, `_block-services.scss`, etc.)

### Adding Custom SCSS

Create new partial files in `assets/scss/partials/` and import them in `assets/scss/style.scss`:

```scss
@import 'partials/your-custom-partial';
```

### JavaScript

Add custom JavaScript to `assets/js/src/scripts.js`. The file uses jQuery and includes:
- Mobile menu toggle
- Smooth scrolling for anchor links
- Document ready, window load, and resize handlers

## Genesis Framework Features

This theme supports the following Genesis features:

- HTML5 markup
- Responsive viewport
- Structural wraps
- Custom header and background
- 3-column footer widgets
- After entry widget area
- Accessibility features

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE 11 (with autoprefixer)

## License

GPL-2.0-or-later

## Credits

Built on the Genesis Framework by StudioPress

## Support

For Genesis Framework support, visit: https://www.studiopress.com/support/

## Changelog

### 1.0.0
- Initial release
