<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Furniture extends Model
{
    protected $fillable = ['title'];

    public function orders()
    {
        return $this->HasMany(Order::class);
    }
}
