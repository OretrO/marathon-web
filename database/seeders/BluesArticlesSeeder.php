<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class BluesArticlesSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'titre' => 'The Sky is Crying - Gary BB Coleman',
                'resume' => 'Une interprétation émouvante du classique blues où Gary BB Coleman délivre toute la mélancolie et la profondeur de ce standard intemporel.',
                'texte' => 'The Sky is Crying est l\'un des morceaux les plus emblématiques du blues, et Gary BB Coleman lui rend un hommage magistral. Ce titre, écrit à l\'origine par Elmore James en 1959, est devenu un véritable hymne de la tristesse et de la perte dans le monde du blues.<br /><br />Gary BB Coleman, avec sa voix puissante et son jeu de guitare expressif, capture parfaitement l\'essence de ce classique. Chaque note semble pleurer avec le ciel, évoquant des images de pluie tombant sur des âmes tourmentées. Le morceau raconte l\'histoire d\'un amour perdu, où le narrateur observe le ciel pleurer à sa place, incapable d\'exprimer sa propre douleur.<br /><br />L\'arrangement musical reste fidèle à la tradition du Chicago blues, avec une guitare slide poignante qui dialogue avec la voix rugueuse de Coleman. Les breaks instrumentaux permettent à la guitare de s\'exprimer pleinement, créant des moments d\'émotion pure qui transportent l\'auditeur dans les profondeurs du blues authentique.<br /><br />Cette interprétation rappelle pourquoi The Sky is Crying reste un pilier du répertoire blues. C\'est une leçon magistrale sur la façon dont la musique peut exprimer des émotions que les mots seuls ne peuvent capturer. Un morceau essentiel pour tout amateur de blues qui se respecte.<br /><br /><strong style="color: #ff6b35;">🎸 Artiste Premium</strong> - Écoutez la version complète avec notre lecteur audio intégré !',
                'image' => '/images/assets_blues_articles/blues-article-1.avif',
                'media' => '/images/assets_blues_articles/blues-audio-1.mp3',
                'en_ligne' => 1,
                'nb_vues' => 156,
                'user_id' => 1,
                'rythme_id' => 1,
                'accessibilite_id' => 1,
                'conclusion_id' => 2,
            ],
            [
                'titre' => 'I\'ll Play The Blues For You - Joe Bonamassa Live',
                'resume' => 'Performance électrisante de Joe Bonamassa au Greek Theatre, démontrant son incroyable maîtrise de la guitare et sa passion pour le blues traditionnel.',
                'texte' => 'Joe Bonamassa est sans conteste l\'un des guitaristes blues les plus talentueux de notre époque, et sa performance live de "I\'ll Play The Blues For You" au Greek Theatre en est la preuve éclatante. Ce concert capture l\'essence même de ce qui rend le blues si captivant : l\'émotion brute, la virtuosité technique et une connexion profonde avec le public.<br /><br />Le morceau, écrit à l\'origine par Jerry Beach et rendu célèbre par Albert King dans les années 1970, trouve une nouvelle vie sous les doigts de Bonamassa. Sa guitare Gibson pleure, hurle et chante avec une intensité qui rappelle les grands maîtres tout en apportant une touche moderne et personnelle.<br /><br />Ce qui rend cette performance particulièrement remarquable, c\'est la façon dont Bonamassa honore la tradition du blues tout en y insufflant son propre style. Les solos de guitare sont à la fois respectueux de l\'héritage d\'Albert King et audacieusement innovants, démontrant une compréhension profonde du langage blues.<br /><br />L\'atmosphère du Greek Theatre ajoute une dimension supplémentaire à la performance. On peut sentir l\'énergie du public, captivé par chaque note, chaque bend, chaque vibrato. C\'est le blues live à son meilleur : puissant, émotionnel et absolument inoubliable. Un témoignage que le blues est bien vivant et continue de toucher les cœurs à travers les générations.<br /><br /><strong style="color: #ff6b35;">🎵 Live Performance</strong> - Profitez de cet enregistrement live exclusif avec notre player !',
                'image' => '/images/assets_blues_articles/blues-article-2.avif',
                'media' => '/images/assets_blues_articles/blues-audio-2.mp3',
                'en_ligne' => 1,
                'nb_vues' => 243,
                'user_id' => 1,
                'rythme_id' => 2,
                'accessibilite_id' => 2,
                'conclusion_id' => 1,
            ],
            [
                'titre' => 'Blues Has Got Me - Pete Gage',
                'resume' => 'Un témoignage authentique de la puissance du blues par Pete Gage, vétéran britannique de la scène blues qui livre ici une performance pleine d\'âme.',
                'texte' => 'Pete Gage, figure emblématique du blues britannique et ancien membre du Dr. Feelgood, démontre avec "Blues Has Got Me" qu\'il maîtrise parfaitement l\'art de transmettre les émotions à travers la musique blues. Ce titre est un véritable manifeste pour tous ceux qui ont été touchés par le blues et ne peuvent plus s\'en passer.<br /><br />La voix rauque et expérimentée de Gage raconte l\'histoire d\'une relation addictive avec le blues - pas seulement comme style musical, mais comme mode de vie. Les paroles expriment cette emprise irrésistible que le blues peut avoir sur une âme, transformant les difficultés de la vie en art musical.<br /><br />L\'instrumentation est délibérément simple mais efficace, laissant la place à l\'émotion brute. La guitare de Gage, jouée avec des années d\'expérience, dialogue avec sa voix dans un échange authentique qui rappelle les racines du delta blues tout en maintenant une énergie rock \'n\' roll caractéristique du rhythm and blues britannique.<br /><br />Ce qui rend "Blues Has Got Me" particulièrement touchant, c\'est son honnêteté. Gage ne cherche pas à impressionner avec des techniques complexes, mais plutôt à partager une vérité universelle : une fois que le blues vous a attrapé, il ne vous lâche plus. Et franchement, qui voudrait qu\'il le fasse ? C\'est cette authenticité qui fait de Pete Gage un véritable gardien de la tradition blues.<br /><br /><strong style="color: #ff6b35;">🎼 British Blues Legend</strong> - Découvrez ce classique avec notre lecteur haute qualité !',
                'image' => '/images/assets_blues_articles/blues-article-3.avif',
                'media' => '/images/assets_blues_articles/blues-audio-3.mp3',
                'en_ligne' => 1,
                'nb_vues' => 189,
                'user_id' => 1,
                'rythme_id' => 3,
                'accessibilite_id' => 2,
                'conclusion_id' => 3,
            ],
            [
                'titre' => 'I Got The Blues - Sam Myers',
                'resume' => 'Sam Myers livre une performance viscérale de blues pur et dur, portée par son harmonica légendaire et sa voix profonde chargée d\'expérience.',
                'texte' => 'Sam Myers, harmoniciste et chanteur légendaire du blues du Mississippi, offre avec "I Got The Blues" un exemple parfait de ce qu\'est le blues traditionnel du Delta. Myers, qui a travaillé avec des légendes comme Elmore James, apporte à ce morceau toute l\'authenticité et la profondeur d\'un bluesman qui a vécu ce qu\'il chante.<br /><br />"I Got The Blues" est une déclaration simple mais puissante. Pas de fioritures, pas de production excessive - juste la voix graveleuse de Myers, son harmonica plaintif et un groove qui remue l\'âme. C\'est le blues dans sa forme la plus pure et la plus honnête, un témoignage direct des racines africaines-américaines de ce genre musical.<br /><br />L\'harmonica de Myers est particulièrement remarquable dans ce morceau. Chaque note semble sortir des profondeurs de son âme, créant des mélodies qui pleurent, gémissent et célèbrent tout à la fois. C\'est cette capacité à faire parler l\'harmonica comme une voix humaine qui a fait de Myers un maître respecté de son instrument.<br /><br />Ce titre rappelle que le blues n\'est pas seulement un genre musical, mais une expression cathartique de l\'expérience humaine. La douleur, la joie, la lutte, la résilience - tout est là dans ces quelques minutes de musique brute et non filtrée. Sam Myers nous rappelle pourquoi le blues reste pertinent et nécessaire, génération après génération. C\'est le son de la vérité humaine mise en musique.<br /><br /><strong style="color: #ff6b35;">🎺 Delta Blues Master</strong> - Plongez dans le blues authentique avec notre player audio !',
                'image' => '/images/assets_blues_articles/blues-article-4.avif',
                'media' => '/images/assets_blues_articles/blues-audio-4.mp3',
                'en_ligne' => 1,
                'nb_vues' => 127,
                'user_id' => 1,
                'rythme_id' => 1,
                'accessibilite_id' => 1,
                'conclusion_id' => 1,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::create($articleData);
        }
    }
}
