<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Usulan;
use App\Models\UsulanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class LandingPageController extends Controller
{
    /** Warna status (dipakai di index & program unggulan) */
    private const STATUS_COLOR_MAP = [
        'sedang berjalan'   => ['dot' => 'bg-green-600',  'text' => 'text-green-600'],
        'tahap perencanaan' => ['dot' => 'bg-blue-600',   'text' => 'text-blue-600'],
        'tahap implementasi' => ['dot' => 'bg-orange-600', 'text' => 'text-orange-600'],
    ];

    /** Data proyek ringkas untuk halaman index */
    private const INDEX_PROJECTS = [
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pembangunan Unit Layanan Kesehatan', 'description' => 'Peningkatan/pembangunan unit pelayanan kesehatan sampai dengan tingkat Desa/Kelurahan.', 'status' => 'sedang berjalan'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pembentukan BUMD', 'description' => 'Pembentukan BUMD di bidang UMKM, Agribank, dan Pariwisata.', 'status' => 'sedang berjalan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Mencetak Seribu Sarjana', 'description' => 'Peningkatan untuk mencetak seribu sarjana.', 'status' => 'tahap perencanaan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Pembangunan Sport Center', 'description' => 'Melakukan pembangunan sport center guna meningkatkan kesejahteraan masyarakat.', 'status' => 'tahap perencanaan'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Subsidi Air', 'description' => 'Peningkatan subsidi air bersih bagi masyarakat non-usaha dan gratis bagi PraSejahtera.', 'status' => 'tahap implementasi'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Pembangunan Spiritual', 'description' => 'Melakukan pembangunan spiritual Botanical Garden.', 'status' => 'tahap implementasi'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pengembangan Bidang Pendidikan', 'description' => 'Pengembangan SMK Program Studi Kesehatan.', 'status' => 'sedang berjalan'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Peningkatan Petugas Layanan', 'description' => 'Pemerintah melakukan peningkatan insentif petugas pelayanan masyarakat dan pekerja lapangan.', 'status' => 'sedang berjalan'],
    ];

    /** Data proyek lengkap untuk halaman program-unggulan */
    private const UNGGULAN_PROJECTS = [
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pembangunan Unit Layanan Kesehatan', 'description' => 'Peningkatan/pembangunan unit pelayanan kesehatan sampai dengan tingkat Desa/Kelurahan.', 'status' => 'sedang berjalan'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pembentukan BUMD', 'description' => 'Pembentukan BUMD di bidang UMKM, Agribank, dan Pariwisata.', 'status' => 'sedang berjalan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Mencetak Seribu Sarjana', 'description' => 'Peningkatan untuk mencetak seribu sarjana.', 'status' => 'tahap perencanaan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Pembangunan Sport Center', 'description' => 'Melakukan pembangunan sport center guna meningkatkan kesejahteraan masyarakat.', 'status' => 'tahap perencanaan'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Subsidi Air', 'description' => 'Peningkatan subsidi air bersih bagi masyarakat non-usaha dan gratis bagi PraSejahtera.', 'status' => 'tahap implementasi'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Pembangunan Spiritual', 'description' => 'Melakukan pembangunan spiritual Botanical Garden.', 'status' => 'tahap implementasi'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pengembangan Bidang Pendidikan', 'description' => 'Pengembangan SMK Program Studi Kesenian.', 'status' => 'sedang berjalan'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Peningkatan Petugas Layanan', 'description' => 'Pemerintah melakukan peningkatan insentif petugas pelayanan masyarakat dan pekerja lapangan.', 'status' => 'sedang berjalan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Peningkatan Insentif', 'description' => 'Peningkatan insentif tenaga pendidik keagamaan dan hitbah ormas berbasis agama', 'status' => 'tahap perencanaan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Subsidi Listrik', 'description' => 'Subsidi listrik tempat ibadah', 'status' => 'tahap perencanaan'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Pengembangan Farming', 'description' => 'Pengembangan Smart and Integrated Farming', 'status' => 'tahap implementasi'],
        ['icon' => 'dashboard', 'color' => 'bg-violet-500', 'title' => 'Pembangunan Batu Artpreneur', 'description' => 'Pembangunan Batu Artpreneur.', 'status' => 'tahap implementasi'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pembangunan Mall', 'description' => 'Pembangunan Mall UMKM dan PKL', 'status' => 'sedang berjalan'],
        ['icon' => 'heart', 'color' => 'bg-green-500', 'title' => 'Pengelolaan Sampah', 'description' => 'Pembangunan Kawasan Pengelolaan Sampah', 'status' => 'sedang berjalan'],
        ['icon' => 'graduation', 'color' => 'bg-primary', 'title' => 'Penambahan Alokasi Program', 'description' => 'Penambahan alokasi dan/atau program perangkat daerah kepada pemerintah desa senilai Rp 5 Miliar', 'status' => 'tahap perencanaan'],
    ];

    /** Tambah kelas warna status ke item project */
    private function withStatusClasses(array $item): array
    {
        $statusKey = strtolower($item['status'] ?? '');
        $item['statusClasses'] = self::STATUS_COLOR_MAP[$statusKey]
            ?? ['dot' => 'bg-gray-400', 'text' => 'text-gray-500'];

        return $item;
    }

    public function index()
    {
        $projects = array_map(fn($i) => $this->withStatusClasses($i), self::INDEX_PROJECTS);

        // Cache ringan 1 menit (sesuaikan durasi sesuai kebutuhan)
        $stats = Cache::remember('landing.stats', 60, function () {
            return Usulan::query()
                ->selectRaw('COUNT(*) AS totalUsulan')
                ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS totalDisetujui", ['Disetujui Kota'])
                ->selectRaw("SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) AS totalDiverifikasi", [
                    'Disetujui Desa / Kelurahan',
                    'Disetujui Kecamatan',
                ])
                ->first();
        });

        $dataStatistik = [
            'totalUsulan'       => (int) ($stats->totalUsulan ?? 0),
            'totalDisetujui'    => (int) ($stats->totalDisetujui ?? 0),
            'totalDiverifikasi' => (int) ($stats->totalDiverifikasi ?? 0),
        ];

        return view('pages.landingpage.index', compact('projects', 'dataStatistik'));
    }

    public function visiMisi()
    {
        $datas = [
            ['icon' => 'misi-1.png', 'text' => 'Meningkatkan Sumber Daya Manusia yang Berkarakter, Berkualitas, dan Berdaya Saing', 'color' => 'bg-[#EF4444]'],
            ['icon' => 'misi-2.png', 'text' => 'Mengembangkan UMKM, Pertanian, Perdagangan, dan Ekonomi Kreatif Untuk Meningkatkan Kesejahteraan dan Daya Saing', 'color' => 'bg-[#F99A16C4]'],
            ['icon' => 'misi-3.png', 'text' => 'Membangun Infrastruktur Untuk Mendukung Pengembangan Ekonomi dan Pelayanan Dasar yang Berwawasan Lingkungan', 'color' => 'bg-[#22B1EECC]'],
            ['icon' => 'misi-4.png', 'text' => 'Mengembangkan Kebudayaan dan Jati Diri Daerah', 'color' => 'bg-[#16A34A]'],
            ['icon' => 'misi-5.png', 'text' => 'Memperkuat Pengendalian Tata Ruang, Penyelamatan Hutan dan Sumber Daya Air', 'color' => 'bg-[#EF44AB]'],
            ['icon' => 'misi-6.png', 'text' => 'Meningkatkan Keamanan, Ketentraman dan Ketertiban Masyarakat', 'color' => 'bg-[#EA580CC2]'],
            ['icon' => 'misi-7.png', 'text' => 'Membangun Tata Kelola Pemerintahan yang Baik, Bersih, dan Inovatif', 'color' => 'bg-[#CEA840]'],
            ['icon' => 'misi-8.png', 'text' => 'Memperkuat Kerjasama Antar Pemangku Kepentingan Pembangunan Daerah', 'color' => 'bg-[#B93131]'],
            ['icon' => 'misi-9.png', 'text' => 'Memperkuat Peran Pemerintahan Desa dan Kelurahan Dalam Pembangunan Daerah', 'color' => 'bg-[#1E3D72]'],
        ];

        return view('pages.landingpage.visi-misi', compact('datas'));
    }

    public function usulanMasuk(Request $request)
    {
        $kelurahanId = (int) $request->query('kelurahan', 0);

        $kelurahans = Kelurahan::orderBy('name')->get(['id', 'name']);

        $userId = Auth::id() ?? 0;

        $usulans = Usulan::query()
            ->select(['id', 'judul', 'description', 'status', 'kecamatan_id', 'kelurahan_id', 'type', 'created_at'])
            ->with(['kecamatan:id,name', 'kelurahan:id,name'])
            ->withCount('usulanSupports')
            ->withCount([
                'usulanSupports as supported_by_me' => fn($q) => $q->where('user_id', $userId),
            ])
            ->when($kelurahanId > 0, fn($q) => $q->where('kelurahan_id', $kelurahanId))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.landingpage.usulan-masuk', [
            'usulans' => $usulans,
            'kelurahans' => $kelurahans,
            'selectedKelurahan' => $kelurahanId,
        ]);
    }

    public function kirimUsulan()
    {
        $kecamatans = Kecamatan::select('id', 'name')->orderBy('name')->get();
        return view('pages.landingpage.kirim-usulan', compact('kecamatans'));
    }

    public function programUnggulan()
    {
        $projects = array_map(fn($i) => $this->withStatusClasses($i), self::UNGGULAN_PROJECTS);
        return view('pages.landingpage.program-unggulan', compact('projects'));
    }

    public function kelurahansByKecamatan(Kecamatan $kecamatan)
    {
        return response()->json(
            $kecamatan->kelurahans()->select('id', 'name')->orderBy('name')->get()
        );
    }

    public function monitoring()
    {
        $userId = Auth::id();
        if (!$userId) {
            abort(401, 'Silakan login untuk melihat monitoring.');
        }

        $usulan = Usulan::where('user_id', $userId)->latest('id')->get();
        $usulanSupports = UsulanSupport::where('user_id', $userId)->latest('id')->get();
        return view('pages.landingpage.monitoring', compact('usulan', 'usulanSupports'));
    }

    public function supportUsulan(Request $request, Usulan $usulan)
    {
        $userId = $request->user()?->id;

        if (!$userId) {
            return response()->json([
                'message' => 'Anda harus login untuk mendukung usulan.',
            ], 401);
        }

        // Hindari duplikasi & race condition dengan firstOrCreate (lebih aman dari exists + insert)
        $support = UsulanSupport::firstOrCreate([
            'usulan_id' => $usulan->id,
            'user_id'   => $userId,
        ]);

        $already = !$support->wasRecentlyCreated;

        return response()->json([
            'message' => $already
                ? 'Anda sudah mendukung usulan ini.'
                : 'Dukungan berhasil ditambahkan.',
            'already_supported' => $already,
            'count' => $usulan->usulanSupports()->count(),
        ], $already ? 200 : 201);
    }
    public function usulanDetail(Usulan $usulan)
    {
        $userId = Auth::id() ?? 0;

        $usulan->load(['kecamatan:id,name', 'kelurahan:id,name'])
            ->loadCount('usulanSupports')
            ->loadCount([
                'usulanSupports as supported_by_me' => fn($q) => $q->where('user_id', $userId),
            ]);

        $supportedByMe = (int) ($usulan->supported_by_me ?? 0) > 0;

        return view('pages.landingpage.usulan-detail', compact('usulan', 'supportedByMe'));
    }
}
