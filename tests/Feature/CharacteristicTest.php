<?php

namespace Tests\Feature;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Rythme;
use App\Models\Conclusion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CharacteristicTest extends TestCase
{
    use RefreshDatabase;

    public function test_by_rythme_returns_published_articles()
    {
        // créer le rythme sans factory
        $rythme = Rythme::create(['texte' => 'rapide']);
        $conclusion = Conclusion::create(['texte' => 'fin']);
        $access = Accessibilite::create(['texte' => 'standard']);

        $user = User::factory()->create();

        $a1 = Article::create([
            'titre' => 'Pub R',
            'resume' => 'r1',
            'texte' => 't1',
            'image' => '/i1.png',
            'media' => '',
            'en_ligne' => 1,
            'nb_vues' => 0,
            'user_id' => $user->id,
            'rythme_id' => $rythme->id,
            'accessibilite_id' => $access->id,
            'conclusion_id' => $conclusion->id,
        ]);

        $a2 = Article::create([
            'titre' => 'Draft R',
            'resume' => 'r2',
            'texte' => 't2',
            'image' => '/i2.png',
            'media' => '',
            'en_ligne' => 0,
            'nb_vues' => 0,
            'user_id' => $user->id,
            'rythme_id' => $rythme->id,
            'accessibilite_id' => $access->id,
            'conclusion_id' => $conclusion->id,
        ]);

        $resp = $this->getJson(route('rythmes.show', $rythme));
        $resp->assertStatus(200);
        $data = $resp->json('articles.data');
        $this->assertCount(1, $data);
        $this->assertEquals('published', $data[0]['status']);
    }

    public function test_by_accessibilite_returns_published_articles()
    {
        $access = Accessibilite::create(['texte' => 'facile']);
        $conclusion = Conclusion::create(['texte' => 'fin']);
        $rythme = Rythme::create(['texte' => 'lent']);

        $user = User::factory()->create();

        $a1 = Article::create([
            'titre' => 'Pub A',
            'resume' => 'r1',
            'texte' => 't1',
            'image' => '/i1.png',
            'media' => '',
            'en_ligne' => 1,
            'nb_vues' => 0,
            'user_id' => $user->id,
            'rythme_id' => $rythme->id,
            'accessibilite_id' => $access->id,
            'conclusion_id' => $conclusion->id,
        ]);

        $a2 = Article::create([
            'titre' => 'Draft A',
            'resume' => 'r2',
            'texte' => 't2',
            'image' => '/i2.png',
            'media' => '',
            'en_ligne' => 0,
            'nb_vues' => 0,
            'user_id' => $user->id,
            'rythme_id' => $rythme->id,
            'accessibilite_id' => $access->id,
            'conclusion_id' => $conclusion->id,
        ]);

        $resp = $this->getJson(route('accessibilites.show', $access));
        $resp->assertStatus(200);
        $data = $resp->json('articles.data');
        $this->assertCount(1, $data);
        $this->assertEquals('published', $data[0]['status']);
    }
}
