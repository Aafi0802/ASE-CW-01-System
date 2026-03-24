<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\RdcCenter;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password@123');
        
        // HQ Admin
        $this->createUser('Admin User', 'admin@isdn.lk', $password, 'hq_admin', null);
        $this->createUser('System Admin', 'sysadmin@isdn.lk', $password, 'hq_admin', null);

        // HQ Manager
        for ($i = 1; $i <= 3; $i++) {
            $this->createUser("HQ Manager {$i}", "hqmanager{$i}@isdn.lk", $password, 'hq_manager', null);
        }

        $provinces = [
            'north' => 'ISDN North RDC',
            'south' => 'ISDN South RDC',
            'east' => 'ISDN East RDC',
            'west' => 'ISDN West RDC',
            'central' => 'ISDN Central RDC'
        ];

        foreach ($provinces as $province => $rdcName) {
            $rdc = RdcCenter::where('name', $rdcName)->first();
            if (!$rdc) continue;

            $manager = $this->createUser("Manager ".ucfirst($province), "manager.{$province}@isdn.lk", $password, 'rdc_manager', $rdc->id);
            // Update RDC manager_id
            $rdc->manager_id = $manager->id;
            $rdc->save();

            for ($i = 1; $i <= 3; $i++) {
                $this->createUser("Clerk {$i} ".ucfirst($province), "clerk{$i}.{$province}@isdn.lk", $password, 'rdc_clerk', $rdc->id);
            }

            for ($i = 1; $i <= 2; $i++) {
                $this->createUser("Logistics {$i} ".ucfirst($province), "logistics{$i}.{$province}@isdn.lk", $password, 'logistics_officer', $rdc->id);
            }

            for ($i = 1; $i <= 5; $i++) {
                $this->createUser("Driver {$i} ".ucfirst($province), "driver{$i}.{$province}@isdn.lk", $password, 'driver', $rdc->id);
            }
        }

        $faker = Faker::create('en_US');
        for ($i = 1; $i <= 20; $i++) {
            $this->createUser($faker->company . " Store", "customer{$i}@example.lk", $password, 'retail_customer', null);
        }
    }

    private function createUser($name, $email, $password, $roleName, $rdcId)
    {
        $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'rdc_center_id' => $rdcId,
                'role_id' => $role ? $role->id : null,
                'is_active' => true,
            ]
        );
        if ($role) {
            $user->assignRole($role);
        }
        return $user;
    }
}
