<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PrintTemplate extends Model {
    use HasFactory;
    protected $fillable = ['name','paper_size','header_html','footer_html','active'];
}
