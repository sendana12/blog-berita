<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class QuickPostsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->firstOrFail();

        $data = [
            ['Manfaat Internet dalam Kehidupan','Teknologi','Internet memudahkan komunikasi dan informasi.'],
            ['Pentingnya Pendidikan Digital','Pendidikan','Pendidikan digital meningkatkan kualitas pembelajaran.'],
            ['Tips Belajar Efektif','Pendidikan','Belajar efektif meningkatkan prestasi.'],
            ['Cara Menjaga Kesehatan Tubuh','Kesehatan','Menjaga kesehatan melalui kebiasaan sehari-hari.'],
            ['Pentingnya Olahraga Rutin','Kesehatan','Olahraga membantu menjaga kebugaran tubuh.'],
            ['Hasil Pertandingan Sepak Bola','Olahraga','Sepak bola mengajarkan kerja sama dan sportivitas.'],
            ['Manfaat Olahraga bagi Remaja','Olahraga','Olahraga membantu menjaga kebugaran remaja.'],
        ];

        foreach ($data as $i => $item) {
            $category = Category::where('name', $item[1])->firstOrFail();

            $post = new Post([
                'category_id' => $category->id,
                'title' => $item[0],
                'slug' => Str::slug($item[0]) . '-' . uniqid(),
                'excerpt' => $item[2],
                'body' => $item[2] . ' Informasi ini bermanfaat bagi masyarakat.',
                'is_featured' => $i < 3,
                'is_published' => true,
                'published_at' => now(),
            ]);

            $post->user_id = $user->id;
            $post->save();
        }

        echo "7 postingan berhasil ditambahkan.";
    }
}