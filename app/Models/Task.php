<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Version;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'action_number',
        'description',
        'category',
        'program',
        'requester',
        'version',
        'last_edited'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function versions(){
        return $this->hasMany(Version::class);
    }
}
