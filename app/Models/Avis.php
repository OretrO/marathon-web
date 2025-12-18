<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{

    protected $table = 'avis';

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'contenu',
        'user_id',
        'article_id',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function article() {
        return $this->belongsTo(Article::class);
    }

}
