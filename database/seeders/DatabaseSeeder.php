<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Course;
use App\Models\CtaSection;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FooterLink;
use App\Models\Gallery;
use App\Models\HeroSection;
use App\Models\MenuItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\Tag;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jayalathholdings.com',
            'password' => Hash::make('password'),
        ]);

        // Site Settings - Jayalath Global Workforce
        SiteSetting::create([
            'site_name' => 'Jayalath Global Workforce',
            'logo' => 'images/logo-black.png',
            'favicon' => 'images/favicon.ico',
            'email' => 'info@jayalathholdings.com',
            'phone' => '+94-777-514045',
            'address' => 'P.O. Box 95438, Dubai, UAE',
            'meta_description' => 'Jayalath Global Workforce connects skilled workers from Asia to employers in UAE, Saudi Arabia, Qatar, Singapore. 100% digital recruitment. No hidden fees.',
            'meta_keywords' => 'recruitment agency Dubai, workforce solutions UAE, international recruitment, GCC recruitment, skilled workers Asia',
            'footer_about' => 'Jayalath Global Workforce is an international recruitment and workforce solutions company based in Dubai, UAE. We connect skilled workers from Asia to employers in GCC nations and Singapore.',
            'footer_copyright' => '© 2024 Jayalath Global Workforce. All Rights Reserved. A subsidiary of Jayalath Holdings.',
            'about_title' => 'About Jayalath Global Workforce',
            'about_subtitle' => 'Technology-Driven International Recruitment',
            'about_content' => 'Jayalath Global Workforce, operating as Jayalath G.W. LLC under Jayalath Holdings, is a leading international recruitment agency headquartered in Dubai, UAE.',
            'cta_title' => 'Ready to Build Your Workforce?',
            'cta_description' => 'Contact Jayalath Global Workforce for ethical, transparent, and efficient recruitment solutions in UAE, GCC, and Singapore.',
            'cta_button_text' => 'Contact Us Today',
            'cta_button_link' => '/contact',
            'social_links' => [
                'facebook' => 'https://facebook.com/jayalathglobal',
                'twitter' => 'https://twitter.com/jayalathglobal',
                'linkedin' => 'https://linkedin.com/company/jayalathglobal',
                'instagram' => 'https://instagram.com/jayalathglobal',
            ],
            'working_hours' => [
                'weekdays' => '9:00 AM - 6:00 PM (Gulf Standard Time)',
                'saturday' => 'Closed',
                'sunday' => 'Closed',
            ],
            'theme_color' => 'red',
        ]);

        // Hero Section
        HeroSection::create([
            'title' => 'International Recruitment Agency Dubai',
            'subtitle' => 'Jayalath Global Workforce connects skilled workers from Asia to employers across GCC, Singapore, and emerging markets. Our fully digitalized recruitment platform eliminates middlemen and delivers compliant, transparent hiring solutions.',
            'points' => [
                'Fully Digitalized Recruitment Platform — No middlemen, no hidden fees',
                'Pre-Departure Vocational Training & Skills Assessment',
                'Compliance-First Approach — Fraud Prevention Engine',
                'Deep Asia Expertise with Local Partners in 8 Countries',
                'End-to-End Workforce Solutions — From Sourcing to Deployment',
            ],
            'background_image' => 'images/hero-3.jpg',
            'form_enabled' => true,
            'button_text' => 'Hire Skilled Workers Now',
            'button_link' => '/contact',
        ]);

        // Services - 5 Industry Sectors
        $services = [
            ['icon' => 'flaticon-building', 'title' => 'Construction & Logistics', 'description' => 'Skilled workers for building projects, infrastructure development, and supply chain operations across Dubai, Abu Dhabi, Riyadh, Doha, and Singapore. Includes masons, welders, electricians, heavy equipment operators, and logistics coordinators.', 'link' => '/services/construction-logistics'],
            ['icon' => 'flaticon-fuel-1', 'title' => 'Oil & Gas, Offshore Marine', 'description' => 'Experienced personnel for petroleum extraction, refinery operations, and marine vessel maintenance. We supply rig workers, marine engineers, welders, and safety officers to GCC and Asian energy sectors.', 'link' => '/services/oil-gas-marine'],
            ['icon' => 'flaticon-factory', 'title' => 'Process & Manufacturing', 'description' => 'Factory workers, machine operators, quality controllers, and production supervisors for manufacturing plants in UAE, Saudi Arabia, and Singapore. All candidates trained in lean manufacturing and workplace safety.', 'link' => '/services/manufacturing'],
            ['icon' => 'flaticon-medical', 'title' => 'Health & Elder Care', 'description' => 'Qualified nurses, caregivers, and healthcare assistants trained in patient care, elderly support, and medical protocols. Sourced from Philippines, Sri Lanka, and India for GCC healthcare facilities.', 'link' => '/services/healthcare'],
            ['icon' => 'flaticon-hotel', 'title' => 'Service & Hospitality', 'description' => 'Hotel staff, restaurant workers, customer service representatives, and personal service professionals for UAE hotels, resorts, and hospitality businesses. Training includes grooming, service excellence, and communication skills.', 'link' => '/services/hospitality'],
        ];

        foreach ($services as $i => $service) {
            Service::create([
                'icon' => $service['icon'],
                'title' => $service['title'],
                'description' => $service['description'],
                'link' => $service['link'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Source Countries (Worker Supply)
        $sourceCountries = [
            ['name' => 'Sri Lanka', 'slug' => 'sri-lanka', 'description' => 'Sri Lanka is a key source country for skilled construction workers, healthcare professionals, and hospitality staff. Our local partners ensure thorough screening and training.'],
            ['name' => 'India', 'slug' => 'india', 'description' => 'India provides a vast pool of technical professionals, IT specialists, healthcare workers, and skilled tradespeople for GCC and international markets.'],
            ['name' => 'Bangladesh', 'slug' => 'bangladesh', 'description' => 'Bangladesh is a major source of construction workers, garment industry professionals, and manufacturing staff for Middle East markets.'],
            ['name' => 'Nepal', 'slug' => 'nepal', 'description' => 'Nepal supplies dedicated workers for construction, security services, and hospitality sectors across GCC countries.'],
            ['name' => 'Philippines', 'slug' => 'philippines', 'description' => 'Philippines is renowned for healthcare professionals, seafarers, and hospitality workers. All candidates complete English proficiency training.'],
            ['name' => 'Indonesia', 'slug' => 'indonesia', 'description' => 'Indonesia provides domestic workers, hospitality staff, and manufacturing workers for GCC and Asian markets.'],
        ];

        foreach ($sourceCountries as $i => $country) {
            Country::create([
                'name' => $country['name'],
                'slug' => $country['slug'],
                'flag_image' => 'images/country-' . ($i + 1) . '.jpg',
                'description' => $country['description'],
                'links' => ['visa' => '/visas'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Destination Countries
        $destCountries = [
            ['name' => 'UAE', 'slug' => 'uae', 'description' => 'United Arab Emirates is our primary destination market, with high demand for construction, hospitality, healthcare, and retail workers in Dubai and Abu Dhabi.'],
            ['name' => 'Saudi Arabia', 'slug' => 'saudi-arabia', 'description' => 'Saudi Arabia offers extensive opportunities in construction, oil & gas, healthcare, and manufacturing as part of Vision 2030 development initiatives.'],
            ['name' => 'Qatar', 'slug' => 'qatar', 'description' => 'Qatar continues to demand skilled workers for infrastructure, hospitality, and healthcare sectors following World Cup developments.'],
            ['name' => 'Singapore', 'slug' => 'singapore', 'description' => 'Singapore requires healthcare professionals, marine engineers, and hospitality staff with strict quality and certification standards.'],
        ];

        foreach ($destCountries as $i => $country) {
            Country::create([
                'name' => $country['name'],
                'slug' => $country['slug'],
                'flag_image' => 'images/country-' . ($i + 7) . '.jpg',
                'description' => $country['description'],
                'links' => ['visa' => '/visas'],
                'sort_order' => $i + 7,
                'is_active' => true,
            ]);
        }

        // Testimonials
        $testimonials = [
            ['name' => 'Ahmed Al-Rashid', 'visa_type' => 'Construction Workers - UAE', 'content' => 'Jayalath Global Workforce delivered 50 skilled construction workers for our Dubai project. The digital process was transparent, and every worker arrived fully trained and certified. Highly recommend for any employer in GCC.', 'rating' => 5],
            ['name' => 'Sarah Chen', 'visa_type' => 'Healthcare Staff - Singapore', 'content' => 'We have partnered with Jayalath for nurse recruitment from Philippines and Sri Lanka. Their pre-departure training ensures our new hires are ready for Singapore healthcare standards. Professional service from start to finish.', 'rating' => 5],
            ['name' => 'Mohammed Al-Harbi', 'visa_type' => 'Oil & Gas Workers - Saudi Arabia', 'content' => 'Excellent recruitment partner for our offshore operations. All welders and rig workers arrived with valid certifications and completed safety training. The compliance documentation was thorough and well-organized.', 'rating' => 5],
            ['name' => 'Priya Sharma', 'visa_type' => 'Manufacturing Staff - Qatar', 'content' => 'As a job seeker from India, I was impressed by the transparent process. No hidden fees, clear communication, and proper training before deployment. Now working in a Qatar manufacturing plant with a fair contract.', 'rating' => 5],
        ];

        foreach ($testimonials as $i => $testimonial) {
            Testimonial::create([
                'name' => $testimonial['name'],
                'avatar' => 'images/review-author-' . ($i + 1) . '.jpg',
                'visa_type' => $testimonial['visa_type'],
                'content' => $testimonial['content'],
                'rating' => $testimonial['rating'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Blog Categories
        $categories = ['Recruitment News', 'Industry Guides', 'Country Guides', 'Success Stories'];
        foreach ($categories as $i => $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'sort_order' => $i + 1,
            ]);
        }

        // Tags
        $tags = ['UAE', 'Saudi Arabia', 'Singapore', 'Construction', 'Healthcare', 'Oil & Gas', 'Manufacturing', 'Hospitality'];
        foreach ($tags as $name) {
            Tag::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }

        // FAQ Categories
        $faqCategories = ['About the Company', 'For Employers', 'For Job Seekers', 'Process & Timeline'];
        foreach ($faqCategories as $i => $name) {
            FaqCategory::create([
                'name' => $name,
                'sort_order' => $i + 1,
            ]);
        }

        // FAQs
        $faqs = [
            ['question' => 'What is Jayalath Global Workforce?', 'answer' => 'Jayalath Global Workforce is an international recruitment agency based in Dubai, UAE. We connect skilled and semi-skilled workers from Asian countries including Sri Lanka, India, Bangladesh, Nepal, Philippines, Indonesia, Myanmar, and Cambodia with employers in GCC nations, Singapore, and emerging markets.', 'faq_category_id' => 1],
            ['question' => 'Which countries do you recruit workers from?', 'answer' => 'We recruit workers from eight primary source countries: Sri Lanka, India, Bangladesh, Nepal, Philippines, Indonesia, Myanmar, and Cambodia. Each country has local franchise partners who handle sourcing, screening, and initial skills assessment.', 'faq_category_id' => 1],
            ['question' => 'Which countries do you place workers in?', 'answer' => 'We place workers in UAE, Saudi Arabia, Qatar, Oman, Bahrain, Singapore, South Korea, Japan, and emerging markets in Europe, Canada, and New Zealand. Our primary markets are GCC countries and Singapore.', 'faq_category_id' => 1],
            ['question' => 'What industries do you serve?', 'answer' => 'We provide recruitment services for five main industry sectors: Construction & Logistics, Oil & Gas & Offshore Marine Shipyard, Process & Manufacturing, Health & Elder Care, and Service & Hospitality.', 'faq_category_id' => 1],
            ['question' => 'How is your recruitment process different from other agencies?', 'answer' => 'Our recruitment process is 100% digitalized, eliminating middlemen and hidden fees. We provide pre-departure vocational training through the JAYALATH Centre for Vocational Institute, and our compliance engine prevents fraudulent practices.', 'faq_category_id' => 1],
            ['question' => 'How long does the recruitment process take?', 'answer' => 'The typical recruitment timeline is 4-8 weeks from job order to deployment, depending on visa processing times in the destination country and the complexity of requirements. We provide realistic timelines at the start of each engagement.', 'faq_category_id' => 2],
            ['question' => 'How do you verify worker skills?', 'answer' => 'All candidates undergo skills testing at our OTTC assessment centers, which are equipped with 100 Mbps internet and 1080P live streaming. Employers can observe testing in real-time or review recorded assessments before making hiring decisions.', 'faq_category_id' => 2],
            ['question' => 'What documents do I need to provide to hire workers?', 'answer' => 'Employers typically need to provide: company registration documents, valid trade license, job offer letter with salary and benefits, visa authorization, and any sector-specific licensing requirements. Our team guides you through the documentation process.', 'faq_category_id' => 2],
            ['question' => 'Is there a fee to register with Jayalath Global Workforce?', 'answer' => 'Registration is completely free for job seekers. We do not charge any fees for creating a profile, skills assessment, or job matching. Be wary of any individual claiming to represent our company who requests payment.', 'faq_category_id' => 3],
            ['question' => 'What training do I receive before deployment?', 'answer' => 'Selected candidates complete vocational training at the JAYALATH Centre for Vocational Institute. Training covers technical skills relevant to your job, workplace safety, basic English communication, and cultural orientation for your destination country.', 'faq_category_id' => 3],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::create([
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'faq_category_id' => $faq['faq_category_id'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Partners
        for ($i = 1; $i <= 8; $i++) {
            Partner::create([
                'name' => 'Partner ' . $i,
                'logo' => 'images/brand-' . $i . '.png',
                'website' => 'https://partner' . $i . '.com',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        // Menu Items
        $menuItems = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'About Us', 'url' => '/about'],
            ['label' => 'Services', 'url' => '/services'],
            ['label' => 'How It Works', 'url' => '/how-it-works'],
            ['label' => 'Countries', 'url' => '/countries'],
            ['label' => 'FAQs', 'url' => '/faqs'],
            ['label' => 'Contact', 'url' => '/contact'],
        ];

        foreach ($menuItems as $i => $item) {
            MenuItem::create([
                'label' => $item['label'],
                'url' => $item['url'],
                'parent_id' => null,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Footer Links
        $footerLinks = [
            ['label' => 'About Us', 'url' => '/about', 'column' => 'quick_links'],
            ['label' => 'Our Services', 'url' => '/services', 'column' => 'quick_links'],
            ['label' => 'How It Works', 'url' => '/how-it-works', 'column' => 'quick_links'],
            ['label' => 'FAQs', 'url' => '/faqs', 'column' => 'quick_links'],
            ['label' => 'Contact Us', 'url' => '/contact', 'column' => 'quick_links'],
            ['label' => 'Construction & Logistics', 'url' => '/services/construction-logistics', 'column' => 'services'],
            ['label' => 'Oil & Gas', 'url' => '/services/oil-gas-marine', 'column' => 'services'],
            ['label' => 'Manufacturing', 'url' => '/services/manufacturing', 'column' => 'services'],
            ['label' => 'Healthcare', 'url' => '/services/healthcare', 'column' => 'services'],
            ['label' => 'Hospitality', 'url' => '/services/hospitality', 'column' => 'services'],
            ['label' => '+94-777-514045', 'url' => 'tel:+94777514045', 'column' => 'contact'],
            ['label' => 'info@jayalathholdings.com', 'url' => 'mailto:info@jayalathholdings.com', 'column' => 'contact'],
            ['label' => 'P.O. Box 95438, Dubai, UAE', 'url' => '/contact', 'column' => 'contact'],
        ];

        foreach ($footerLinks as $i => $link) {
            FooterLink::create([
                'label' => $link['label'],
                'url' => $link['url'],
                'column' => $link['column'],
                'sort_order' => $i + 1,
            ]);
        }

        // Blog Posts - SEO/LEO/GEO optimized content
        $this->call(BlogContentSeeder::class);

        // Statistics
        $statistics = [
            ['icon' => 'flaticon-earth-globe', 'number' => '8', 'label' => 'Source Countries', 'suffix' => ''],
            ['icon' => 'flaticon-map', 'number' => '10', 'label' => 'Destination Markets', 'suffix' => '+'],
            ['icon' => 'flaticon-industry', 'number' => '5', 'label' => 'Industry Sectors', 'suffix' => ''],
            ['icon' => 'flaticon-checked', 'number' => '100', 'label' => 'Digital Process', 'suffix' => '%'],
        ];

        foreach ($statistics as $i => $stat) {
            Statistic::create([
                'icon' => $stat['icon'],
                'number' => $stat['number'],
                'label' => $stat['label'],
                'suffix' => $stat['suffix'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Team Members
        $teamMembers = [
            ['name' => 'Waruna Jayalath', 'position' => 'CEO & Founder', 'bio' => 'Waruna Jayalath is the visionary founder and CEO of Jayalath Global Workforce. With over 15 years of experience in international recruitment, he has pioneered a fully digitalized recruitment model.'],
            ['name' => 'Ahmed Hassan', 'position' => 'Director of Operations - GCC', 'bio' => 'Ahmed oversees all recruitment operations across GCC markets, ensuring compliance with local labor laws and maintaining strong relationships with government authorities.'],
            ['name' => 'Priya Nair', 'position' => 'Head of Training - Asia', 'bio' => 'Priya leads the JAYALATH Centre for Vocational Institute, developing training curricula and ensuring every candidate receives proper pre-departure preparation.'],
            ['name' => 'Michael Santos', 'position' => 'Compliance Officer', 'bio' => 'Michael ensures all recruitment activities meet international ethical standards. He manages our proprietary compliance engine and conducts regular audits.'],
        ];

        foreach ($teamMembers as $i => $member) {
            TeamMember::create([
                'name' => $member['name'],
                'position' => $member['position'],
                'bio' => $member['bio'],
                'image' => 'images/review-author-' . ($i + 1) . '.jpg',
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // CTA Sections
        $ctaSections = [
            ['title' => 'Ready to Build Your Workforce in UAE, GCC, or Singapore?', 'description' => 'Whether you are an employer seeking skilled workers or a job seeker looking for international opportunities, Jayalath Global Workforce is your trusted partner.', 'button_text' => 'Contact Us Today', 'button_link' => '/contact', 'location' => 'default'],
            ['title' => 'Explore Our Recruitment Services', 'description' => 'We provide specialized workforce solutions for Construction, Oil & Gas, Manufacturing, Healthcare, and Hospitality sectors across GCC and Asia.', 'button_text' => 'View Services', 'button_link' => '/services', 'location' => 'services'],
        ];

        foreach ($ctaSections as $i => $cta) {
            CtaSection::create([
                'title' => $cta['title'],
                'description' => $cta['description'],
                'button_text' => $cta['button_text'],
                'button_link' => $cta['button_link'],
                'location' => $cta['location'],
                'background_image' => 'images/cta.jpg',
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Gallery Items
        $galleryItems = [
            ['title' => 'Construction Training', 'image' => 'images/course-1-img.jpg', 'category' => 'training'],
            ['title' => 'Healthcare Assessment', 'image' => 'images/course-2-img.jpg', 'category' => 'assessment'],
            ['title' => 'Oil & Gas Certification', 'image' => 'images/course-3-img.jpg', 'category' => 'certification'],
            ['title' => 'Hospitality Training', 'image' => 'images/course-4-img.jpg', 'category' => 'training'],
        ];

        foreach ($galleryItems as $i => $item) {
            Gallery::create([
                'title' => $item['title'],
                'image' => $item['image'],
                'category' => $item['category'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        $this->command->info('Jayalath Global Workforce database seeded successfully!');
    }
}