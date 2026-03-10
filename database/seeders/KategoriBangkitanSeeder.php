<?php

namespace Database\Seeders;

use App\Models\KategoriBangkitan;
use Illuminate\Database\Seeder;

class KategoriBangkitanSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // BANGKITAN RENDAH
        // ============================================
        $rendah = KategoriBangkitan::firstOrCreate(
            ['nama' => 'Bangkitan Rendah', 'level' => 'bangkitan'],
            ['parent_id' => null, 'sort_order' => 1, 'keterangan' => 'Tidak wajib Andalalin']
        );

        // --- Perkantoran ---
        $perkantoran = $this->createChild($rendah, 'kategori', 'Perkantoran', 1);

        $kantorPemerintah = $this->createChild($perkantoran, 'sub_kategori_1', 'Kantor Pemerintah', 1);
        $kk1 = $this->createChild($kantorPemerintah, 'sub_kategori_2', 'Kantor Kelurahan/Desa', 1);
        $this->createChild($kk1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $kk2 = $this->createChild($kantorPemerintah, 'sub_kategori_2', 'Kantor Kecamatan', 2);
        $this->createChild($kk2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $kk3 = $this->createChild($kantorPemerintah, 'sub_kategori_2', 'Kantor Dinas/Badan', 3);
        $this->createChild($kk3, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        $kantorSwasta = $this->createChild($perkantoran, 'sub_kategori_1', 'Kantor Swasta', 2);
        $ks1 = $this->createChild($kantorSwasta, 'sub_kategori_2', 'Kantor Cabang Bank', 1);
        $this->createChild($ks1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ks2 = $this->createChild($kantorSwasta, 'sub_kategori_2', 'Kantor Perusahaan Kecil', 2);
        $this->createChild($ks2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ks3 = $this->createChild($kantorSwasta, 'sub_kategori_2', 'Kantor Notaris/PPAT', 3);
        $this->createChild($ks3, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        // --- Perdagangan ---
        $perdagangan = $this->createChild($rendah, 'kategori', 'Perdagangan', 2);

        $tokoRuko = $this->createChild($perdagangan, 'sub_kategori_1', 'Toko / Ruko', 1);
        $tr1 = $this->createChild($tokoRuko, 'sub_kategori_2', 'Minimarket', 1);
        $this->createChild($tr1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $tr2 = $this->createChild($tokoRuko, 'sub_kategori_2', 'Ruko', 2);
        $this->createChild($tr2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $tr3 = $this->createChild($tokoRuko, 'sub_kategori_2', 'Toko Kelontong', 3);
        $this->createChild($tr3, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        $warungKios = $this->createChild($perdagangan, 'sub_kategori_1', 'Warung / Kios', 2);
        $wk1 = $this->createChild($warungKios, 'sub_kategori_2', 'Warung Makan', 1);
        $this->createChild($wk1, 'kapasitas_jenis', 'Jumlah Kursi', 1);
        $wk2 = $this->createChild($warungKios, 'sub_kategori_2', 'Kios Pasar', 2);
        $this->createChild($wk2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        $restoran = $this->createChild($perdagangan, 'sub_kategori_1', 'Restoran / Rumah Makan', 3);
        $rm1 = $this->createChild($restoran, 'sub_kategori_2', 'Rumah Makan Kecil', 1);
        $this->createChild($rm1, 'kapasitas_jenis', 'Jumlah Kursi', 1);
        $rm2 = $this->createChild($restoran, 'sub_kategori_2', 'Cafe / Kedai Kopi', 2);
        $this->createChild($rm2, 'kapasitas_jenis', 'Jumlah Kursi', 1);

        // --- Pendidikan ---
        $pendidikan = $this->createChild($rendah, 'kategori', 'Pendidikan', 3);

        $tkPaud = $this->createChild($pendidikan, 'sub_kategori_1', 'TK / PAUD', 1);
        $tp1 = $this->createChild($tkPaud, 'sub_kategori_2', 'TK Negeri', 1);
        $this->createChild($tp1, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $tp2 = $this->createChild($tkPaud, 'sub_kategori_2', 'TK Swasta', 2);
        $this->createChild($tp2, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $tp3 = $this->createChild($tkPaud, 'sub_kategori_2', 'PAUD', 3);
        $this->createChild($tp3, 'kapasitas_jenis', 'Jumlah Siswa', 1);

        $sdMi = $this->createChild($pendidikan, 'sub_kategori_1', 'SD / MI', 2);
        $sd1 = $this->createChild($sdMi, 'sub_kategori_2', 'SD Negeri', 1);
        $this->createChild($sd1, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $sd2 = $this->createChild($sdMi, 'sub_kategori_2', 'SD Swasta', 2);
        $this->createChild($sd2, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $sd3 = $this->createChild($sdMi, 'sub_kategori_2', 'MI', 3);
        $this->createChild($sd3, 'kapasitas_jenis', 'Jumlah Siswa', 1);

        $smpMts = $this->createChild($pendidikan, 'sub_kategori_1', 'SMP / MTs', 3);
        $smp1 = $this->createChild($smpMts, 'sub_kategori_2', 'SMP Negeri', 1);
        $this->createChild($smp1, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $smp2 = $this->createChild($smpMts, 'sub_kategori_2', 'SMP Swasta', 2);
        $this->createChild($smp2, 'kapasitas_jenis', 'Jumlah Siswa', 1);

        $smaSmk = $this->createChild($pendidikan, 'sub_kategori_1', 'SMA / SMK / MA', 4);
        $sma1 = $this->createChild($smaSmk, 'sub_kategori_2', 'SMA Negeri', 1);
        $this->createChild($sma1, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $sma2 = $this->createChild($smaSmk, 'sub_kategori_2', 'SMK Negeri', 2);
        $this->createChild($sma2, 'kapasitas_jenis', 'Jumlah Siswa', 1);
        $sma3 = $this->createChild($smaSmk, 'sub_kategori_2', 'SMA/SMK Swasta', 3);
        $this->createChild($sma3, 'kapasitas_jenis', 'Jumlah Siswa', 1);

        // --- Kesehatan ---
        $kesehatan = $this->createChild($rendah, 'kategori', 'Kesehatan', 4);

        $klinik = $this->createChild($kesehatan, 'sub_kategori_1', 'Klinik / Puskesmas', 1);
        $kl1 = $this->createChild($klinik, 'sub_kategori_2', 'Puskesmas', 1);
        $this->createChild($kl1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $kl2 = $this->createChild($klinik, 'sub_kategori_2', 'Klinik Pratama', 2);
        $this->createChild($kl2, 'kapasitas_jenis', 'Jumlah Tempat Tidur', 1);
        $kl3 = $this->createChild($klinik, 'sub_kategori_2', 'Klinik Gigi', 3);
        $this->createChild($kl3, 'kapasitas_jenis', 'Jumlah Kursi Periksa', 1);

        $apotek = $this->createChild($kesehatan, 'sub_kategori_1', 'Apotek', 2);
        $ap1 = $this->createChild($apotek, 'sub_kategori_2', 'Apotek Mandiri', 1);
        $this->createChild($ap1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ap2 = $this->createChild($apotek, 'sub_kategori_2', 'Apotek Jaringan', 2);
        $this->createChild($ap2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        $labKes = $this->createChild($kesehatan, 'sub_kategori_1', 'Laboratorium Kesehatan', 3);
        $lb1 = $this->createChild($labKes, 'sub_kategori_2', 'Lab Klinik', 1);
        $this->createChild($lb1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        // --- Permukiman ---
        $permukiman = $this->createChild($rendah, 'kategori', 'Permukiman', 5);

        $perumahan = $this->createChild($permukiman, 'sub_kategori_1', 'Perumahan', 1);
        $pr1 = $this->createChild($perumahan, 'sub_kategori_2', 'Perumahan Subsidi', 1);
        $this->createChild($pr1, 'kapasitas_jenis', 'Jumlah Unit', 1);
        $pr2 = $this->createChild($perumahan, 'sub_kategori_2', 'Perumahan Non-Subsidi', 2);
        $this->createChild($pr2, 'kapasitas_jenis', 'Jumlah Unit', 1);
        $pr3 = $this->createChild($perumahan, 'sub_kategori_2', 'Perumahan Cluster', 3);
        $this->createChild($pr3, 'kapasitas_jenis', 'Jumlah Unit', 1);

        $kos = $this->createChild($permukiman, 'sub_kategori_1', 'Rumah Kos', 2);
        $ko1 = $this->createChild($kos, 'sub_kategori_2', 'Kos < 20 Kamar', 1);
        $this->createChild($ko1, 'kapasitas_jenis', 'Jumlah Kamar', 1);
        $ko2 = $this->createChild($kos, 'sub_kategori_2', 'Kos 20-50 Kamar', 2);
        $this->createChild($ko2, 'kapasitas_jenis', 'Jumlah Kamar', 1);

        // --- Industri ---
        $industri = $this->createChild($rendah, 'kategori', 'Industri', 6);

        $industriKecil = $this->createChild($industri, 'sub_kategori_1', 'Industri Kecil', 1);
        $ik1 = $this->createChild($industriKecil, 'sub_kategori_2', 'Bengkel', 1);
        $this->createChild($ik1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ik2 = $this->createChild($industriKecil, 'sub_kategori_2', 'Home Industry', 2);
        $this->createChild($ik2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        $gudang = $this->createChild($industri, 'sub_kategori_1', 'Pergudangan', 2);
        $gd1 = $this->createChild($gudang, 'sub_kategori_2', 'Gudang Kecil', 1);
        $this->createChild($gd1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        // --- Ibadah ---
        $ibadah = $this->createChild($rendah, 'kategori', 'Tempat Ibadah', 7);

        $masjid = $this->createChild($ibadah, 'sub_kategori_1', 'Masjid / Musholla', 1);
        $ms1 = $this->createChild($masjid, 'sub_kategori_2', 'Musholla', 1);
        $this->createChild($ms1, 'kapasitas_jenis', 'Jumlah Jamaah', 1);
        $ms2 = $this->createChild($masjid, 'sub_kategori_2', 'Masjid Kecil', 2);
        $this->createChild($ms2, 'kapasitas_jenis', 'Jumlah Jamaah', 1);

        $gereja = $this->createChild($ibadah, 'sub_kategori_1', 'Gereja', 2);
        $gr1 = $this->createChild($gereja, 'sub_kategori_2', 'Gereja Kecil', 1);
        $this->createChild($gr1, 'kapasitas_jenis', 'Jumlah Jemaat', 1);

        // ============================================
        // BANGKITAN SEDANG
        // ============================================
        $sedang = KategoriBangkitan::firstOrCreate(
            ['nama' => 'Bangkitan Sedang', 'level' => 'bangkitan'],
            ['parent_id' => null, 'sort_order' => 2, 'keterangan' => 'Wajib Andalalin']
        );

        // --- Perkantoran Sedang ---
        $perkantoranS = $this->createChild($sedang, 'kategori', 'Perkantoran', 1);
        $kpS = $this->createChild($perkantoranS, 'sub_kategori_1', 'Kantor Pemerintah', 1);
        $kpS1 = $this->createChild($kpS, 'sub_kategori_2', 'Kantor Kabupaten/Kota', 1);
        $this->createChild($kpS1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $kpS2 = $this->createChild($kpS, 'sub_kategori_2', 'Kantor Provinsi', 2);
        $this->createChild($kpS2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ksS = $this->createChild($perkantoranS, 'sub_kategori_1', 'Kantor Swasta', 2);
        $ksS1 = $this->createChild($ksS, 'sub_kategori_2', 'Kantor Pusat Perusahaan', 1);
        $this->createChild($ksS1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ksS2 = $this->createChild($ksS, 'sub_kategori_2', 'Gedung Perkantoran Sewa', 2);
        $this->createChild($ksS2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);

        // --- Perdagangan Sedang ---
        $perdaganganS = $this->createChild($sedang, 'kategori', 'Perdagangan', 2);
        $ptS = $this->createChild($perdaganganS, 'sub_kategori_1', 'Pusat Perbelanjaan', 1);
        $ptS1 = $this->createChild($ptS, 'sub_kategori_2', 'Supermarket', 1);
        $this->createChild($ptS1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $ptS2 = $this->createChild($ptS, 'sub_kategori_2', 'Pasar Modern', 2);
        $this->createChild($ptS2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $htS = $this->createChild($perdaganganS, 'sub_kategori_1', 'Hotel / Penginapan', 2);
        $htS1 = $this->createChild($htS, 'sub_kategori_2', 'Hotel Melati', 1);
        $this->createChild($htS1, 'kapasitas_jenis', 'Jumlah Kamar', 1);
        $htS2 = $this->createChild($htS, 'sub_kategori_2', 'Hotel Bintang 1-2', 2);
        $this->createChild($htS2, 'kapasitas_jenis', 'Jumlah Kamar', 1);

        // --- Pendidikan Sedang ---
        $pendidikanS = $this->createChild($sedang, 'kategori', 'Pendidikan', 3);
        $ptgS = $this->createChild($pendidikanS, 'sub_kategori_1', 'Perguruan Tinggi', 1);
        $ptgS1 = $this->createChild($ptgS, 'sub_kategori_2', 'Universitas Swasta', 1);
        $this->createChild($ptgS1, 'kapasitas_jenis', 'Jumlah Mahasiswa', 1);
        $ptgS2 = $this->createChild($ptgS, 'sub_kategori_2', 'Politeknik', 2);
        $this->createChild($ptgS2, 'kapasitas_jenis', 'Jumlah Mahasiswa', 1);
        $ptgS3 = $this->createChild($ptgS, 'sub_kategori_2', 'Akademi', 3);
        $this->createChild($ptgS3, 'kapasitas_jenis', 'Jumlah Mahasiswa', 1);

        // --- Kesehatan Sedang ---
        $kesehatanS = $this->createChild($sedang, 'kategori', 'Kesehatan', 4);
        $rsS = $this->createChild($kesehatanS, 'sub_kategori_1', 'Rumah Sakit', 1);
        $rsS1 = $this->createChild($rsS, 'sub_kategori_2', 'RS Tipe D', 1);
        $this->createChild($rsS1, 'kapasitas_jenis', 'Jumlah Tempat Tidur', 1);
        $rsS2 = $this->createChild($rsS, 'sub_kategori_2', 'RS Tipe C', 2);
        $this->createChild($rsS2, 'kapasitas_jenis', 'Jumlah Tempat Tidur', 1);

        // --- Permukiman Sedang ---
        $permukimanS = $this->createChild($sedang, 'kategori', 'Permukiman', 5);
        $prS = $this->createChild($permukimanS, 'sub_kategori_1', 'Perumahan Menengah', 1);
        $prS1 = $this->createChild($prS, 'sub_kategori_2', 'Perumahan 50-200 Unit', 1);
        $this->createChild($prS1, 'kapasitas_jenis', 'Jumlah Unit', 1);
        $apS = $this->createChild($permukimanS, 'sub_kategori_1', 'Apartemen', 2);
        $apS1 = $this->createChild($apS, 'sub_kategori_2', 'Apartemen Kecil', 1);
        $this->createChild($apS1, 'kapasitas_jenis', 'Jumlah Unit', 1);

        // --- Fasilitas Umum Sedang ---
        $fasumS = $this->createChild($sedang, 'kategori', 'Fasilitas Umum', 6);
        $olS = $this->createChild($fasumS, 'sub_kategori_1', 'Fasilitas Olahraga', 1);
        $olS1 = $this->createChild($olS, 'sub_kategori_2', 'Lapangan Olahraga', 1);
        $this->createChild($olS1, 'kapasitas_jenis', 'Luas Lahan (m²)', 1);
        $olS2 = $this->createChild($olS, 'sub_kategori_2', 'Gedung Olahraga', 2);
        $this->createChild($olS2, 'kapasitas_jenis', 'Jumlah Penonton', 1);

        // ============================================
        // BANGKITAN TINGGI
        // ============================================
        $tinggi = KategoriBangkitan::firstOrCreate(
            ['nama' => 'Bangkitan Tinggi', 'level' => 'bangkitan'],
            ['parent_id' => null, 'sort_order' => 3, 'keterangan' => 'Wajib Andalalin & EIA']
        );

        // --- Perdagangan Tinggi ---
        $perdaganganT = $this->createChild($tinggi, 'kategori', 'Perdagangan', 1);
        $mallT = $this->createChild($perdaganganT, 'sub_kategori_1', 'Mall / Pusat Perbelanjaan', 1);
        $mallT1 = $this->createChild($mallT, 'sub_kategori_2', 'Mall Regional', 1);
        $this->createChild($mallT1, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $mallT2 = $this->createChild($mallT, 'sub_kategori_2', 'Hypermarket', 2);
        $this->createChild($mallT2, 'kapasitas_jenis', 'Luas Lantai (m²)', 1);
        $htT = $this->createChild($perdaganganT, 'sub_kategori_1', 'Hotel Besar', 2);
        $htT1 = $this->createChild($htT, 'sub_kategori_2', 'Hotel Bintang 3-4', 1);
        $this->createChild($htT1, 'kapasitas_jenis', 'Jumlah Kamar', 1);
        $htT2 = $this->createChild($htT, 'sub_kategori_2', 'Hotel Bintang 5', 2);
        $this->createChild($htT2, 'kapasitas_jenis', 'Jumlah Kamar', 1);

        // --- Pendidikan Tinggi ---
        $pendidikanT = $this->createChild($tinggi, 'kategori', 'Pendidikan', 2);
        $uniT = $this->createChild($pendidikanT, 'sub_kategori_1', 'Universitas Besar', 1);
        $uniT1 = $this->createChild($uniT, 'sub_kategori_2', 'Universitas Negeri', 1);
        $this->createChild($uniT1, 'kapasitas_jenis', 'Jumlah Mahasiswa', 1);

        // --- Kesehatan Tinggi ---
        $kesehatanT = $this->createChild($tinggi, 'kategori', 'Kesehatan', 3);
        $rsT = $this->createChild($kesehatanT, 'sub_kategori_1', 'Rumah Sakit Besar', 1);
        $rsT1 = $this->createChild($rsT, 'sub_kategori_2', 'RS Tipe B', 1);
        $this->createChild($rsT1, 'kapasitas_jenis', 'Jumlah Tempat Tidur', 1);
        $rsT2 = $this->createChild($rsT, 'sub_kategori_2', 'RS Tipe A', 2);
        $this->createChild($rsT2, 'kapasitas_jenis', 'Jumlah Tempat Tidur', 1);

        // --- Permukiman Tinggi ---
        $permukimanT = $this->createChild($tinggi, 'kategori', 'Permukiman', 4);
        $prT = $this->createChild($permukimanT, 'sub_kategori_1', 'Perumahan Besar', 1);
        $prT1 = $this->createChild($prT, 'sub_kategori_2', 'Perumahan > 200 Unit', 1);
        $this->createChild($prT1, 'kapasitas_jenis', 'Jumlah Unit', 1);
        $apT = $this->createChild($permukimanT, 'sub_kategori_1', 'Apartemen / Kondominium', 2);
        $apT1 = $this->createChild($apT, 'sub_kategori_2', 'Apartemen Besar', 1);
        $this->createChild($apT1, 'kapasitas_jenis', 'Jumlah Unit', 1);

        // --- Transportasi Tinggi ---
        $transportasiT = $this->createChild($tinggi, 'kategori', 'Transportasi', 5);
        $termT = $this->createChild($transportasiT, 'sub_kategori_1', 'Terminal / Stasiun', 1);
        $termT1 = $this->createChild($termT, 'sub_kategori_2', 'Terminal Tipe A', 1);
        $this->createChild($termT1, 'kapasitas_jenis', 'Luas Lahan (m²)', 1);
        $termT2 = $this->createChild($termT, 'sub_kategori_2', 'Pelabuhan', 2);
        $this->createChild($termT2, 'kapasitas_jenis', 'Luas Lahan (m²)', 1);
        $termT3 = $this->createChild($termT, 'sub_kategori_2', 'Bandara', 3);
        $this->createChild($termT3, 'kapasitas_jenis', 'Luas Lahan (m²)', 1);

        // --- Industri Tinggi ---
        $industriT = $this->createChild($tinggi, 'kategori', 'Industri', 6);
        $indT = $this->createChild($industriT, 'sub_kategori_1', 'Kawasan Industri', 1);
        $indT1 = $this->createChild($indT, 'sub_kategori_2', 'Kawasan Industri Besar', 1);
        $this->createChild($indT1, 'kapasitas_jenis', 'Luas Lahan (m²)', 1);
        $pabT = $this->createChild($industriT, 'sub_kategori_1', 'Pabrik', 2);
        $pabT1 = $this->createChild($pabT, 'sub_kategori_2', 'Pabrik Besar', 1);
        $this->createChild($pabT1, 'kapasitas_jenis', 'Jumlah Karyawan', 1);
    }

    private function createChild(KategoriBangkitan $parent, string $level, string $nama, int $sortOrder, ?string $keterangan = null): KategoriBangkitan
    {
        return KategoriBangkitan::firstOrCreate(
            ['parent_id' => $parent->id, 'nama' => $nama, 'level' => $level],
            ['sort_order' => $sortOrder, 'keterangan' => $keterangan]
        );
    }
}
