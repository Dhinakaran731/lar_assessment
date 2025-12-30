<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = ['email', 'name', 'logged_in', 'login_at'];
    
    protected $casts = [
        'logged_in' => 'boolean',
        'invited_at' => 'datetime',
        'login_at' => 'datetime',
    ];
    
    public function scopePending($query)
    {
        return $query->where('logged_in', 0);
    }
}
