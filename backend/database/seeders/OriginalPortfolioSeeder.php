<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hero;
use App\Models\About;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Research;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\CurrentFocus;

class OriginalPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Hero
        Hero::truncate();
        Hero::create([
          'name' => 'Md. Bayezid Hasan Siam',
          'short_name' => 'Bayezid Siam',
          'designation' => 'Software Engineer & Applied AI Researcher',
          'subtitle' => 'Building Scalable Web Systems & Intelligent Applications',
          'description' => 'I build intelligent systems that bridge the gap between complex engineering and seamless human experiences.',
          'cta_buttons' => [
              ['label' => 'View Projects', 'link' => '/featured-work'],
              ['label' => 'Contact Me', 'link' => '/contact'],
          ],
          'social_links' => [
              ['platform' => 'GitHub', 'href' => 'https://github.com/BzSiam25', 'icon' => 'github'],
              ['platform' => 'LinkedIn', 'href' => 'https://linkedin.com/in/md-bayezid-hasan-siam-a8041725b', 'icon' => 'linkedin'],
              ['platform' => 'Email', 'href' => 'mailto:bayazidsiam5678@gmail.com', 'icon' => 'email'],
          ],
        ]);

        // 2. About
        About::truncate();
        About::create([
          'biography' => 'I build intelligent systems that bridge the gap between complex engineering and seamless human experiences.',
          'career_objective' => 'To architect resilient software ecosystems and deploy machine learning models that solve high-impact, real-world problems at scale.',
          'personal_philosophy' => "Code is not just logic; it's storytelling. I believe in writing software that is cinematic in its execution—where every interaction feels intentional and every architecture choice is driven by elegance and performance.",
          'core_strengths' => [
              'System Architecture',
              'Applied AI & Vision',
              'Scalable Web Systems',
              'Open Source Leadership',
          ],
        ]);

        // 3. Current Focus
        CurrentFocus::truncate();
        CurrentFocus::create([
          'title' => 'Computer Vision Pipeline',
          'icon' => 'Eye',
          'what' => 'Building real-time image processing and object detection pipelines.',
          'why' => 'To enable systems to understand and interpret visual data from the physical world.',
          'technology' => ['OpenCV', 'YOLO', 'CUDA', 'Continuous Integration'],
          'progress' => 'Active Research',
          'sort_order' => 1,
          'enabled' => true,
        ]);
        CurrentFocus::create([
          'title' => 'Modern Web Applications',
          'icon' => 'Globe',
          'what' => 'Creating high-performance, cinematic, and responsive web experiences.',
          'why' => 'To deliver premium digital experiences that feel intuitive and engaging.',
          'technology' => ['Next.js', 'Vite', 'Tailwind CSS', 'Framer Motion'],
          'progress' => 'Active Engineering',
          'sort_order' => 2,
          'enabled' => true,
        ]);

        // 4. Experiences
        Experience::truncate();
        Experience::create([
          'company' => 'Purbani Group',
          'role' => 'Assistant Officer',
          'employment_type' => 'Full-time',
          'location' => 'Dhaka, Bangladesh',
          'start_date' => '2026-05-01',
          'current_position' => true,
          'description' => 'Spearheaded the design and implementation of enterprise ERP and inventory management systems. Optimized MySQL database architectures and developed secure, scalable role-based access control, directly driving efficiency in internal business operations.',
          'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'Bootstrap', 'AJAX', 'Git'],
          'sort_order' => 1,
          'enabled' => true,
        ]);
        Experience::create([
          'company' => 'Amadeyr Cloud Ltd',
          'role' => 'AI ENGINEER (PART-TIME)',
          'employment_type' => 'Part-time',
          'location' => 'Banani, Dhaka',
          'start_date' => '2025-03-01',
          'current_position' => true,
          'description' => 'Contributing to ICRA (Information Comprehension Retention Assessment), an upcoming AI-powered platform that assesses how well users understand and retain information. Fine-tuned Wav2Vec2 (CTC) for Bangla speech recognition and GPT-2 XL (1.5B parameters) for Bangla text generation on custom audio-transcript and text datasets, and trained and evaluated custom language models for conversational and language processing tasks.',
          'technologies' => ['Python', 'PyTorch', 'Wav2Vec2 (CTC)', 'GPT-2 XL', 'LLM Fine-Tuning', 'NLP', 'Bangla Speech Recognition'],
          'sort_order' => 2,
          'enabled' => true,
        ]);
        Experience::create([
          'company' => 'SteerWeb',
          'role' => 'WEB DEVELOPER (CONTRACTUAL)',
          'employment_type' => 'Contractual',
          'location' => 'Dhaka, Bangladesh',
          'start_date' => '2025-11-01',
          'current_position' => true,
          'description' => 'Engineered a comprehensive job portal handling multi-module user preferences. Streamlined authentication flows and implemented advanced filtering logic, significantly improving platform performance and delivering a seamless user experience across job and tuition modules.',
          'technologies' => ['ReactJS', 'Node.js', 'MongoDB', 'MySQL'],
          'sort_order' => 3,
          'enabled' => true,
        ]);
        Experience::create([
          'company' => 'Cognifyz Technologies',
          'role' => 'WEB DEVELOPER INTERN (REMOTE)',
          'employment_type' => 'Internship',
          'location' => 'Remote',
          'start_date' => '2024-11-01',
          'end_date' => '2024-12-31',
          'current_position' => false,
          'description' => 'Contributed to core web development initiatives, accelerating the delivery of interactive features and optimizing front-end responsiveness.',
          'technologies' => ['Web Development'],
          'sort_order' => 4,
          'enabled' => true,
        ]);

        // 5. Projects
        Project::truncate();
        Project::create([
          'name' => 'Job Portal Platform',
          'slug' => 'job-portal-platform',
          'category' => 'Professional',
          'year' => 2026,
          'description' => 'An upcoming job portal with dedicated candidate and recruiter dashboards, OTP-based authentication, and Moneybag payment gateway integration.',
          'problem_statement' => 'Job seekers and recruiters need a single, secure platform to post jobs, apply, and handle paid recruiter services online.',
          'solution' => 'A React and Node.js/Express platform with role-based candidate and recruiter dashboards, OTP login, and payments processed through the Moneybag gateway; database migration from MongoDB to MySQL in progress.',
          'tech_stack' => ['React', 'Node.js', 'Express', 'MySQL', 'MongoDB', 'Moneybag Payment Gateway', 'OTP Authentication'],
          'cover_image' => 'images/projects/cover-job-portal-generic.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 1,
        ]);
        Project::create([
          'name' => 'UISpark – AI UI Generator',
          'slug' => 'uispark-ai-ui-generator',
          'category' => 'Personal',
          'year' => 2026,
          'description' => 'A Laravel 12 + React 18 app that turns text prompts into multi-screen UI mockups and framework code using a locally hosted Qwen model — no external AI APIs or keys.',
          'problem_statement' => 'Generating UI mockups with AI usually depends on paid external APIs and sends prompts to third-party services.',
          'solution' => 'A queued generation pipeline (web research → plan → HTML preview → code → ZIP export) with live progress, running on a local Qwen model via LM Studio/Ollama, plus a moderated community UI gallery with colour extraction, Sanctum auth, and an admin panel.',
          'tech_stack' => ['Laravel 12', 'React 18', 'Qwen (Local LLM)', 'LM Studio', 'Ollama', 'Laravel Sanctum', 'Queues'],
          'github_url' => 'https://github.com/BzSiam25/UI-Suggester',
          'cover_image' => 'images/projects/cover-uispark-ui.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 2,
        ]);
        Project::create([
          'name' => 'FabLine – Textile Production Tracking ERP',
          'slug' => 'fabline-textile-production-tracking',
          'category' => 'Professional',
          'year' => 2026,
          'description' => 'A QR code-based production tracking system that digitizes the full knitting-to-dyeing workflow for Purbani Fabrics Ltd.',
          'problem_statement' => 'Tracking fabric rolls and batches across knitting, dyeing, and finishing on paper made verification slow and error-prone.',
          'solution' => 'Covers knitting programs, inspection, roll split, batch cards, load/unload, re-dye, and finished production, with QR generation and camera-based scanning (html5-qrcode) for roll and batch verification, role-based access for each operator group, and PDF/Excel reporting.',
          'tech_stack' => ['PHP', 'MySQL', 'AJAX', 'html5-qrcode', 'mPDF', 'PhpSpreadsheet'],
          'github_url' => 'https://github.com/BzSiam25/Feb-Line',
          'client' => 'Purbani Fabrics Ltd.',
          'cover_image' => 'images/projects/cover-fabline-light.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 3,
        ]);
        Project::create([
          'name' => 'Inventory Management System',
          'slug' => 'inventory-management-system',
          'category' => 'Professional',
          'year' => 2026,
          'description' => 'A centralized IT asset management system to track inventory, device assignments, and transfers across locations.',
          'problem_statement' => 'IT hardware and software assets spread across multiple locations were hard to track, assign, and maintain.',
          'solution' => 'Workflows for purchase requisitions, stock receipts, returns, and repairs, with role-based access and activity logs.',
          'tech_stack' => ['PHP', 'MySQL', 'Role-Based Access Control'],
          'live_url' => 'https://inventory.freedev.app/',
          'cover_image' => 'images/projects/cover-inventory-ui.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 4,
        ]);
        Project::create([
          'name' => 'Al-Quran Reader',
          'slug' => 'al-quran-reader',
          'category' => 'Personal',
          'year' => 2026,
          'description' => 'An installable Quran reader for all 114 surahs with offline access, Bangla and English translations, and transliteration.',
          'problem_statement' => 'Readers want an offline-capable Quran app with Bangla translation, personal notes, and a way to understand verses more deeply.',
          'solution' => 'Firebase-synced highlights, notes, and reading progress, plus AI-powered verse explanations and Q&A served through an authenticated Vercel API.',
          'tech_stack' => ['PWA', 'Firebase', 'Vercel', 'AI Integration', 'JavaScript'],
          'live_url' => 'https://al-quran-pied.vercel.app/',
          'cover_image' => 'images/projects/cover-al-quran-ui.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 5,
        ]);
        Project::create([
          'name' => 'WEATHER APP',
          'slug' => 'weather-app',
          'category' => 'Personal',
          'year' => 2023,
          'description' => 'A real-time weather update application using OpenWeather API and Android Studio.',
          'problem_statement' => 'Users need instant, location-based weather updates with an intuitive mobile interface.',
          'solution' => 'A native Android application fetching and caching live meteorological data seamlessly.',
          'tech_stack' => ['Android Studio', 'OpenWeather API', 'Mobile Application'],
          'github_url' => 'https://github.com/BzSiam25',
          'cover_image' => 'https://images.unsplash.com/photo-1504608524841-42ce6f1225a4?q=80&w=2940&auto=format&fit=crop',
          'featured' => false,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 8,
        ]);
        Project::create([
          'name' => 'DEEP LEARNING FOR THIRD MOLAR ANALYSIS',
          'slug' => 'deep-learning-for-third-molar-analysis',
          'category' => 'Research',
          'year' => 2026,
          'description' => 'Deep learning approach using Mask R-CNN, Cascade Mask R-CNN, EfficientNet-B3, and YOLO11m-Seg for automated third molar instance segmentation and classification on 2,000 panoramic radiographs.',
          'problem_statement' => 'Manual analysis of panoramic radiographs for third molar classification is time-consuming and prone to human error.',
          'solution' => 'An automated pipeline combining instance segmentation (Mask R-CNN, Cascade Mask R-CNN, YOLO11m-Seg) with EfficientNet-B3 classification, trained on 2,000 dental panoramic radiographs from the Middle East.',
          'tech_stack' => ['Mask R-CNN', 'Cascade Mask R-CNN', 'EfficientNet-B3', 'YOLO11m-Seg', 'PyTorch', 'Deep Learning'],
          'cover_image' => 'images/projects/cover-third-molar.png',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 6,
        ]);
        Project::create([
          'name' => 'Sustainable Education via Project-Based Learning',
          'slug' => 'sustainable-education-via-pbl',
          'category' => 'Research',
          'year' => 2025,
          'description' => 'Published Research Paper in IEEE SERA Conference, 2025. Empirically demonstrated significant learning gains.',
          'problem_statement' => 'Traditional lecture-based education models often struggle with long-term student retention and engagement.',
          'solution' => 'A framework integrating project-based learning methodologies into technical curricula.',
          'tech_stack' => ['Project-Based Learning', 'Educational Data Analysis'],
          'live_url' => 'https://doi.org/10.1109/SERA65747.2025.11154536',
          'cover_image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=2940&auto=format&fit=crop',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
          'sort_order' => 7,
        ]);

        // 6. Skills
        Skill::truncate();
        $skillsData = [
          'Web Development' => ['React.js', 'Node.js', 'Express.js', 'TypeScript', 'JavaScript', 'HTML5', 'CSS3', 'Tailwind CSS', 'Bootstrap', 'PHP'],
          'Enterprise Systems' => ['MySQL', 'MongoDB', 'REST API', 'System Architecture'],
          'AI Models & Fine-Tuning' => ['Machine Learning', 'Deep Learning', 'PyTorch', 'TensorFlow', 'Scikit-learn', 'NumPy', 'Pandas', 'Model Training', 'Model Evaluation', 'Mask R-CNN', 'Cascade Mask R-CNN', 'EfficientNet-B3', 'YOLO11m-Seg', 'Wav2Vec2 (CTC)', 'GPT-2 XL (1.5B)', 'LLM Fine-Tuning', 'Bangla Speech Recognition', 'Bangla Text Generation'],
          'Computer Vision' => ['OpenCV', 'Image Classification', 'Object Detection', 'Instance Segmentation', 'Medical Image Analysis'],
          'Dev Tools' => ['Git', 'GitHub', 'VS Code', 'Jupyter', 'Dataset Annotation'],
        ];
        $order = 1;
        foreach ($skillsData as $category => $skills) {
          foreach ($skills as $s) {
            Skill::create([
              'name' => $s,
              'category' => $category,
              'icon' => 'Code',
              'display_order' => $order++,
              'enabled' => true,
            ]);
          }
        }

        // 7. Education
        Education::truncate();
        Education::create([
          'university' => 'Independent University, Bangladesh',
          'degree' => 'B.Sc in Computer Science and Engineering',
          'department' => 'Computer Science & Engineering',
          'cgpa' => '3.80',
          'duration' => '2020 - 2025',
          'description' => 'Dhaka, Bangladesh',
          'sort_order' => 1,
          'enabled' => true,
        ]);
        Education::create([
          'university' => 'Sirajganj Government College',
          'degree' => 'Higher Secondary Certificate (HSC)',
          'department' => 'Science',
          'cgpa' => '5.00',
          'duration' => '2019',
          'description' => 'Sirajganj, Bangladesh',
          'sort_order' => 2,
          'enabled' => true,
        ]);

        // 8. Research
        Research::truncate();
        Research::create([
          'title' => 'An Enhanced Framework for Sustainable Education using Project-Based Learning',
          'authors' => 'Md. Bayezid Hasan Siam et al.',
          'conference' => 'IEEE SERA Conference',
          'year' => 2025,
          'abstract' => 'Empirically demonstrated significant learning gains in a N=100 study focusing on project-based learning methodologies.',
          'status' => 'Published',
          'paper_link' => 'https://doi.org/10.1109/SERA65747.2025.11154536',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
        ]);
        Research::create([
          'title' => 'DEEP LEARNING FOR THIRD MOLAR ANALYSIS ON PANORAMIC RADIOGRAPHS',
          'authors' => 'Safiqul Islam, Zahidul Hasan Bhuiyan, Md. Ashrafuzzaman, Mohammad Khursheed Alam',
          'conference' => 'Group Research Project',
          'year' => 2026,
          'abstract' => 'Developed a deep learning-based approach using Mask R-CNN, Cascade Mask R-CNN, EfficientNet-B3, and YOLO11m-Seg for automated third molar instance segmentation and classification, using 2,000 dental panoramic radiographs from the Middle East. Supervised by MM Mahbubul Syeed, PhD, Professor, Dept. of CSE, IUB.',
          'status' => 'Completed (Unpublished)',
          'featured' => true,
          'publish_status' => 'published',
          'enabled' => true,
        ]);

        // 9. Certificates
        Certificate::truncate();
        Certificate::create([
          'title' => 'Cisco Certified Professional',
          'issuer' => 'Cisco',
          'issue_date' => '2024-01-01',
          'sort_order' => 1,
          'enabled' => true,
        ]);

        // 10. Contact
        Contact::truncate();
        Contact::create([
          'email' => 'bayazidsiam5678@gmail.com',
          'phone' => '+8801763271609',
          'location' => 'Bashundhara R/A, Dhaka-1229, Bangladesh',
          'github' => 'https://github.com/BzSiam25',
          'linkedin' => 'https://linkedin.com/in/md-bayezid-hasan-siam-a8041725b',
        ]);
    }
}
