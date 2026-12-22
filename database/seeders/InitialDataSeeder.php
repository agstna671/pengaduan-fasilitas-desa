<?php

namespace Database\Seeders;

use App\Models\FollowUp;
use App\Models\Hamlet;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@desa.go.id'],
            [
                'name' => 'Administrator Desa',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $h1 = Hamlet::firstOrCreate(
            ['name' => 'Dusun Krajan', 'rt_rw' => 'RT 01 / RW 01'],
            ['head_name' => 'Bapak Slamet']
        );

        $h2 = Hamlet::firstOrCreate(
            ['name' => 'Dusun Kidul', 'rt_rw' => 'RT 02 / RW 02'],
            ['head_name' => 'Bapak Hartono']
        );

        $c1 = ReportCategory::firstOrCreate(
            ['name' => 'Lampu Penerangan Jalan'],
            ['description' => 'Kerusakan lampu PJU mati, redup, atau tiang miring.']
        );

        $c2 = ReportCategory::firstOrCreate(
            ['name' => 'Jalan Desa'],
            ['description' => 'Jalan berlubang, ambles, atau bahu jalan rusak.']
        );

        $c3 = ReportCategory::firstOrCreate(
            ['name' => 'Saluran Drainase'],
            ['description' => 'Selokan tersumbat, meluap, atau dinding saluran jebol.']
        );

        $report1 = Report::firstOrCreate(
            ['ticket_code' => 'ADU-2026-8X4K9M2P'],
            [
                'hamlet_id' => $h1->id,
                'report_category_id' => $c1->id,
                'reporter_name' => 'Warga Krajan 1',
                'reporter_phone' => '081234567890',
                'title' => 'Lampu jalan mati di pertigaan pos ronda',
                'location_detail' => 'Depan Pos Ronda RT 01 / RW 01',
                'description' => 'Lampu penerangan jalan mati total sejak dua malam terakhir sehingga area pertigaan gelap.',
                'report_source' => 'online',
                'status' => 'diproses',
                'reported_at' => now()->subDays(2),
            ]
        );

        FollowUp::firstOrCreate(
            ['report_id' => $report1->id, 'action_date' => now()->subDay()->toDateString()],
            [
                'user_id' => $admin->id,
                'note' => 'Admin telah mengecek kondisi jaringan kabel dan menjadwalkan penggantian bohlam.',
                'result_status' => 'diproses',
            ]
        );

        Report::firstOrCreate(
            ['ticket_code' => 'ADU-2026-7J5M2K9Q'],
            [
                'hamlet_id' => $h2->id,
                'report_category_id' => $c2->id,
                'reporter_name' => 'Warga Kidul 1',
                'reporter_phone' => '082345678901',
                'title' => 'Jalan berlubang cukup dalam dekat jembatan kecil',
                'location_detail' => 'Sebelah utara jembatan Dusun Kidul',
                'description' => 'Aspal mengelupas dan berlubang sekitar 40 cm, membahayakan pengendara motor saat hujan.',
                'report_source' => 'langsung',
                'status' => 'menunggu',
                'reported_at' => now()->subDay(),
            ]
        );
    }
}