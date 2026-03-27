<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogContentSeeder extends Seeder
{
    public function run(): void
    {
        Post::truncate();

        $posts = [
            [
                'title' => 'How Digital Recruitment is Transforming Workforce Placement in GCC',
                'slug' => 'digital-recruitment-transforming-gcc-workforce',
                'excerpt' => 'Discover how Jayalath Global Workforce is revolutionizing international recruitment through 100% digital processes, eliminating middlemen and ensuring transparent hiring.',
                'content' => '<p>The international recruitment industry in GCC countries is undergoing a significant transformation. Traditional recruitment methods, often plagued by middlemen, hidden fees, and fraudulent practices, are being replaced by digital-first approaches that prioritize transparency and compliance.</p>
<p><strong>Jayalath Global Workforce</strong>, a Dubai-based recruitment company, is at the forefront of this transformation. By implementing a fully digitalized recruitment platform, the company has eliminated the traditional pain points that have long affected both employers and job seekers.</p>
<h3>The Problem with Traditional Recruitment</h3>
<p>For decades, international recruitment from Asian source countries like Sri Lanka, India, Bangladesh, and Philippines has been characterized by:</p>
<ul>
<li>Multiple layers of middlemen, each adding hidden charges</li>
<li>Lack of transparency in fee structures</li>
<li>Fraudulent documentation and certification practices</li>
<li>No accountability for worker welfare post-placement</li>
</ul>
<h3>The Digital Solution</h3>
<p>Jayalath Global Workforce addresses these challenges through:</p>
<ul>
<li>A proprietary compliance engine that monitors every transaction</li>
<li>100 Mbps connected assessment centers with 1080P live streaming for remote skills verification</li>
<li>Pre-departure vocational training at the JAYALATH Centre for Vocational Institute</li>
<li>Complete documentation audit trails from sourcing to placement</li>
</ul>
<p>For employers in UAE, Saudi Arabia, Qatar, and Singapore, this means access to thoroughly vetted, properly trained workers without the risks associated with traditional recruitment agencies.</p>',
                'author' => 'Waruna Jayalath',
                'image' => 'images/blog/post-1-img.jpg',
                'category_id' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'Complete Guide to Hiring Construction Workers from Asia for UAE Projects',
                'slug' => 'guide-hiring-construction-workers-asia-uae',
                'excerpt' => 'A comprehensive guide for UAE employers on recruiting skilled construction workers from Sri Lanka, India, Bangladesh, and Nepal with proper training and certification.',
                'content' => '<p>The UAE construction sector continues to demand skilled workers for infrastructure, commercial, and residential projects. Hiring from Asian source countries offers access to a vast talent pool, but requires understanding of regulations, training standards, and documentation requirements.</p>
<h3>Source Countries for Construction Workers</h3>
<p>The primary source countries for construction workers include:</p>
<ul>
<li><strong>Sri Lanka:</strong> Known for masons, welders, and heavy equipment operators</li>
<li><strong>India:</strong> Large pool of skilled tradespeople including electricians and plumbers</li>
<li><strong>Bangladesh:</strong> Cost-effective labor for general construction work</li>
<li><strong>Nepal:</strong> Dedicated workers for security, construction support, and finishing work</li>
</ul>
<h3>Pre-Departure Training Requirements</h3>
<p>At Jayalath Global Workforce, all construction workers complete training covering:</p>
<ul>
<li>Heavy machinery operation (crane, excavator, forklift)</li>
<li>Workplace safety (OSHA standards, PPE usage)</li>
<li>Construction mathematics and blueprint reading</li>
<li>Basic English communication for site coordination</li>
</ul>
<h3>Documentation Checklist for UAE Employers</h3>
<ul>
<li>Valid trade license</li>
<li>Job offer letter with salary and benefits</li>
<li>Visa quota authorization</li>
<li>Project-specific requirements documentation</li>
</ul>
<p>Our team handles the complete documentation process, ensuring compliance with UAE labor laws and MoHRE regulations.</p>',
                'author' => 'Ahmed Hassan',
                'image' => 'images/blog/post-2-img.jpg',
                'category_id' => 2,
                'sort_order' => 2,
            ],
            [
                'title' => 'Pre-Departure Training: Why It Matters for International Recruitment',
                'slug' => 'pre-departure-training-international-recruitment',
                'excerpt' => 'Understanding the importance of pre-departure vocational training and skills assessment in ensuring successful worker placement in GCC and Asian markets.',
                'content' => '<p>Pre-departure training is a critical component of ethical and effective international recruitment. It ensures workers are prepared not just technically, but culturally and linguistically for their new work environment.</p>
<h3>What is Pre-Departure Training?</h3>
<p>Pre-departure training refers to the vocational and orientation programs workers complete before traveling to their destination country. At Jayalath Global Workforce, this training is delivered through the JAYALATH Centre for Vocational Institute.</p>
<h3>Training Components</h3>
<p>Our comprehensive training curriculum covers:</p>
<ul>
<li><strong>Technical Skills:</strong> Trade-specific training for construction, manufacturing, hospitality, and healthcare sectors</li>
<li><strong>Workplace Safety:</strong> OSHA standards, hazard identification, emergency procedures</li>
<li><strong>Language:</strong> Basic English and, where relevant, Arabic communication</li>
<li><strong>Cultural Orientation:</strong> Understanding workplace norms and expectations in destination countries</li>
<li><strong>Personal Development:</strong> Grooming, service excellence, professional conduct</li>
</ul>
<h3>Assessment and Certification</h3>
<p>All training is validated through practical assessments conducted at our OTTC centers. These centers are equipped with:</p>
<ul>
<li>100 Mbps internet connectivity</li>
<li>4 Mbps bandwidth per camera</li>
<li>1080P live streaming capability for employer verification</li>
</ul>
<p>This infrastructure allows employers in UAE, Saudi Arabia, Qatar, and Singapore to verify worker skills remotely before making hiring decisions.</p>',
                'author' => 'Priya Nair',
                'image' => 'images/blog/post-3-img.jpg',
                'category_id' => 3,
                'sort_order' => 3,
            ],
            [
                'title' => 'Healthcare Recruitment from Philippines and Sri Lanka for GCC Hospitals',
                'slug' => 'healthcare-recruitment-philippines-sri-lanka-gcc',
                'excerpt' => 'A guide for healthcare facilities in UAE, Saudi Arabia, and Qatar on recruiting qualified nurses and caregivers from Philippines and Sri Lanka.',
                'content' => '<p>The healthcare sector in GCC countries continues to expand, creating sustained demand for qualified nurses, caregivers, and healthcare assistants. Philippines and Sri Lanka have emerged as primary source countries for healthcare professionals due to their established nursing education systems.</p>
<h3>Why Philippines and Sri Lanka?</h3>
<p>Both countries offer:</p>
<ul>
<li>Established nursing education programs meeting international standards</li>
<li>English-language medical training</li>
<li>Large pools of experienced healthcare professionals</li>
<li>Strong work ethic and patient care orientation</li>
</ul>
<h3>Training for GCC Healthcare Settings</h3>
<p>At Jayalath Global Workforce, healthcare candidates complete specialized training including:</p>
<ul>
<li>Patient handling and safe mobility techniques</li>
<li>Elderly care methods and dementia support</li>
<li>Basic Life Support (BLS) certification</li>
<li>Infection control and hospital hygiene</li>
<li>Arabic communication for patient interaction</li>
</ul>
<h3>Credential Verification</h3>
<p>All healthcare professionals undergo thorough credential verification including:</p>
<ul>
<li>Educational certificate authentication</li>
<li>Professional license verification</li>
<li>Employment history validation</li>
<li>Background and police clearance</li>
</ul>
<p>This rigorous process ensures that hospitals and clinics receive fully qualified professionals ready to contribute from day one.</p>',
                'author' => 'Michael Santos',
                'image' => 'images/blog/post-4-img.jpg',
                'category_id' => 4,
                'sort_order' => 4,
            ],
            [
                'title' => '5 Steps to Recruit Workers for Your UAE Business',
                'slug' => '5-steps-recruit-workers-uae-business',
                'excerpt' => 'A practical guide for UAE employers on the step-by-step process of recruiting international workers through Jayalath Global Workforce.',
                'content' => '<p>Recruiting international workers for your UAE business does not have to be complicated. Jayalath Global Workforce has developed a streamlined 5-step process that ensures compliance, quality, and efficiency.</p>
<h3>Step 1: Submit Your Requirements</h3>
<p>Contact our Dubai headquarters with your workforce specifications:</p>
<ul>
<li>Position titles and technical requirements</li>
<li>Quantity of workers needed</li>
<li>Salary range and benefits</li>
<li>Deployment timeline</li>
</ul>
<p>We analyze your needs and confirm feasibility within 24-48 hours.</p>
<h3>Step 2: Receive Pre-Screened Candidates</h3>
<p>We source candidates from our network across Sri Lanka, India, Bangladesh, Nepal, Philippines, and Indonesia. You receive:</p>
<ul>
<li>Verified candidate profiles with skills test results</li>
<li>Video interviews conducted at our assessment centers</li>
<li>Complete documentation and certification records</li>
</ul>
<h3>Step 3: Interview and Select</h3>
<p>Review candidate profiles and conduct final interviews via:</p>
<ul>
<li>Video call through our platform</li>
<li>In-person at our assessment centers</li>
<li>Employer site visit to source countries</li>
</ul>
<h3>Step 4: Documentation and Training</h3>
<p>We handle all documentation including visas, work permits, and medical clearances. Candidates complete sector-specific training at our vocational institute.</p>
<h3>Step 5: Deploy</h3>
<p>We coordinate travel logistics and ensure smooth deployment. Post-arrival support includes orientation and check-ins to ensure successful integration.</p>',
                'author' => 'Waruna Jayalath',
                'image' => 'images/blog/post-5-img.jpg',
                'category_id' => 2,
                'sort_order' => 5,
            ],
        ];

        foreach ($posts as $post) {
            Post::create(array_merge($post, [
                'is_active' => true,
                'published_at' => now(),
            ]));
        }

        $this->command->info('Blog posts seeded successfully!');
    }
}