<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalPicture extends Model
{
    protected $table = 'animal_pictures';

    protected $guarded = [];

    public $timestamps = false;
}
