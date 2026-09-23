<?php

return [
    'title' => 'Homepage CMS Management',
    'subtitle' => 'Manage and customize the content and visibility of public homepage sections.',
    'preview_page' => 'Preview Page',
    'last_updated_by' => 'Last updated by',
    'not_updated_yet' => 'Not updated yet',
    'visible' => 'Visible',
    'hidden' => 'Hidden',
    'show_section' => 'Show Section',
    'hide_section' => 'Hide Section',
    'edit_section' => 'Edit Section',
    'edit_section_desc' => 'Edit the content of this section in both Arabic and English',
    'show_in_homepage' => 'Show section on homepage',
    'enable_display' => 'Enable Display',

    'sections' => [
        'hero' => [
            'label' => 'Main Hero Banner',
            'desc' => 'Title, slogan, welcome text, and call-to-action button',
        ],
        'about' => [
            'label' => 'About Us',
            'desc' => 'Introduction to the organization, vision, and mission statement',
        ],
        'stats' => [
            'label' => 'Key Statistics',
            'desc' => 'Statistics section title (data is calculated dynamically from the database)',
        ],
        'programs' => [
            'label' => 'Our Programs',
            'desc' => 'Title and content cards for relief and educational programs',
        ],
        'map' => [
            'label' => 'Geographical Map',
            'desc' => 'Interactive map section title and operational zone boundaries',
        ],
        'news' => [
            'label' => 'Latest News',
            'desc' => 'News, activity reports, stories, and updates',
        ],
        'contact' => [
            'label' => 'Contact Us',
            'desc' => 'Contact details, address, and social media channels',
        ],
    ],

    'stats_notice' => 'Statistical numbers (families, projects, etc.) are computed directly from the live database. You can only customize the title of this section.',
    'map_notice' => 'Map data (geographical boundaries of areas) is fetched from the areas table. You can customize the title and subtitle of this section.',
    'main_title' => 'Main Title',
    'subtitle_label' => 'Subtitle / Description',
    'cta_button_text' => 'Call-to-Action Button Text',
    'section_title' => 'Section Title',
];
