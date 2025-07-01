<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;
    protected $table = 'job_listings';

    protected $fillable = [
        'title',
        'description',
        'salary',
        'tags',
        'job_type',
        'remote',
        'requirements',
        'benefits',
        'address',
        'city',
        'state',
        'zipcode',
        'contact_email',
        'contact_phone',
        'company_name',
        'company_description',
        'company_logo',
        'company_website',
        'user_id'
    ];   //ovo nam treba ako koristimo tinker 



    //eloquent relatinoship -- one-many
    //relation to user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);      //$this mislimo ovaj posao posto smo u modelu Job, pripada  tom useru 
    }

    //relation to bookmarksa

    public function bookmarkedByUsers():BelongsToMany{   //many to many
        return $this->belongsToMany(User::class, 'job_user_bookmars')->withTimestamps();   //--timespamop znaci da kad korisnim bookmaruje automatski se popune  u tabeli vr za created_At i updated_at
    }

    //relationship to applicant
    public function applicants():HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
