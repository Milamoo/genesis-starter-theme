# ACF Flexible Content Setup Guide

This theme includes pre-configured ACF (Advanced Custom Fields) flexible content sections for building custom page layouts.

## Installation

### Step 1: Install ACF PRO
1. Purchase and download [ACF PRO](https://www.advancedcustomfields.com/pro/) (required for Flexible Content)
2. Install and activate the plugin in WordPress

### Step 2: Import Field Groups
The theme includes a pre-configured field group for flexible content. You have two options:

#### Option A: Automatic (Recommended)
The field group will automatically sync from the `acf-json/` folder when you:
1. Go to **Custom Fields** in WordPress admin
2. Click the **Sync available** notice at the top
3. Select the "Flexible Content" field group
4. Click **Sync**

#### Option B: Manual Import
1. Go to **Custom Fields → Tools** in WordPress admin
2. Click the **Import** tab
3. Upload the `acf-json/flexible-content-fields.json` file
4. Click **Import JSON**

## Available Sections

### 1. Hero Section
Full-width hero banner with:
- Heading and subheading
- Description text
- Call-to-action button
- Background image with overlay
- Adjustable text alignment (left, center, right)
- Customizable minimum height

**Best for:** Homepage headers, landing pages, feature announcements

### 2. Intro Section
Two-column layout with:
- Heading and rich text content
- Featured image
- Image position (left or right)
- Background color options

**Best for:** Company introductions, feature highlights, about sections

### 3. Services Section
Grid layout showcasing services with:
- Section heading and description
- Multiple service items (each with icon, title, description, and link)
- Adjustable columns (2, 3, or 4)
- Background color options

**Best for:** Services, features, benefits, product offerings

### 4. About Section
Two-column about section with:
- Heading and content
- Featured image
- Statistics/numbers (repeater field)
- Call-to-action button
- Background color options

**Best for:** Company history, team introductions, mission statements

### 5. Latest Blog Posts
Dynamic blog post grid featuring:
- Section heading and description
- Automatically pulls latest posts
- Adjustable post count (1-12)
- Toggle options for excerpt, date, author
- Link to view all posts
- Background color options

**Best for:** Homepage blog feed, news sections, article showcases

### 6. Call to Action (CTA)
Full-width conversion section with:
- Prominent heading and description
- Primary and secondary buttons
- Background image with overlay
- Background and text color options
- Adjustable overlay opacity

**Best for:** Newsletter signups, contact forms, special offers

## Usage

### Creating a Flexible Content Page

1. **Create a New Page**
   - Go to **Pages → Add New** in WordPress admin

2. **Select Template**
   - In the Page Attributes box (right sidebar)
   - Choose **Template: Flexible Content**

3. **Add Sections**
   - Scroll down to the "Flexible Content" field group
   - Click **Add Section**
   - Choose the section type you want
   - Fill in the fields
   - Repeat to add more sections

4. **Arrange Sections**
   - Drag and drop sections to reorder them
   - Each section can be collapsed/expanded for easier management

5. **Publish**
   - Click **Publish** to make your page live

## Field Configurations

### Hero Section Fields
- **Heading** (required): Main headline
- **Subheading**: Secondary headline
- **Description**: WYSIWYG editor for formatted text
- **Button Text**: CTA button label
- **Button Link**: URL for the button
- **Background Image**: Hero background (recommended: 1920x1080px)
- **Overlay Opacity**: 0-1 slider (0 = transparent, 1 = opaque)
- **Text Alignment**: Left, Center, or Right
- **Minimum Height**: CSS height value (e.g., "500px", "60vh")

### Intro Section Fields
- **Heading** (required): Section title
- **Content**: WYSIWYG editor for formatted text
- **Image**: Featured image (recommended: 800x600px)
- **Image Position**: Left or Right
- **Background Color**: White, Light Gray, or Dark

### Services Section Fields
- **Heading**: Section title
- **Description**: WYSIWYG editor for intro text
- **Services** (repeater):
  - Icon: Small image/icon (recommended: 64x64px)
  - Title (required): Service name
  - Description: Service details
  - Link: Optional link to service page
- **Columns**: 2, 3, or 4 column layout
- **Background Color**: White, Light Gray, or Dark

### About Section Fields
- **Heading** (required): Section title
- **Content**: WYSIWYG editor for about text
- **Image**: Featured image (recommended: 800x600px)
- **Statistics** (repeater):
  - Number: Display value (e.g., "100+", "$1M")
  - Label: Description (e.g., "Happy Clients")
- **Button Text**: CTA button label
- **Button Link**: URL for the button
- **Background Color**: White, Light Gray, or Dark

### Blog Section Fields
- **Heading**: Section title (default: "Latest News")
- **Description**: WYSIWYG editor for intro text
- **Number of Posts**: 1-12 posts to display
- **Show Excerpt**: Toggle to show/hide post excerpts
- **Show Date**: Toggle to show/hide post dates
- **Show Author**: Toggle to show/hide post authors
- **Button Text**: "View all" button label
- **Button Link**: URL to blog archive page
- **Background Color**: White, Light Gray, or Dark

### CTA Section Fields
- **Heading** (required): Main call-to-action headline
- **Description**: WYSIWYG editor for supporting text
- **Primary Button Text**: Main CTA button label
- **Primary Button Link**: URL for primary button
- **Secondary Button Text**: Secondary button label
- **Secondary Button Link**: URL for secondary button
- **Background Image**: Optional background (recommended: 1920x600px)
- **Background Color**: Primary, Secondary, Dark, or Light Gray
- **Text Color**: White or Dark
- **Overlay Opacity**: 0-1 slider (when using background image)

## Tips & Best Practices

### Images
- **Hero backgrounds**: 1920x1080px (16:9 ratio)
- **Intro/About images**: 800x600px (4:3 ratio)
- **Service icons**: 64x64px (square)
- **Blog featured images**: Use WordPress featured images on posts
- Always use optimized images (compress before uploading)

### Content
- Keep headings concise and impactful
- Use action-oriented button text ("Get Started", "Learn More")
- Write clear, scannable descriptions
- Aim for consistent section spacing

### Performance
- Limit hero section usage to 1-2 per page
- Don't overload pages with too many sections
- Blog section automatically limits to configured post count
- Use appropriate background colors to create visual hierarchy

### Accessibility
- Ensure text has sufficient contrast against backgrounds
- Use descriptive button text (avoid generic "Click here")
- Add alt text to all images
- Test overlay opacity for readability

## Customization

### Styling
All section styles are located in:
```
assets/scss/partials/_block-*.scss
```

Edit these files to customize:
- Colors and backgrounds
- Typography and spacing
- Layouts and grid systems
- Hover effects and animations

### Templates
Section templates are located in:
```
template-parts/blocks/block-*.php
```

Modify these to:
- Add new fields
- Change HTML structure
- Add custom functionality

### Adding New Sections
1. Create new PHP template in `template-parts/blocks/`
2. Add corresponding SCSS file in `assets/scss/partials/`
3. Import SCSS in `assets/scss/style.scss`
4. Add new layout to ACF field group
5. Run `npm start` to compile

## Troubleshooting

### Field group doesn't appear
- Ensure ACF PRO is activated
- Check that the page template is set to "Flexible Content"
- Try syncing field groups from Custom Fields → Tools

### Styles not loading
- Run `npm install` to install dependencies
- Run `npm start` to compile SCSS
- Clear browser cache
- Check that style.css is being generated

### Images not displaying
- Verify image URLs are correct
- Check file permissions
- Ensure images are uploaded to Media Library
- Verify return format is set to "array" in ACF

## Support

For ACF-specific questions, consult the [ACF Documentation](https://www.advancedcustomfields.com/resources/).

For Genesis Framework questions, visit [StudioPress Support](https://www.studiopress.com/support/).
