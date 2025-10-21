# Bootstrap FAQ Theme

A custom WordPress theme built with Bootstrap 5, featuring an FAQ section with ACF Pro repeater fields. Designed for Hebrew RTL content with a modern, clean interface.

## 🎯 Features

- **Bootstrap 5 Integration** - Modern, responsive design framework
- **RTL Support** - Full right-to-left support for Hebrew content
- **ACF Pro Integration** - Dynamic FAQ management with repeater fields
- **Accordion Component** - Bootstrap accordion for FAQ display
- **One-at-a-time Display** - Only one FAQ answer visible at a time
- **Smooth Animations** - Fade-in effects and smooth scrolling
- **Keyboard Navigation** - Accessible keyboard controls for FAQs
- **Responsive Design** - Works perfectly on all device sizes
- **Clean Code** - Well-commented, maintainable code structure
- **ACF JSON Sync** - Field groups saved in theme folder for version control

## 📋 Requirements

### Essential Requirements

1. **WordPress** - Version 5.8 or higher
2. **PHP** - Version 7.4 or higher
3. **ACF Pro Plugin** - Version 6.0 or higher (REQUIRED)
   - This theme will NOT work without ACF Pro installed and activated
   - ACF Pro is needed for the repeater field functionality
   - Purchase ACF Pro from: https://www.advancedcustomfields.com/pro/

### Optional Requirements

- MySQL 5.7 or MariaDB 10.3 or higher
- HTTPS support (recommended for production)

## 📁 File Structure

```
my-bootstrap-theme/
├── style.css                    # Main theme stylesheet with RTL styles
├── functions.php                # Theme functions and enqueues
├── header.php                   # Header template with navigation
├── footer.php                   # Footer template
├── index.php                    # Main index template (fallback)
└── page-templates/
    ├── template-faq.php         # FAQ page template (main feature)
├── acf-json/                    # ACF field group JSON files
├── screenshot.png               # Theme screenshot (optional)
├── README.md                    # This file
├── .gitignore                   # Git ignore file
└── assets/
    ├── css/
    │   ├── bootstrap.min.css     # Bootstrap 5 core CSS
    │   └── bootstrap.rtl.min.css # Bootstrap RTL CSS
    └── js/
        ├── bootstrap.bundle.min.js # Bootstrap JS + Popper
        └── custom.js                # Custom accordion behavior
```

## 🚀 Installation

### Step 1: Download Bootstrap Files

Before installing the theme, you need to download Bootstrap 5:

1. Visit https://getbootstrap.com/docs/5.3/getting-started/download/
2. Download the **Compiled CSS and JS** version
3. Extract the downloaded ZIP file
4. Copy the following files to your theme's `assets` folder:
   - `bootstrap.min.css` → `assets/css/bootstrap.min.css`
   - `bootstrap.rtl.min.css` → `assets/css/bootstrap.rtl.min.css`
   - `bootstrap.bundle.min.js` → `assets/js/bootstrap.bundle.min.js`

### Step 2: Install ACF Pro

1. Purchase and download ACF Pro from https://www.advancedcustomfields.com/pro/
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**
3. Upload the ACF Pro ZIP file
4. Activate the plugin

### Step 3: Install the Theme

1. Upload the theme folder to `/wp-content/themes/`
2. In WordPress admin, go to **Appearance → Themes**
3. Activate "Bootstrap FAQ Theme"

### Step 4: Create ACF JSON Folder

The theme will automatically try to use the `acf-json` folder, but ensure it exists:

1. Navigate to your theme folder: `/wp-content/themes/my-bootstrap-theme/`
2. Create a folder named `acf-json` if it doesn't exist

### Step 5: Create the ACF Field Group Manually 

Follow these steps in the WordPress Admin panel to create the FAQ Repeater field group:

1. Go to
   **Custom Fields → Add New**

2. In the **Title** field, enter:
   **שאלות נפוצות (FAQ Section)**

3. Click **+ Add Field**, and set the following values:

   **Field #1 – Repeater**

   * **Field Label:** שאלות ותשובות
   * **Field Name:** faq_items
   * **Field Type:** Repeater
   * **Instructions:** הוסף כאן את שאלות ותשובות השאלות הנפוצות שלך. כל שורה מייצגת פריט שאלות נפוצות אחד.
   * **Layout:** Block
   * **Button Label:** הוסף שאלה חדשה

---

### ➕ Add Sub Fields to the Repeater

**Sub Field 1 – Question**

* **Field Label:** שאלה
* **Field Name:** question
* **Field Type:** Text
* **Instructions:** הזן את שאלת השאלות הנפוצות.
* **Placeholder:** מהי שאלתך?

**Sub Field 2 – Answer**

* **Field Label:** תשובה
* **Field Name:** answer
* **Field Type:** WYSIWYG Editor
* **Instructions:** הזן את התשובה לשאלה זו.

---

### ⚙️ Location Rules

Set the **Location Rule** to:
**Show this field group if Page Template is equal to `template-faq.php`**

---

## 📝 Usage

### Creating an FAQ Page

1. In WordPress admin, go to **Pages → Add New**
2. Give your page a title (e.g., "שאלות נפוצות" or "FAQ")
3. In the **Page Attributes** section on the right, select **Template: FAQ Template**
4. Publish the page

### Adding FAQ Items

1. Edit your FAQ page
2. Scroll down to the **FAQ Section** meta box
3. Click **"Add FAQ Item"** button
4. Enter your **Question** in the text field
5. Enter your **Answer** in the WYSIWYG editor (supports HTML formatting)
6. Repeat to add more FAQ items (as many as you need)
7. Click **Update** to save

### Managing FAQ Order

- Drag and drop FAQ items to reorder them
- The first FAQ item will be open by default when the page loads
- All other items will be collapsed

### ACF Field Synchronization

The theme automatically saves ACF field groups to `acf-json` folder:

- **Benefits**: Version control, easy deployment, backup
- **Location**: `/wp-content/themes/my-bootstrap-theme/acf-json/`
- **Automatic**: Happens automatically when you save field groups

## 🎨 Customization

### Changing Colors

Edit `style.css` and modify these CSS variables:

```css
/* FAQ Header Gradient */
.faq-page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Accordion Button Active State */
.accordion-button:not(.collapsed) {
    background-color: #667eea;
}
```

### Modifying Accordion Behavior

Edit `assets/js/custom.js` to change:
- Animation speed
- Scroll offset
- Keyboard navigation behavior

### Adding Custom Fields

1. In WordPress admin, go to **Custom Fields → Field Groups**
2. Edit "FAQ Section" field group
3. Add additional fields as needed
4. Update `template-faq.php` to display new fields

## 🔧 Troubleshooting

### FAQ Template Not Available

**Problem**: Can't find "FAQ Template" in page template dropdown

**Solution**:
- Ensure the theme is activated
- Check that `template-faq.php` exists in theme root
- Clear WordPress cache

### ACF Fields Not Showing

**Problem**: "FAQ Section" meta box doesn't appear

**Solution**:
- Verify ACF Pro is installed and activated
- Check PHP error logs for ACF-related errors
- Ensure page template is set to "FAQ Template"
- Re-save the field group in ACF

### Bootstrap Not Loading

**Problem**: Accordion doesn't work or styles are broken

**Solution**:
- Verify Bootstrap files are in the correct `assets` folder
- Check browser console for 404 errors
- Clear browser cache
- Ensure file paths in `functions.php` are correct

### Only One FAQ Shows Open

**Problem**: This is actually the intended behavior!

**Solution**: 
- This is by design - only one FAQ answer displays at a time
- When you click a new question, the previous answer closes
- This is controlled by Bootstrap's accordion component

### RTL Issues

**Problem**: Content appears left-to-right instead of right-to-left

**Solution**:
- Ensure `bootstrap.rtl.min.css` is loaded
- Check that `dir="rtl"` is in the `<html>` tag
- WordPress language should be set to Hebrew (optional but recommended)

## 🔐 Security Notes

- All user inputs are sanitized and escaped
- Uses WordPress security functions (`esc_html`, `esc_url`, `wp_kses_post`)
- ACF Pro handles field data sanitization
- No direct file access allowed (security checks in place)

## 📱 Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🤝 Support

For issues or questions:

1. Check this README first
2. Review WordPress and ACF Pro documentation
3. Check browser console for JavaScript errors
4. Review PHP error logs
5. Ensure all requirements are met

## 📄 License

This theme is licensed under the GNU General Public License v2 or later.

## 🎉 Credits

- **Bootstrap 5** - https://getbootstrap.com/
- **ACF Pro** - https://www.advancedcustomfields.com/
- **WordPress** - https://wordpress.org/

## 📚 Additional Resources

- Bootstrap Documentation: https://getbootstrap.com/docs/5.3/
- ACF Documentation: https://www.advancedcustomfields.com/resources/
- WordPress Codex: https://codex.wordpress.org/
- WordPress Theme Handbook: https://developer.wordpress.org/themes/

---

**Version**: 1.0.0  
**Last Updated**: October 2025  
**Author**: Isaac Groisman