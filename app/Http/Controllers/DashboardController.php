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
     * Data dummy sementara per role untuk preview UI sebelum API backend siap.
     *
     * @return array{
     *     title: string,
     *     subtitle: string,
     *     stats: array<int, array{label: string, value: string, note: string, tone: string}>,
     *     tableTitle: string,
     *     columns: array<int, string>,
     *     rows: array<int, array<int, string>>
     * }
     */
    private function getDummyDashboardData(string $role): array
    {
        return match ($role) {
            'ustadz' => [
                'title' => 'Dashboard Ustadz / Wali Kelas',
                'subtitle' => 'Ringkasan kelas ampuan, presensi harian, dan setoran infaq hari ini (data dummy)',
                'stats' => [
                    ['label' => 'Kelas Ampuan', 'value' => 'TPQ A', 'note' => '24 santri aktif terdaftar', 'tone' => 'emerald'],
                    ['label' => 'Kehadiran Hari Ini', 'value' => '22 / 24', 'note' => '1 izin, 1 sakit', 'tone' => 'sky'],
                    ['label' => 'Setoran Infaq Hari Ini', 'value' => 'Rp 450.000', 'note' => 'Termasuk 2 kartu adik-kakak', 'tone' => 'amber'],
                ],
                'tableTitle' => 'Aktivitas Kelas Terbaru',
                'columns' => ['Santri', 'Jenjang', 'Presensi', 'Status Infaq'],
                'rows' => [
                    ['Ahmad Fauzan', 'TPQ A', 'Hadir', 'Lunas (Kartu Keluarga)'],
                    ['Siti Aisyah', 'TPQ A', 'Hadir', 'Lunas'],
                    ['Muhammad Rizki', 'TPQ A', 'Izin', 'Belum Lunas'],
                ],
            ],
            'wali_murid' => [
                'title' => 'Portal Wali Murid & Santri',
                'subtitle' => 'Pantau status infaq keluarga (adik-kakak), kehadiran, dan progres mengaji anak (data dummy)',
                'stats' => [
                    ['label' => 'Family / Sibling ID', 'value' => 'FAM-0012', 'note' => '2 anak terdaftar lintas jenjang', 'tone' => 'emerald'],
                    ['label' => 'Status Infaq Bulan Ini', 'value' => 'Lunas', 'note' => 'Tersinkronisasi otomatis untuk 2 anak', 'tone' => 'emerald'],
                    ['label' => 'Kehadiran Bulan Ini', 'value' => '95%', 'note' => '19 hadir dari 20 pertemuan', 'tone' => 'sky'],
                ],
                'tableTitle' => 'Ringkasan Anak Terdaftar',
                'columns' => ['Nama Anak', 'Jenjang', 'Progres Mengaji', 'Infaq Bulan Ini'],
                'rows' => [
                    ['Ahmad Fauzan', 'TPQ A', 'Iqro Jilid 4 Hal. 18', 'Lunas (FAM-0012)'],
                    ['Nadia Fauziah', 'MDTA 2', 'Juz 30 — An-Naba', 'Lunas (FAM-0012)'],
                ],
            ],
            default => [
                'title' => 'Dashboard Admin / Kepala Sekolah',
                'subtitle' => 'Pantauan operasional 7 jenjang pendidikan dan rekapitulasi infaq yayasan (data dummy)',
                'stats' => [
                    ['label' => 'Total Santri Aktif', 'value' => '186 Santri', 'note' => 'Tersebar di 7 jenjang TKQ–MDTA 4', 'tone' => 'emerald'],
                    ['label' => 'Pemasukan Infaq Bulan Ini', 'value' => 'Rp 12.450.000', 'note' => '84% target bulanan tercapai', 'tone' => 'sky'],
                    ['label' => 'Menunggu Verifikasi', 'value' => '7 Transaksi', 'note' => 'Termasuk 3 transaksi adik-kakak', 'tone' => 'amber'],
                ],
                'tableTitle' => 'Rekapitulasi Jenjang & Transaksi Terbaru',
                'columns' => ['Jenjang', 'Jumlah Santri', 'Wali Kelas / Pengajar', 'Status Infaq'],
                'rows' => [
                    ['TKQ', '22 Santri', 'Ustadzah Fatimah', '86% Lunas'],
                    ['TPQ A (Kelas 1)', '28 Santri', 'Ustadz Ahmad', '90% Lunas'],
                    ['TPQ B (Kelas 2)', '26 Santri', 'Ustadz Yusuf', '82% Lunas'],
                    ['MDTA 1–4 (Kelas 3–6)', '110 Santri', 'Tim Guru Mapel', '83% Lunas'],
                ],
            ],
        };
    }
}
