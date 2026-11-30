<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'admin_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'thumbnail_alt',
        'status',
        'views_count',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    /**
     * Author relation.
     *
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Category relation.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Tags relation.
     *
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    /**
     * Comments relation.
     *
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'article_id');
    }

    /**
     * Approved comments relation.
     *
     * @return HasMany<Comment, $this>
     */
    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class, 'article_id')->where('is_approved', true);
    }

    /**
     * Scope a query to only include published articles.
     *
     * @param  Builder<Article>  $query
     * @return Builder<Article>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', 'published')
              ->orWhere(function (Builder $sub) {
                  $sub->where('status', 'scheduled')
                      ->whereNotNull('published_at')
                      ->where('published_at', '<=', now());
              });
        });
    }

    /**
     * Calculate estimated reading time in minutes.
     */
    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = (int) ceil($wordCount / 180);

        return max(1, $minutes);
    }

    /**
     * Get clean alt text for thumbnail.
     */
    public function getThumbnailAltAttribute(): string
    {
        return !empty($this->attributes['thumbnail_alt'])
            ? $this->attributes['thumbnail_alt']
            : ($this->title . ' — Edukasi RumahCraft');
    }

    /**
     * Get clean thumbnail URL with bulletproof fallback.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail)) {
            // Jika thumbnail berupa URL eksternal penuh
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }

            // Cek file lokal relatif langsung
            if (file_exists(public_path($this->thumbnail))) {
                return asset($this->thumbnail);
            }

            // Cek di subfolder uploads
            if (file_exists(public_path('uploads/' . $this->thumbnail))) {
                return asset('uploads/' . $this->thumbnail);
            }

            // Cek di subfolder uploads/thumbnails
            if (file_exists(public_path('uploads/thumbnails/' . basename($this->thumbnail)))) {
                return asset('uploads/thumbnails/' . basename($this->thumbnail));
            }

            // Cek di subfolder images/dummy
            if (file_exists(public_path('images/dummy/' . basename($this->thumbnail)))) {
                return asset('images/dummy/' . basename($this->thumbnail));
            }
        }

        // Fallback otomatis dummy berkualitas tinggi sesuai kategori pembahasan
        $categorySlug = $this->category?->slug ?? '';
        $titleLower = strtolower($this->title ?? '');

        // 1. Prioritas Utama: Berdasarkan Kategori
        if (str_contains($categorySlug, 'perawatan') || str_contains($categorySlug, 'rumah-tangga')) {
            return asset('images/dummy/default-maintenance.svg');
        }
        if (str_contains($categorySlug, 'keramik') || str_contains($categorySlug, 'lantai')) {
            return asset('images/dummy/default-ceramic.svg');
        }
        if (str_contains($categorySlug, 'pipa') || str_contains($categorySlug, 'sanitasi')) {
            return asset('images/dummy/default-plumbing.svg');
        }
        if (str_contains($categorySlug, 'pondasi') || str_contains($categorySlug, 'konstruksi')) {
            return asset('images/dummy/default-construction.svg');
        }

        // 2. Prioritas Kedua: Berdasarkan Kata Kunci Judul
        if (str_contains($titleLower, 'lemak') || str_contains($titleLower, 'cuci') || str_contains($titleLower, 'rawat') || str_contains($titleLower, 'perawatan')) {
            return asset('images/dummy/default-maintenance.svg');
        }
        if (str_contains($titleLower, 'keramik') || str_contains($titleLower, 'nat') || str_contains($titleLower, 'lantai') || str_contains($titleLower, 'granit')) {
            return asset('images/dummy/default-ceramic.svg');
        }
        if (str_contains($titleLower, 'pipa') || str_contains($titleLower, 'saluran') || str_contains($titleLower, 'sifon') || str_contains($titleLower, 'kran') || str_contains($titleLower, 'toilet')) {
            return asset('images/dummy/default-plumbing.svg');
        }
        if (str_contains($titleLower, 'pondasi') || str_contains($titleLower, 'tanah') || str_contains($titleLower, 'dinding') || str_contains($titleLower, 'retak') || str_contains($titleLower, 'sloof') || str_contains($titleLower, 'beton')) {
            return asset('images/dummy/default-construction.svg');
        }

        return asset('images/dummy/default-architecture.svg');
    }
}
