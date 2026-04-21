<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    // ✅ Tambahkan 'leader_id' agar bisa disimpan ke database
    protected $fillable = [
        'project_id',
        'manager_id',
        'leader_id',
        'description',
    ];

    // =============================
    // 🔹 Relasi ke Project
    // =============================
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // =============================
    // 🔹 Relasi ke Manager (pembuat tim)
    // =============================
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // =============================
    // 🔹 Relasi ke Ketua Tim
    // =============================
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    // =============================
    // 🔹 Relasi ke Anggota Tim
    // =============================
    // public function members()
    // {
    //     return $this->belongsToMany(User::class, 'team_user')
    //                 ->withPivot('id', 'jobdesk', 'status', 'team_id', 'user_id')
    //                 ->withTimestamps();
    // }
    // Team.php
public function members()
{
    return $this->belongsToMany(User::class, 'team_user', 'team_id', 'user_id')
                ->withPivot('jobdesk', 'status')
                ->withTimestamps();
}

    // =============================
    // 🔹 Relasi ke Progres Tim
    // =============================
    public function progress()
    {
        return $this->hasMany(Progress::class, 'team_member_id');
    }
}
