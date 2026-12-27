<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Hero
            [
                'key' => 'hero_title',
                'group' => 'hero',
                'value' => 'Membangun Talenta Digital dan Inovasi Masa Depan',
                'type' => 'text',
            ],
            [
                'key' => 'hero_subtitle',
                'group' => 'hero',
                'value' => 'Institut Informatika mencetak lulusan unggul di bidang rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan sains data melalui pembelajaran berbasis proyek nyata.',
                'type' => 'textarea',
            ],
            [
                'key' => 'hero_image',
                'group' => 'hero',
                'value' => null,
                'type' => 'image',
            ],
            [
                'key' => 'hero_cta_label',
                'group' => 'hero',
                'value' => 'Lihat Portofolio',
                'type' => 'text',
            ],
            [
                'key' => 'hero_cta_url',
                'group' => 'hero',
                'value' => '/portofolio',
                'type' => 'url',
            ],

            // Sambutan Pimpinan
            [
                'key' => 'welcome_title',
                'group' => 'welcome',
                'value' => 'Sambutan Rektor Institut Informatika',
                'type' => 'text',
            ],
            [
                'key' => 'welcome_leader_name',
                'group' => 'welcome',
                'value' => 'Prof. Dr. Hendra Wijaya, M.Kom.',
                'type' => 'text',
            ],
            [
                'key' => 'welcome_leader_role',
                'group' => 'welcome',
                'value' => 'Rektor Institut Informatika',
                'type' => 'text',
            ],
            [
                'key' => 'welcome_leader_photo',
                'group' => 'welcome',
                'value' => null,
                'type' => 'image',
            ],
            [
                'key' => 'welcome_body',
                'group' => 'welcome',
                'value' => "Selamat datang di portal resmi Institut Informatika. Kami berkomitmen menghadirkan ekosistem pendidikan tinggi teknologi yang adaptif terhadap perkembangan industri global.\n\nMelalui kolaborasi riset, laboratorium modern, dan proyek nyata mahasiswa, kami mendorong setiap sivitas akademika untuk menghasilkan solusi digital yang berdampak luas bagi masyarakat dan dunia usaha.",
                'type' => 'textarea',
            ],

            // Visi & Misi
            [
                'key' => 'vision_text',
                'group' => 'vision_mission',
                'value' => 'Menjadi institut teknologi informasi terkemuka di Asia Tenggara yang unggul dalam riset terapan, inovasi digital, dan pembentukan talenta berintegritas pada tahun 2035.',
                'type' => 'textarea',
            ],
            [
                'key' => 'mission_items',
                'group' => 'vision_mission',
                'value' => implode("\n", [
                    'Menyelenggarakan pendidikan tinggi informatika berbasis kurikulum industri dan pembelajaran proyek kolaboratif.',
                    'Mengembangkan riset terapan dan inovasi teknologi yang menjawab kebutuhan masyarakat serta industri digital.',
                    'Membangun ekosistem kemitraan strategis dengan dunia usaha, pemerintah, dan institusi pendidikan global.',
                    'Menanamkan etika profesi, kepemimpinan, dan semangat kewirausahaan teknologi pada setiap lulusan.',
                ]),
                'type' => 'textarea',
            ],

            // Footer
            [
                'key' => 'site_name',
                'group' => 'footer',
                'value' => 'Institut Informatika',
                'type' => 'text',
            ],
            [
                'key' => 'site_tagline',
                'group' => 'footer',
                'value' => 'Kampus teknologi informasi yang berfokus pada rekayasa perangkat lunak, kecerdasan buatan, dan inovasi digital.',
                'type' => 'textarea',
            ],
            [
                'key' => 'campus_address',
                'group' => 'footer',
                'value' => 'Jl. Teknologi Raya No. 45, Kawasan Pendidikan Digital, Bandung 40132',
                'type' => 'textarea',
            ],
            [
                'key' => 'campus_email',
                'group' => 'footer',
                'value' => 'info@institut-informatika.ac.id',
                'type' => 'text',
            ],
            [
                'key' => 'campus_phone',
                'group' => 'footer',
                'value' => '(022) 700-4520',
                'type' => 'text',
            ],
            [
                'key' => 'social_instagram',
                'group' => 'footer',
                'value' => 'https://instagram.com/institutinformatika',
                'type' => 'url',
            ],
            [
                'key' => 'social_youtube',
                'group' => 'footer',
                'value' => 'https://youtube.com/@institutinformatika',
                'type' => 'url',
            ],
            [
                'key' => 'social_linkedin',
                'group' => 'footer',
                'value' => 'https://linkedin.com/school/institut-informatika',
                'type' => 'url',
            ],
            [
                'key' => 'footer_copyright',
                'group' => 'footer',
                'value' => '© 2026 Institut Informatika. Seluruh hak cipta dilindungi.',
                'type' => 'text',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
