<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiProvider extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'identifier', 'is_active'];

    public function aiModels()
    {
        return $this->hasMany(AiModel::class);
    }
}
