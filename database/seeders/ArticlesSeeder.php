<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;        // N'oubliez pas d'importer ces modèles
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;

use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder {

    public function run(): void {
        $faker = Factory::create('fr_FR');

        // 1. On récupère les IDs existants pour éviter les plantages
        $userIds = User::pluck('id')->toArray();
        $rythmeIds = Rythme::pluck('id')->toArray();
        // Si ces tables existent, décommentez les lignes ci-dessous :
        // $accessIds = Accessibilite::pluck('id')->toArray();
        // $conclIds = Conclusion::pluck('id')->toArray();

        // Si aucun user n'existe, on arrête tout pour éviter l'erreur
        if(empty($userIds)) {
            $this->command->warn("Aucun utilisateur trouvé ! Lancez le UserSeeder avant.");
            return;
        }

        // ---------------------------------------------------
        // ARTICLE 1 : Au clair de la lune
        // ---------------------------------------------------
        $titre = "Au clair de la lune";
        $texte = "Ah, Au clair de la lune, cette ballade intemporelle..."; // (J'ai raccourci pour la lisibilité)
        $resume = "Un homme cherche désespérément une bougie...";

        Article::create([
            'titre' => $titre,
            'resume' => $resume,
            'texte' => $texte,
            'image' => '/images/au-clair-de-la-lune.jpg',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 50,
            "user_id" => $userIds[0] ?? 1, // Prend le 1er ID réel
            "rythme_id" => 1,
            "accessibilite_id" => 3,
            "conclusion_id" => 1,
        ]);

        // ---------------------------------------------------
        // BOUCLE DES 50 ARTICLES
        // ---------------------------------------------------
        // AJOUT DES ACCOLADES { ICI
        for($i = 1; $i <= 50; $i++) {

            $numImage = $faker->numberBetween(1, 15);

            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100, 2),
                'texte' => $faker->realTextBetween(160, 500, 2),
                'image' => "/images/article{$numImage}.svg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',

                // On pioche un ID existant au hasard pour éviter les erreurs SQL
                "user_id" =>  $faker->randomElement($userIds),
                "rythme_id" => !empty($rythmeIds) ? $faker->randomElement($rythmeIds) : 1,

                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),

                "en_ligne" => $faker->boolean(80), // Plus propre que numberBetween(0,1)
                "nb_vues" => $faker->numberBetween(0, 500),
            ]);

        } // FERMETURE DE L'ACCOLADE ICI
    }
}