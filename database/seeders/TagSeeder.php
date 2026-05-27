<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $tags = [
            ['name' => 'Gestion de projet', 'slug' => 'gestion-de-projet', 'description' => 'Tout ce qui concerne la gestion des projets, des méthodes et des outils.'],
            ['name' => 'Développement logiciel', 'slug' => 'developpement-logiciel', 'description' => 'Articles liés au développement de logiciels, aux langages et aux pratiques de codage.'],
            ['name' => 'Intelligence artificielle', 'slug' => 'intelligence-artificielle', 'description' => 'L\'IA, ses applications et son impact sur différents secteurs.'],
            ['name' => 'Machine Learning', 'slug' => 'machine-learning', 'description' => 'L\'apprentissage automatique et ses techniques pour l\'analyse de données.'],
            ['name' => 'Big Data', 'slug' => 'big-data', 'description' => 'Analyse et gestion de grands volumes de données dans divers secteurs.'],
            ['name' => 'Blockchain', 'slug' => 'blockchain', 'description' => 'Technologie de la blockchain, ses usages et ses implications dans différents domaines.'],
            ['name' => 'Cybersécurité', 'slug' => 'cybersecurite', 'description' => 'Protection des systèmes informatiques contre les menaces et les attaques.'],
            ['name' => 'Cloud Computing', 'slug' => 'cloud-computing', 'description' => 'Solutions informatiques basées sur le cloud et leur mise en œuvre.'],
            ['name' => 'Innovation technologique', 'slug' => 'innovation-technologique', 'description' => 'Les dernières innovations dans le domaine de la technologie et leur potentiel.'],
            ['name' => 'Agilité', 'slug' => 'agilite', 'description' => 'Les méthodes agiles pour la gestion de projets et le développement logiciel.'],
            ['name' => 'Méthodologies Scrum', 'slug' => 'methodologies-scrum', 'description' => 'La méthode Scrum pour la gestion de projets agiles.'],
            ['name' => 'Productivité', 'slug' => 'productivite', 'description' => 'Optimisation du temps et des efforts dans les projets et le travail quotidien.'],
            ['name' => 'Automatisation', 'slug' => 'automatisation', 'description' => 'Automatisation des processus et des tâches dans les projets et les entreprises.'],
            ['name' => 'IoT (Internet des objets)', 'slug' => 'iot-internet-des-objets', 'description' => 'Applications et défis liés à l\'Internet des objets.'],
            ['name' => 'Développement web', 'slug' => 'developpement-web', 'description' => 'Création et gestion de sites web, des technologies et outils utilisés.'],
            ['name' => 'Développement mobile', 'slug' => 'developpement-mobile', 'description' => 'Création d\'applications pour les plateformes mobiles.'],
            ['name' => 'Design UX/UI', 'slug' => 'design-ux-ui', 'description' => 'Conception de l\'expérience utilisateur et de l\'interface utilisateur pour les applications.'],
            ['name' => 'Leadership', 'slug' => 'leadership', 'description' => 'Compétences en leadership, gestion d\'équipe et prise de décision.'],
            ['name' => 'Management d’équipe', 'slug' => 'management-equipe', 'description' => 'La gestion et la coordination des équipes dans les projets.'],
            ['name' => 'Transformation digitale', 'slug' => 'transformation-digitale', 'description' => 'Processus de transformation numérique dans les entreprises.'],
            ['name' => 'Marketing digital', 'slug' => 'marketing-digital', 'description' => 'Stratégies et techniques de marketing utilisant les technologies numériques.'],
            ['name' => 'E-commerce', 'slug' => 'e-commerce', 'description' => 'Commerce en ligne, création de sites de vente et gestion des transactions électroniques.'],
            ['name' => 'Applications mobiles', 'slug' => 'applications-mobiles', 'description' => 'Les applications mobiles et leur impact sur les entreprises et les utilisateurs.'],
            ['name' => 'SEO (Search Engine Optimization)', 'slug' => 'seo', 'description' => 'Optimisation des sites web pour les moteurs de recherche.'],
            ['name' => 'Data Science', 'slug' => 'data-science', 'description' => 'Analyse des données massives pour extraire des informations utiles à la prise de décision.'],
            ['name' => 'SaaS (Software as a Service)', 'slug' => 'saas', 'description' => 'Modèle de service où le logiciel est proposé sur abonnement, généralement via le cloud.'],
            ['name' => 'Virtualisation', 'slug' => 'virtualisation', 'description' => 'Création de versions virtuelles de ressources informatiques physiques.'],
            ['name' => 'DevOps', 'slug' => 'devops', 'description' => 'Pratiques pour le développement et l\'opération des systèmes logiciels.'],
            ['name' => 'Réseaux sociaux', 'slug' => 'reseaux-sociaux', 'description' => 'Plateformes en ligne pour la communication et l\'interaction entre utilisateurs.'],
            ['name' => 'Startup', 'slug' => 'startup', 'description' => 'Les jeunes entreprises innovantes dans le secteur technologique.'],
            ['name' => 'FinTech', 'slug' => 'fintech', 'description' => 'Technologies appliquées au secteur financier.'],
            ['name' => 'Smart Cities', 'slug' => 'smart-cities', 'description' => 'Technologies pour la gestion et le développement des villes intelligentes.'],
            ['name' => 'Agritech', 'slug' => 'agritech', 'description' => 'Technologies appliquées à l\'agriculture pour améliorer l\'efficacité et la durabilité.'],
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag['name'],
                'slug' => $tag['slug'],
                'description' => $tag['description'],
            ]);
        }
    }
}
