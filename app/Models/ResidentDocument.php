<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ResidentDocument extends Model {
    use HasFactory;
    protected $fillable = ['resident_id','filename','file_path','doc_type','uploaded_by_user_id'];
}
