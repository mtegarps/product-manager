<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
                            {--name= : Admin name}
                            {--email= : Admin email}
                            {--password= : Admin password}';

    protected $description = 'Create or update a Filament admin user (non-interactive)';

    public function handle(): void
    {
        $name      = $this->option('name')     ?: env('ADMIN_NAME', 'Admin');
        $email     = $this->option('email')    ?: env('ADMIN_EMAIL', 'admin@admin.com');
        $password  = $this->option('password') ?: env('ADMIN_PASSWORD', 'password');

        $userModel = config('auth.providers.users.model', \App\Models\User::class);

        $user = $userModel::where('email', $email)->first();

        if ($user) {
            // Update password & name kalau user sudah ada
            // Jangan pakai Hash::make() karena model User sudah punya cast 'hashed'
            // yang otomatis hash password saat di-set
            $user->update([
                'name'     => $name,
                'password' => $password,
            ]);
            $this->info("Admin user {$email} updated successfully.");
        } else {
            // Password akan otomatis di-hash oleh cast 'hashed' di model User
            $userModel::create([
                'name'     => $name,
                'email'    => $email,
                'password' => $password,
            ]);
            $this->info("Admin user {$email} created successfully.");
        }
    }
}