<?php

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->getProducts();
        $categories = $this->getCategories();

        foreach ($categories as $key => $category) {
            $count = 0;

            foreach ($products as $product) {
                if ($product['category_slug'] === $category['slug']) {
                    $count++;
                }
            }

            $categories[$key]['count'] = $count;
        }

        $inStockCount = 0;

        foreach ($products as $product) {
            if ($product['stock_status'] === 1) {
                $inStockCount++;
            }
        }

        $prices = array_column($products, 'price');
        $minPrice = min($prices);
        $maxPrice = max($prices);

        $heroImage = '';

        $this->view('products/index', [
            'title' => 'Our Products | Smart Tech Solutions',
            'metaDescription' => 'Explore reliable IT products and business solutions from Smart Tech: POS systems, computers, printers, barcode scanners, CCTV and networking in Sri Lanka.',
            'products' => $products,
            'categories' => $categories,
            'inStockCount' => $inStockCount,
            'outOfStockCount' => count($products) - $inStockCount,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'heroImage' => $heroImage,
            'pageStyles' => [
                'css/products.css'
            ],
            'pageScripts' => [
                'js/products.js'
            ]
        ]);
    }

    public function show($slug)
    {
        $product = null;

        foreach ($this->getProducts() as $item) {
            if ($item['slug'] === $slug) {
                $product = $item;
                break;
            }
        }

        if ($product === null) {
            $this->notFound();
        }

        $this->view('products/show', [
            'title' => $product['name'] . ' | Smart Tech Solutions',
            'metaDescription' => $product['short_description'],
            'product' => $product,
            'pageStyles' => [
                'lib/izimodal/iziModal.min.css',
                'css/product-detail.css'
            ],
            'pageScripts' => [
                'lib/izimodal/iziModal.min.js',
                'js/product-detail.js'
            ]
        ]);
    }

    private function getCategories()
    {
        return [
            [
                'name' => 'POS Systems',
                'slug' => 'pos-systems'
            ],
            [
                'name' => 'Computers & Laptops',
                'slug' => 'computers-laptops'
            ],
            [
                'name' => 'Printers',
                'slug' => 'printers'
            ],
            [
                'name' => 'Barcode & Scanners',
                'slug' => 'barcode-scanners'
            ],
            [
                'name' => 'CCTV & Surveillance',
                'slug' => 'cctv-surveillance'
            ],
            [
                'name' => 'Networking',
                'slug' => 'networking'
            ],
        ];
    }

    private function getProducts()
    {
        return [
            [
                'name' => 'Smart Edge POS System',
                'slug' => 'smart-edge-pos-system',
                'category' => 'POS Systems',
                'category_slug' => 'pos-systems',
                'icon' => 'ti-device-desktop-analytics',
                'images' => [],
                'badge' => 'Best Seller',
                'short_description' => 'Complete retail billing and inventory management solution.',
                'long_description' => "Smart Edge POS is a powerful and user-friendly Point of Sale (POS) system designed for Sri Lankan retail and wholesale businesses. It helps you manage sales, inventory, customers and reports, all in one place.\n\nWhether you run a single store or a multi-branch business, Smart Edge gives you the tools to operate more efficiently, reduce manual work and grow your business with real-time insights.",
                'price' => 35000,
                'old_price' => 40000,
                'stock_status' => 1,
                'display_order' => 1,
                'highlights' => [
                    ['icon' => 'ti-bolt', 'title' => 'Fast Billing'],
                    ['icon' => 'ti-stack-2', 'title' => 'Stock Control'],
                    ['icon' => 'ti-chart-bar', 'title' => 'Detailed Reports'],
                    ['icon' => 'ti-building-store', 'title' => 'Multi-Store'],
                ],
                'features' => [
                    ['icon' => 'ti-shopping-cart', 'title' => 'POS Sales & Billing', 'text' => 'Fast and easy sales with multiple payment methods.'],
                    ['icon' => 'ti-building-store', 'title' => 'Multi-Store / Multi-Branch', 'text' => 'Manage multiple outlets from a single system.'],
                    ['icon' => 'ti-box', 'title' => 'Inventory Management', 'text' => 'Track stock levels, low stock alerts and stock movements.'],
                    ['icon' => 'ti-mail', 'title' => 'Email Notifications', 'text' => 'Send invoices, quotations and updates via email.'],
                    ['icon' => 'ti-file-invoice', 'title' => 'Invoicing & Quotations', 'text' => 'Create professional invoices and quotations in seconds.'],
                    ['icon' => 'ti-message', 'title' => 'SMS Alerts', 'text' => 'Send payment reminders and promotions via SMS.'],
                    ['icon' => 'ti-users', 'title' => 'Customer Management', 'text' => 'Maintain customer records and automate follow-ups.'],
                    ['icon' => 'ti-chart-bar', 'title' => 'Reports & Analytics', 'text' => 'Detailed sales, stock and performance reports.'],
                ],
                'benefits' => [
                    'Improve billing speed and customer experience',
                    'Keep accurate and real-time inventory',
                    'Reduce manual work and human errors',
                    'Get clear insights with detailed reports',
                    'Scalable for single or multi-branch businesses',
                ],
                'ideal_for' => [
                    ['icon' => 'ti-shopping-cart', 'title' => 'Retail Stores'],
                    ['icon' => 'ti-basket', 'title' => 'Supermarkets'],
                    ['icon' => 'ti-building-store', 'title' => 'Mini Marts'],
                    ['icon' => 'ti-shirt', 'title' => 'Clothing Shops'],
                    ['icon' => 'ti-pill', 'title' => 'Pharmacies'],
                    ['icon' => 'ti-building-warehouse', 'title' => 'Wholesale Businesses'],
                ],
                'specifications' => [
                    'System Type' => 'Retail POS System',
                    'Deployment' => 'Desktop / Touchscreen (Windows)',
                    'Database' => 'MySQL',
                    'Multi-Branch' => 'Supported',
                    'User Roles' => 'Admin, Manager, Cashier',
                    'Integration' => 'Barcode Scanner, Receipt Printer, POS Devices',
                    'Language' => 'English',
                    'Support' => '1 Year (Extendable)',
                ],
                'warranty' => '1 Year Support',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => '4MP CCTV Camera',
                'slug' => '4mp-cctv-camera',
                'category' => 'CCTV & Surveillance',
                'category_slug' => 'cctv-surveillance',
                'icon' => 'ti-device-cctv',
                'images' => [],
                'badge' => 'New',
                'short_description' => 'High-resolution surveillance for your business or property.',
                'long_description' => "This 4MP dome camera gives you sharp, clear video day and night, so you can keep an eye on your shop, office or home at any time.\n\nIt works with our NVR kits and lets you watch live video and recordings from your mobile phone or computer.",
                'price' => 18500,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 2,
                'highlights' => [
                    ['icon' => 'ti-eye', 'title' => '4MP HD Video'],
                    ['icon' => 'ti-moon', 'title' => 'Night Vision'],
                    ['icon' => 'ti-cloud', 'title' => 'Remote View'],
                    ['icon' => 'ti-shield-check', 'title' => 'Weatherproof'],
                ],
                'features' => [
                    ['icon' => 'ti-eye', 'title' => 'Sharp 4MP Picture', 'text' => 'Clear video to see faces and details.'],
                    ['icon' => 'ti-moon', 'title' => 'Night Vision', 'text' => 'Infrared night vision up to 30 meters.'],
                    ['icon' => 'ti-cloud', 'title' => 'Mobile Viewing', 'text' => 'Watch live video from your phone anywhere.'],
                    ['icon' => 'ti-bell', 'title' => 'Motion Alerts', 'text' => 'Get notified when motion is detected.'],
                ],
                'benefits' => [
                    'Protect your property 24 hours a day',
                    'Check your business from anywhere',
                    'Reduce theft and unwanted activity',
                    'Easy to add more cameras later',
                ],
                'ideal_for' => [
                    ['icon' => 'ti-building-store', 'title' => 'Shops'],
                    ['icon' => 'ti-building', 'title' => 'Offices'],
                    ['icon' => 'ti-building-warehouse', 'title' => 'Warehouses'],
                    ['icon' => 'ti-home', 'title' => 'Homes'],
                ],
                'specifications' => [
                    'Resolution' => '4MP (2560 x 1440)',
                    'Camera Type' => 'Dome',
                    'Night Vision' => 'Up to 30m',
                    'Lens' => '2.8mm Fixed',
                    'Protection' => 'IP67 Weatherproof',
                    'Power' => 'PoE / 12V DC',
                ],
                'warranty' => '2 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => 'Business Laptop',
                'slug' => 'business-laptop',
                'category' => 'Computers & Laptops',
                'category_slug' => 'computers-laptops',
                'icon' => 'ti-device-laptop',
                'images' => [],
                'badge' => '',
                'short_description' => 'Reliable and high-performance laptop for office and business use.',
                'long_description' => "A fast and dependable laptop built for everyday office work, online meetings and business software.\n\nIt comes with a long-lasting battery, a bright screen and fast SSD storage, so your team can work smoothly in the office or on the move.",
                'price' => 185000,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 3,
                'highlights' => [
                    ['icon' => 'ti-cpu', 'title' => 'Intel Core i5'],
                    ['icon' => 'ti-database', 'title' => '512GB SSD'],
                    ['icon' => 'ti-battery-charging-2', 'title' => 'Long Battery'],
                    ['icon' => 'ti-device-laptop', 'title' => '15.6" FHD'],
                ],
                'features' => [
                    ['icon' => 'ti-cpu', 'title' => 'Fast Performance', 'text' => 'Runs office and business software smoothly.'],
                    ['icon' => 'ti-database', 'title' => 'SSD Storage', 'text' => 'Quick start-up and fast file opening.'],
                    ['icon' => 'ti-battery-charging-2', 'title' => 'All-Day Battery', 'text' => 'Work longer without charging.'],
                    ['icon' => 'ti-lock', 'title' => 'Business Security', 'text' => 'Fingerprint login and data protection.'],
                ],
                'benefits' => [
                    'Ready for office work out of the box',
                    'Light enough to carry every day',
                    'Reliable for long working hours',
                    'Local warranty and support',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Processor' => 'Intel Core i5 (12th Gen)',
                    'Memory' => '8GB DDR4 (Upgradable)',
                    'Storage' => '512GB NVMe SSD',
                    'Display' => '15.6" Full HD',
                    'Operating System' => 'Windows 11 Pro',
                    'Battery' => 'Up to 8 hours',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => false,
                'reviews' => [],
            ],
            [
                'name' => 'Thermal Receipt Printer',
                'slug' => 'thermal-receipt-printer',
                'category' => 'Printers',
                'category_slug' => 'printers',
                'icon' => 'ti-printer',
                'images' => [],
                'badge' => '',
                'short_description' => 'Fast and durable printing for POS and billing systems.',
                'long_description' => "A fast 80mm thermal printer for printing clear receipts at the billing counter. No ink is needed, so running costs stay low.\n\nIt works with our POS systems and most billing software, and includes an auto cutter for quick service.",
                'price' => 28000,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 4,
                'highlights' => [
                    ['icon' => 'ti-bolt', 'title' => 'Fast Printing'],
                    ['icon' => 'ti-receipt', 'title' => '80mm Receipts'],
                    ['icon' => 'ti-plug', 'title' => 'USB & LAN'],
                    ['icon' => 'ti-tool', 'title' => 'Auto Cutter'],
                ],
                'features' => [
                    ['icon' => 'ti-bolt', 'title' => 'High Speed', 'text' => 'Prints up to 250mm per second.'],
                    ['icon' => 'ti-receipt', 'title' => 'No Ink Needed', 'text' => 'Thermal printing keeps costs low.'],
                    ['icon' => 'ti-plug', 'title' => 'Easy Connection', 'text' => 'Connect with USB or network cable.'],
                    ['icon' => 'ti-tool', 'title' => 'Auto Cutter', 'text' => 'Cuts each receipt automatically.'],
                ],
                'benefits' => [
                    'Serve customers faster at the counter',
                    'Low running cost',
                    'Works with most POS software',
                    'Strong build for daily use',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Print Method' => 'Direct Thermal',
                    'Paper Width' => '80mm',
                    'Print Speed' => '250mm/s',
                    'Interface' => 'USB + LAN',
                    'Cutter' => 'Auto Cutter',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => 'Barcode Scanner',
                'slug' => 'barcode-scanner',
                'category' => 'Barcode & Scanners',
                'category_slug' => 'barcode-scanners',
                'icon' => 'ti-barcode',
                'images' => [],
                'badge' => '',
                'short_description' => 'High-speed and accurate barcode scanning for retail and warehouse.',
                'long_description' => "A handheld barcode scanner that reads barcodes quickly and accurately, even when they are small or slightly damaged.\n\nJust plug it into a USB port and start scanning. It works with our POS systems and most billing software.",
                'price' => 9500,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 5,
                'highlights' => [
                    ['icon' => 'ti-bolt', 'title' => 'Fast Scanning'],
                    ['icon' => 'ti-barcode', 'title' => '1D Barcodes'],
                    ['icon' => 'ti-plug', 'title' => 'Plug & Play'],
                    ['icon' => 'ti-shield-check', 'title' => 'Drop Resistant'],
                ],
                'features' => [
                    ['icon' => 'ti-bolt', 'title' => 'Quick & Accurate', 'text' => 'Reads barcodes in less than a second.'],
                    ['icon' => 'ti-plug', 'title' => 'Plug & Play', 'text' => 'No software installation needed.'],
                    ['icon' => 'ti-shield-check', 'title' => 'Strong Build', 'text' => 'Survives drops from 1.5 meters.'],
                    ['icon' => 'ti-settings', 'title' => 'Easy Setup', 'text' => 'Works with Windows POS systems.'],
                ],
                'benefits' => [
                    'Faster billing at the counter',
                    'Fewer mistakes when entering items',
                    'Easy for staff to use',
                    'Low cost and reliable',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Scan Type' => '1D Laser',
                    'Connection' => 'USB Cable',
                    'Scan Speed' => '200 scans/second',
                    'Drop Test' => '1.5m',
                    'Compatibility' => 'Windows, POS Software',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => false,
                'reviews' => [],
            ],
            [
                'name' => 'Network Switch (24-Port)',
                'slug' => 'network-switch-24-port',
                'category' => 'Networking',
                'category_slug' => 'networking',
                'icon' => 'ti-sitemap',
                'images' => [],
                'badge' => '',
                'short_description' => 'Reliable connectivity for your business network.',
                'long_description' => "A 24-port Gigabit network switch that connects computers, printers, cameras and other devices in your office.\n\nIt fits in a standard network rack and gives your business a fast and stable network.",
                'price' => 52000,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 6,
                'highlights' => [
                    ['icon' => 'ti-network', 'title' => '24 Gigabit Ports'],
                    ['icon' => 'ti-bolt', 'title' => 'High Speed'],
                    ['icon' => 'ti-server', 'title' => 'Rack Mount'],
                    ['icon' => 'ti-settings', 'title' => 'Managed'],
                ],
                'features' => [
                    ['icon' => 'ti-network', 'title' => '24 Gigabit Ports', 'text' => 'Connect up to 24 devices at full speed.'],
                    ['icon' => 'ti-settings', 'title' => 'Easy Management', 'text' => 'Simple web page to manage your network.'],
                    ['icon' => 'ti-lock', 'title' => 'Network Security', 'text' => 'VLAN support to separate your networks.'],
                    ['icon' => 'ti-server', 'title' => 'Rack Mountable', 'text' => 'Fits a standard 19-inch network rack.'],
                ],
                'benefits' => [
                    'Fast and stable office network',
                    'Room to add more devices',
                    'Better network organisation',
                    'Built for 24/7 use',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Ports' => '24 x Gigabit Ethernet',
                    'Switch Type' => 'Smart Managed',
                    'Mounting' => '19" Rack Mount',
                    'VLAN' => 'Supported',
                    'Power' => 'Internal Power Supply',
                ],
                'warranty' => '3 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => 'Office Desktop PC',
                'slug' => 'office-desktop-pc',
                'category' => 'Computers & Laptops',
                'category_slug' => 'computers-laptops',
                'icon' => 'ti-device-desktop',
                'images' => [],
                'badge' => '',
                'short_description' => 'Powerful and stable desktop for everyday business operations.',
                'long_description' => "A complete desktop computer set with monitor, keyboard and mouse, ready for office work, accounting and business software.\n\nIt is easy to upgrade later and is built to run reliably for many years.",
                'price' => 145000,
                'old_price' => null,
                'stock_status' => 0,
                'display_order' => 7,
                'highlights' => [
                    ['icon' => 'ti-cpu', 'title' => 'Intel Core i5'],
                    ['icon' => 'ti-database', 'title' => '512GB SSD'],
                    ['icon' => 'ti-device-desktop', 'title' => '22" Monitor'],
                    ['icon' => 'ti-settings', 'title' => 'Upgradable'],
                ],
                'features' => [
                    ['icon' => 'ti-cpu', 'title' => 'Reliable Performance', 'text' => 'Smooth for office and business software.'],
                    ['icon' => 'ti-device-desktop', 'title' => 'Full Set', 'text' => 'Monitor, keyboard and mouse included.'],
                    ['icon' => 'ti-settings', 'title' => 'Easy to Upgrade', 'text' => 'Add more memory or storage later.'],
                    ['icon' => 'ti-lock', 'title' => 'Genuine Windows', 'text' => 'Comes with licensed Windows 11 Pro.'],
                ],
                'benefits' => [
                    'Ready to use from day one',
                    'Long-lasting and reliable',
                    'Good value for business',
                    'Local warranty and support',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Processor' => 'Intel Core i5 (12th Gen)',
                    'Memory' => '8GB DDR4',
                    'Storage' => '512GB SSD',
                    'Monitor' => '22" Full HD',
                    'Operating System' => 'Windows 11 Pro',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => 'Label Printer',
                'slug' => 'label-printer',
                'category' => 'Printers',
                'category_slug' => 'printers',
                'icon' => 'ti-tags',
                'images' => [],
                'badge' => '',
                'short_description' => 'Print professional product labels, barcodes and more.',
                'long_description' => "A desktop label printer for printing barcode labels, price tags and shipping labels.\n\nIt is easy to set up and prints sharp labels that are easy to scan.",
                'price' => 65000,
                'old_price' => null,
                'stock_status' => 0,
                'display_order' => 8,
                'highlights' => [
                    ['icon' => 'ti-tags', 'title' => 'Barcode Labels'],
                    ['icon' => 'ti-bolt', 'title' => 'Fast Printing'],
                    ['icon' => 'ti-plug', 'title' => 'USB & LAN'],
                    ['icon' => 'ti-ruler-measure', 'title' => 'Up to 108mm'],
                ],
                'features' => [
                    ['icon' => 'ti-tags', 'title' => 'Many Label Types', 'text' => 'Barcodes, price tags and shipping labels.'],
                    ['icon' => 'ti-bolt', 'title' => 'Fast & Sharp', 'text' => 'Clear labels that scan the first time.'],
                    ['icon' => 'ti-plug', 'title' => 'Easy Connection', 'text' => 'Connect with USB or network cable.'],
                    ['icon' => 'ti-settings', 'title' => 'Label Software', 'text' => 'Free software to design your labels.'],
                ],
                'benefits' => [
                    'Professional looking products',
                    'Faster stock management',
                    'Fewer pricing mistakes',
                    'Low cost per label',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Print Method' => 'Thermal Transfer / Direct Thermal',
                    'Max Label Width' => '108mm',
                    'Resolution' => '203 dpi',
                    'Interface' => 'USB + LAN',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => false,
                'reviews' => [],
            ],
            [
                'name' => 'Wireless Barcode Scanner',
                'slug' => 'wireless-barcode-scanner',
                'category' => 'Barcode & Scanners',
                'category_slug' => 'barcode-scanners',
                'icon' => 'ti-scan',
                'images' => [],
                'badge' => 'New',
                'short_description' => 'Cordless 2D scanner for counters, stores and warehouses.',
                'long_description' => "A cordless scanner that reads both normal barcodes and QR codes, even from a mobile phone screen.\n\nWith a range of up to 50 meters, staff can scan items anywhere in the shop or warehouse.",
                'price' => 16500,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 9,
                'highlights' => [
                    ['icon' => 'ti-wifi', 'title' => 'Wireless'],
                    ['icon' => 'ti-scan', 'title' => 'QR & 2D Codes'],
                    ['icon' => 'ti-battery-charging-2', 'title' => 'Rechargeable'],
                    ['icon' => 'ti-plug', 'title' => 'Plug & Play'],
                ],
                'features' => [
                    ['icon' => 'ti-wifi', 'title' => 'No Cable', 'text' => 'Scan freely up to 50 meters away.'],
                    ['icon' => 'ti-scan', 'title' => 'Reads QR Codes', 'text' => 'Works with 1D, 2D and screen codes.'],
                    ['icon' => 'ti-battery-charging-2', 'title' => 'Long Battery', 'text' => 'Thousands of scans on one charge.'],
                    ['icon' => 'ti-plug', 'title' => 'Plug & Play', 'text' => 'Plug in the receiver and start scanning.'],
                ],
                'benefits' => [
                    'Scan large items without moving them',
                    'Faster stock counting',
                    'Accept mobile QR coupons',
                    'Tidy counter with no cables',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Scan Type' => '2D Imager (1D, 2D, QR)',
                    'Connection' => '2.4GHz Wireless + USB',
                    'Range' => 'Up to 50m',
                    'Battery' => '2000mAh Rechargeable',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => false,
                'reviews' => [],
            ],
            [
                'name' => 'All-in-One POS Terminal',
                'slug' => 'all-in-one-pos-terminal',
                'category' => 'POS Systems',
                'category_slug' => 'pos-systems',
                'icon' => 'ti-device-tv',
                'images' => [],
                'badge' => '',
                'short_description' => '15.6" touchscreen POS terminal with a built-in customer display.',
                'long_description' => "A complete touchscreen POS computer with a second screen that shows customers their bill.\n\nIt comes ready to run our Smart Edge POS software and connects to receipt printers, scanners and cash drawers.",
                'price' => 95000,
                'old_price' => 105000,
                'stock_status' => 1,
                'display_order' => 10,
                'highlights' => [
                    ['icon' => 'ti-device-tv', 'title' => '15.6" Touch'],
                    ['icon' => 'ti-users', 'title' => 'Customer Display'],
                    ['icon' => 'ti-database', 'title' => '128GB SSD'],
                    ['icon' => 'ti-plug', 'title' => 'Many Ports'],
                ],
                'features' => [
                    ['icon' => 'ti-device-tv', 'title' => 'Touchscreen', 'text' => 'Fast and easy billing with a tap.'],
                    ['icon' => 'ti-users', 'title' => 'Customer Display', 'text' => 'Customers can see items and totals.'],
                    ['icon' => 'ti-plug', 'title' => 'Connect Devices', 'text' => 'Ports for printer, scanner and cash drawer.'],
                    ['icon' => 'ti-shield-check', 'title' => 'Built for Retail', 'text' => 'Strong stand made for busy counters.'],
                ],
                'benefits' => [
                    'Faster and clearer billing',
                    'Professional counter setup',
                    'Ready for Smart Edge POS',
                    'Saves counter space',
                ],
                'ideal_for' => [
                    ['icon' => 'ti-shopping-cart', 'title' => 'Retail Stores'],
                    ['icon' => 'ti-basket', 'title' => 'Supermarkets'],
                    ['icon' => 'ti-building-store', 'title' => 'Restaurants & Cafes'],
                    ['icon' => 'ti-pill', 'title' => 'Pharmacies'],
                ],
                'specifications' => [
                    'Main Display' => '15.6" Capacitive Touch',
                    'Customer Display' => '11.6" Screen',
                    'Processor' => 'Intel Celeron J4125',
                    'Memory' => '4GB RAM',
                    'Storage' => '128GB SSD',
                    'Ports' => 'USB x6, LAN, Serial, Cash Drawer',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => '8-Channel NVR Kit',
                'slug' => '8-channel-nvr-kit',
                'category' => 'CCTV & Surveillance',
                'category_slug' => 'cctv-surveillance',
                'icon' => 'ti-video',
                'images' => [],
                'badge' => '',
                'short_description' => 'Complete CCTV kit with recorder and four HD cameras.',
                'long_description' => "A full CCTV package with an 8-channel network video recorder, four HD cameras and a hard disk for recording.\n\nOur team installs and sets up the full system, including mobile viewing on your phone.",
                'price' => 120000,
                'old_price' => null,
                'stock_status' => 1,
                'display_order' => 11,
                'highlights' => [
                    ['icon' => 'ti-video', 'title' => '8 Channels'],
                    ['icon' => 'ti-device-cctv', 'title' => '4 Cameras'],
                    ['icon' => 'ti-database', 'title' => '1TB Storage'],
                    ['icon' => 'ti-cloud', 'title' => 'Mobile View'],
                ],
                'features' => [
                    ['icon' => 'ti-device-cctv', 'title' => '4 HD Cameras', 'text' => 'Indoor and outdoor cameras included.'],
                    ['icon' => 'ti-video', 'title' => 'Add More Cameras', 'text' => 'Room for up to 8 cameras.'],
                    ['icon' => 'ti-database', 'title' => 'Recording', 'text' => '1TB hard disk for weeks of recording.'],
                    ['icon' => 'ti-cloud', 'title' => 'Mobile Viewing', 'text' => 'Watch live and recorded video anywhere.'],
                ],
                'benefits' => [
                    'Everything you need in one kit',
                    'Professional installation included',
                    'Easy to expand later',
                    'Peace of mind 24/7',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Channels' => '8 Channel NVR',
                    'Cameras' => '4 x 2MP HD Cameras',
                    'Storage' => '1TB Hard Disk',
                    'Remote Viewing' => 'Mobile App & PC',
                    'Power' => 'PoE Cameras',
                ],
                'warranty' => '2 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
            [
                'name' => 'Wi-Fi Router (Dual Band)',
                'slug' => 'wi-fi-router-dual-band',
                'category' => 'Networking',
                'category_slug' => 'networking',
                'icon' => 'ti-router',
                'images' => [],
                'badge' => '',
                'short_description' => 'Fast and stable Wi-Fi for small offices and shops.',
                'long_description' => "A dual-band Wi-Fi router that gives fast and stable internet to your computers, phones and devices.\n\nIt supports a separate guest network, so visitors can use the internet without accessing your business devices.",
                'price' => 24500,
                'old_price' => null,
                'stock_status' => 0,
                'display_order' => 12,
                'highlights' => [
                    ['icon' => 'ti-wifi', 'title' => 'Dual Band'],
                    ['icon' => 'ti-bolt', 'title' => 'Up to 1200Mbps'],
                    ['icon' => 'ti-users', 'title' => 'Guest Network'],
                    ['icon' => 'ti-lock', 'title' => 'Secure'],
                ],
                'features' => [
                    ['icon' => 'ti-wifi', 'title' => 'Dual Band Wi-Fi', 'text' => '2.4GHz and 5GHz for better speed.'],
                    ['icon' => 'ti-users', 'title' => 'Guest Network', 'text' => 'Separate Wi-Fi for visitors.'],
                    ['icon' => 'ti-lock', 'title' => 'Secure', 'text' => 'WPA3 security for your network.'],
                    ['icon' => 'ti-settings', 'title' => 'Easy Setup', 'text' => 'Set up in minutes with the mobile app.'],
                ],
                'benefits' => [
                    'Faster internet for your team',
                    'Keep business devices safe',
                    'Good Wi-Fi coverage',
                    'Simple to manage',
                ],
                'ideal_for' => [],
                'specifications' => [
                    'Wi-Fi Standard' => 'Wi-Fi 5 (802.11ac)',
                    'Speed' => 'Up to 1200Mbps',
                    'Bands' => '2.4GHz + 5GHz',
                    'Ports' => '4 x Gigabit LAN, 1 x WAN',
                    'Security' => 'WPA3',
                ],
                'warranty' => '1 Year Warranty',
                'installation' => true,
                'reviews' => [],
            ],
        ];
    }
}
