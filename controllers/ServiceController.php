<?php

class ServiceController extends Controller
{
    public function index()
    {
        $heroImage = '';

        $this->view('services/index', [
            'title' => 'Our Services | Smart Tech Solutions',
            'metaDescription' => 'Networking, CCTV installation, access control, structured cabling, IT support and smart home solutions for businesses and homes in Sri Lanka.',
            'services' => $this->getServices(),
            'process' => $this->getProcess(),
            'heroImage' => $heroImage,
            'pageStyles' => [
                'css/services.css'
            ]
        ]);
    }

    public function show($slug)
    {
        $services = $this->getServices();
        $service = null;

        foreach ($services as $item) {
            if ($item['slug'] === $slug) {
                $service = $item;
                break;
            }
        }

        if ($service === null) {
            $this->notFound();
        }

        $this->view('services/show', [
            'title' => $service['name'] . ' | Smart Tech Solutions',
            'metaDescription' => $service['short_description'],
            'service' => $service,
            'services' => $services,
            'process' => $this->getProcess(),
            'pageStyles' => [
                'css/services.css'
            ],
            'pageScripts' => [
                'js/services.js'
            ]
        ]);
    }

    private function getProcess()
    {
        return [
            [
                'icon' => 'ti-message',
                'title' => 'Free Consultation',
                'text' => 'Tell us what you need. We listen and understand your requirements.'
            ],
            [
                'icon' => 'ti-search',
                'title' => 'Site Survey & Plan',
                'text' => 'We visit your site and prepare the best plan and quotation.'
            ],
            [
                'icon' => 'ti-tool',
                'title' => 'Installation',
                'text' => 'Our trained technicians install and test everything properly.'
            ],
            [
                'icon' => 'ti-headset',
                'title' => 'Support',
                'text' => 'We train your team and give reliable after-sales support.'
            ],
        ];
    }

    private function getServices()
    {
        return [
            [
                'name' => 'Networking Solutions',
                'slug' => 'networking-solutions',
                'icon' => 'ti-topology-full',
                'image' => '',
                'short_description' => 'Design, installation and maintenance of secure and reliable network infrastructures.',
                'long_description' => "A fast and reliable network is the backbone of every modern business. We design and install wired and wireless networks that keep your computers, printers, cameras and systems connected and secure.\n\nFrom small offices to multi-branch companies, we plan the right network for your needs and make sure it is easy to grow in the future.",
                'includes' => [
                    'Network design and planning',
                    'Router, switch and firewall setup',
                    'Office Wi-Fi and guest networks',
                    'VPN links between branches',
                    'Network security and monitoring',
                    'Network documentation',
                ],
                'features' => [
                    ['icon' => 'ti-bolt', 'title' => 'Fast & Stable', 'text' => 'High-speed networks that stay connected all day.'],
                    ['icon' => 'ti-shield-lock', 'title' => 'Secure', 'text' => 'Firewalls and safe settings to protect your data.'],
                    ['icon' => 'ti-wifi', 'title' => 'Full Wi-Fi Coverage', 'text' => 'Strong signal in every room and floor.'],
                    ['icon' => 'ti-building', 'title' => 'Multi-Branch', 'text' => 'Connect all your branches into one network.'],
                ],
                'faqs' => [
                    ['question' => 'Can you upgrade our existing network?', 'answer' => 'Yes. We check your current network, keep what works and upgrade only what is needed.'],
                    ['question' => 'Do you connect branch offices?', 'answer' => 'Yes. We set up secure VPN links so all branches can safely share systems and data.'],
                    ['question' => 'Do you give support after installation?', 'answer' => 'Yes. We offer maintenance and support plans to keep your network running smoothly.'],
                ],
            ],
            [
                'name' => 'CCTV Installation',
                'slug' => 'cctv-installation',
                'icon' => 'ti-video',
                'image' => '',
                'short_description' => 'High-quality CCTV systems for reliable monitoring and peace of mind.',
                'long_description' => "Protect your business, warehouse or home with a professional CCTV system. We install HD cameras with night vision and recording, so you can see what is happening at any time.\n\nYou can watch live and recorded video from your mobile phone or computer, wherever you are.",
                'includes' => [
                    'Site survey and camera planning',
                    'HD indoor and outdoor cameras',
                    'NVR / DVR recording setup',
                    'Mobile and PC remote viewing',
                    'Neat cabling and installation',
                    'Maintenance and repairs',
                ],
                'features' => [
                    ['icon' => 'ti-eye', 'title' => 'HD Video', 'text' => 'Clear pictures to see faces and details.'],
                    ['icon' => 'ti-moon', 'title' => 'Night Vision', 'text' => 'See clearly even in the dark.'],
                    ['icon' => 'ti-device-mobile', 'title' => 'Mobile Viewing', 'text' => 'Watch your cameras from anywhere.'],
                    ['icon' => 'ti-bell', 'title' => 'Motion Alerts', 'text' => 'Get notified when something moves.'],
                ],
                'faqs' => [
                    ['question' => 'How many cameras do I need?', 'answer' => 'It depends on your area. We visit your site and suggest the right number and positions.'],
                    ['question' => 'Can I watch the cameras on my phone?', 'answer' => 'Yes. We set up the mobile app so you can watch live and recorded video anywhere.'],
                    ['question' => 'How long are recordings saved?', 'answer' => 'Usually 15 to 30 days, depending on the hard disk size and number of cameras.'],
                ],
            ],
            [
                'name' => 'Access Control Systems',
                'slug' => 'access-control',
                'icon' => 'ti-lock',
                'image' => '',
                'short_description' => 'Secure your premises with advanced access control and attendance solutions.',
                'long_description' => "Control who can enter your office, server room or building. Our access control systems use cards, fingerprints or PIN codes to keep your premises safe.\n\nThe same system can record staff attendance automatically, which saves time and makes payroll easier.",
                'includes' => [
                    'Fingerprint and card door access',
                    'Staff attendance systems',
                    'Electric door locks',
                    'Visitor management',
                    'Access reports and records',
                    'Installation and training',
                ],
                'features' => [
                    ['icon' => 'ti-fingerprint', 'title' => 'Fingerprint & Card', 'text' => 'Fast and secure entry for staff.'],
                    ['icon' => 'ti-clock-hour-4', 'title' => 'Attendance', 'text' => 'Record staff in and out times automatically.'],
                    ['icon' => 'ti-id-badge-2', 'title' => 'Access Levels', 'text' => 'Choose who can enter each door.'],
                    ['icon' => 'ti-file-certificate', 'title' => 'Clear Reports', 'text' => 'See who entered and when.'],
                ],
                'faqs' => [
                    ['question' => 'Can it work with our payroll?', 'answer' => 'Yes. Attendance reports can be exported for your payroll or HR system.'],
                    ['question' => 'What happens during a power cut?', 'answer' => 'We install backup power so doors and records keep working during power cuts.'],
                    ['question' => 'Can we control more than one door?', 'answer' => 'Yes. You can manage many doors and set different access for each one.'],
                ],
            ],
            [
                'name' => 'Structured Cabling',
                'slug' => 'structured-cabling',
                'icon' => 'ti-plug-connected-x',
                'image' => '',
                'short_description' => 'Neat and efficient cabling solutions for voice, data and video communication.',
                'long_description' => "Good cabling makes your network fast, tidy and easy to manage. We install structured cabling for data, voice and video, with neat cable routes and clearly labelled points.\n\nWe use quality Cat6 and fiber cables and test every point, so your network is reliable for many years.",
                'includes' => [
                    'Cat6 / Cat6A data cabling',
                    'Fiber optic cabling',
                    'Network rack installation',
                    'Patch panels and cable management',
                    'Cable labelling and testing',
                    'Cabling documentation',
                ],
                'features' => [
                    ['icon' => 'ti-ruler', 'title' => 'Neat Installation', 'text' => 'Clean and organised cable routes.'],
                    ['icon' => 'ti-bolt', 'title' => 'High Speed', 'text' => 'Cables ready for fast Gigabit networks.'],
                    ['icon' => 'ti-tag', 'title' => 'Labelled Points', 'text' => 'Every cable is labelled for easy support.'],
                    ['icon' => 'ti-activity', 'title' => 'Fully Tested', 'text' => 'Each point is tested before handover.'],
                ],
                'faqs' => [
                    ['question' => 'Do you work in new and old buildings?', 'answer' => 'Yes. We install cabling in new buildings and also re-cable existing offices.'],
                    ['question' => 'Which cables do you use?', 'answer' => 'We mainly use quality Cat6 / Cat6A copper cables and fiber optic cables for long distances.'],
                    ['question' => 'Can you tidy our messy network rack?', 'answer' => 'Yes. We can re-organise, label and clean up your existing rack and cables.'],
                ],
            ],
            [
                'name' => 'IT Support & Maintenance',
                'slug' => 'it-support',
                'icon' => 'ti-headset',
                'image' => '',
                'short_description' => 'Ongoing support and maintenance to ensure your systems run smoothly.',
                'long_description' => "Keep your computers, printers, network and systems working without problems. Our IT team gives fast support by phone, remote access or on-site visits.\n\nWith regular maintenance we fix small problems before they become big ones, so your business keeps running.",
                'includes' => [
                    'Computer and laptop repairs',
                    'Remote and on-site support',
                    'Regular system maintenance',
                    'Software and Windows updates',
                    'Data backup and recovery',
                    'Virus and security protection',
                ],
                'features' => [
                    ['icon' => 'ti-clock-hour-4', 'title' => 'Fast Response', 'text' => 'Quick help when something goes wrong.'],
                    ['icon' => 'ti-device-desktop', 'title' => 'Remote Support', 'text' => 'Many problems fixed without a visit.'],
                    ['icon' => 'ti-refresh', 'title' => 'Regular Maintenance', 'text' => 'Planned checks to prevent problems.'],
                    ['icon' => 'ti-cloud-upload', 'title' => 'Data Backup', 'text' => 'Keep your important files safe.'],
                ],
                'faqs' => [
                    ['question' => 'Do you offer monthly support plans?', 'answer' => 'Yes. We offer monthly and yearly plans based on the number of computers and your needs.'],
                    ['question' => 'Can you help us remotely?', 'answer' => 'Yes. Many problems can be fixed quickly through secure remote access.'],
                    ['question' => 'Do you support home users too?', 'answer' => 'Our main focus is businesses, but please contact us and we will try to help.'],
                ],
            ],
            [
                'name' => 'Smart Home Solutions',
                'slug' => 'smart-home',
                'icon' => 'ti-home-signal',
                'image' => '',
                'short_description' => 'Automate and control your home or office with smart technology.',
                'long_description' => "Control your lights, cameras, door locks and appliances from your mobile phone. Our smart home solutions make your home or office more comfortable, safe and energy saving.\n\nWe help you choose the right devices, install them and connect everything to one easy app.",
                'includes' => [
                    'Smart lighting and switches',
                    'Smart door locks and video doorbells',
                    'Smart cameras and alarms',
                    'Voice control (Google / Alexa)',
                    'Home Wi-Fi setup',
                    'App setup and training',
                ],
                'features' => [
                    ['icon' => 'ti-device-mobile', 'title' => 'Mobile Control', 'text' => 'Control your home from your phone.'],
                    ['icon' => 'ti-microphone-2', 'title' => 'Voice Control', 'text' => 'Use simple voice commands.'],
                    ['icon' => 'ti-bulb', 'title' => 'Energy Saving', 'text' => 'Turn things off automatically.'],
                    ['icon' => 'ti-shield-lock', 'title' => 'Better Security', 'text' => 'Smart locks, cameras and alerts.'],
                ],
                'faqs' => [
                    ['question' => 'Do I need to change my wiring?', 'answer' => 'In most homes no. Many smart devices work with your existing switches and wiring.'],
                    ['question' => 'Can I add more devices later?', 'answer' => 'Yes. You can start small and add more smart devices at any time.'],
                    ['question' => 'Does it work without internet?', 'answer' => 'Basic controls still work, but you need internet for remote and mobile control.'],
                ],
            ],
        ];
    }
}
