<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedProject extends Model
{
    protected $table = 'tracked_projects';

    protected $fillable = ['project', 'client', 'status', 'end_on'];

    protected $casts = ['end_on' => 'date'];
}
