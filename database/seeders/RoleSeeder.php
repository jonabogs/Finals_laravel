<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class RoleSeeder extends Seeder {
    public function run(): void {
        $roles = ['System Super Admin','Admin','Staff'];
        foreach($roles as $r) Role::firstOrCreate(['name'=>$r]);
    }
}
