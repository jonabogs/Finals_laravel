<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ResidentHistory extends Model {
    use HasFactory;
    protected $fillable = ['resident_id','changed_by_user_id','changes_json','changed_at'];
}
