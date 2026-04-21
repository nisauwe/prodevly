<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamLeader extends Model
{
    use HasFactory;

    protected $table = 'team_leaders'; // jika ingin buat tabel sendiri
    protected $fillable = ['user_id', 'team_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function team() {
        return $this->belongsTo(Team::class);
    }

    public function members() {
        return $this->team->members();
    }
}

