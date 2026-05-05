<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades';
    
    protected $fillable = [
        'murid_id',
        'assignment_id',
        'nilai',
        'komentar',
    ];

    public function murid()
    {
        return $this->belongsTo(User::class, 'murid_id');
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }

    public function submission()
    {
        return $this->hasOne(AssignmentSubmission::class, 'assignment_id', 'assignment_id')
                   ->where('murid_id', $this->murid_id);
    }
}
