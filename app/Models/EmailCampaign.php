<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailCampaign extends Model
{
    use HasFactory;
    protected $fillable = [
    'job_title_id',
    'subject',
    'body',
    'attachment_path',
    'created_by'
];
public function jobTitle()
{
    return $this->belongsTo(JobTitle::class);
}

public function candidates()
{
    return $this->hasMany(CandidateEmail::class);
}

public function ccUsers()
{
    return $this->belongsToMany(User::class, 'cc_users');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}
}
