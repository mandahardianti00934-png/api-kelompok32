<?php

namespace Database\Seeders;

use App\Models\AutopsyLog;
use App\Models\Category;
use App\Models\ForensicCase;
use App\Support\Base64ImageHelper;
use Illuminate\Database\Seeder;

class ForensicCaseSeeder extends Seeder
{
    public function run(): void
    {
        $catReguler = Category::firstOrCreate(
            ['category_name' => 'Forensik Termal Reguler'],
            ['description' => 'Kasus estimasi Post-Mortem Interval berbasis pendinginan algor mortis di ruang tertutup maupun terbuka.']
        );

        $catAsfiksia = Category::firstOrCreate(
            ['category_name' => 'Asfiksia & Tenggelam'],
            ['description' => 'Kasus asfiksia mekanik, tenggelam air tawar, dan tenggelam air laut dengan koreksi media air.']
        );

        $catToksikologi = Category::firstOrCreate(
            ['category_name' => 'Toksikologi Forensik'],
            ['description' => 'Kasus keracunan zat kimia akut seperti intoksikasi metanol dengan tanda klinis sianosis dan midriasis.']
        );

        $defaultLogoBase64 = Base64ImageHelper::encodeLocalPath(
            public_path('pmi/assets/logo-team-autopsy.png')
        );

        $caseImage = static function (string $filename) use ($defaultLogoBase64): ?string {
            return Base64ImageHelper::encodeLocalPath(
                public_path('pmi/assets/cases/' . $filename)
            ) ?? $defaultLogoBase64;
        };

        $cases = [
            [
                'case_code'         => 'CS-01',
                'title'             => 'Kamar Mandi (AC 20°C)',
                'id_category'       => $catReguler->id_category,
                'ambient_temp'      => 20.0,
                'body_weight'       => 68.0,
                'rectal_temp'       => 31.5,
                'correction_factor' => 1.0,
                'true_pmi_hours'    => 5.5,
                'cause_of_death'    => 'Hipotermia / Serangan Jantung di Ruang Dingin',
                'scenario_desc'     => 'Korban ditemukan telentang di lantai kamar mandi apartemen ber-AC. Suhu ruangan 20°C, pakaian tipis kering, berat badan 68 kg.',
                'forensic_note'     => 'Penurunan suhu tubuh di ruangan ber-AC 20°C dengan pakaian tipis memiliki Faktor Koreksi 1.0. Lebam yang masih memudar mengonfirmasi PMI di bawah 8 jam.',
                'image_base64'      => $caseImage('cs-01.jpg'),
            ],
            [
                'case_code'         => 'CS-02',
                'title'             => 'Gudang Pabrik (33°C)',
                'id_category'       => $catReguler->id_category,
                'ambient_temp'      => 33.0,
                'body_weight'       => 55.0,
                'rectal_temp'       => 34.5,
                'correction_factor' => 1.3,
                'true_pmi_hours'    => 11.0,
                'cause_of_death'    => 'Kematian di Ruang Panas Tertutup',
                'scenario_desc'     => 'Korban ditemukan telungkup di gudang pabrik tertutup bersuhu 33°C, memakai jaket tebal, berat badan 55 kg.',
                'forensic_note'     => 'Suhu ruangan tinggi (33°C) dan jaket tebal (CF 1.3) menahan pelepasan panas sehingga suhu rektal masih 34.5°C meski sudah meninggal 11 jam.',
                'image_base64'      => $caseImage('cs-02.jpg'),
            ],
            [
                'case_code'         => 'CS-03',
                'title'             => 'Kebun Terbuka (24°C)',
                'id_category'       => $catReguler->id_category,
                'ambient_temp'      => 24.0,
                'body_weight'       => 75.0,
                'rectal_temp'       => 25.5,
                'correction_factor' => 1.1,
                'true_pmi_hours'    => 24.0,
                'cause_of_death'    => 'Kematian Lanjut Area Terbuka (>18-24 Jam)',
                'scenario_desc'     => 'Korban ditemukan di semak kebun terbuka bersuhu 24°C, memakai kemeja normal, berat badan 75 kg.',
                'forensic_note'     => 'Suhu tubuh hampir ekuilibrium dengan suhu kebun (25.5°C vs 24°C) disertai marbling vena hijau nyata di abdomen.',
                'image_base64'      => $caseImage('cs-03.jpg'),
            ],
            [
                'case_code'         => 'CS-04',
                'title'             => 'Tenggelam Air Tawar (22°C)',
                'id_category'       => $catAsfiksia->id_category,
                'ambient_temp'      => 22.0,
                'body_weight'       => 65.0,
                'rectal_temp'       => 26.0,
                'correction_factor' => 0.5,
                'true_pmi_hours'    => 5.5,
                'cause_of_death'    => 'Tenggelam Air Tawar (Hemodilusi)',
                'scenario_desc'     => 'Korban ditemukan mengambang di tepi danau air tawar bersuhu 22°C, pakaian basah kuyup, berat badan 65 kg.',
                'forensic_note'     => 'Air menghantarkan panas tubuh 2x lebih cepat (CF 0.5). Busa putih halus pada hidung dan mulut khas asfiksia tenggelam air tawar.',
                'image_base64'      => $caseImage('cs-04.jpg'),
            ],
            [
                'case_code'         => 'CS-05',
                'title'             => 'Tenggelam Air Laut (26°C)',
                'id_category'       => $catAsfiksia->id_category,
                'ambient_temp'      => 26.0,
                'body_weight'       => 70.0,
                'rectal_temp'       => 28.5,
                'correction_factor' => 0.5,
                'true_pmi_hours'    => 6.5,
                'cause_of_death'    => 'Tenggelam Air Laut (Edema Hipertonik)',
                'scenario_desc'     => 'Korban ditemukan terdampar di dermaga pesisir bersuhu air 26°C, pakaian basah air asin, berat badan 70 kg.',
                'forensic_note'     => 'Salinitas air laut hipertonik memicu edema paru akut masif dan menghasilkan busa kasar kemerahan.',
                'image_base64'      => $caseImage('cs-05.jpg'),
            ],
            [
                'case_code'         => 'CS-06',
                'title'             => 'Gantung Diri (18°C)',
                'id_category'       => $catAsfiksia->id_category,
                'ambient_temp'      => 18.0,
                'body_weight'       => 60.0,
                'rectal_temp'       => 29.5,
                'correction_factor' => 1.0,
                'true_pmi_hours'    => 7.0,
                'cause_of_death'    => 'Asfiksia Mekanik (Gantung Diri)',
                'scenario_desc'     => 'Korban ditemukan tergantung pada palang ventilasi kamar kos ber-AC bersuhu 18°C, kaos tipis, berat badan 60 kg.',
                'forensic_note'     => 'Posisi tergantung vertikal memaksa darah turun ke tungkai bawah disertai jejas jerat berbentuk V pada leher.',
                'image_base64'      => $caseImage('cs-06.jpg'),
            ],
            [
                'case_code'         => 'CS-07',
                'title'             => 'Keracunan Metanol (24°C)',
                'id_category'       => $catToksikologi->id_category,
                'ambient_temp'      => 24.0,
                'body_weight'       => 72.0,
                'rectal_temp'       => 33.2,
                'correction_factor' => 1.0,
                'true_pmi_hours'    => 4.0,
                'cause_of_death'    => 'Intoksikasi Metanol Akut',
                'scenario_desc'     => 'Korban ditemukan di sofa ruangan bersuhu 24°C bersama botol minuman keras oplosan, kemeja normal, berat badan 72 kg.',
                'forensic_note'     => 'Metabolit asam format dari metanol memicu asidosis metabolik dengan sianosis bibir gelap dan pupil midriasis.',
                'image_base64'      => $caseImage('cs-07.jpg'),
            ],
        ];

        $seededCases = [];
        foreach ($cases as $item) {
            $seededCases[$item['case_code']] = ForensicCase::updateOrCreate(
                ['case_code' => $item['case_code']],
                $item
            );
        }

        if (AutopsyLog::count() === 0 && isset($seededCases['CS-01'], $seededCases['CS-04'], $seededCases['CS-06'])) {
            AutopsyLog::create([
                'forensic_case_id' => $seededCases['CS-01']->id,
                'room_code'        => 'PMI-GLOBAL',
                'slot'             => 'PELVIS',
                'source'           => 'Unity AR',
                'finding_summary'  => 'Suhu rektal terukur 31.5°C menggunakan probe AR termometer digital.',
                'measured_temp'    => 31.5,
                'estimated_pmi'    => 5.5,
                'accuracy_score'   => 100,
                'evidence_base64'  => $seededCases['CS-01']->image_base64,
            ]);

            AutopsyLog::create([
                'forensic_case_id' => $seededCases['CS-04']->id,
                'room_code'        => 'PMI-GLOBAL',
                'slot'             => 'KEPALA',
                'source'           => 'Mobile Web',
                'finding_summary'  => 'Inspeksi AR Cranium menemukan busa putih halus pada rongga mulut dan hidung.',
                'measured_temp'    => 26.0,
                'estimated_pmi'    => 5.5,
                'accuracy_score'   => 95,
                'evidence_base64'  => $seededCases['CS-04']->image_base64,
            ]);

            AutopsyLog::create([
                'forensic_case_id' => $seededCases['CS-06']->id,
                'room_code'        => 'PMI-GLOBAL',
                'slot'             => 'VERIFIKASI',
                'source'           => 'Web Dashboard',
                'finding_summary'  => 'Verifikasi otopsi: Jejas jerat bentuk V & lebam di ujung tungkai, estimasi PMI 7.0 jam.',
                'measured_temp'    => 29.5,
                'estimated_pmi'    => 7.0,
                'accuracy_score'   => 100,
                'evidence_base64'  => $seededCases['CS-06']->image_base64,
            ]);
        } else {
            AutopsyLog::with('forensicCase')->get()->each(function (AutopsyLog $log) use ($defaultLogoBase64) {
                if ($log->forensicCase && ($log->evidence_base64 === null || $log->evidence_base64 === $defaultLogoBase64)) {
                    $log->update(['evidence_base64' => $log->forensicCase->image_base64]);
                }
            });
        }
    }
}
