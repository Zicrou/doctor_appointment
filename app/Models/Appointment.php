<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\HasUuid;
// #[Fillable(['name', 'email', 'password'])]
// #[Hidden(['password', 'remember_token'])]
class Appointment extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuid;

    protected $fillable = ['user_id', 'doctor_id', 'availability_id', 'date', 'time', 'address', 'meeting_link', 'status'];
    
    public function user()

    {

        return $this->belongsTo(User::class);

    }

    public function doctor()

    {

        return $this->belongsTo(User::class,'doctor_id');

    }

    public function availability()

    {

        return $this->belongsTo(Availability::class);

    }
}
