<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;

class ServiceController extends Controller
{
    private array $services = [
        'steel-building' => [
            'label' => 'EPEC Steel Building',
            'h1' => 'EPEC <span class="hl">Steel Building</span>',
            'lead' => 'Planning, fabrication, transportation and erection of pre-engineered steel buildings — executed in-house, on time, without compromising quality.',
            'image' => 'uploads/slider/slider-1.jpg',
            'alt' => 'Steel building erection at dusk by EPEC',
            'intro' => 'From the first structural drawing to the final bolt, EPEC Steel Building delivers complete pre-engineered buildings for factories, warehouses, power plants and commercial facilities across Bangladesh.',
            'included' => [
                'Planning & Design — structural engineering and shop drawings in-house',
                'Fabrication — precision fabrication at our Tangail factories under QA inspection',
                'Transportation & Erection — safe logistics and fast on-site erection by EPEC crews',
                'Delivery & Maintenance — documented handover with ongoing support',
            ],
            'steps' => [
                ['Planning & Design', 'Site study, loads and codes, structural design, shop drawings and documentation — reviewed with you before a single plate is cut.'],
                ['Fabrication', 'Steel members fabricated, blast-cleaned, painted and inspected at our Tangail factories.'],
                ['Transportation & Erection', 'Members transported to site and erected safely to programme by experienced EPEC crews.'],
                ['Delivery & Maintenance', 'Documented handover, then ongoing maintenance support — the reason clients return.'],
            ],
        ],
        'construction-management' => [
            'label' => 'Construction Management',
            'h1' => 'Construction <span class="hl">Management</span>',
            'lead' => 'End-to-end project management — planning, documentation, implementation and handover handled by EPEC.',
            'image' => 'uploads/slider/slider-3.jpg',
            'alt' => 'Large-scale construction managed by EPEC',
            'intro' => "EPEC's construction management arm runs your project the way we run our own steel buildings: planned backwards from the handover date, documented at every stage, and supervised on site by our resident engineers.",
            'included' => [
                'Planning & Designing — programme, budget and risk planning before work starts',
                'Drawings & Project Documentation — complete, controlled project records',
                'Construction & Implementation — supervised execution to specification and schedule',
                'Handover & Maintenance — documented handover with aftercare support',
            ],
            'steps' => [
                ['Consultation & Planning', 'We study your site, scope and deadline, then build the programme and budget around them.'],
                ['Drawings & Documentation', 'Designs, drawings and approvals are coordinated and documented before mobilisation.'],
                ['Implementation', 'Resident engineers supervise execution daily — quality, safety and progress reported transparently.'],
                ['Handover & Maintenance', 'Snag-free documented handover, followed by responsive maintenance support.'],
            ],
        ],
        'real-estate' => [
            'label' => 'EPEC Real Estate Ltd',
            'h1' => 'EPEC <span class="hl">Real Estate Ltd</span>',
            'lead' => 'Acquisition, planning, construction and handover — one accountable partner for your development.',
            'image' => 'uploads/slider/slider-2.jpg',
            'alt' => 'Completed industrial building by EPEC Real Estate',
            'intro' => "EPEC Real Estate Ltd applies the group's engineering discipline to development projects: sound acquisition advice, rigorous planning and construction management, and clean documented handover.",
            'included' => [
                'Acquisition — site and asset assessment with engineering due diligence',
                'Planning & Designing — feasibility, drawings and approvals coordination',
                'Construction & Implementation — managed build to programme and specification',
                'Handover & Maintenance — documented transfer with aftercare support',
            ],
            'steps' => [
                ['Acquisition', 'Sites and assets assessed for structural, logistical and commercial suitability.'],
                ['Planning & Design', 'Feasibility, design development and documentation handled end-to-end.'],
                ['Construction', 'Managed construction with EPEC resident-engineer supervision.'],
                ['Handover', 'Documented handover and maintenance support after completion.'],
            ],
        ],
        'design-studio' => [
            'label' => 'EPEC Design Studio',
            'h1' => 'EPEC <span class="hl">Design Studio</span>',
            'lead' => 'Interior design, custom furniture and metalwork — designed and fabricated in-house.',
            'image' => 'uploads/slider/slider-2.jpg',
            'alt' => 'EPEC Design Studio project work',
            'intro' => "EPEC Design Studio brings the group's fabrication strength indoors: offices, homes, kitchens, commercial spaces and factories designed, visualised and fitted out by our own team.",
            'included' => [
                'Interior Design — office, home & kitchen, commercial & factory decoration',
                'Wooden & MS furniture, stair, railing, grill and main gate fabrication',
                'Drawings & 3D animations — see your space before we build it',
                'Turnkey fit-out — supplied, installed and handed over by EPEC',
            ],
            'steps' => [
                ['Brief & Concept', 'We study how you use the space, then develop the design direction with you.'],
                ['Design & Visualisation', 'Drawings and 3D animations let you approve every detail before fabrication.'],
                ['Fabrication & Fit-out', 'Furniture and metalwork fabricated in-house, then installed by our crews.'],
                ['Handover', 'Clean documented handover with aftercare support.'],
            ],
        ],
        'trading' => [
            'label' => 'Trading & E-Commerce',
            'h1' => 'Trading & <span class="hl">E-Commerce</span>',
            'lead' => 'Durable, standard-quality products with easy transfer and safe delivery — via our Steel Bazar online store.',
            'image' => 'uploads/slider/slider-3.jpg',
            'alt' => 'Steel products supplied by EPEC Trading',
            'intro' => 'EPEC Trading supplies durable, standard-quality products for construction and industry, with easy ordering through our Steel Bazar online store and safe nationwide delivery.',
            'included' => [
                'Durable products — standard quality, sourced and checked by EPEC',
                'Easy transfer — simple ordering and payment through Steel Bazar',
                'Safe delivery — carefully packed, tracked transport to your site or door',
                'After-sales support from the EPEC team',
            ],
            'steps' => [
                ['Browse Steel Bazar', 'Visit steel-bazar.com to see current products and pricing.'],
                ['Enquire or Order Online', 'Place your order online or talk to our team for bulk requirements.'],
                ['Safe Delivery', 'Products packed and transported safely to your site anywhere in Bangladesh.'],
                ['Support', 'EPEC after-sales support whenever you need it.'],
            ],
        ],
    ];

    public function show(string $service)
    {
        abort_unless(isset($this->services[$service]), 404);

        $data = $this->services[$service];

        // CMS override: a Services record with the same label replaces the intro copy.
        $db = Service::where('name', $data['label'])->first();
        if ($db && $db->detail) {
            $data['introHtml'] = nl2br(e(strip_tags($db->detail)));
        }

        $workProjects = Project::with('banner')->latest()->take(3)->get();
        $storeUrl = optional(Setting::where('option', 'ecommerce-url')->first())->value ?: 'https://steel-bazar.com';

        return view('frontend.service-detail', array_merge($data, [
            'slug' => $service,
            'servicesList' => $this->services,
            'workProjects' => $workProjects,
            'storeUrl' => $storeUrl,
        ]));
    }
}
