<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Certificate extends Model {
    use HasFactory;
    protected $fillable = ['resident_id','type','issued_date','issued_by_user_id','print_template_id','purpose','archived'];
    public function resident() { return $this->belongsTo(Resident::class); }
    public function issuer() { return $this->belongsTo(User::class, 'issued_by_user_id'); }
}
