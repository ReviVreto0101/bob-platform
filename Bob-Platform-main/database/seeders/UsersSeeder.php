<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Cartalyst\Sentinel\Laravel\Facades\Activation;

class UsersSeeder extends Seeder
{

    
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createUser('User', 'user@bob.al', 'Rr#Z6*cFA3]d', 2);
        $this->createUser('admin', 'admin@bob.al', 'Rr#Z6*cFA3]d', 1);
        $this->createUser('business', 'business@bob.al', 'Rr#Z6*cFA3]d', 3, 1, 1, 'Main Manager');
        $this->createUser('business', 'business2@bob.al', 'Rr#Z6*cFA3]d', 3, 2, 2, 'General Manager');
        $this->createUser('business', 'beach@bob.al', 'Rr#Z6*cFA3]d', 3, 3, 3, 'Beach Manager');
        $this->createUser('business', 'business4@bob.al', 'Rr#Z6*cFA3]d', 3, 4, 4, 'Beach Manager');
        $this->createUser('business', 'business5@bob.al', 'Rr#Z6*cFA3]d', 3, 5, 6, 'General Manager');
        $this->createUser('business', 'business6@bob.al', 'Rr#Z6*cFA3]d', 3, 6, 6, 'Beach Manager');
        $this->createUser('TestBeach', 'Test@bob.al', 'Rr#Z6*cFA3]d', 3);
    }

    /**
     * Create a user and assign a role.
     * 
     * @param string $fullName
     * @param string $email
     * @param string $password
     * @param int $roleId
     */
    private function createUser(string $fullName, string $email, string $password, int $roleId, int $businessId = null, int $beachId = null, string $role = null): void
    {
        $user = User::create([
            'full_name' => $fullName,
            'email' => $email,
            'password' => Hash::make($password),
            'created_at' => null,
            'updated_at' => null,
        ]);

        $activation = Activation::create($user);
        $activation->completed = 1;
        $activation->save();

        DB::table('role_users')->insert([
            'user_id' => $user->id,
            'role_id' => $roleId,
        ]);
        if ($businessId) {
            if($role == 'Beach Manager'){

                DB::table('business_users')->insert([
                    'beach_id' => $beachId,
                    'business_id' => $businessId,
                    'user_id' => $user->id,
                    'role' => $role,
                    'permissions' => json_encode([
                        "business.home" => true,
                        "business.reservations" => true,
                        "business.cashbox" => false,
                        "business.statistics" => false,
                        "business.staff" => false,
                        "business.business" => false,
                        "business.beachBar" => false,
                        "business.saveBeachBar" => false,
                        "business.beaches.create" => false,
                        "business.beaches.handleStep" => false,
                        "business.beaches.edit" => false,
                        "business.beaches.update" => false,
                        "business.staff.add" => false,
                        "business.staff.create" => false,
                        "business.staff.edit" => false,
                        "business.staff.update" => false,
                        "business.staff.remove" => false,
                        "business.profile.index" => true,
                        "business.profile.update" => true,
                        "business.profile.password" => true,
                        "business.profile.password.update" => true,
                        "business.business.update" => false,
                    ])
                ]);
                
            }else{
                DB::table('business_users')->insert([
                    'beach_id' => $beachId,
                    'business_id' => $businessId,
                    'user_id' => $user->id,
                    'role' => $role,
                    'permissions' => json_encode([
                        "business.home" => true,
                        "business.reservations" => true,
                        "business.cashbox" => true,
                        "business.statistics" => true,
                        "business.staff" => true,
                        "business.business" => true,
                        "business.beachBar" => true,
                        "business.saveBeachBar" => true,
                        "business.beaches.create" => true,
                        "business.beaches.handleStep" => true,
                        "business.beaches.edit" => true,
                        "business.beaches.update" => true,
                        "business.staff.add" => true,
                        "business.staff.create" => true,
                        "business.staff.edit" => true,
                        "business.staff.update" => true,
                        "business.staff.remove" => true,
                        "business.profile.index" => true,
                        "business.profile.update" => true,
                        "business.profile.password" => true,
                        "business.profile.password.update" => true,
                        "business.business.update" => false,
                    ])
                ]);
                
            }
            
        }
    }
}
