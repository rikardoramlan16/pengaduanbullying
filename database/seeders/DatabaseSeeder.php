<?php

namespace Database\Seeders;

use App\Models\GuruBk;
use App\Models\KategoriBullying;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use App\Models\Pengaturan;
use App\Models\Penanganan;
use App\Models\Pesan;
use App\Models\RiwayatStatus;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedCategories();
        $this->seedSettings();
        $this->seedPengaduan();
    }

    private function seedUsers(): void
    {
        User::create([
            'name' => 'Administrator Sekolah',
            'email' => 'admin@sekolah.test',
            'role' => User::ROLE_ADMIN,
            'phone' => '0812-1000-0001',
            'is_active' => true,
            'password' => 'password',
        ]);

        $guruData = [
            [
                'name' => 'Rina Kartika, S.Pd.',
                'email' => 'guru.bk@sekolah.test',
                'phone' => '0812-2000-0001',
                'nip' => '198504122010012003',
                'jabatan' => 'Koordinator Bimbingan Konseling',
                'alamat' => 'Jl. Melati No. 12, Kota Harapan',
            ],
            [
                'name' => 'Andi Prasetyo, S.Psi.',
                'email' => 'guru.andi@sekolah.test',
                'phone' => '0812-2000-0002',
                'nip' => '199003152015011004',
                'jabatan' => 'Guru Bimbingan Konseling',
                'alamat' => 'Jl. Anggrek No. 7, Kota Harapan',
            ],
        ];

        foreach ($guruData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => User::ROLE_GURU_BK,
                'phone' => $data['phone'],
                'is_active' => true,
                'password' => 'password',
            ]);

            GuruBk::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'jabatan' => $data['jabatan'],
                'alamat' => $data['alamat'],
            ]);
        }

        $siswaData = [
            ['Ayu Lestari', 'siswa@sekolah.test', '2024001', '8A', 'P', '0813-3000-0001'],
            ['Budi Santoso', 'budi@sekolah.test', '2024002', '8B', 'L', '0813-3000-0002'],
            ['Citra Dewi', 'citra@sekolah.test', '2024003', '9A', 'P', '0813-3000-0003'],
            ['Dimas Pratama', 'dimas@sekolah.test', '2024004', '9B', 'L', '0813-3000-0004'],
            ['Eka Putri', 'eka@sekolah.test', '2024005', '7A', 'P', '0813-3000-0005'],
            ['Fajar Nugroho', 'fajar@sekolah.test', '2024006', '7B', 'L', '0813-3000-0006'],
            ['Gita Maharani', 'gita@sekolah.test', '2024007', '8A', 'P', '0813-3000-0007'],
            ['Hadi Wijaya', 'hadi@sekolah.test', '2024008', '9C', 'L', '0813-3000-0008'],
        ];

        foreach ($siswaData as $index => $data) {
            $user = User::create([
                'name' => $data[0],
                'email' => $data[1],
                'role' => User::ROLE_SISWA,
                'phone' => $data[5],
                'is_active' => true,
                'password' => 'password',
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $data[2],
                'kelas' => $data[3],
                'jenis_kelamin' => $data[4],
                'tanggal_lahir' => now()->subYears(14)->subDays($index * 20)->toDateString(),
                'alamat' => 'Jl. Pendidikan No. '.($index + 1).', Kota Harapan',
            ]);
        }

        // Satu akun nonaktif agar pengelolaan status akun terlihat.
        User::where('email', 'hadi@sekolah.test')->update(['is_active' => false]);
    }

    private function seedCategories(): void
    {
        $categories = [
            ['nama' => 'Perundungan Fisik', 'warna' => 'red', 'deskripsi' => 'Kekerasan fisik seperti memukul, menendang, mendorong, atau merusak barang korban.'],
            ['nama' => 'Perundungan Verbal', 'warna' => 'amber', 'deskripsi' => 'Ejekan, hinaan, julukan buruk, ancaman lisan, atau kata-kata yang menyakiti.'],
            ['nama' => 'Perundungan Sosial', 'warna' => 'violet', 'deskripsi' => 'Pengucilan, pengabaian, penyebaran gosip, atau mempermalukan korban di depan umum.'],
            ['nama' => 'Cyberbullying', 'warna' => 'sky', 'deskripsi' => 'Perundungan melalui media sosial, pesan daring, atau penyebaran konten merendahkan.'],
            ['nama' => 'Pelecehan Seksual', 'warna' => 'emerald', 'deskripsi' => 'Komentar, sentuhan, atau perilaku seksual yang tidak diinginkan dan membuat tidak nyaman.'],
            ['nama' => 'Intimidasi & Ancaman', 'warna' => 'blue', 'deskripsi' => 'Ancaman, pemaksaan, atau tekanan agar korban menuruti keinginan pelaku.'],
        ];

        foreach ($categories as $category) {
            KategoriBullying::create($category + ['is_active' => true]);
        }
    }

    private function seedSettings(): void
    {
        $settings = [
            'school_name' => 'SMA Negeri 1 Harapan Bangsa',
            'school_address' => 'Jl. Pendidikan No. 1, Kecamatan Harapan, Kota Harapan 40123',
            'school_phone' => '(022) 1234567',
            'school_email' => 'info@sman1harapan.sch.id',
            'app_description' => 'Sistem Informasi Pengaduan Bullying Sekolah yang aman, rahasia, dan terintegrasi dengan layanan Bimbingan Konseling.',
            'urgent_hotline' => '0812-3456-7890 (Guru BK Siaga)',
            'anonymous_enabled' => '1',
        ];

        foreach ($settings as $key => $value) {
            Pengaturan::set($key, $value);
        }
    }

    private function seedPengaduan(): void
    {
        $students = User::where('role', User::ROLE_SISWA)->orderBy('id')->get()->values();
        $gurus = User::where('role', User::ROLE_GURU_BK)->orderBy('id')->get()->values();
        $categories = KategoriBullying::orderBy('id')->get()->values();

        $lokasi = [
            'Kantin sekolah saat jam istirahat',
            'Kelas 8A saat jam kosong',
            'Lapangan belakang sekolah',
            'Lorong lantai 2 dekat perpustakaan',
            'Grup WhatsApp kelas',
            'Media sosial Instagram',
            'Toilet lantai 1',
            'Parkiran sepeda',
            'Depan gerbang sekolah',
            'Ruang ganti olahraga',
        ];

        $tindakan = [
            'Wawancara dengan pelapor',
            'Pemeriksaan saksi',
            'Konseling individu',
            'Mediasi pihak terkait',
            'Koordinasi dengan wali kelas',
            'Pemanggilan pelaku',
            'Edukasi anti-bullying',
            'Pendampingan korban',
        ];

        $data = [
            // [student, category, anonymous, urgent, daysAgo, status, guruIndex, lokasiIndex]
            [0, 1, true, false, 3, Pengaduan::STATUS_MENUNGGU, null, 0],
            [1, 3, false, true, 5, Pengaduan::STATUS_MENUNGGU, null, 5],
            [2, 0, false, true, 10, Pengaduan::STATUS_DITINJAU, 0, 2],
            [3, 2, true, false, 15, Pengaduan::STATUS_DITINJAU, 0, 3],
            [4, 1, false, false, 25, Pengaduan::STATUS_DIPROSES, 1, 1],
            [5, 4, true, true, 40, Pengaduan::STATUS_DIPROSES, 0, 6],
            [6, 3, false, false, 55, Pengaduan::STATUS_PERLU_TINDAK_LANJUT, 1, 4],
            [7, 0, false, false, 70, Pengaduan::STATUS_SELESAI, 0, 7],
            [0, 2, true, false, 90, Pengaduan::STATUS_SELESAI, 1, 0],
            [1, 1, false, false, 110, Pengaduan::STATUS_SELESAI, 0, 8],
            [2, 5, true, true, 130, Pengaduan::STATUS_SELESAI, 1, 2],
            [3, 3, false, false, 150, Pengaduan::STATUS_SELESAI, 0, 5],
            [4, 0, false, false, 170, Pengaduan::STATUS_SELESAI, 1, 9],
            [5, 2, true, false, 200, Pengaduan::STATUS_SELESAI, 0, 3],
        ];

        $kronologi = [
            'Saya mengalami perundungan secara berulang di sekolah. Pelaku sering mendekati saya saat jam istirahat dan melakukan tindakan yang membuat saya takut serta tidak nyaman. Kejadian ini sudah beberapa kali terjadi dan saya mulai tidak berani masuk sekolah. Saya berharap ada tindakan dari pihak sekolah agar kejadian ini tidak terulang.',
            'Saya melihat teman saya menjadi korban perundungan oleh sekelompok siswa. Mereka mengejek dan mengucilkan korban di depan teman-teman lain. Korban terlihat sedih dan sempat tidak masuk sekolah selama beberapa hari. Saya melaporkan ini karena khawatir keselamatan dan kondisi psikologis korban.',
            'Kejadian bermula saat saya sedang berada di lokasi tersebut. Pelaku menghampiri saya dan melakukan tindakan yang merendahkan martabat saya di depan orang lain. Saya merasa malu dan takut. Beberapa teman melihat kejadian tersebut tetapi tidak ada yang berani menolong. Saya membutuhkan bantuan Guru BK untuk menangani situasi ini.',
        ];

        $perDate = [];

        foreach ($data as $index => [$studentIndex, $categoryIndex, $anonymous, $urgent, $daysAgo, $status, $guruIndex, $lokasiIndex]) {
            $created = now()->subDays($daysAgo)->setTime(random_int(8, 15), random_int(0, 59));
            $dateKey = $created->format('Ymd');
            $perDate[$dateKey] = ($perDate[$dateKey] ?? 0) + 1;

            $student = $students[$studentIndex];
            $category = $categories[$categoryIndex];
            $guru = $guruIndex === null ? null : $gurus[$guruIndex];

            $resolvedAt = (clone $created)->addDays(random_int(4, 12));

            $pengaduan = Pengaduan::create([
                'nomor_pengaduan' => 'PGD-'.$dateKey.'-'.str_pad((string) $perDate[$dateKey], 4, '0', STR_PAD_LEFT),
                'user_id' => $student->id,
                'kategori_id' => $category->id,
                'assigned_guru_id' => $guru?->id,
                'is_anonymous' => $anonymous,
                'is_urgent' => $urgent,
                'tanggal_kejadian' => (clone $created)->subDays(random_int(1, 6))->toDateString(),
                'lokasi' => $lokasi[$lokasiIndex],
                'kronologi' => $kronologi[$index % count($kronologi)],
                'pihak_terlibat' => $index % 3 === 0 ? 'Beberapa siswa kelas yang lebih senior. Nama belum berani saya sebutkan secara lengkap.' : null,
                'status' => $status,
                'ditinjau_at' => $status !== Pengaduan::STATUS_MENUNGGU ? (clone $created)->addHours(6) : null,
                'selesai_at' => $status === Pengaduan::STATUS_SELESAI ? $resolvedAt : null,
            ]);

            DB::table('pengaduan')->where('id', $pengaduan->id)->update([
                'created_at' => $created,
                'updated_at' => $status === Pengaduan::STATUS_SELESAI ? $resolvedAt : (clone $created)->addDays(2),
            ]);
            $pengaduan->refresh();

            $this->seedRiwayat($pengaduan, $status, $created, $resolvedAt, $guru, $student);

            if ($guru && in_array($status, [Pengaduan::STATUS_DIPROSES, Pengaduan::STATUS_PERLU_TINDAK_LANJUT, Pengaduan::STATUS_SELESAI], true)) {
                $this->seedPenanganan($pengaduan, $guru, $created, $status, $tindakan, $category);
                $this->seedPesan($pengaduan, $student, $guru, $created);
            }

            if (! $anonymous) {
                $this->seedNotifikasi($pengaduan, $student, $guru, $status, $created);
            }
        }

        // Notifikasi untuk administrator atas laporan darurat yang masih aktif.
        Notifikasi::create([
            'user_id' => User::where('email', 'admin@sekolah.test')->value('id'),
            'pengaduan_id' => Pengaduan::where('is_urgent', true)->where('status', '!=', Pengaduan::STATUS_SELESAI)->first()?->id,
            'judul' => 'Laporan Darurat Baru',
            'pesan' => 'Terdapat laporan darurat yang membutuhkan perhatian administrator dan Guru BK.',
            'tipe' => 'danger',
            'url' => route('admin.pengaduan.index', ['urgent' => 1]),
        ]);
    }

    private function seedRiwayat(Pengaduan $pengaduan, string $status, $created, $resolvedAt, ?User $guru, User $student): void
    {
        $timeline = [[Pengaduan::STATUS_MENUNGGU, (clone $created), null, 'Pengaduan diterima sistem.']];

        if ($status !== Pengaduan::STATUS_MENUNGGU) {
            $timeline[] = [Pengaduan::STATUS_DITINJAU, (clone $created)->addHours(6), $guru, 'Pengaduan mulai ditinjau oleh Guru BK.'];
        }

        if (in_array($status, [Pengaduan::STATUS_DIPROSES, Pengaduan::STATUS_PERLU_TINDAK_LANJUT, Pengaduan::STATUS_SELESAI], true)) {
            $timeline[] = [Pengaduan::STATUS_DIPROSES, (clone $created)->addDays(2), $guru, 'Pemeriksaan dan penanganan sedang berlangsung.'];
        }

        if (in_array($status, [Pengaduan::STATUS_PERLU_TINDAK_LANJUT, Pengaduan::STATUS_SELESAI], true)) {
            $timeline[] = [Pengaduan::STATUS_PERLU_TINDAK_LANJUT, (clone $created)->addDays(5), $guru, 'Diperlukan tindak lanjut bersama pihak sekolah.'];
        }

        if ($status === Pengaduan::STATUS_SELESAI) {
            $timeline[] = [Pengaduan::STATUS_SELESAI, $resolvedAt, $guru, 'Penanganan selesai dan korban telah mendapatkan pendampingan.'];
        }

        foreach ($timeline as [$stepStatus, $at, $actor, $note]) {
            $history = RiwayatStatus::create([
                'pengaduan_id' => $pengaduan->id,
                'changed_by' => $actor?->id,
                'status' => $stepStatus,
                'catatan' => $note,
            ]);

            DB::table('riwayat_status')->where('id', $history->id)->update([
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }

    private function seedPenanganan(Pengaduan $pengaduan, User $guru, $created, string $status, array $tindakan, KategoriBullying $category): void
    {
        $entries = [
            [
                'tindakan' => $tindakan[array_rand($tindakan)],
                'catatan' => 'Pemeriksaan awal dilakukan dengan mewawancarai pelapor dan saksi. Pelapor diberikan ruang aman untuk menceritakan kronologi kejadian secara lengkap.',
                'tanggal' => (clone $created)->addDays(2)->toDateString(),
            ],
            [
                'tindakan' => $tindakan[array_rand($tindakan)],
                'catatan' => 'Koordinasi dengan wali kelas dan orang tua korban. Disepakati pendampingan psikologis serta pengawasan berkala di lingkungan sekolah.',
                'tanggal' => (clone $created)->addDays(5)->toDateString(),
            ],
        ];

        if ($status === Pengaduan::STATUS_PERLU_TINDAK_LANJUT) {
            $entries[] = [
                'tindakan' => 'Rencana tindak lanjut',
                'catatan' => 'Kasus '.$category->nama.' memerlukan tindak lanjut lanjutan berupa pembinaan pelaku dan pemantauan kondisi korban selama dua minggu ke depan.',
                'tanggal' => (clone $created)->addDays(8)->toDateString(),
            ];
        }

        if ($status === Pengaduan::STATUS_SELESAI) {
            $entries[] = [
                'tindakan' => 'Evaluasi akhir',
                'catatan' => 'Korban menyatakan kondisi membaik dan merasa aman kembali ke sekolah. Penanganan dinyatakan selesai dengan pemantauan berkala oleh Guru BK.',
                'tanggal' => (clone $created)->addDays(10)->toDateString(),
            ];
        }

        foreach ($entries as $entry) {
            $handling = Penanganan::create([
                'pengaduan_id' => $pengaduan->id,
                'guru_id' => $guru->id,
                'tindakan' => $entry['tindakan'],
                'catatan' => $entry['catatan'],
                'tanggal' => $entry['tanggal'],
            ]);

            DB::table('penanganan')->where('id', $handling->id)->update([
                'created_at' => $entry['tanggal'].' 10:00:00',
                'updated_at' => $entry['tanggal'].' 10:00:00',
            ]);
        }
    }

    private function seedPesan(Pengaduan $pengaduan, User $student, User $guru, $created): void
    {
        $messages = [
            [
                'sender_id' => $guru->id,
                'receiver_id' => $student->id,
                'isi' => 'Halo, saya Guru BK yang akan mendampingi laporan Anda. Terima kasih sudah berani melapor. Apakah Anda bersedia bercerita lebih detail melalui pesan ini?',
                'at' => (clone $created)->addDays(2)->setTime(9, 15),
                'read' => true,
            ],
            [
                'sender_id' => $student->id,
                'receiver_id' => $guru->id,
                'isi' => 'Baik Bu/Guru, terima kasih sudah merespons. Saya bersedia bercerita. Saya hanya takut kejadian ini diketahui teman-teman lain.',
                'at' => (clone $created)->addDays(2)->setTime(10, 5),
                'read' => true,
            ],
            [
                'sender_id' => $guru->id,
                'receiver_id' => $student->id,
                'isi' => 'Terima kasih atas keberaniannya. Identitas dan cerita Anda akan kami jaga kerahasiaannya. Silakan datang ke ruang BK besok agar kita bisa berbicara lebih tenang.',
                'at' => (clone $created)->addDays(3)->setTime(8, 30),
                'read' => false,
            ],
        ];

        foreach ($messages as $message) {
            $pesan = Pesan::create([
                'pengaduan_id' => $pengaduan->id,
                'sender_id' => $message['sender_id'],
                'receiver_id' => $message['receiver_id'],
                'isi' => $message['isi'],
                'dibaca_at' => $message['read'] ? (clone $message['at'])->addHours(1) : null,
            ]);

            DB::table('pesan')->where('id', $pesan->id)->update([
                'created_at' => $message['at'],
                'updated_at' => $message['at'],
            ]);
        }
    }

    private function seedNotifikasi(Pengaduan $pengaduan, User $student, ?User $guru, string $status, $created): void
    {
        $notifications = [
            [
                'user_id' => $student->id,
                'pengaduan_id' => $pengaduan->id,
                'judul' => 'Pengaduan Diterima',
                'pesan' => "Pengaduan {$pengaduan->nomor_pengaduan} telah diterima dan akan segera diperiksa.",
                'tipe' => 'info',
                'url' => route('pengaduan.show', $pengaduan),
                'at' => (clone $created)->addMinutes(5),
                'read' => true,
            ],
        ];

        if ($guru) {
            $notifications[] = [
                'user_id' => $guru->id,
                'pengaduan_id' => $pengaduan->id,
                'judul' => 'Penugasan Pengaduan',
                'pesan' => "Anda ditugaskan menangani pengaduan {$pengaduan->nomor_pengaduan}.",
                'tipe' => 'info',
                'url' => route('guru.pengaduan.show', $pengaduan),
                'at' => (clone $created)->addHours(6),
                'read' => true,
            ];
        }

        if ($status === Pengaduan::STATUS_SELESAI) {
            $notifications[] = [
                'user_id' => $student->id,
                'pengaduan_id' => $pengaduan->id,
                'judul' => 'Status Pengaduan Diperbarui',
                'pesan' => "Pengaduan {$pengaduan->nomor_pengaduan} kini berstatus Selesai.",
                'tipe' => 'success',
                'url' => route('pengaduan.show', $pengaduan),
                'at' => (clone $created)->addDays(10),
                'read' => false,
            ];
        }

        foreach ($notifications as $notification) {
            $notif = Notifikasi::create([
                'user_id' => $notification['user_id'],
                'pengaduan_id' => $notification['pengaduan_id'],
                'judul' => $notification['judul'],
                'pesan' => $notification['pesan'],
                'tipe' => $notification['tipe'],
                'url' => $notification['url'],
                'dibaca_at' => $notification['read'] ? (clone $notification['at'])->addMinutes(30) : null,
            ]);

            DB::table('notifikasi')->where('id', $notif->id)->update([
                'created_at' => $notification['at'],
                'updated_at' => $notification['at'],
            ]);
        }
    }
}
