<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'start_date', 'end_date', 'status', 'manager_id'];

    public function manager() {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function freelancers() {
        return $this->belongsToMany(User::class);
    }

    public function deliverables() {
        return $this->hasMany(Deliverable::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }
}