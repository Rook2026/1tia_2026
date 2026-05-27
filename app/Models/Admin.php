<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model{

    use HasFactory;

    // Définir les attributs qui peuvent être affectés en masse
    protected $fillable = [
        'firstname',
        'lastname',
        'username',
        'email',
        'phone',
        'avatar',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'lang',
        'profile_picture',
        'email_code',
        'resend_time',
        'email_code_expires_at',
        'password_reset_token',
        'password_reset_expires_at',
    ];
    public function documents(){
        return $this->morphMany(Document::class, 'user');
    }
    public function comments(){
        return $this->morphMany(Comment::class, 'author');
    }

    public function givenReviews(){
        return $this->morphMany(Review::class, 'reviewer');
    }

}
