<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceCategory extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function finances()
    {
        return $this->hasMany(Finance::class, 'category_id');
    }
}
