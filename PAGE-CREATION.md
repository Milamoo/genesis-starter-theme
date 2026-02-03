# Automatic Page Creation

This theme can automatically create essential pages when it's activated, saving you time on initial setup.

## What Gets Created

When you activate the theme, it automatically creates:

### Pages
- **Home** - Set as front page, uses Flexible Content template
- **About** - Uses Flexible Content template
- **Services** - Uses Flexible Content template
- **Blog** - Set as posts page, uses default Genesis template
- **Contact** - Uses Flexible Content template
- **Privacy Policy** - Created as draft (required by WordPress)

### Navigation
- **Primary Navigation** menu with all pages linked in order
- Menu automatically assigned to the Primary Navigation location

### WordPress Settings
- Front page set to "Home"
- Posts page set to "Blog"
- Permalinks structure ready

## How It Works

The automatic setup runs **once** when you activate the theme:

1. Checks if pages already exist (won't create duplicates)
2. Creates pages with appropriate templates
3. Sets up WordPress reading settings
4. Creates and configures navigation menu
5. Shows a welcome notice with next steps

## Customizing Default Pages

You can customize which pages are created by editing `inc/theme-setup.php`:

```php
function genesis_starter_get_default_pages() {
    return array(
        // Add your pages here
        array(
            'post_title'   => 'Portfolio',
            'post_name'    => 'portfolio',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'template'     => 'page-templates/flexible-content.php',
            'menu_order'   => 4,
        ),
        // Remove pages you don't need by deleting or commenting out
    );
}
```

## Page Configuration Options

Each page in the array supports these options:

### Required Fields
- `post_title` - Page title (e.g., "About Us")
- `post_name` - URL slug (e.g., "about-us")
- `post_status` - publish, draft, or private
- `post_type` - Always "page" for pages

### Optional Fields
- `template` - Page template to use
  - `'page-templates/flexible-content.php'` for flexible content
  - `''` (empty) for default Genesis template
- `post_content` - Initial page content (HTML allowed)
- `menu_order` - Order in admin page list
- `set_as_front` - true/false to set as front page
- `set_as_blog` - true/false to set as posts page

## Examples

### Creating a Custom Page

```php
array(
    'post_title'   => 'Our Team',
    'post_name'    => 'team',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'template'     => 'page-templates/flexible-content.php',
    'post_content' => '<h2>Meet Our Team</h2><p>Content here...</p>',
    'menu_order'   => 3,
),
```

### Creating a Landing Page

```php
array(
    'post_title'   => 'Special Offer',
    'post_name'    => 'offer',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'template'     => 'page-templates/flexible-content.php',
    'menu_order'   => 10,
),
```

### Creating a Draft Page

```php
array(
    'post_title'   => 'Coming Soon',
    'post_name'    => 'coming-soon',
    'post_status'  => 'draft',  // Not published yet
    'post_type'    => 'page',
    'template'     => 'page-templates/flexible-content.php',
),
```

## Disabling Automatic Page Creation

If you don't want pages created automatically, you can disable the feature:

**Option 1: Comment out the activation hook**

Edit `inc/theme-setup.php` and comment out this line:

```php
// add_action( 'after_switch_theme', 'genesis_starter_theme_activation' );
```

**Option 2: Return empty array**

Edit the `genesis_starter_get_default_pages()` function:

```php
function genesis_starter_get_default_pages() {
    return array(); // No pages will be created
}
```

## Managing Created Pages

### Viewing Pages
After activation, go to **Pages → All Pages** to see your created pages.

### Editing Pages
1. Click on any page to edit
2. Add flexible content sections if using the Flexible Content template
3. Customize content, featured images, etc.

### Deleting Pages
Simply delete pages you don't need from **Pages → All Pages**.

### Adding More Pages
You can always add more pages manually:
1. Go to **Pages → Add New**
2. Select template: **Flexible Content**
3. Add your sections

## Resetting Pages (Development)

If you're developing and want to reset everything to test the activation:

1. Open `inc/theme-setup.php`
2. Scroll to the bottom
3. Uncomment the `genesis_starter_reset_pages()` function
4. Visit any page on your site
5. Re-comment the function
6. Switch to a different theme and back to re-run activation

```php
// Uncomment this temporarily:
function genesis_starter_reset_pages() {
    delete_option( 'genesis_starter_pages_created' );
    delete_option( 'genesis_starter_created_pages' );
    delete_option( 'genesis_starter_menus_created' );
    delete_option( 'genesis_starter_activation_notice_dismissed' );
}
add_action( 'init', 'genesis_starter_reset_pages' );
```

**Important:** Remember to comment it back out after resetting!

## Customizing the Navigation Menu

The theme creates a "Primary Navigation" menu with all pages. To customize:

1. Go to **Appearance → Menus**
2. Edit the "Primary Navigation" menu
3. Add, remove, or reorder menu items
4. Add custom links, categories, or other items

### Adding Pages to Menu

If you create pages manually after activation, add them to the menu:

1. Go to **Appearance → Menus**
2. Select "Primary Navigation"
3. Find your page in the left sidebar
4. Click "Add to Menu"
5. Drag to reorder
6. Click "Save Menu"

## Welcome Notice

After activation, you'll see a welcome notice in the WordPress admin with:
- List of what was created
- Next steps to get started
- Quick links to pages and menus

You can dismiss this notice by clicking the X in the top right corner.

## Frequently Asked Questions

**Q: What happens if I already have a "Home" page?**
A: The theme checks if pages exist before creating them. It won't create duplicates.

**Q: Can I change the page titles?**
A: Yes! Go to **Pages → All Pages**, edit the page, and change the title.

**Q: Will this delete my existing content?**
A: No. The theme only creates new pages if they don't exist. Your existing content is safe.

**Q: Can I add more pages to be created?**
A: Yes! Edit the array in `inc/theme-setup.php` and add your custom pages.

**Q: What if I want different templates?**
A: Edit the `template` field in the page array to use different templates, or leave empty for the default Genesis template.

**Q: Can I pre-populate pages with content?**
A: Yes! Use the `post_content` field in the page array to add initial HTML content.

**Q: Does this work with page builders?**
A: The pages are created as standard WordPress pages with the Flexible Content template applied. You can change the template to use other page builders if needed.

**Q: What about child pages?**
A: You can create child pages by adding a `post_parent` field with the parent page ID. However, you'll need to get creative with the array structure since page IDs are generated during creation.

## Advanced: Creating Hierarchical Pages

If you want to create child pages, you can do it in two passes:

```php
function genesis_starter_create_default_pages() {
    // ... existing code ...
    
    // After creating main pages, create child pages
    $created_pages = get_option( 'genesis_starter_created_pages', array() );
    
    if ( isset( $created_pages['services'] ) ) {
        $child_pages = array(
            array(
                'post_title'  => 'Web Design',
                'post_name'   => 'web-design',
                'post_status' => 'publish',
                'post_type'   => 'page',
                'post_parent' => $created_pages['services'], // Child of Services
            ),
        );
        
        foreach ( $child_pages as $child_page ) {
            wp_insert_post( $child_page );
        }
    }
}
```

## Best Practices

1. **Review before publishing:** Pages are created as published by default. Review and edit them before showing your site.

2. **Customize to your needs:** Edit the default pages array to match your site structure.

3. **Use meaningful slugs:** Keep URL slugs short, descriptive, and SEO-friendly.

4. **Set appropriate menu order:** Use menu_order to control the order pages appear in the admin.

5. **Add placeholder content:** Use post_content to add helpful placeholder text for your client.

6. **Test on staging:** If deploying to a client, test the activation on a staging site first.

## Troubleshooting

**Pages aren't being created:**
- Check that the theme activation hook is uncommented
- Verify file permissions allow WordPress to write to the database
- Check for PHP errors in wp-admin

**Duplicate pages created:**
- The theme checks by slug. If you have pages with different slugs but similar names, both will be created
- Delete duplicates manually from Pages → All Pages

**Menu not showing pages:**
- Go to Appearance → Menus
- Make sure "Primary Navigation" is assigned to the correct location
- Verify your theme is calling `genesis_do_nav()` for primary navigation

**Front page not set:**
- Go to Settings → Reading
- Verify "Your homepage displays" is set to "A static page"
- Verify the correct page is selected as "Homepage"
