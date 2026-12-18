<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    use \App\Models\Concerns\HasTranslations;

    use HasFactory;
    protected $fillable=['name','icon','image','description','status','slug'];
    public function departments():HasMany
    {
        return $this->hasMany(Department::class);
    }
      protected $casts = [
        'status' => 'boolean'
    ];
}
