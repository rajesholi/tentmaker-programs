TENTMAKER PROGRAMS THEME
========================

WHAT IS INCLUDED
- Complete installable classic WordPress theme.
- Program custom post type: tm_program.
- Program Category taxonomy.
- Home page featured programs selection (maximum 4).
- Programs archive at /programs/ with 6 programs per page and pagination.
- Single program page with Hero, Overview, What You'll Learn, Outcomes, Admission, Who It's For, Program Format, Important Note, Apply CTA, and Related Programs.
- Related Programs prioritizes the same category, then fills missing cards with latest other programs.
- ACF field groups are registered automatically in PHP.
- Responsive CSS.

REQUIREMENTS
- WordPress 6.0+
- PHP 8.0+
- ACF Pro is recommended/required because Repeater and Relationship fields are used.

INSTALLATION
1. Upload tentmaker-programs-theme.zip from Appearance > Themes > Add New > Upload Theme.
2. Activate the theme.
3. Install and activate ACF Pro.
4. Go to Settings > Permalinks and click Save Changes once.
5. Go to Programs > Categories and create categories.
6. Go to Programs > Add New and fill all Program Details fields.
7. Set a static page as the front page from Settings > Reading.
8. Edit that front page and select up to 4 programs in Home Page Programs > Featured Programs.
9. Create a menu and assign it to Primary Menu.

URLS
- Archive: /programs/
- Single program: /program/program-slug/

NOTE
The ACF field groups are defined in function/program-functions.php. Because they are registered from PHP, edit the PHP definitions when changing field structure.
