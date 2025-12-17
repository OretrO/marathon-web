<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Models\Article;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public function mesArticles() {
        return $this->hasMany(Article::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class, "user_id");
    }

    public function likes() {
        return $this->belongsToMany(Article::class, 'likes');
    }

    public function articleLikes() {
        return $this->hasMany(Like::class);
    }

    // "Les gens que JE suis"
    public function suivis() {
        return $this->belongsToMany(User::class, 'suivis', 'suiveur_id', 'suivi_id');
    }

    // "Les gens qui ME suivent"
    public function suiveurs() {
        return $this->belongsToMany(User::class, 'suivis', 'suivi_id', 'suiveur_id');
    }

    // Helper pour vérifier si l'utilisateur connecté suit déjà ce profil
    public function estSuiviPar($user_id) {
        return $this->suiveurs()->where('suiveur_id', $user_id)->exists();
    }

    // Supposons qu'on a ces relations pour les goûts
    public function rythmes() {
        return $this->belongsToMany(Rythme::class); // Exemple
    }
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Retourne une URL normalisée pour l'avatar :
     * - si avatar commence par http/https -> on renvoie tel quel
     * - si avatar est un chemin relatif (/storage/...) -> asset()
     * - sinon, renvoie l'avatar (fallback)
     * - si aucun avatar, renvoie l'image par défaut stockée en public
     */
    public function getAvatarUrlAttribute()
    {
        $avatar = $this->attributes['avatar'] ?? null;

        if (! $avatar) {
            // Image par défaut dans public/images
            return asset('images/no-profile-picture.png');
        }

        if (Str::startsWith($avatar, ['http://', 'https://'])) {
            return $avatar;
        }

        // Si c'est un chemin qui commence par 'images/', on utilise asset directement
        if (Str::startsWith($avatar, ['images/'])) {
            return asset($avatar);
        }

        // Si c'est déjà un chemin absolu commençant par '/', on le considère comme asset
        if (Str::startsWith($avatar, ['/'])) {
            return asset($avatar);
        }

        // Sinon on utilise asset directement
        return asset($avatar);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
