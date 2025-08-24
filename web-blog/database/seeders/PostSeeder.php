<?php

namespace Database\Seeders;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Post::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            [
                'title' => 'Ragam Hidangan Nasi Khas Nusantara yang Wajib Dicoba!',
                'slug' => 'ragam-hidangan-nasi-khas-nusantara',
                'content' => '1. Nasi Liwet Asal dari Solo dan sekitarnya, nasi liwet terkenal karena dimasak dengan santan dan bumbu rempah yang harum. Ditambah suwiran ayam, telur rebus, dan teri goreng, nasi liwet jadi makanan yang cocok untuk makan rame-rame bareng keluarga. 2. Nasi Uduk Berasal dari Betawi, nasi uduk adalah salah satu olahan nasi paling populer di Indonesia. Dimasak dengan santan, daun pandan, serai, dan daun salam, rasanya gurih, lembut, dan wangi. 3. Nasi Ulam Nah, kalau nasi uduk terasa gurih karena santan, nasi ulam punya keunikan tersendiri dari campuran bumbu rempah, kelapa sangrai, dan aneka pelengkap seperti emping, telur rebus, sampai dendeng.',
                'author' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Kenali Ragam Masakan Khas Betawi yang Melegenda hingga Kini',
                'slug' => 'ragam-masakan-khas-betawi',
                'content' => 'Ciri Khas Makanan Khas Betawi 1. Perpaduan Budaya dalam Rasa Karena lahir dari akulturasi budaya, masakan Betawi sering menggabungkan bumbu dan teknik masak dari berbagai etnis. Misalnya, penggunaan santan kental khas Melayu, rempah seperti kapulaga dan kayu manis ala Arab, hingga saus kacang yang dipengaruhi masakan Tionghoa. 2. Bumbu Rempah yang Kuat Makanan Betawi terkenal dengan penggunaan bumbu yang cukup “medok”. Rempah-rempah seperti kemiri, lengkuas, serai, daun salam, hingga kunyit sering jadi andalan untuk bikin rasa lebih kaya. 3. Pakai Santan Kental Banyak masakan Betawi yang gurih karena santan kental, seperti soto Betawi dan sayur babanci. Santan ini biasanya diolah lama agar bumbunya meresap dan aromanya harum.',
                'author' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Resep dan Lauk Pendamping Nasi Kuning yang Gurih dan Pulen',
                'slug' => 'resep-dan-lauk-pendamping-nasi-kuning',
                'content' => 'Resep Nasi Kuning</strong></h2><p>Nah, supaya nasi kuning buatanmu tidak hanya cantik, tapi juga pulen dan gurih, berikut resep yang bisa kamu coba di rumah. 2 gelas beras (sekitar 400 gram, cuci bersih dan tiriskan) 400 ml santan encer (dari 1/4 butir kelapa atau santan instan yang diencerkan) 2 lembar daun salam 1 batang serai, digeprek atau dimemarkan agar aromanya keluar 1 ruas lengkuas (sekitar 3 cm), dimemarkan 1 sdt garam 1 sdt penyedap rasa (boleh pakai kaldu bubuk ayam/sapi sesuai selera) 1/2 sdt gula pasir (untuk menyeimbangkan rasa) <p>1 sdt kunyit bubuk atau 3 cm kunyit segar yang sudah dihaluskan Cara Membuat: Cuci beras hingga bersih, lalu tiriskan. Pastikan beras sudah tidak berair agar takarannya pas saat dimasak. Masukkan beras ke dalam rice cooker atau panci. Tuangkan santan encer. Tambahkan kunyit, daun salam, serai, dan lengkuas ke dalam panci Bumbui dengan garam, gula pasir, dan penyedap rasa Aduk semua bahan hingga tercampur rata agar bumbu dan santan meresap merata ke dalam beras Nyalakan rice cooker atau kukus beras hingga matang. Bila menggunakan rice cooker, aduk sesekali saat proses memasak berlangsung agar santan tidak menggumpal atau mengendap di bagian bawah. Setelah nasi matang, diamkan dulu sekitar 10 menit agar uap menghilang dan bumbu lebih meresap ke dalam nasi. Ini adalah kunci agar nasi tidak lembek dan hasilnya lebih pulen.',
                'author' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];
        foreach ($data as $value) {
            Post::insert([
                'title' => $value['title'],
                'slug' => $value['slug'],
                'content' => $value['content'],
                'author' => $value['author'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
