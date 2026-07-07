<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExcludedAnimal extends Model
{
    protected $table = 'excluded_animals';

    protected $guarded = [];

    public $timestamps = false;
}
