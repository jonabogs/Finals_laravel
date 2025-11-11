<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Purok extends Model {
    use HasFactory;
    protected $fillable = ['name','barangay_id'];
    public function barangay() { return $this->belongsTo(Barangay::class); }
    public function residents() { return $this->hasMany(Resident::class); }
}
