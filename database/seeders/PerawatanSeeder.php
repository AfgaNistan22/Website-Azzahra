<?php

namespace Database\Seeders;

use App\Models\KategoriPerawatan;
use App\Models\Perawatan;
use Illuminate\Database\Seeder;

class PerawatanSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriData = [
            'Tubuh'  => 'Perawatan tubuh dan relaksasi khusus muslimah.',
            'Wajah'  => 'Perawatan kecantikan dan kesehatan kulit wajah.',
            'Paket'  => 'Paket hemat kombinasi perawatan tubuh, wajah, dan rambut.',
            'Rambut' => 'Perawatan, penataan, dan pewarnaan rambut muslimah.',
        ];

        $kategoriIds = [];
        foreach ($kategoriData as $nama => $deskripsi) {
            $kat = KategoriPerawatan::updateOrCreate(
                ['nama' => $nama],
                ['deskripsi' => $deskripsi, 'status' => 'Aktif']
            );
            $kategoriIds[$nama] = $kat->id;
        }

        $items = [
            // ================= PAKET =================
            [
                'kategori'  => 'Paket',
                'nama'      => 'Paket Zahra',
                'harga'     => 450000,
                'durasi'    => 250,
                'deskripsi' => 'Paket perawatan menyeluruh dari ujung rambut hingga kaki meliputi Body Massage, Body Scrub, Body Mask, Perawatan Payudara, Rendam, Mandi Shower, Ratus V, Facial, dan Creambath.',
            ],
            [
                'kategori'  => 'Paket',
                'nama'      => 'Paket Aisyah',
                'harga'     => 300000,
                'durasi'    => 150,
                'deskripsi' => 'Paket relaksasi dan kecantikan lengkap meliputi Body Massage, Body Scrub, Facial, dan Creambath untuk menyegarkan tubuh dan wajah.',
            ],
            [
                'kategori'  => 'Paket',
                'nama'      => 'Paket Alya',
                'harga'     => 250000,
                'durasi'    => 120,
                'deskripsi' => 'Paket perawatan tubuh dan wajah yang meliputi Body Massage, Facial Totok, dan Creambath untuk membantu merelaksasi otot serta mencerahkan wajah.',
            ],
            [
                'kategori'  => 'Paket',
                'nama'      => 'Paket Aromatic',
                'harga'     => 100000,
                'durasi'    => 80,
                'deskripsi' => 'Paket perawatan ringan yang menenangkan meliputi Totok Wajah dan Creambath dengan aroma terapi yang menyegarkan.',
            ],

            // ================= WAJAH =================
            [
                'kategori'  => 'Wajah',
                'nama'      => 'Facial',
                'harga'     => 55000,
                'durasi'    => 60,
                'deskripsi' => 'Perawatan pembersihan wajah mendalam untuk mengangkat sel kulit mati, komedo, dan kotoran agar kulit tampak lebih bersih, sehat, dan segar.',
            ],
            [
                'kategori'  => 'Wajah',
                'nama'      => 'Facial Totok',
                'harga'     => 85000,
                'durasi'    => 60,
                'deskripsi' => 'Kombinasi perawatan facial pembersihan wajah dengan teknik pijat totok aura pada titik akupresur untuk melancarkan peredaran darah dan mengencangkan kulit.',
            ],
            [
                'kategori'  => 'Wajah',
                'nama'      => 'Totok Wajah',
                'harga'     => 55000,
                'durasi'    => 60,
                'deskripsi' => 'Terapi pijat pada titik-titik akupresur wajah untuk merelaksasi otot wajah, mengurangi ketegangan, dan membuat wajah tampak lebih cerah bercahaya.',
            ],

            // ================= TUBUH =================
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Body Massage',
                'harga'     => 125000,
                'durasi'    => 55,
                'deskripsi' => 'Pijat relaksasi seluruh tubuh dengan minyak aromaterapi untuk meredakan pegal, melancarkan sirkulasi darah, dan mengembalikan kebugaran.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Lulur',
                'harga'     => 70000,
                'durasi'    => 30,
                'deskripsi' => 'Perawatan eksfoliasi tubuh menggunakan scrub alami untuk mengangkat sel kulit mati sehingga kulit terasa lebih halus, lembut, dan cerah.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Perawatan Payudara',
                'harga'     => 55000,
                'durasi'    => 30,
                'deskripsi' => 'Perawatan khusus area payudara dengan teknik pijat lembut dan masker nutrisi untuk menjaga kekencangan serta kelembapan kulit.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Rendam',
                'harga'     => 40000,
                'durasi'    => 30,
                'deskripsi' => 'Terapi berendam dengan air hangat dan campuran rempah/aromaterapi untuk menenangkan tubuh, mengurangi stres, dan menyegarkan kulit.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Ratus V',
                'harga'     => 40000,
                'durasi'    => 30,
                'deskripsi' => 'Perawatan tradisional khusus muslimah menggunakan uap rempah alami untuk menjaga kebersihan, kesegaran, dan kesehatan area kewanitaan.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Hand Massage',
                'harga'     => 55000,
                'durasi'    => 30,
                'deskripsi' => 'Pijat relaksasi khusus area tangan dan lengan untuk meredakan ketegangan otot serta membuat kulit tangan terasa lebih lembut.',
            ],
            [
                'kategori'  => 'Tubuh',
                'nama'      => 'Foot Massage',
                'harga'     => 60000,
                'durasi'    => 30,
                'deskripsi' => 'Pijat refleksi dan relaksasi pada telapak hingga betis kaki untuk menghilangkan rasa lelah dan melancarkan peredaran darah.',
            ],

            // ================= RAMBUT =================
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Gunting',
                'harga'     => 25000,
                'durasi'    => 15,
                'deskripsi' => 'Layanan pemotongan dan perapian rambut sesuai bentuk wajah dan keinginan Anda oleh penata rambut profesional.',
            ],
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Gunting Cuci Kering',
                'harga'     => 30000,
                'durasi'    => 20,
                'deskripsi' => 'Paket potong rambut lengkap dengan pencucian rambut yang menyegarkan dan pengeringan rambut yang rapi.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Cuci Kering',
                'harga'         => 20000,
                'harga_sedang'  => 23000,
                'harga_panjang' => 25000,
                'durasi'        => 20,
                'deskripsi'     => 'Pencucian rambut menyeluruh dengan sampo dan kondisioner pilihan serta pengeringan. Variasi panjang: Rambut Sedang Rp 23.000, Rambut Panjang Rp 25.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Creambath',
                'harga'         => 55000,
                'harga_sedang'  => 60000,
                'harga_panjang' => 65000,
                'durasi'        => 45,
                'deskripsi'     => 'Perawatan rambut dengan krim nutrisi dan pijatan lembut di kulit kepala untuk melembutkan serta menyehatkan rambut. Rambut Sedang Rp 60.000, Rambut Panjang Rp 65.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Hair Spa',
                'harga'         => 60000,
                'harga_sedang'  => 65000,
                'harga_panjang' => 70000,
                'durasi'        => 45,
                'deskripsi'     => 'Perawatan intensif untuk memperbaiki rambut kering, rusak, atau kusam agar kembali berkilau dan mudah diatur. Rambut Sedang Rp 65.000, Rambut Panjang Rp 70.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Masker Rambut',
                'harga'         => 55000,
                'harga_sedang'  => 60000,
                'harga_panjang' => 65000,
                'durasi'        => 45,
                'deskripsi'     => 'Perawatan masker rambut bernutrisi tinggi untuk menguatkan akar rambut dan mengurangi kerontokan. Rambut Sedang Rp 60.000, Rambut Panjang Rp 65.000.',
            ],
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Cuci Catok + Vitamin',
                'harga'     => 45000,
                'durasi'    => 35,
                'deskripsi' => 'Layanan pencucian rambut dilanjutkan dengan penataan catok rapi serta aplikasi vitamin pelindung panas agar rambut tetap berkilau.',
            ],
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Catok Vitamin',
                'harga'     => 40000,
                'durasi'    => 25,
                'deskripsi' => 'Penataan rambut menggunakan catokan profesional disertai vitamin rambut agar hasil styling tahan lama dan tetap lembut.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Toning Hena',
                'harga'         => 100000,
                'harga_sedang'  => 110000,
                'harga_panjang' => 120000,
                'durasi'        => 60,
                'deskripsi'     => 'Pewarnaan dan pengkilapan rambut berbahan dasar hena alami yang ramah muslimah untuk hasil warna lembut berkilau. Rambut Sedang Rp 110.000, Rambut Panjang Rp 120.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Toning',
                'harga'         => 150000,
                'harga_sedang'  => 160000,
                'harga_panjang' => 170000,
                'durasi'        => 60,
                'deskripsi'     => 'Perawatan toning rambut untuk menyegarkan warna rambut, menetralkan warna kusam, dan menambah kilau alami. Rambut Sedang Rp 160.000, Rambut Panjang Rp 170.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Colouring',
                'harga'         => 200000,
                'harga_sedang'  => 225000,
                'harga_panjang' => 250000,
                'durasi'        => 90,
                'deskripsi'     => 'Layanan pewarnaan rambut profesional dengan pilihan warna menawan yang merata dan tahan lama. Rambut Sedang Rp 225.000, Rambut Panjang Rp 250.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Smoothing',
                'harga'         => 200000,
                'harga_sedang'  => 225000,
                'harga_panjang' => 250000,
                'durasi'        => 120,
                'deskripsi'     => 'Perawatan pelurusan rambut agar tampak lebih halus, lembut, jatuh alami, dan bebas kusut. Rambut Sedang Rp 225.000, Rambut Panjang Rp 250.000.',
            ],
            [
                'kategori'      => 'Rambut',
                'nama'          => 'Rebonding',
                'harga'         => 250000,
                'harga_sedang'  => 275000,
                'harga_panjang' => 300000,
                'durasi'        => 120,
                'deskripsi'     => 'Teknik pelurusan rambut permanen untuk hasil rambut lurus maksimal, rapi, dan mudah ditata. Rambut Sedang Rp 275.000, Rambut Panjang Rp 300.000.',
            ],
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Vitamin Rambut',
                'harga'     => 5000,
                'durasi'    => 5,
                'deskripsi' => 'Tambahan serum vitamin rambut untuk menutrisi batang rambut, menjaga kelembapan, dan melindungi dari panas alat styling.',
            ],
            [
                'kategori'  => 'Rambut',
                'nama'      => 'Hair Tonic',
                'harga'     => 5000,
                'durasi'    => 5,
                'deskripsi' => 'Aplikasi tonik penyegar kulit kepala untuk membantu menguatkan akar rambut dan mengurangi kerontokan.',
            ],
        ];

        foreach ($items as $item) {
            Perawatan::updateOrCreate(
                [
                    'nama'        => $item['nama'],
                    'kategori_id' => $kategoriIds[$item['kategori']],
                ],
                [
                    'harga'         => $item['harga'],
                    'harga_sedang'  => $item['harga_sedang'] ?? null,
                    'harga_panjang' => $item['harga_panjang'] ?? null,
                    'durasi'        => $item['durasi'],
                    'deskripsi'     => $item['deskripsi'],
                ]
            );
        }
    }
}
