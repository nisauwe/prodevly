<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'manager_id',
        'status',
    ];

    // Relasi ke Manager (pembuat proyek)
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Relasi ke Team (1 proyek bisa punya banyak tim)
    public function teams()
    {
        return $this->hasMany(Team::class, 'project_id');
    }

    // Relasi langsung ke anggota proyek (melalui team_user)
    public function members()
    {
        return $this->belongsToMany(User::class, 'team_user', 'project_id', 'user_id')
                    ->withPivot('jobdesk', 'status', 'team_id')
                    ->withTimestamps();
    }
}
