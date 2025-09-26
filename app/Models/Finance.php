<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Finance extends Model
{
    use SoftDeletes;
    protected $table = 'finances';

    protected $guarded = ['id'];

    public function kategori(){
        return $this->belongsTo(FinanceCategory::class, 'category_id');
    }

}
