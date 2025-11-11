<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Town extends Model {
    use HasFactory;
    protected $fillable = ['name'];
    public function barangays() { return $this->hasMany(Barangay::class); }
}
