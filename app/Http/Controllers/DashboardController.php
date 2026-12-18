<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $allowedRoles = ['admin', 'ustadz', 'wali_murid'];
        $sessionUser = $request->session()->get('demo_user');
        $role = $request->query('role', $sessionUser['role'] ?? 'admin');

        if (! in_array($role, $allowedRoles, true)) {
            $role = 'admin';
        }

        return view('dashboard.index', [
            'role' => $role,
            'userName' => $sessionUser['name'] ?? null,
            'dashboard' => $this->getDummyDashboardData($role),
        ]);
    }

    /**
     * Data dummy terstruktur per role sebelum endpoint API backend siap.
     *
     * @return array<string, mixed>
     */
    private function getDummyDashboardData(string $role): array
    {
        return match ($role) {
            'ustadz' => [
                'academicYear' => 'Tahun Ajaran 2025/2026',
                'heading' => 'Ringkasan Operasional Kelas Ampuan',
                'stats' => [
                    ['label' => 'Kelas Ampuan', 'value' => 'TPQ B', 'note' => '28 santri aktif terdaftar', 'tone' => 'emerald'],
                    ['label' => 'Kehadiran Hari Ini', 'value' => '26 / 28', 'note' => '1 izin, 1 sakit', 'tone' => 'sky'],
                    ['label' => 'Infaq Hari Ini', 'value' => 'Rp 650.000', 'note' => 'Dari 12 transaksi masuk', 'tone' => 'emerald'],
                    ['label' => 'Kartu Adik-Kakak', 'value' => '4 Keluarga', 'note' => 'Otomatis tersinkronisasi', 'tone' => 'amber'],
                ],
                'targets' => [
                    ['name' => 'Presensi Mingguan Kelas TPQ B', 'detail' => 'Rata-rata kehadiran santri', 'percent' => 93],
                    ['name' => 'Pelunasan Infaq Bulan Berjalan', 'detail' => '25 dari 28 santri lunas', 'percent' => 89],
                    ['name' => 'Capaian Target Iqro Jilid 4–6', 'detail' => 'Evaluasi pekan berjalan', 'percent' => 81],
                ],
                'students' => [
                    ['name' => 'Ahmad Farhan', 'nis' => 'NIS: 2024-07-0112', 'type' => 'Adik-Kakak (2 Santri)', 'attendance' => 'Hadir', 'infaq' => 'Lunas'],
                    ['name' => 'Siti Aisyah Azzahra', 'nis' => 'NIS: 2025-07-0245', 'type' => 'Individu', 'attendance' => 'Hadir', 'infaq' => 'Lunas'],
                    ['name' => 'Muhammad Rizki', 'nis' => 'NIS: 2024-07-0188', 'type' => 'Individu', 'attendance' => 'Izin', 'infaq' => 'Belum Lunas'],
                    ['name' => 'Zaskia Nur', 'nis' => 'NIS: 2025-07-0304', 'type' => 'Adik-Kakak (2 Santri)', 'attendance' => 'Hadir', 'infaq' => 'Lunas'],
                ],
            ],
            'wali_murid' => [
                'guardianName' => 'H. Rahmat Santoso',
                'phone' => '0813-8822-7711',
                'familyCode' => 'FAM-2024-089',
                'children' => [
                    [
                        'initials' => 'AF',
                        'name' => 'Ahmad Farhan',
                        'level' => 'TPQ B',
                        'class' => 'Kelas Umar bin Khattab',
                        'teacher' => 'Ustadz Fauzan',
                        'active' => true,
                    ],
                    [
                        'initials' => 'ZN',
                        'name' => 'Zaskia Nur',
                        'level' => 'TKQ',
                        'class' => 'Kelas Aisyah',
                        'teacher' => 'Ustadzah Khadijah',
                        'active' => false,
                    ],
                ],
                'progress' => [
                    ['title' => 'Juz 30 (An-Naba s/d An-Nas)', 'subtitle' => 'Ahmad Farhan • Surat terakhir: Al-Infithar', 'percent' => 82],
                    ['title' => 'Iqro 4 & Makharijul Huruf', 'subtitle' => 'Zaskia Nur • Halaman 24 (Sangat Baik)', 'percent' => 90],
                    ['title' => 'Hafalan Doa Harian & Hadits', 'subtitle' => '15 dari 20 Doa Target Semester', 'percent' => 75],
                ],
                'grades' => [
                    ['subject' => 'Tahfidz', 'score' => 94, 'predicate' => 'Mumtaz', 'note' => 'Hafalan kuat, tartil sangat terjaga.'],
                    ['subject' => 'Tajwid', 'score' => 88, 'predicate' => 'Jayyid Jiddan', 'note' => 'Perlu sedikit latihan pada hukum Mad.'],
                    ['subject' => 'Fiqih Dasar', 'score' => 92, 'predicate' => 'Mumtaz', 'note' => 'Praktik wudhu dan sholat sudah tertib.'],
                    ['subject' => 'Akhlak / Adab', 'score' => 96, 'predicate' => 'Mumtaz', 'note' => 'Sopan santun kepada guru dan teman.'],
                    ['subject' => 'Bahasa Arab', 'score' => 86, 'predicate' => 'Jayyid Jiddan', 'note' => 'Kosakata harian berkembang baik.'],
                ],
            ],
            default => [
                'academicYear' => 'Tahun Ajaran 2025/2026',
                'heading' => 'Ringkasan Eksekutif & Operasional Yayasan',
                'stats' => [
                    ['label' => 'Total Santri Aktif', 'value' => '684 Santri', 'note' => '+18 santri baru • 7 jenjang TKQ–MDTA 4', 'tone' => 'emerald'],
                    ['label' => 'Infaq Hari Ini', 'value' => 'Rp 4.850.000', 'note' => '28 transaksi • Rata-rata Rp 173.000', 'tone' => 'emerald'],
                    ['label' => 'Infaq Bulan Ini', 'value' => 'Rp 87.420.000', 'note' => '92,4% dari target Rp 95.000.000', 'tone' => 'sky', 'progress' => 92],
                    ['label' => 'Menunggu Verifikasi', 'value' => '14 Transaksi', 'note' => 'Nominal Rp 2.650.000 perlu dicek', 'tone' => 'amber'],
                ],
                'levels' => [
                    ['name' => 'TKQ (Taman Kanak-kanak Al-Qur\'an)', 'students' => 82, 'percent' => 96],
                    ['name' => 'TPQ Kelas A (Jilid 1–3)', 'students' => 110, 'percent' => 94],
                    ['name' => 'TPQ Kelas B (Jilid 4–6 & Tadarus)', 'students' => 105, 'percent' => 91],
                    ['name' => 'MDTA Tingkat 1 (Ula Awal)', 'students' => 94, 'percent' => 89],
                    ['name' => 'MDTA Tingkat 2 (Ula Lanjutan)', 'students' => 102, 'percent' => 88],
                    ['name' => 'MDTA Tingkat 3 (Wustha)', 'students' => 96, 'percent' => 85],
                    ['name' => 'MDTA Tingkat 4 (Takhassus)', 'students' => 95, 'percent' => 82],
                ],
                'highlights' => [
                    [
                        'tag' => 'Verifikasi',
                        'tone' => 'amber',
                        'title' => '14 Transaksi Infaq Menunggu Persetujuan',
                        'detail' => 'Periksa bukti setoran harian dari wali kelas sebelum rekap bulanan.',
                    ],
                    [
                        'tag' => 'Family ID',
                        'tone' => 'emerald',
                        'title' => 'Sinkronisasi Kartu Adik-Kakak Aktif',
                        'detail' => 'Pembayaran gabungan otomatis melunasi tagihan saudara lintas jenjang.',
                    ],
                    [
                        'tag' => 'Laporan',
                        'tone' => 'sky',
                        'title' => 'Rekapitulasi Keuangan Siap Ekspor PDF',
                        'detail' => 'Data transaksi bulan berjalan terakumulasi per jenjang kelas.',
                    ],
                ],
                'transactions' => [
                    ['code' => '#TRX-20260312-001', 'time' => '12 Mar 2026, 09:15', 'name' => 'Muhammad Farhan Al-Fatih', 'nis' => 'NIS: 2024-07-0112', 'levels' => ['MDTA 2'], 'amount' => 'Rp 150.000', 'type' => 'Individu', 'isFamily' => false, 'status' => 'Terverifikasi'],
                    ['code' => '#TRX-20260312-002', 'time' => '12 Mar 2026, 08:50', 'name' => 'Siti Aisyah Azzahra', 'nis' => 'NIS: 2025-07-0245', 'levels' => ['TPQ B'], 'amount' => 'Rp 120.000', 'type' => 'Individu', 'isFamily' => false, 'status' => 'Terverifikasi'],
                    ['code' => '#TRX-20260312-003', 'time' => '12 Mar 2026, 08:32', 'name' => 'Rayhan Malik Ibrahim', 'nis' => 'FAM-2024-041', 'levels' => ['MDTA 4', 'TKQ'], 'amount' => 'Rp 350.000', 'type' => 'Adik-Kakak (2 Santri)', 'isFamily' => true, 'status' => 'Terverifikasi'],
                    ['code' => '#TRX-20260312-004', 'time' => '12 Mar 2026, 08:14', 'name' => 'Nuha Karimah', 'nis' => 'NIS: 2024-07-0189', 'levels' => ['TPQ A'], 'amount' => 'Rp 120.000', 'type' => 'Individu', 'isFamily' => false, 'status' => 'Menunggu'],
                    ['code' => '#TRX-20260312-005', 'time' => '12 Mar 2026, 07:20', 'name' => 'Bilal Ramadhan', 'nis' => 'FAM-2024-018', 'levels' => ['TKQ', 'TPQ A', 'MDTA 1'], 'amount' => 'Rp 500.000', 'type' => 'Adik-Kakak (3 Santri)', 'isFamily' => true, 'status' => 'Terverifikasi'],
                ],
            ],
        };
    }
}
