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
}
