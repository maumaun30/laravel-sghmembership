<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RalfModel extends Model
{

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('is_deleted', false);
    }

    public static function getList($whereFilter = null, $limit = null)
    {
        $query = static::where('is_active', true)
            ->where('is_deleted', false);

        if ($whereFilter !== null) {
            if (is_numeric($whereFilter)) {
                $query->where((new static)->getKeyName(), $whereFilter);
            } else {
                $query->where($whereFilter);
            }
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    // Add more shared functions here (e.g. softDelete, insertBatch, etc.)
}