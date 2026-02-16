<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    const ROLE_ADMIN = 1;
    const ROLE_USER = 2;

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_DELETE = 2;
    
    const IS_VERIFIED = 1;

    const MALE_GENDER = 1;
    const FEMALE_GENDER = 2;
    const OTHER_GENDER = 3;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
         'profile_image',
        'first_name',
        'last_name',
        'phone',
        'dob',
        'email',
        'password',
        'name',
        'gender',
        'address',
        'city',
        'state',
        'pincode',
        'country',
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
    public function jsonData()
    {
        $json = [];
        $json['id'] = $this->id;
        $json['name']= $this->name;
        $json['email'] = $this->email;
        $json['phone'] = $this->phone;
        return $json;
    }
}
