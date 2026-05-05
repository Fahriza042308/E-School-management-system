<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    
    protected $fillable = [
        'nama_kelas',
        'guru_id',
        'deskripsi',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function murid()
    {
        return $this->belongsToMany(User::class, 'kelas_murid', 'kelas_id', 'murid_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
