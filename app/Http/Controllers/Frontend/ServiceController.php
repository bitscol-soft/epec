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
        'fabricated-steel-supply' => [
            'label' => 'Fabricated Steel Supply',
            'h1' => 'Fabricated Steel <span class="hl">Supply</span>',
            'lead' => 'High-quality fabricated steel structures and components — fabricated in Bangladesh, supplied for projects at home and worldwide.',
            'image' => 'https://epecinc.com/wp-content/uploads/2026/05/factory-workers-handling-metal-parts-together-768x512.jpg',
            'alt' => 'EPEC factory workers handling fabricated steel parts',
            'intro' => 'We supply high-quality fabricated steel structures and construction components from our Bangladesh factories to support commercial and industrial projects across Bangladesh — and, through EPEC Inc in New York, across the USA. Durability, precision and reliable delivery come standard with every shipment.',
            'included' => [
                'Fabricated steel structures — beams, columns, trusses and built-up sections to drawing',
                'Precision fabrication — dimensions, hole accuracy and surface finish checked before dispatch',
                'Export packing & documentation — seaworthy packing with complete shipping papers',
                'Reliable delivery — planned around your erection programme, in Bangladesh or the USA',
            ],
            'steps' => [
                ['Enquiry & Drawing Review', 'Send drawings or a BOQ — we confirm sections, tonnage and pricing within 1 working day.'],
                ['Fabrication & QC', 'Members fabricated at our Tangail factories under dimensional and weld inspection.'],
                ['Packing & Dispatch', 'Seaworthy or economy packing, labelled by erection sequence, with full documentation.'],
                ['Delivery & Support', 'Delivered to site or port on programme, with erection guidance from our engineers.'],
            ],
        ],
        'construction-components-export' => [
            'label' => 'Construction Components Export',
            'h1' => 'Construction Components <span class="hl">Export</span>',
            'lead' => 'Reliable construction materials and components exported from Bangladesh — quality checked, export packed, delivered on programme.',
            'image' => 'https://epecinc.com/wp-content/uploads/2026/05/building-construction-768x531.jpg',
            'alt' => 'Construction components export by EPEC',
            'intro' => 'We export and deliver reliable construction materials and components tailored to commercial and industrial projects — fabricated and sourced in Bangladesh, quality-checked by EPEC engineers, and delivered through EPEC Inc to projects in the USA and the region.',
            'included' => [
                'Steel components & fabricated parts — plates, sections, connections and assemblies',
                'Sourcing & consolidation — multiple items combined into one reliable shipment',
                'Export packing — seaworthy packing, clear marking and complete documentation',
                'Programme delivery — aligned to your construction schedule, not ours',
            ],
            'steps' => [
                ['Requirement & Quotation', 'Share your BOQ or item list — itemised pricing within 1 working day.'],
                ['Sourcing & QC', 'Materials sourced and inspected against specification before packing.'],
                ['Packing & Export', 'Seaworthy packing, labelling and complete export documentation.'],
                ['Delivery', 'Shipped to port or site on programme, coordinated through EPEC Inc.'],
            ],
        ],
        'project-site-coordination' => [
            'label' => 'Project & Site Coordination',
            'h1' => 'Project & Site <span class="hl">Coordination</span>',
            'lead' => 'End-to-end coordination, procurement support and site management — quality controlled, on programme, at every stage.',
            'image' => 'https://epecinc.com/wp-content/uploads/2026/05/architect-designing-new-project-768x513.jpg',
            'alt' => 'EPEC engineers coordinating a project',
            'intro' => 'We provide end-to-end project coordination, procurement support and construction management services to ensure smooth, efficient execution from concept to commissioning. Our team focuses on quality control, timely delivery and operational excellence at every stage.',
            'included' => [
                'Programme & coordination — master schedule, milestones and transparent reporting',
                'Procurement support — materials and subcontractors coordinated to programme',
                'Site supervision — resident engineers controlling quality and safety daily',
                'Handover management — documentation, snagging and smooth takeover',
            ],
            'steps' => [
                ['Mobilisation & Plan', 'Team, programme and communication plan established within days of award.'],
                ['Coordination & Procurement', 'Materials, drawings and subcontractors coordinated to the master programme.'],
                ['Site Execution Control', 'Daily supervision of quality, safety and progress, reported transparently.'],
                ['Handover', 'Documented handover with complete project records.'],
            ],
        ],
        'industrial-steel-solutions' => [
            'label' => 'Industrial Steel Solutions',
            'h1' => 'Industrial Steel <span class="hl">Solutions</span>',
            'lead' => 'Customised steel fabrication for warehouses, factories and commercial infrastructure — engineered for strength and efficiency.',
            'image' => 'https://epecinc.com/wp-content/uploads/2026/05/interior-view-steel-factory-768x512.jpg',
            'alt' => 'Industrial steel fabrication solutions by EPEC',
            'intro' => 'We provide customised steel fabrication solutions for warehouses, factories and commercial infrastructure projects — in Bangladesh and, through EPEC Inc, across the USA. Every structure is designed for strength, durability and efficient project performance.',
            'included' => [
                'Custom fabrication — warehouses, factories, sheds and commercial structures',
                'Structural design support — loads, spans and foundations engineered together',
                'Plant & machinery steel — platforms, mezzanines, gantries and supports',
                'Erection supervision — safe, programmed installation by EPEC crews',
            ],
            'steps' => [
                ['Requirement Study', 'Use, spans, loads and site conditions studied with your team.'],
                ['Design & Estimate', 'Structural scheme and itemised estimate within 1 working day.'],
                ['Fabrication', 'Custom members fabricated at Tangail under QA inspection.'],
                ['Erection & Handover', 'Programmed erection and documented handover.'],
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
