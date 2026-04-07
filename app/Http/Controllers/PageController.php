<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $reasons = [
            [
                'title' => 'High Quality Prints',
                'description' => 'Studio-quality lighting and professional DSLR cameras ensure your guests look their best.',
            ],
            [
                'title' => 'Custom Props',
                'description' => 'A huge variety of fun, quirky, and themed props tailored for your specific event.',
            ],
            [
                'title' => 'Instant Sharing',
                'description' => 'Share photos instantly via email or QR code direct from the photobooth screen.',
            ],
        ];

        return view('home', compact('reasons'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $packages = [
            [
                'name' => 'Basic Snap',
                'price' => 'Rp 1.500.000',
                'duration' => '/2 hours',
                'button' => 'Choose Basic',
                'highlight' => false,
                'features' => [
                    'Unlimited Prints (2x6)',
                    'Standard Backdrop',
                    'Fun Props Set',
                    'Online Gallery',
                ],
            ],
            [
                'name' => 'Premium Joy',
                'price' => 'Rp 2.500.000',
                'duration' => '/4 hours',
                'button' => 'Choose Premium',
                'highlight' => true,
                'features' => [
                    'Unlimited Premium Prints (4x6)',
                    'Custom Premium Backdrop',
                    'Themed High-End Props',
                    'Boomerang & GIF Creation',
                    'Scrapbook Station',
                ],
            ],
            [
                'name' => 'Wedding VIP',
                'price' => 'Rp 4.000.000',
                'duration' => '/6 hours',
                'button' => 'Choose VIP',
                'highlight' => false,
                'features' => [
                    'Everything in Premium',
                    '360 Video Booth Included',
                    'Custom Photo Template Design',
                    'Instant Social Media Sharing Kiosk',
                    'Idle Time (1 hour free)',
                ],
            ],
        ];

        return view('services', compact('packages'));
    }

    public function contact()
    {
        return view('contact');
    }
}