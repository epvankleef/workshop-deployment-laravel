<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Score extends Model
{
    protected $fillable = ['naam', 'pogingen'];

    /**
     * De tien beste spelers: per naam het laagste aantal pogingen.
     * Bij een gelijke stand staat wie het eerst meedeed bovenaan.
     */
    public static function top10(): Collection
    {
        return static::query()
            ->selectRaw('naam, MIN(pogingen) AS pogingen')
            ->groupBy('naam')
            ->orderBy('pogingen')
            ->orderByRaw('MIN(id)')
            ->limit(10)
            ->get();
    }
}
