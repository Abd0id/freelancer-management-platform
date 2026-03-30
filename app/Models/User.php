<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    public function projectsManaged() {
        return $this->hasMany(Project::class, 'manager_id');
    }

    public function projects() {
        return $this->belongsToMany(Project::class);
    }

    public function deliverables() {
        return $this->hasMany(Deliverable::class, 'freelancer_id');
    }

    public function payments() {
        return $this->hasMany(Payment::class, 'freelancer_id');
    }
}