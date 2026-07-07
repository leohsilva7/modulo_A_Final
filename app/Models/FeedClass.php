<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedClass extends Model
{
    protected $table = 'feed_classes';

    protected $guarded = [];

    public $timestamps = false;
}
