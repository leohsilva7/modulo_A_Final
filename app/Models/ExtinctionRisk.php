<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtinctionRisk extends Model
{
    protected $table = 'extinction_risks';

    protected $guarded = [];

    public $timestamps = false;
}
