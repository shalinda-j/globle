<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password {email=admin@immiex.com} {password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset admin user password';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return Command::FAILURE;
        }

        $user->update([
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);

        $this->info('Admin password reset successfully!');
        $this->info("Email: {$email}");
        $this->info("Password: {$password}");
        $this->info("Login URL: " . url('/admin/login'));

        return Command::SUCCESS;
    }
}