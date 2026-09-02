<?php

namespace App\Http\Controllers;

use App\Models\GalleryProduct;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Featured Products
        |--------------------------------------------------------------------------
        */
        $featuredProducts = GalleryProduct::where('is_featured', 1)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Product Categories
        |--------------------------------------------------------------------------
        */
        $categories = [
            [
                'key'   => 'men',
                'label' => 'Men\'s Jackets',
                'desc'  => 'Premium leather jackets for men',
            ],
            [
                'key'   => 'women',
                'label' => 'Women\'s Jackets',
                'desc'  => 'Elegant leather jackets for women',
            ],
            [
                'key'   => 'kids',
                'label' => 'Kids Jackets',
                'desc'  => 'Comfortable leather styles for kids',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Brand Stats
        |--------------------------------------------------------------------------
        */
        $stats = [
            [
                'number' => '25+',
                'label'  => 'Years of Experience',
            ],
            [
                'number' => '40+',
                'label'  => 'Countries Served',
            ],
            [
                'number' => '100K+',
                'label'  => 'Jackets Crafted',
            ],
            [
                'number' => '98%',
                'label'  => 'Client Satisfaction',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Manufacturing Process
        |--------------------------------------------------------------------------
        */
        $processSteps = [
            [
                'step'  => '01',
                'title' => 'Consultation',
                'desc'  => 'Share your vision, requirements, branding, and delivery timeline.',
            ],
            [
                'step'  => '02',
                'title' => 'Design & Development',
                'desc'  => 'Our team transforms your ideas into detailed jacket designs.',
            ],
            [
                'step'  => '03',
                'title' => 'Material Selection',
                'desc'  => 'Choose premium leather, linings, hardware, and finishing details.',
            ],
            [
                'step'  => '04',
                'title' => 'Prototype',
                'desc'  => 'A physical sample is developed for approval before production.',
            ],
            [
                'step'  => '05',
                'title' => 'Production',
                'desc'  => 'Skilled craftsmen manufacture every jacket with precision.',
            ],
            [
                'step'  => '06',
                'title' => 'Quality Testing',
                'desc'  => 'Every jacket is inspected for stitching, material, fit, and finishing.',
            ],
            [
                'step'  => '07',
                'title' => 'Worldwide Shipping',
                'desc'  => 'Secure packaging and reliable worldwide delivery for every order.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Industry Solutions
        |--------------------------------------------------------------------------
        */
        $industrySolutions = [
            [
                'key'   => 'fashion',
                'label' => 'Fashion Brands',
                'desc'  => 'Private-label leather jacket production for growing fashion brands.',
            ],
            [
                'key'   => 'retail',
                'label' => 'Retailers',
                'desc'  => 'Wholesale leather jackets designed for retail collections.',
            ],
            [
                'key'   => 'corporate',
                'label' => 'Corporate',
                'desc'  => 'Custom branded jackets for teams, organizations, and businesses.',
            ],
            [
                'key'   => 'motorcycle',
                'label' => 'Motorcycle',
                'desc'  => 'Durable biker jackets built for performance and style.',
            ],
            [
                'key'   => 'lifestyle',
                'label' => 'Lifestyle Brands',
                'desc'  => 'Premium leather collections created around your brand identity.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Innovation
        |--------------------------------------------------------------------------
        */
        $innovations = [
            [
                'icon'  => '🧵',
                'title' => 'Material Innovation',
                'desc'  => 'Premium leather, sustainable alternatives, and advanced materials.',
                'link'  => 'EXPLORE →',
            ],
            [
                'icon'  => '🎨',
                'title' => 'Custom Design',
                'desc'  => 'Turn your creative vision into a completely customized jacket.',
                'link'  => 'EXPLORE →',
            ],
            [
                'icon'  => '⚙️',
                'title' => 'Smart Manufacturing',
                'desc'  => 'Modern production techniques combined with skilled craftsmanship.',
                'link'  => 'EXPLORE →',
            ],
            [
                'icon'  => '✨',
                'title' => 'Premium Finishing',
                'desc'  => 'Detailed stitching, hardware, lining, and finishing for lasting quality.',
                'link'  => 'EXPLORE →',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Certifications
        |--------------------------------------------------------------------------
        */
        $certifications = [
            [
                'title' => 'Quality Assured',
                'desc'  => 'Strict quality control throughout every stage of production.',
            ],
            [
                'title' => 'Premium Materials',
                'desc'  => 'Carefully selected leather and materials for long-lasting products.',
            ],
            [
                'title' => 'Ethical Production',
                'desc'  => 'Responsible manufacturing practices and workplace standards.',
            ],
            [
                'title' => 'Export Ready',
                'desc'  => 'Internationally prepared production and packaging standards.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Export Countries
        |--------------------------------------------------------------------------
        */
        $exportCountries = [
            'United States',
            'Canada',
            'United Kingdom',
            'Germany',
            'France',
            'Australia',
            'United Arab Emirates',
            'Japan',
        ];

        /*
        |--------------------------------------------------------------------------
        | Testimonials
        |--------------------------------------------------------------------------
        */
        $testimonials = Testimonial::active()
            ->take(5)
            ->get();

        return view('home.index', compact(
            'featuredProducts',
            'categories',
            'stats',
            'processSteps',
            'industrySolutions',
            'innovations',
            'certifications',
            'exportCountries',
            'testimonials'
        ));
    }
}