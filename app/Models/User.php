<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'avatar',   //kasnije dodali 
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

    //relate to job listing

    public function jobListings():HasMany{
        return $this->hasMany(Job::class);   //this se misli na ovaj user, ima vise poslova 
    }


    //relation to booksmarks
    public function bookmarkedJobs():BelongsToMany{
    //zbog toga cemo moci kasnijue da koristimo $user->bookmarkedJobs 
        return $this->belongsToMany(Job::class, 'job_user_bookmarks')->withTimestamps();

    }


    //relationship to applicants
    public function applicants():HasMany
    {
        return $this->hasMany(Applicant::class, 'user_id');
    }


}
