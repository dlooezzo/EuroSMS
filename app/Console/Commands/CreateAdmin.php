<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin
                            {--email= : Administrator email}
                            {--password= : Administrator password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or promote the initial administrator';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = (string) ($this->option('email') ?: $this->ask('Administrator email'));
        $password = (string) ($this->option('password') ?: $this->secret('Administrator password'));

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Administrator', 'password' => Hash::make($password), 'is_admin' => true],
        );

        $this->info("Administrator ready: {$user->email}");

        return self::SUCCESS;
    }
}
