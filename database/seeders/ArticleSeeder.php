<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        $articles = [
            ['titre' => 'Les meilleurs exercices pour se maintenir en forme', 'description' => 'Découvrez les exercices essentiels pour rester en bonne santé.', 'categories' => ['Sport', 'Nature']],
            ['titre' => 'Introduction à Laravel 11', 'description' => 'Apprenez les bases du framework PHP le plus populaire.', 'categories' => ['Développement']],
            ['titre' => 'Les dernières actualités technologiques', 'description' => 'Restez informé des dernières innovations tech.', 'categories' => ['News', 'Développement']],
            ['titre' => 'Recette de cuisine française traditionnelle', 'description' => 'Les secrets de la gastronomie française révélés.', 'categories' => ['Nourriture', 'Culture']],
            ['titre' => 'Randonnée dans les Alpes', 'description' => 'Guide complet pour explorer les montagnes alpines.', 'categories' => ['Nature', 'Voyage']],
            ['titre' => 'Top 10 des destinations de voyage 2025', 'description' => 'Les endroits à ne pas manquer cette année.', 'categories' => ['Voyage']],
            ['titre' => 'Géographie mondiale : les continents', 'description' => 'Tout savoir sur la géographie de notre planète.', 'categories' => ['Géographie']],
            ['titre' => 'Les jeux vidéo les plus attendus', 'description' => 'Preview des sorties gaming de l\'année.', 'categories' => ['Gaming']],
            ['titre' => 'Histoire de l\'art moderne', 'description' => 'Plongez dans l\'univers de l\'art contemporain.', 'categories' => ['Culture']],
            ['titre' => 'Analyse économique du marché français', 'description' => 'Comprendre les enjeux économiques actuels.', 'categories' => ['Économie']],
            ['titre' => 'Marathon de Paris : préparation complète', 'description' => 'Comment se préparer pour votre premier marathon.', 'categories' => ['Sport']],
            ['titre' => 'React vs Vue : quel framework choisir ?', 'description' => 'Comparaison détaillée des deux frameworks JavaScript.', 'categories' => ['Développement']],
            ['titre' => 'Actualités politiques internationales', 'description' => 'Les événements qui façonnent le monde.', 'categories' => ['News']],
            ['titre' => 'Cuisine végétarienne pour débutants', 'description' => 'Des recettes simples et savoureuses sans viande.', 'categories' => ['Nourriture', 'Nature']],
            ['titre' => 'Protection de l\'environnement', 'description' => 'Gestes écologiques pour préserver la planète.', 'categories' => ['Nature']],
            ['titre' => 'Voyage au Japon : guide pratique', 'description' => 'Tout ce qu\'il faut savoir avant de partir.', 'categories' => ['Voyage', 'Culture']],
            ['titre' => 'Les capitales européennes à visiter', 'description' => 'Tour d\'horizon des plus belles villes d\'Europe.', 'categories' => ['Géographie', 'Voyage']],
            ['titre' => 'E-sport : la révolution du gaming', 'description' => 'Comment le gaming est devenu un sport professionnel.', 'categories' => ['Gaming', 'Sport']],
            ['titre' => 'Cinéma français : les classiques', 'description' => 'Les films qui ont marqué l\'histoire du cinéma.', 'categories' => ['Culture']],
            ['titre' => 'Investissement et épargne en 2025', 'description' => 'Conseils pour gérer votre argent intelligemment.', 'categories' => ['Économie']],
            ['titre' => 'Yoga et méditation pour tous', 'description' => 'Initiation aux pratiques de bien-être.', 'categories' => ['Sport', 'Nature']],
            ['titre' => 'Intelligence artificielle et développement', 'description' => 'L\'IA au service des développeurs.', 'categories' => ['Développement', 'News']],
            ['titre' => 'Tendances mode et lifestyle', 'description' => 'Ce qui fait le buzz cette saison.', 'categories' => ['News', 'Culture']],
            ['titre' => 'Pâtisserie française : les grands classiques', 'description' => 'Maîtrisez l\'art de la pâtisserie.', 'categories' => ['Nourriture']],
            ['titre' => 'Observation des oiseaux en France', 'description' => 'Guide ornithologique pour passionnés.', 'categories' => ['Nature']],
            ['titre' => 'Road trip en Amérique du Nord', 'description' => 'Itinéraire pour un voyage inoubliable.', 'categories' => ['Voyage']],
            ['titre' => 'Les océans et leurs mystères', 'description' => 'Exploration des profondeurs marines.', 'categories' => ['Géographie', 'Nature']],
            ['titre' => 'Nouveaux jeux indépendants à découvrir', 'description' => 'Les pépites du gaming indépendant.', 'categories' => ['Gaming']],
            ['titre' => 'Musées parisiens : guide complet', 'description' => 'Les incontournables de la capitale culturelle.', 'categories' => ['Culture', 'Voyage']],
            ['titre' => 'Économie circulaire et développement durable', 'description' => 'Vers un modèle économique responsable.', 'categories' => ['Économie', 'Nature']],
        ];

        foreach ($articles as $index => $articleData) {
            // Contenu généré aléatoirement
            $contenu = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.\n\n";
            $contenu .= "Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.\n\n";
            $contenu .= "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.\n\n";
            $contenu .= "Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";

            // Créer l'article
            $article = Article::create([
                'titre' => $articleData['titre'],
                'slug' => Str::slug($articleData['titre']),
                'description' => $articleData['description'],
                'contenu' => $contenu,
                'image' => 'https://picsum.photos/800/400?random=' . ($index + 1),
                'date_publication' => now()->subDays(rand(1, 30)),
                'user_id' => $users->random()->id,
            ]);

            // Attacher les catégories
            $categoryIds = [];
            foreach ($articleData['categories'] as $categoryName) {
                $category = $categories->firstWhere('name', $categoryName);
                if ($category) {
                    $categoryIds[] = $category->id;
                }
            }
            $article->categories()->attach($categoryIds);
        }
    }
}
