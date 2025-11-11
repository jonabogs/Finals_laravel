<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Resident extends Model {
    use HasFactory;
    protected $fillable = ['first_name','middle_name','last_name','birth_date','gender','civil_status','contact_number','email','purok_id','archived'];
    protected $casts = ['birth_date'=>'date','archived'=>'boolean'];
    public function purok() { return $this->belongsTo(Purok::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
}
