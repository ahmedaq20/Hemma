<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_key' => 'hero',
                'is_visible'  => true,
                'content'     => [
                    'title_ar'    => 'معاً نبني مستقبل أفضل',
                    'title_en'    => 'Together We Build a Better Future',
                    'subtitle_ar' => 'نعمل على دعم الأسر النازحة وتوزيع المساعدات في قطاع غزة',
                    'subtitle_en' => 'Supporting displaced families and distributing aid across Gaza',
                    'cta_text_ar' => 'تعرف على برامجنا',
                    'cta_text_en' => 'Explore Our Programs',
                ],
            ],
            [
                'section_key' => 'about',
                'is_visible'  => true,
                'content'     => [
                    'title_ar' => 'من نحن',
                    'title_en' => 'About Us',
                    'body_ar'  => 'مسار منظمة إنسانية تعمل على توزيع المساعدات ودعم الأسر النازحة في قطاع غزة. نحن نؤمن بحق كل إنسان في الكرامة والحياة الكريمة، ونسعى لتحقيق ذلك من خلال برامج منظمة وشفافة.',
                    'body_en'  => 'Massar is a humanitarian organization dedicated to distributing aid and supporting displaced families across Gaza. We believe in every person\'s right to dignity and a dignified life, working through organized and transparent programs.',
                    'vision_ar' => 'رؤيتنا: غزة آمنة ومزدهرة يتمتع فيها الجميع بحياة كريمة.',
                    'vision_en' => 'Our Vision: A safe and prosperous Gaza where everyone enjoys a dignified life.',
                ],
            ],
            [
                'section_key' => 'stats',
                'is_visible'  => true,
                'content'     => [
                    'title_ar' => 'أثرنا على أرض الواقع',
                    'title_en' => 'Our Impact on the Ground',
                ],
            ],
            [
                'section_key' => 'programs',
                'is_visible'  => true,
                'content'     => [
                    'title_ar'    => 'برامجنا',
                    'title_en'    => 'Our Programs',
                    'subtitle_ar' => 'نقدم حزمة متكاملة من البرامج الإنسانية لدعم المجتمع',
                    'subtitle_en' => 'We offer a comprehensive set of humanitarian programs to support the community',
                    'items'       => [
                        [
                            'icon'       => 'home',
                            'title_ar'   => 'دعم الأسر',
                            'title_en'   => 'Family Support',
                            'body_ar'    => 'تقديم الدعم المعيشي والغذائي للأسر النازحة والمتضررة.',
                            'body_en'    => 'Providing livelihood and food support to displaced and affected families.',
                        ],
                        [
                            'icon'       => 'heart',
                            'title_ar'   => 'الدعم الصحي',
                            'title_en'   => 'Health Assistance',
                            'body_ar'    => 'توفير الرعاية الصحية الأساسية والأدوية للمحتاجين.',
                            'body_en'    => 'Providing basic healthcare and medicines to those in need.',
                        ],
                        [
                            'icon'       => 'building',
                            'title_ar'   => 'تقييم السكن',
                            'title_en'   => 'Housing Assessment',
                            'body_ar'    => 'رصد وتوثيق الأضرار السكنية ودعم إعادة الإعمار.',
                            'body_en'    => 'Monitoring and documenting housing damage and supporting reconstruction.',
                        ],
                        [
                            'icon'       => 'truck',
                            'title_ar'   => 'توزيع الإغاثة',
                            'title_en'   => 'Relief Distribution',
                            'body_ar'    => 'تنظيم وتوزيع المساعدات العينية والغذائية بشكل منتظم.',
                            'body_en'    => 'Organizing and distributing in-kind and food aid on a regular basis.',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'map',
                'is_visible'  => true,
                'content'     => [
                    'title_ar'    => 'تغطيتنا الجغرافية',
                    'title_en'    => 'Our Geographic Coverage',
                    'subtitle_ar' => 'نعمل في جميع محافظات قطاع غزة لضمان وصول المساعدات لكل محتاج',
                    'subtitle_en' => 'We operate in all governorates of the Gaza Strip to ensure aid reaches everyone in need',
                ],
            ],
            [
                'section_key' => 'news',
                'is_visible'  => true,
                'content'     => [
                    'title_ar'    => 'آخر الأخبار والتحديثات',
                    'title_en'    => 'Latest News & Updates',
                    'subtitle_ar' => 'تابع آخر أعمالنا وإنجازاتنا على أرض الواقع',
                    'subtitle_en' => 'Follow our latest work and achievements on the ground',
                    'items'       => [
                        [
                            'date_ar'  => 'أبريل ٢٠٢٥',
                            'date_en'  => 'April 2025',
                            'title_ar' => 'توزيع 500 حصة غذائية في محافظة خان يونس',
                            'title_en' => 'Distribution of 500 food parcels in Khan Yunis',
                            'body_ar'  => 'نفّذ فريق مسار جولة توزيع شملت أكثر من خمسمائة أسرة في مخيمات خان يونس.',
                            'body_en'  => 'The Massar team completed a distribution round covering over five hundred families in Khan Yunis camps.',
                        ],
                        [
                            'date_ar'  => 'مارس ٢٠٢٥',
                            'date_en'  => 'March 2025',
                            'title_ar' => 'إطلاق دورة الإغاثة الثالثة لعام ٢٠٢٥',
                            'title_en' => 'Launch of the 3rd Relief Cycle for 2025',
                            'body_ar'  => 'أطلقنا الدورة الإغاثية الثالثة لهذا العام بمشاركة ١٢ مشروعاً ميدانياً.',
                            'body_en'  => 'We launched the third relief cycle of this year with 12 field projects.',
                        ],
                        [
                            'date_ar'  => 'فبراير ٢٠٢٥',
                            'date_en'  => 'February 2025',
                            'title_ar' => 'شراكة جديدة لدعم مشاريع التعليم',
                            'title_en' => 'New Partnership to Support Education Projects',
                            'body_ar'  => 'أبرمنا شراكة استراتيجية جديدة تدعم استمرارية التعليم للأطفال النازحين.',
                            'body_en'  => 'We signed a new strategic partnership to support education continuity for displaced children.',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'contact',
                'is_visible'  => true,
                'content'     => [
                    'title_ar'   => 'تواصل معنا',
                    'title_en'   => 'Contact Us',
                    'body_ar'    => 'نحن هنا للإجابة على استفساراتكم ومساعدتكم في التواصل مع فريقنا الميداني.',
                    'body_en'    => 'We are here to answer your inquiries and help you reach our field team.',
                    'email'      => 'info@massar.ps',
                    'phone'      => '+970 59 000 0000',
                    'address_ar' => 'قطاع غزة، فلسطين',
                    'address_en' => 'Gaza Strip, Palestine',
                ],
            ],
        ];

        foreach ($sections as $section) {
            HomepageSection::updateOrCreate(
                ['section_key' => $section['section_key']],
                $section
            );
        }
    }
}
