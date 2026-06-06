<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator SPMS',
            'username' => 'admin',
            'email' => 'admin@spms.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $manager = User::create([
            'name' => 'Faiz Project Manager',
            'username' => 'pm',
            'email' => 'pm@spms.test',
            'password' => 'password',
            'role' => 'project_manager',
            'status' => 'active',
        ]);

        $developerOne = User::create([
            'name' => 'Kevin Developer',
            'username' => 'dev1',
            'email' => 'dev1@spms.test',
            'password' => 'password',
            'role' => 'developer',
            'status' => 'active',
        ]);

        $developerTwo = User::create([
            'name' => 'Firman Developer',
            'username' => 'dev2',
            'email' => 'dev2@spms.test',
            'password' => 'password',
            'role' => 'developer',
            'status' => 'active',
        ]);

        $clientUser = User::create([
            'name' => 'Budi Klien',
            'username' => 'client',
            'email' => 'client@spms.test',
            'password' => 'password',
            'role' => 'client',
            'status' => 'active',
        ]);

        $client = Client::create([
            'user_id' => $clientUser->id,
            'company_name' => 'PT Nusantara Digital Solusi',
            'contact_name' => 'Budi Santoso',
            'email' => 'budi@nusantaradigital.test',
            'phone' => '081234567890',
            'address' => 'Jl. Gajayana No. 50, Malang',
            'notes' => 'Klien utama untuk pengembangan aplikasi manajemen proyek internal.',
        ]);

        $secondClient = Client::create([
            'company_name' => 'CV Aplikasi Mandiri',
            'contact_name' => 'Siti Rahma',
            'email' => 'siti@aplikasimandiri.test',
            'phone' => '082233445566',
            'address' => 'Lowokwaru, Malang',
            'notes' => 'Klien konsultasi dan maintenance aplikasi web.',
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'project_manager_id' => $manager->id,
            'name' => 'Pengembangan Aplikasi Dashboard Klien',
            'description' => 'Proyek pembuatan dashboard klien untuk memantau progres pekerjaan, deliverable, dan feedback.',
            'start_date' => now()->subDays(20)->toDateString(),
            'end_date' => now()->addDays(40)->toDateString(),
            'budget' => 75000000,
            'status' => 'active',
        ]);

        $project->members()->sync([$developerOne->id, $developerTwo->id]);

        $secondProject = Project::create([
            'client_id' => $secondClient->id,
            'project_manager_id' => $manager->id,
            'name' => 'Maintenance Sistem Inventaris Web',
            'description' => 'Perbaikan bug, optimasi performa, dan penambahan modul laporan.',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addDays(25)->toDateString(),
            'budget' => 25000000,
            'status' => 'on_hold',
        ]);

        $secondProject->members()->sync([$developerOne->id]);

        $taskOne = Task::create([
            'project_id' => $project->id,
            'title' => 'Analisis kebutuhan dashboard',
            'description' => 'Menyusun daftar kebutuhan fungsional dashboard klien dan laporan progres.',
            'priority' => 'high',
            'status' => 'done',
            'due_date' => now()->subDays(5)->toDateString(),
            'status_updated_at' => now()->subDays(4),
        ]);
        $taskOne->assignees()->sync([$developerOne->id]);

        $taskTwo = Task::create([
            'project_id' => $project->id,
            'title' => 'Implementasi modul tugas',
            'description' => 'Membuat CRUD tugas, prioritas, status, dan assignee developer.',
            'priority' => 'critical',
            'status' => 'in_progress',
            'due_date' => now()->addDays(7)->toDateString(),
            'status_updated_at' => now()->subDay(),
        ]);
        $taskTwo->assignees()->sync([$developerOne->id, $developerTwo->id]);

        $taskThree = Task::create([
            'project_id' => $project->id,
            'title' => 'Uji coba dashboard klien',
            'description' => 'Memastikan klien dapat melihat progres proyek dan memberi feedback.',
            'priority' => 'medium',
            'status' => 'todo',
            'due_date' => now()->addDays(14)->toDateString(),
            'status_updated_at' => now(),
        ]);
        $taskThree->assignees()->sync([$developerTwo->id]);

        Task::create([
            'project_id' => $secondProject->id,
            'title' => 'Audit bug laporan inventaris',
            'description' => 'Mengidentifikasi masalah pada halaman laporan dan ekspor data.',
            'priority' => 'medium',
            'status' => 'todo',
            'due_date' => now()->addDays(10)->toDateString(),
            'status_updated_at' => now(),
        ])->assignees()->sync([$developerOne->id]);

        Feedback::create([
            'project_id' => $project->id,
            'user_id' => $clientUser->id,
            'message' => 'Dashboard sudah sesuai kebutuhan awal. Mohon tambahkan ringkasan progres dalam persentase.',
        ]);
    }
}
