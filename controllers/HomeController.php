
<?php

class HomeController extends Controller
{
    public function index()
    {
        $services = [
            [
                'icon' => 'ti-topology-full',
                'title' => 'Networking Solutions',
                'description' => 'Design, installation, and maintenance of secure and reliable network infrastructures.'
            ],
            [
                'icon' => 'ti-video',
                'title' => 'CCTV Installation',
                'description' => 'High-quality CCTV systems for reliable monitoring and peace of mind.'
            ],
            [
                'icon' => 'ti-lock',
                'title' => 'Access Control Systems',
                'description' => 'Secure your premises with advanced access control and attendance solutions.'
            ],
            [
                'icon' => 'ti-plug-connected-x',
                'title' => 'Structured Cabling',
                'description' => 'Neat and efficient cabling solutions for voice, data, and video communication.'
            ],
            [
                'icon' => 'ti-headset',
                'title' => 'IT Support & Maintenance',
                'description' => 'Ongoing support and maintenance to ensure your systems run smoothly.'
            ],
            [
                'icon' => 'ti-home-signal',
                'title' => 'Smart Home Solutions',
                'description' => 'Automate and control your home or office with smart technology.'
            ],
        ];

        $projects = [
            [
                'title' => 'Warehouse CCTV Installation',
                'category' => 'Security Solutions',
                'location' => 'Project Location',
                'image' => 'images/Uploads/projects/security-cameras-for-warehouse.webp'
            ],
            [
                'title' => 'Office Network Setup',
                'category' => 'Networking',
                'location' => 'Project Location',
                'image' => 'images/Uploads/projects/Office-Network-Setup.webp'
            ],
            [
                'title' => 'Structured Cabling',
                'category' => 'Infrastructure',
                'location' => 'Project Location',
                'image' => 'images/Uploads/projects/Professional-Blue-Cabled-Network-Rack.webp'
            ],
            [
                'title' => 'Access Control System',
                'category' => 'Security Solutions',
                'location' => 'Project Location',
                'image' => 'images/Uploads/projects/Modern-Blue-Toned-Office-Access-Control.webp'
            ],
        ];

        $testimonials = [
            [
                'message' => 'Smart Tech provided a reliable solution for our business. The team was professional and helpful throughout the project.',
                'name' => 'Client Name',
                'position' => 'Business Client',
                'image' => 'images/Uploads/Testimonials/client-1.webp'
            ],
            [
                'message' => 'The installation process was smooth, and the quality of the work exceeded our expectations.',
                'name' => 'Client Name',
                'position' => 'Business Client',
                'image' => 'images/Uploads/Testimonials/client-2.webp'
            ],
            [
                'message' => 'Excellent service and support. We appreciate the team\'s commitment to delivering quality technology solutions.',
                'name' => 'Client Name',
                'position' => 'Business Client',
                'image' => 'images/Uploads/Testimonials/client-3.webp'
            ],
        ];

        $this->view('home/index', [
            'title' => 'Smart Tech Solutions | Smart Solutions. Stronger Connections.',
            'metaDescription' => 'Discover reliable technology solutions, networking, CCTV installation, access control, structured cabling and IT support.',
            'services' => $services,
            'projects' => $projects,
            'testimonials' => $testimonials,
            'pageStyles' => [
                'css/home.css'
            ],
            'pageScripts' => [
                'js/home.js'
            ]
        ]);
    }
}
