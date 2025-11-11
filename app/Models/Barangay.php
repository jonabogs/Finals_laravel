<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Barangay extends Model {
    use HasFactory;
    protected $fillable = ['name','town_id'];
    public function town() { return $this->belongsTo(Town::class); }
    public function puroks() { return $this->hasMany(Purok::class); }
}
