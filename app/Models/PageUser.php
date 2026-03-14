<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageUser extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'contact_number',
        'page_followers',
        'page_link'
    ];
}
