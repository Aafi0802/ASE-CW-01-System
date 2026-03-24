<?php  // app/Console/Commands/CreateSystemUser.php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateSystemUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:create-system-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or verify the system user account used for automated actions (e.g. auto-cancellations). Idempotent.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $email = 'system@isdn.lk';
        $user = User::where('email', $email)->first();

        if ($user) {
            $this->info("System user already exists ({$email}). Nothing to do.");
            if (!$user->hasRole('hq_admin')) {
                $user->assignRole('hq_admin');
                $this->warn("Re-assigned 'hq_admin' role to existing system user.");
            }
            return Command::SUCCESS;
        }

        $this->warn("Initializing ISDN System account...");

        $user = User::create([
            'name'          => 'ISDN System',
            'email'         => $email,
            'password'      => bcrypt(Str::random(64)),
            'is_active'     => false, // Block login
            'rdc_center_id' => null,
        ]);

        $user->assignRole('hq_admin');

        $this->info("System user created: {$email}");
        $this->warn("This account has a random password and is_active=false. It cannot be used to log in.");

        return Command::SUCCESS;
    }
}
