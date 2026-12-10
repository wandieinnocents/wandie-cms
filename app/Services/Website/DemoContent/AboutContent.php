<?php

namespace App\Services\Website\DemoContent;

/** About Us page content: hero, background, mission and vision, core values, How We Work and its call to action. */
class AboutContent
{
    public static function hero(): array
    {
        return ['page' => 'about', 'title' => 'About Us', 'subtitle' => 'BuildMax Contractors (U) Ltd: Building the future, one project at a time.'];
    }

    /** About Us > Background (website settings, group "background"). */
    public static function background(): array
    {
        return [
            'title' => 'Built On Trust & Quality',
            'subtitle' => 'Who We Are',
            'background' => '<p>Founded in 2021, BuildMax Contractors (U) Ltd was established with a vision to revolutionise the construction industry through superior quality, innovative solutions and a commitment to excellence. Despite being a relatively young company, BuildMax has rapidly earned a reputation as a trusted name in the sector.</p>'
                .'<p>From its inception, the company has focused on delivering projects that meet the highest standards, ensuring client satisfaction and fostering long-term relationships. We believe construction is more than putting up structures: it\'s about creating spaces that inspire, uplift and serve communities.</p>',
        ];
    }

    /** About Us > Mission & Vision (website settings, group "mission_vision"). Icons are Feather names. */
    public static function missionVision(): array
    {
        return [
            'mission' => "To provide exceptional construction services that exceed our clients' expectations through innovation, integrity and a commitment to quality, delivering projects on time, within budget and to the highest standards of excellence.",
            'mission_icon' => 'target',
            'vision' => 'To be the leading construction company in the region, recognised for our expertise, reliability and dedication to sustainable building practices, constructing buildings that are functional, attractive and environmentally responsible.',
            'vision_icon' => 'eye',
        ];
    }

    /**
     * About Us > Goals: the pillars shown beside the background on the About page and in the
     * homepage's About section (matched by title). Icons are Feather names.
     */
    public static function goals(): array
    {
        return [
            ['title' => 'Excellence', 'icon' => 'award', 'description' => 'Perfection in every project and the highest standards of workmanship.'],
            ['title' => 'Innovation', 'icon' => 'zap', 'description' => 'Modern technology and practices for forward-thinking, sustainable buildings.'],
            ['title' => 'Integrity', 'icon' => 'shield', 'description' => 'Transparency, honesty and a strong ethical foundation.'],
        ];
    }

    /** About Us > Core Values. */
    public static function coreValues(): array
    {
        return [
            ['key' => 'core-value-quality', 'title' => 'Quality', 'description' => 'Superior quality in every project.', 'icon' => 'award'],
            ['key' => 'core-value-integrity', 'title' => 'Integrity', 'description' => 'Honesty and transparency.', 'icon' => 'shield'],
            ['key' => 'core-value-innovation', 'title' => 'Innovation', 'description' => 'New technologies and methods.', 'icon' => 'zap'],
            ['key' => 'core-value-sustainability', 'title' => 'Sustainability', 'description' => 'Environmentally friendly practices.', 'icon' => 'feather'],
            ['key' => 'core-value-client-satisfaction', 'title' => 'Client Satisfaction', 'description' => 'Your needs come first.', 'icon' => 'heart'],
        ];
    }

    /** About Us > How We Work. */
    public static function howWeWork(): array
    {
        return [
            ['key' => 'how-we-work-consultation', 'icon' => 'message-circle', 'title' => 'Initial Consultation & Planning', 'subtitle' => 'We meet you to understand your vision, needs and budget, study feasibility, and prepare a tailored proposal with scope, timelines and costs.'],
            ['key' => 'how-we-work-design', 'icon' => 'pen-tool', 'title' => 'Design & Development', 'subtitle' => 'Our architects design with you, producing detailed architectural and engineering plans that you review and approve.'],
            ['key' => 'how-we-work-pre-construction', 'icon' => 'file-text', 'title' => 'Pre-Construction', 'subtitle' => 'We secure permits and approvals, set a full project schedule, and line up skilled labour and materials before work begins.'],
            ['key' => 'how-we-work-construction', 'icon' => 'tool', 'title' => 'Construction', 'subtitle' => 'From site preparation and foundations upward, we build with strict quality control, regular inspections and rigorous safety.'],
            ['key' => 'how-we-work-project-management', 'icon' => 'users', 'title' => 'Project Management', 'subtitle' => 'Experienced supervisors run the site day to day, keep you updated and resolve problems quickly.'],
            ['key' => 'how-we-work-handover', 'icon' => 'check-circle', 'title' => 'Completion & Handover', 'subtitle' => 'We inspect against the specifications, walk you through the finished work, and hand over with full documentation and warranties.'],
            ['key' => 'how-we-work-support', 'icon' => 'shield', 'title' => 'Post-Construction Support', 'subtitle' => 'We stand behind our work with warranty services and optional ongoing maintenance.'],
        ];
    }

    /** The About page's call to action. */
    public static function callToAction(): array
    {
        return [
            'key' => 'about-call-to-action',
            'page' => 'about',
            'title' => 'Planning a Project?',
            'subtitle' => "Let's Build It Together.",
            'description' => 'From the first drawing to the final coat of paint, our team designs, builds and supplies every material your project needs. Get a free estimate and bill of quantities from our engineers.',
            'image' => null,
            'button1' => ['text' => 'Get a Free Quote', 'url' => '/quote', 'icon' => null],
            'button2' => ['text' => 'Shop Materials', 'url' => '/shop', 'icon' => null],
        ];
    }
}
