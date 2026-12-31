<?php

class PageController extends Controller
{
    public function about()
    {
        $stats = [
            [
                'icon' => 'ti-users',
                'number' => '100+',
                'label' => 'Happy Clients'
            ],
            [
                'icon' => 'ti-stack-2',
                'number' => '50+',
                'label' => 'Projects Delivered'
            ],
            [
                'icon' => 'ti-calendar-event',
                'number' => '5+',
                'label' => 'Years of Experience'
            ],
        ];

        $reasons = [
            [
                'icon' => 'ti-shield-check',
                'title' => 'Reliable & Secure Solutions'
            ],
            [
                'icon' => 'ti-bolt',
                'title' => 'Fast & Professional Support'
            ],
            [
                'icon' => 'ti-stack-2',
                'title' => 'End-to-End IT Services'
            ],
            [
                'icon' => 'ti-users',
                'title' => 'Client-Focused Approach'
            ],
        ];

        $expertise = [
            [
                'icon' => 'ti-device-laptop',
                'title' => 'IT Solutions',
                'description' => 'Business IT setup, support and maintenance'
            ],
            [
                'icon' => 'ti-affiliate',
                'title' => 'Networking',
                'description' => 'Office networks, Wi-Fi and system integration'
            ],
            [
                'icon' => 'ti-device-desktop',
                'title' => 'Hardware',
                'description' => 'Computers, servers, printers and accessories'
            ],
            [
                'icon' => 'ti-settings',
                'title' => 'Software',
                'description' => 'Business systems and custom solutions'
            ],
        ];

        $values = [
            [
                'icon' => 'ti-bulb',
                'title' => 'Innovation',
                'description' => 'Always exploring better solutions'
            ],
            [
                'icon' => 'ti-heart-handshake',
                'title' => 'Reliability',
                'description' => 'Solutions you can count on'
            ],
            [
                'icon' => 'ti-users',
                'title' => 'Customer First',
                'description' => 'Your success is our priority'
            ],
            [
                'icon' => 'ti-shield-check',
                'title' => 'Integrity',
                'description' => 'Transparent, honest and ethical service'
            ],
        ];
        $heroImage = '';
        $whoImage = '';

        $this->view('pages/about', [
            'title' => 'About Us | Smart Tech Solutions',
            'metaDescription' => 'Smart Tech is a Sri Lanka-based technology solutions provider specializing in IT infrastructure, networking, business systems and hardware solutions.',
            'stats' => $stats,
            'reasons' => $reasons,
            'expertise' => $expertise,
            'values' => $values,
            'heroImage' => $heroImage,
            'whoImage' => $whoImage,
            'pageStyles' => [
                'css/about.css'
            ]
        ]);
    }

    public function contact()
    {
        $highlights = [
            [
                'icon' => 'ti-headset',
                'title' => 'Fast Response'
            ],
            [
                'icon' => 'ti-shield-check',
                'title' => 'Expert Support'
            ],
            [
                'icon' => 'ti-heart-handshake',
                'title' => 'Business Focused'
            ],
        ];

        $subjects = [
            'General Inquiry',
            'Request a Quote',
            'Product Inquiry',
            'Service Inquiry',
            'Technical Support',
            'Other',
        ];

        $socialLinks = [
            [
                'icon' => 'ti-brand-facebook',
                'label' => 'Facebook',
                'url' => '#'
            ],
            [
                'icon' => 'ti-brand-instagram',
                'label' => 'Instagram',
                'url' => '#'
            ],
            [
                'icon' => 'ti-brand-youtube',
                'label' => 'YouTube',
                'url' => '#'
            ],
            [
                'icon' => 'ti-brand-linkedin',
                'label' => 'LinkedIn',
                'url' => '#'
            ],
            [
                'icon' => 'ti-brand-tiktok',
                'label' => 'TikTok',
                'url' => '#'
            ],
        ];

        $alert = get_flash('contact');

        $oldFlash = get_flash('old');
        $old = $oldFlash['message'] ?? [];

        $heroImage = '';

        $this->view('pages/contact', [
            'title' => 'Contact Us | Smart Tech Solutions',
            'metaDescription' => 'Contact Smart Tech for IT solutions, networking, CCTV and business technology in Sri Lanka. Call, email or send us a message.',
            'highlights' => $highlights,
            'subjects' => $subjects,
            'socialLinks' => $socialLinks,
            'alert' => $alert,
            'old' => $old,
            'heroImage' => $heroImage,
            'pageStyles' => [
                'css/contact.css'
            ]
        ]);
    }

    public function projects()
    {
        $categories = [
            [
                'icon' => 'ti-stack-2',
                'name' => 'IT Infrastructure',
                'slug' => 'it-infrastructure'
            ],
            [
                'icon' => 'ti-affiliate',
                'name' => 'Networking',
                'slug' => 'networking'
            ],
            [
                'icon' => 'ti-device-desktop',
                'name' => 'Hardware Setup',
                'slug' => 'hardware-setup'
            ],
            [
                'icon' => 'ti-app-window',
                'name' => 'Software Solutions',
                'slug' => 'software-solutions'
            ],
            [
                'icon' => 'ti-building',
                'name' => 'Office Setup',
                'slug' => 'office-setup'
            ],
        ];

        // Sample data - backend will load this from the database
        $projects = [
            [
                'title' => 'Corporate Office IT Setup',
                'description' => 'Complete IT setup including workstations, networking and system configuration.',
                'category' => 'Office Setup',
                'category_slug' => 'office-setup',
                'icon' => 'ti-building',
                'image' => 'images/Uploads/Projects/Office-Network-Setup.webp',
                'client' => 'ABC Holdings (Pvt) Ltd',
                'location' => 'Colombo 03',
                'date' => 'March 2026',
                'details' => 'We set up the complete IT environment for a new 40-seat corporate office, from the network cabling to ready-to-use workstations for every staff member.',
                'services' => [
                    '40 workstations installed and configured',
                    'Structured cabling and network rack setup',
                    'Office Wi-Fi with a separate guest network',
                    'Printer, scanner and file sharing setup',
                ]
            ],
            [
                'title' => 'Multi-Branch Network Deployment',
                'description' => 'Designed and implemented a secure and scalable network for multiple branches.',
                'category' => 'Networking',
                'category_slug' => 'networking',
                'icon' => 'ti-affiliate',
                'image' => 'images/Uploads/Projects/Professional-Blue-Cabled-Network-Rack.webp',
                'client' => 'Lanka Retail Group',
                'location' => 'Colombo, Kandy & Galle',
                'date' => 'January 2026',
                'details' => 'We connected five branches into one secure network, so every branch can safely share data and systems with the head office.',
                'services' => [
                    'Secure VPN links between all branches',
                    'Firewall and router configuration',
                    'Central network monitoring',
                    'Network documentation and staff training',
                ]
            ],
            [
                'title' => 'Retail POS System Implementation',
                'description' => 'Deployed a complete POS solution with billing, stock management and reporting.',
                'category' => 'Software Solution',
                'category_slug' => 'software-solutions',
                'icon' => 'ti-app-window',
                'image' => '',
                'client' => 'City Super Mart',
                'location' => 'Panadura',
                'date' => 'November 2025',
                'details' => 'We deployed a complete point of sale system with billing, stock management and daily sales reports for a busy retail store.',
                'services' => [
                    'POS software installation and setup',
                    'Barcode scanners, receipt printers and cash drawers',
                    'Stock and supplier management setup',
                    'Staff training and after-sales support',
                ]
            ],
            [
                'title' => 'CCTV Surveillance System',
                'description' => 'Installed a high-definition CCTV system for enhanced security and remote monitoring.',
                'category' => 'Security Solution',
                'category_slug' => 'security-solutions',
                'icon' => 'ti-shield-check',
                'image' => 'images/Uploads/Projects/security-cameras-for-warehouse.webp',
                'client' => 'Prime Logistics Warehouse',
                'location' => 'Biyagama',
                'date' => 'September 2025',
                'details' => 'We installed a high-definition CCTV system covering the full warehouse, with remote viewing from mobile phones and computers.',
                'services' => [
                    '24 HD cameras with night vision',
                    'NVR with 30 days of recording',
                    'Remote viewing on mobile and PC',
                    'Monitoring station setup',
                ]
            ],
            [
                'title' => 'Enterprise Wi-Fi Setup',
                'description' => 'Implemented a stable and high-performance Wi-Fi network for a large office premises.',
                'category' => 'IT Infrastructure',
                'category_slug' => 'it-infrastructure',
                'icon' => 'ti-stack-2',
                'image' => '',
                'client' => 'Green Valley Apparel',
                'location' => 'Katunayake',
                'date' => 'July 2025',
                'details' => 'We designed and installed a stable, high-performance Wi-Fi network that covers every floor of a large office and factory premises.',
                'services' => [
                    'Site survey and coverage planning',
                    '12 ceiling-mounted access points',
                    'Central Wi-Fi controller setup',
                    'Separate staff and guest networks',
                ]
            ],
            [
                'title' => 'Server & Storage Solution',
                'description' => 'Configured a secure and reliable server and backup storage solution for business operations.',
                'category' => 'Hardware Setup',
                'category_slug' => 'hardware-setup',
                'icon' => 'ti-device-desktop',
                'image' => '',
                'client' => 'Sunrise Finance (Pvt) Ltd',
                'location' => 'Colombo 07',
                'date' => 'May 2025',
                'details' => 'We configured a secure server and backup storage solution, so business data is always safe, backed up and available.',
                'services' => [
                    'Rack server installation and setup',
                    'NAS storage with automatic daily backups',
                    'User accounts and access permissions',
                    'Backup testing and recovery plan',
                ]
            ],
        ];

        $heroImage = '';

        $this->view('pages/projects', [
            'title' => 'Our Projects | Smart Tech Solutions',
            'metaDescription' => 'Explore recent Smart Tech projects in Sri Lanka, including office IT setup, networking, CCTV, POS systems, Wi-Fi and server solutions.',
            'categories' => $categories,
            'projects' => $projects,
            'heroImage' => $heroImage,
            'pageStyles' => [
                'lib/izimodal/iziModal.min.css',
                'css/projects.css'
            ],
            'pageScripts' => [
                'lib/izimodal/iziModal.min.js',
                'js/projects.js'
            ]
        ]);
    }
}
