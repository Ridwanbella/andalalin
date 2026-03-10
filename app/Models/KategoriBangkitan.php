<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBangkitan extends Model
{
    protected $table = 'kategori_bangkitan';

    protected $fillable = ['parent_id', 'level', 'nama', 'keterangan', 'sort_order'];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    public function scopeByLevel($query, string $level)
    {
        return $query->where('level', $level)->orderBy('sort_order');
    }
}
