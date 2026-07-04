<?php
/**
 * General application configuration.
 */
return [
    // Set this to the folder name your project sits in under htdocs.
    // e.g. if the project is at htdocs/clearance-system, BASE_URL = '/clearance-system/public'
    'base_url' => '/clearance-system/public',

    // The clearance units automatically attached to every new request.
    'clearance_units' => [
        'Library',
        'Department',
        'Hostel',
        'Laboratory',
        'Bursary/Fees',
        'Faculty Officer',
    ],

    'app_name' => 'Student Clearance Management System',
];
