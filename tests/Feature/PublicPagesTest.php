<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\DokumenPublik;
use App\Models\Wilayah;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('Kelurahan Konda');
        $response->assertSee('Harmoni Warga');
        $response->assertSee('galeri-coverflow');
        $response->assertSee('documentation-highlight-banner');
        $response->assertSee('/images/editorial/');
        $response->assertDontSee('bg-[#FFF8E7]');
        $response->assertDontSee('sapa-konda-root');
        $response->assertDontSee('340 KK');
    }

    public function test_peta_page_renders_successfully(): void
    {
        $response = $this->get(route('peta.index'));

        $response->assertStatus(200);
        $response->assertSee('Peta Fasilitas');
    }

    public function test_layanan_page_renders_successfully(): void
    {
        $response = $this->get(route('layanan.index'));

        $response->assertStatus(200);
        $response->assertSee('Layanan Administrasi');
    }

    public function test_umkm_page_renders_successfully(): void
    {
        $response = $this->get(route('umkm.index'));

        $response->assertStatus(200);
        $response->assertSee('Direktori UMKM');
    }

    public function test_berita_index_and_detail_renders_successfully(): void
    {
        $response = $this->get(route('berita.index'));
        $response->assertStatus(200);
        $response->assertSee('berita-featured-lead');
        $response->assertSee('berita-editorial-grid');
        $response->assertDontSee('bg-[#FFF8E7]');

        $berita = Berita::first();
        if ($berita) {
            $showResponse = $this->get(route('berita.show', $berita->slug));
            $showResponse->assertStatus(200);
            $showResponse->assertSee($berita->judul);
            $showResponse->assertSee('berita-article-hero');

            $searchResponse = $this->get(route('berita.index', ['q' => substr($berita->judul, 0, 5)]));
            $searchResponse->assertStatus(200);
        }
    }

    public function test_pengaduan_can_be_submitted_and_tracked(): void
    {
        $konda = Wilayah::where('kode', '74.05.07.1001')->first();

        $response = $this->post(route('pengaduan.store'), [
            'wilayah_id' => $konda->id,
            'nama_pelapor' => 'Warga Pengadu',
            'telepon_pelapor' => '081299988877',
            'kategori' => 'Infrastruktur',
            'judul' => 'Lampu PJU Padam di RW 01',
            'isi' => 'Lampu jalan penerangan utama di lorong 2 padam sejak dua hari lalu.',
            'lokasi' => 'RW 01 RT 02',
        ]);

        $response->assertRedirect(route('pengaduan.index'));
        $this->assertDatabaseHas('pengaduan', [
            'nama_pelapor' => 'Warga Pengadu',
            'judul' => 'Lampu PJU Padam di RW 01',
        ]);
    }

    public function test_citizen_can_submit_complaint_with_coordinates(): void
    {
        $response = $this->post(route('pengaduan.store'), [
            'nama_pelapor' => 'Budi Warga Konda',
            'telepon_pelapor' => '08114051938',
            'kategori' => 'Infrastruktur',
            'lokasi' => 'Jl. Poros Kendari–Konda RW 02',
            'lat' => -4.124444,
            'lng' => 122.440278,
            'judul' => 'Lampu PJU Padam',
            'isi' => 'Lampu jalan mati sejak kemarin malam dan gelap gulita.',
        ]);

        $response->assertRedirect(route('pengaduan.index'));
        $this->assertDatabaseHas('pengaduan', [
            'nama_pelapor' => 'Budi Warga Konda',
            'lat' => -4.124444,
            'lng' => 122.440278,
        ]);
    }

    public function test_citizen_can_register_umkm(): void
    {
        $response = $this->post(route('umkm.store'), [
            'nama_usaha' => 'Warung Nasi Barokah',
            'nama_pemilik' => 'Bu Barokah',
            'kategori' => 'Kuliner',
            'alamat' => 'Jl. Konda Raya Lorong 2 RW 01',
            'kontak_wa' => '081299887766',
            'deskripsi' => 'Nasi kuning dan kuliner khas Sulawesi Tenggara gurih.',
        ]);

        $response->assertRedirect(route('umkm.index'));
        $this->assertDatabaseHas('umkm', [
            'nama_usaha' => 'Warung Nasi Barokah',
            'is_publik' => false,
        ]);
    }

    public function test_satu_data_page_renders_successfully(): void
    {
        $response = $this->get(route('satu-data.index'));

        $response->assertStatus(200);
        $response->assertSee('Satu Data');
        $response->assertSee('Open Data Hub');
        $response->assertSee('demografi-chart-3d', false);
        $response->assertSee('fasilitas-chart-3d', false);
        $response->assertSee('satu-data-3d-payload', false);
        $response->assertSee('Kelompok Usia');
        $response->assertSee('Pendidikan');
        $response->assertSee('Pekerjaan');
        $response->assertSee('Jenis Kelamin');
        $response->assertSee('Reset Sudut');
        $response->assertSee('Lihat Tabel');

        // Verify cached hit remains valid with serializable_classes => false
        $cachedResponse = $this->get(route('satu-data.index'));
        $cachedResponse->assertStatus(200);
        $cachedResponse->assertSee('Pemerintahan');
        $cachedResponse->assertSee('UMKM Warga');
    }

    public function test_satu_data_export_csv_downloads_successfully(): void
    {
        $response = $this->get(route('satu-data.export-csv'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertSee('Konda');
    }

    public function test_verifikasi_page_renders_and_validates_code(): void
    {
        $indexResponse = $this->get(route('verifikasi.index'));
        $indexResponse->assertStatus(200);

        $showResponse = $this->get(route('verifikasi.show', 'FAST-KND-2026-99999'));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('DOKUMEN RESMI TERDAFTAR');
    }

    public function test_dokumen_publik_page_renders_successfully(): void
    {
        $response = $this->get(route('dokumen.index'));

        $response->assertStatus(200);
        $response->assertSee('Repositori Dokumen');
        $response->assertSee('Keterbukaan Informasi Publik');
        $response->assertSee('UU No. 24 Tahun 2013');
        $response->assertSee('UU No. 27 Tahun 2022');
    }

    public function test_regulasi_page_displays_all_five_data_governance_laws(): void
    {
        $response = $this->get(route('regulasi.index'));

        $response->assertStatus(200);
        $response->assertSee('Regulasi Acuan Pengambilan, Penyimpanan & Pemrosesan Data Warga', false);
        $response->assertSee('UU No. 24 Tahun 2013');
        $response->assertSee('Permendagri No. 47 Tahun 2016');
        $response->assertSee('Perpres No. 39 Tahun 2019');
        $response->assertSee('Permendagri No. 13 Tahun 2024');
        $response->assertSee('UU No. 27 Tahun 2022');
        $response->assertSee('Matriks Siklus Pengambilan, Penyimpanan, Pemrosesan & Publikasi Data', false);
    }

    public function test_dokumen_publik_download_increments_counter(): void
    {
        $dokumen = DokumenPublik::first();
        if (! $dokumen) {
            $wilayah = Wilayah::first();
            $dokumen = DokumenPublik::create([
                'wilayah_id' => $wilayah->id,
                'judul' => 'Surat Pengantar Uji Coba',
                'kategori' => 'Formulir',
                'file_path' => 'dokumen/uji-coba.pdf',
                'download_count' => 0,
            ]);
        }

        $initialDownloads = $dokumen->download_count;

        $response = $this->get(route('dokumen.download', $dokumen));
        $response->assertStatus(200);

        $this->assertEquals($initialDownloads + 1, $dokumen->fresh()->download_count);
    }

    public function test_all_seeded_dokumen_files_exist_and_serve_valid_binary_content(): void
    {
        $allDocs = DokumenPublik::all();
        $this->assertCount(16, $allDocs);

        foreach ($allDocs as $doc) {
            $this->assertTrue(
                Storage::disk('public')->exists($doc->file_path),
                "Missing public storage file: {$doc->file_path}"
            );
        }

        $pdfDoc = $allDocs->first(fn (DokumenPublik $d) => str_ends_with($d->file_path, '.pdf'));
        $docxDoc = $allDocs->first(fn (DokumenPublik $d) => str_ends_with($d->file_path, '.docx'));

        $pdfResponse = $this->get(route('dokumen.download', $pdfDoc));
        $pdfResponse->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfResponse->streamedContent());

        $docxResponse = $this->get(route('dokumen.download', $docxDoc));
        $docxResponse->assertStatus(200);
        $this->assertStringStartsWith('PK', $docxResponse->streamedContent());
    }
}
