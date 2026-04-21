<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Team;
use App\Models\Project;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Hanya untuk manager → projects yang ia tangani
    public function managedProjects()
    {
        return $this->hasMany(Project::class, 'manager_id');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class)->withPivot('jobdesk', 'status')->withTimestamps();
    }

    public function assignedProjects()
    {
        return $this->belongsToMany(Project::class, 'team_user', 'user_id', 'project_id')
                    ->withPivot('jobdesk', 'status')
                    ->withTimestamps();
    }

    // User.php
    public function teamsLed()
    {
        return $this->hasMany(Team::class, 'leader_id');
    }

}
