<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Glossary extends Model
{
    use HasFactory;

    protected $fillable = [
        'term',
        'letter',
        'category',
        'definition',
        'example',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Glossary $glossary) {
            if (!empty($glossary->term)) {
                $glossary->letter = strtoupper(substr(trim($glossary->term), 0, 1));
            }
        });
    }
}
