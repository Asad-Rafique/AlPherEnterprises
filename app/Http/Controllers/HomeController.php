<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::featured()->take(8)->get();

        $categories = [
            ['key' => 'match',       'label' => 'Match Footballs',    'desc' => 'FIFA approved match balls'],
            ['key' => 'training',    'label' => 'Training Footballs', 'desc' => 'Durable training packages'],
            ['key' => 'club',        'label' => 'Club Footballs',     'desc' => 'Branded club editions'],
            ['key' => 'academy',     'label' => 'Academy Footballs',  'desc' => 'Made for every age group'],
            ['key' => 'tournament',  'label' => 'Tournament',         'desc' => 'Competition cup balls'],
            ['key' => 'promotional', 'label' => 'Promotional',        'desc' => 'Logo balls for events'],
            ['key' => 'futsal',      'label' => 'Futsal',             'desc' => 'Dimensions entry only'],
            ['key' => 'mini',        'label' => 'Mini Footballs',     'desc' => 'Perfect sizing for kids'],
            ['key' => 'signature',   'label' => 'Signature Premium',  'desc' => 'Finest hand-crafted balls'],
        ];

        $stats = [
            ['number' => '500,000+', 'label' => 'Balls Manufactured'],
            ['number' => '40+',      'label' => 'Countries Served'],
            ['number' => '2,000+',   'label' => 'Custom Designs'],
            ['number' => '98%',      'label' => 'Satisfaction Rate'],
        ];

        $processSteps = [
            ['step' => '01', 'title' => 'Consultation',      'desc' => 'Share your vision, branding, and delivery timeline.'],
            ['step' => '02', 'title' => 'Design Approval',   'desc' => 'Free digital design proofs within 24 hours.'],
            ['step' => '03', 'title' => 'Prototype',         'desc' => 'Physical sample made for right approval.'],
            ['step' => '04', 'title' => 'Production',        'desc' => 'Full-run premium PU leather manufacturing.'],
            ['step' => '05', 'title' => 'Quality Testing',   'desc' => 'FIFA standards, pressure, and weight checks.'],
            ['step' => '06', 'title' => 'Packaging',         'desc' => 'Custom branded or retail-ready packaging.'],
            ['step' => '07', 'title' => 'Worldwide Shipping','desc' => 'Air & sea freight with full documentation.'],
        ];

        $industrySolutions = [
            ['key' => 'clubs',     'label' => 'Football Clubs',  'desc' => 'Custom match balls and club editions.'],
            ['key' => 'academies', 'label' => 'Academies',       'desc' => 'Durable training packages for every age group.'],
            ['key' => 'brands',    'label' => 'Sports Brands',   'desc' => 'Private label production at scale.'],
            ['key' => 'retailers', 'label' => 'Retailers',       'desc' => 'Wholesale pricing, full footwear solutions.'],
            ['key' => 'events',    'label' => 'Events & Promo',  'desc' => 'Branded event balls and fan merchandise.'],
        ];

        $innovations = [
            ['icon' => '🔬', 'title' => 'Material Research', 'desc' => 'PU microfiber, recycled composites, and next-gen foam bladder tech.', 'link' => 'EXPLORE →'],
            ['icon' => '⚽', 'title' => 'Smart Match Ball',  'desc' => 'Embedded sensor integration for data-driven match analysis.', 'link' => 'EXPLORE →'],
            ['icon' => '💨', 'title' => 'Wind-Tunnel Testing','desc' => 'Aerodynamic panel geometry tested for consistent flight trajectory.', 'link' => 'EXPLORE →'],
            ['icon' => '🤖', 'title' => 'AI Panel Design',   'desc' => 'Machine-learning driven panel layout optimization for ball symmetry.', 'link' => 'EXPLORE →'],
        ];

        $certifications = [
            ['title' => 'FIFA Quality Pro',  'desc' => 'Highest standard of professional match ball certification.'],
            ['title' => 'ISO 9001:2015',     'desc' => 'Quality management systems across production.'],
            ['title' => 'BSCI / SEDEX',      'desc' => 'Ethical production and labour compliance verified.'],
            ['title' => 'REACH Compliant',   'desc' => 'No harmful chemical substances in materials.'],
        ];

        $exportCountries = [
            'United States', 'Canada', 'United Kingdom', 'Germany',
            'France', 'Australia', 'United Arab Emirates', 'Japan',
        ];

        $testimonials = Testimonial::active()->take(5)->get();

        return view('home.index', compact(
            'featuredProducts', 'categories', 'stats', 'processSteps',
            'industrySolutions', 'innovations', 'certifications',
            'exportCountries', 'testimonials'
        ));
    }
}
