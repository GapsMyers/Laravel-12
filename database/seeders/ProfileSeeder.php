<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = Profile::create([
            'nama' => 'Gavin Dwi Aurora Putra',
            'email' => 'gavindwiaurora@it.student.pens.ac.id',
            'pendidikan' => 'D3 Teknik Informatika - PENS',
            'lokasi' => 'Surabaya, Jawa Timur',
            'minat' => 'Web Development, Cloud Computing, Networking',
            'hobi' => 'Coding, Hiking, Gaming',
            'foto' => 'images/profile.jpg',
            'github' => 'https://github.com/GapsMyers',
            'linkedin' => 'https://www.linkedin.com/in/gavin-dwi-aurora-putra-8a564736a',
            'instagram' => 'https://www.instagram.com/gaps.js',
        ]);

        // Skills
        $profile->skills()->createMany([
            [
                'kategori' => 'Backend Development',
                'icon' => '⚙️',
                'warna' => 'green',
                'items' => ['PHP', 'Laravel', 'GoLang', 'MySQL'],
            ],
            [
                'kategori' => 'Mobile Development',
                'icon' => '📱',
                'warna' => 'purple',
                'items' => ['Flutter', 'Dart'],
            ],
            [
                'kategori' => 'Tools',
                'icon' => '🛠️',
                'warna' => 'orange',
                'items' => ['Git', 'GitHub', 'VS Code', 'Docker'],
            ],
        ]);

        // Projects
        $profile->projects()->createMany([
            [
                'nama' => 'E-Commerce Website',
                'deskripsi' => 'Platform jual beli online dengan fitur keranjang belanja, manajemen produk, dan sistem pembayaran terintegrasi.',
                'icon' => '🛒',
                'gradient' => 'linear-gradient(135deg, #2563eb, #7c3aed)',
                'teknologi' => ['Laravel', 'MySQL', 'Tailwind'],
            ],
            [
                'nama' => 'Website Desa Kemendung',
                'deskripsi' => 'Website profil Desa Kemendung, Lamongan dengan informasi desa, layanan administrasi, dan berita terkini.',
                'icon' => '🏘️',
                'gradient' => 'linear-gradient(135deg, #10b981, #059669)',
                'teknologi' => ['PHP', 'Bootstrap', 'MySQL'],
            ],
        ]);
    }
}
