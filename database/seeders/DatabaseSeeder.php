<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Internship;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@stageconnect.test'],
            ['name' => 'Administrateur StageConnect', 'password' => 'password', 'role' => 'admin', 'is_active' => true],
        );

        $categoryNames = [
            'Développement web',
            'Data et intelligence artificielle',
            'Marketing digital',
            'Finance et gestion',
            'Ressources humaines',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function (string $name) {
            $category = Category::updateOrCreate(
                ['name' => $name],
                ['description' => 'Stages et missions en '.$name.'.'],
            );

            return [$name => $category];
        });

        $companies = collect([
            ['email' => 'recrutement@atlas-tech.test', 'name' => 'Atlas Tech', 'sector' => 'Technologies'],
            ['email' => 'talents@novadata.test', 'name' => 'Nova Data', 'sector' => 'Data et conseil'],
            ['email' => 'jobs@greenwave.test', 'name' => 'GreenWave', 'sector' => 'Environnement'],
            ['email' => 'rh@creatifstudio.test', 'name' => 'Creatif Studio', 'sector' => 'Communication'],
        ])->map(function (array $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => 'password', 'role' => 'company', 'is_active' => true],
            );

            return CompanyProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => $data['name'],
                    'sector' => $data['sector'],
                    'location' => 'Casablanca',
                    'description' => $data['name'].' accueille des stagiaires et accompagne leur progression.',
                    'website' => 'https://example.com',
                ],
            );
        });

        $students = collect(range(1, 6))->map(function (int $number) {
            $email = "etudiant{$number}@stageconnect.test";
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => fake()->name(),
                    'password' => 'password',
                    'role' => 'student',
                    'is_active' => true,
                ],
            );

            return StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'university' => 'Université Hassan II',
                    'study_level' => 'Bac+3',
                    'specialization' => 'Informatique',
                    'location' => 'Casablanca',
                    'skills' => ['PHP', 'Laravel', 'SQL'],
                    'cv_path' => 'seed/stageconnect-demo-cv.pdf',
                    'bio' => 'Étudiant motivé à la recherche d’une expérience professionnelle.',
                ],
            );
        });

        $internships = [
            ['Développeur Laravel junior', 'Développement web', 'Casablanca', 'Stage pré-embauche'],
            ['Développeur frontend', 'Développement web', 'Rabat', 'Stage de fin d’études'],
            ['Assistant data analyst', 'Data et intelligence artificielle', 'Casablanca', 'Stage d’été'],
            ['Analyste données junior', 'Data et intelligence artificielle', 'Rabat', 'Stage de fin d’études'],
            ['Assistant marketing digital', 'Marketing digital', 'Marrakech', 'Stage d’été'],
            ['Community manager stagiaire', 'Marketing digital', 'Casablanca', 'Stage conventionné'],
            ['Assistant contrôle de gestion', 'Finance et gestion', 'Rabat', 'Stage de fin d’études'],
            ['Assistant comptable', 'Finance et gestion', 'Casablanca', 'Stage conventionné'],
            ['Assistant recrutement', 'Ressources humaines', 'Casablanca', 'Stage d’été'],
            ['Chargé de formation stagiaire', 'Ressources humaines', 'Rabat', 'Stage conventionné'],
            ['Développeur PHP', 'Développement web', 'Tanger', 'Stage pré-embauche'],
            ['Intégrateur web', 'Développement web', 'Marrakech', 'Stage d’été'],
            ['Data engineer stagiaire', 'Data et intelligence artificielle', 'Tanger', 'Stage de fin d’études'],
            ['Assistant communication', 'Marketing digital', 'Rabat', 'Stage conventionné'],
            ['Assistant administratif et financier', 'Finance et gestion', 'Marrakech', 'Stage d’été'],
        ];

        $internshipRecords = collect();

        foreach ($internships as $index => [$title, $categoryName, $location, $type]) {
            $company = $companies[$index % $companies->count()];
            $deadline = now()->addDays(20 + $index);

            $internshipRecords->push(Internship::updateOrCreate(
                ['company_id' => $company->id, 'title' => $title],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'description' => "Rejoignez {$company->company_name} pour contribuer à des projets concrets et développer vos compétences professionnelles.",
                    'requirements' => 'Formation pertinente, motivation, curiosité et capacité à travailler en équipe.',
                    'domain' => $categoryName,
                    'location' => $location,
                    'internship_type' => $type,
                    'duration' => '3 mois',
                    'start_date' => now()->addMonth()->toDateString(),
                    'deadline' => $deadline->toDateString(),
                    'status' => 'active',
                ],
            ));
        }

        $cvPath = 'seed/stageconnect-demo-cv.pdf';
        if (! Storage::disk('local')->put($cvPath, $this->demoCvPdf())) {
            throw new RuntimeException('Impossible d’écrire le CV de démonstration.');
        }

        $students->each(function (StudentProfile $student, int $index) use ($internshipRecords, $cvPath) {
            $internship = $internshipRecords[$index];
            $student->applications()->updateOrCreate(
                ['internship_id' => $internship->id],
                [
                    'cv_path' => $cvPath,
                    'cover_letter' => 'Je souhaite rejoindre votre équipe afin de mettre en pratique mes compétences.',
                    'status' => ['pending', 'accepted', 'rejected'][$index % 3],
                    'applied_at' => now()->subDays($index),
                ],
            );

            $student->favoriteInternships()->syncWithoutDetaching([
                $internshipRecords[$index + 5]->id,
                $internshipRecords[$index + 6]->id,
            ]);
        });
    }

    private function demoCvPdf(): string
    {
        $content = "BT\n/F1 16 Tf\n50 740 Td\n(StageConnect Demo CV) Tj\n0 -28 Td\n/F1 11 Tf\n(Exemple de CV pour les donnees de demonstration.) Tj\nET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($content)." >>\nstream\n".$content."\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $crossReferenceOffset = strlen($pdf);
        $pdf .= "xref\n0 ".count($offsets)."\n0000000000 65535 f \n";

        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf
            ."trailer\n<< /Size ".count($offsets)." /Root 1 0 R >>\n"
            ."startxref\n{$crossReferenceOffset}\n%%EOF\n";
    }
}
