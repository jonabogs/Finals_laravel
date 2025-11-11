<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PrintJob extends Model {
    use HasFactory;
    protected $fillable = ['record_type','record_id','requested_by_user_id','print_template_id','paper_size','requested_at','status'];
}
