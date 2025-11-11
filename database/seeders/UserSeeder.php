<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder {
    public function run(): void {
        $ssa = Role::where('name','System Super Admin')->first();
        $admin = Role::where('name','Admin')->first();
        $staff = Role::where('name','Staff')->first();
        User::firstOrCreate(['email'=>'ssa@bri.com'],['name'=>'SSA','password'=>Hash::make('password'),'role_id'=>$ssa? $ssa->id:null]);
        User::firstOrCreate(['email'=>'admin@bri.com'],['name'=>'Admin','password'=>Hash::make('password'),'role_id'=>$admin? $admin->id:null]);
        User::firstOrCreate(['email'=>'staff@bri.com'],['name'=>'Staff','password'=>Hash::make('password'),'role_id'=>$staff? $staff->id:null]);
    }
}
