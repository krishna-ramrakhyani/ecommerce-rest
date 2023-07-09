<?php

namespace App\Models;

use App\Interfaces\TransformerPathProvider;
use App\Mail\UserCreated;
use App\Mail\UserMailChange;
use App\Transformers\Transformer\UserTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use League\Fractal\TransformerAbstract;

class User extends Model implements TransformerPathProvider
{
    use HasFactory, SoftDeletes;
    const VERIFIED_USER = 'verified';
    const UNVERIFIED_USER = 'unverified';

    const ADMIN_USER = 0;
    const REGULAR_USER = 1;

    private $transformer = UserTransformer::class;

    protected static function boot()
    {
        parent::boot();
        self::created(function(User $user){
            retry(5, function () use($user) {
                Mail::to($user->email)->send(new UserCreated($user));
            });
        });

        self::updated(function (User $user) {
            if ($user->isDirty('email')) {
                retry(5, function () use ($user) {
                    Mail::to($user)->send(new UserMailChange($user));
                }, 500);
            }
        });

    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'verified',
        'verification_token',
        'admin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getNameAttribute(){
        return ucwords($this->attributes['name']);
    }
    public function setNameAttribute($name){
        $this->attributes['name'] = strtolower($name);
    }
    public function setEmailAttribute($email){
        $this->attributes['email'] = strtolower($email);
    }
    public function isVerified(): bool
    {
        return $this->verified === self::VERIFIED_USER;
    }

    public function isAdmin(): bool
    {
        return $this->admin === self::ADMIN_USER;
    }

    public static function generateVerificationToken(): string
    {
        return Str::random(40);
    }

    public function getTransformerPath(): string
    {
        return $this->transformer;
    }
}
