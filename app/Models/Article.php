<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /**
     * Les attributs qui peuvent être assignés en masse.
     * Sécurité: liste blanche explicite au lieu de $guarded = []
     */
    protected $fillable = [
        'titre',
        'resume',
        'texte',
        'image',
        'media',
        'rythme_id',
        'accessibilite_id',
        'conclusion_id',
        'user_id',
        'en_ligne',
        'nb_vues',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'en_ligne' => 'boolean',
        'nb_vues' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function editeur() {
        return $this->belongsTo(User::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class);
    }

    public function likes() {
        return $this->belongsToMany(User::class, 'likes')->withPivot("nature");
    }

    public function articleLikes() {
        return $this->hasMany(\App\Models\Like::class);
    }

    public function accessibilite() {
        return $this->belongsTo(Accessibilite::class);
    }
    

    public function conclusion() {
        return $this->belongsTo(Conclusion::class);
    }

    public function rythme() {
        return $this->belongsTo(Rythme::class);
    }

}
