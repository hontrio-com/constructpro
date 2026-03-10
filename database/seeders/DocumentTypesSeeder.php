<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentType;

class DocumentTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => 'DISP_PLATA',
                'name' => 'Dispoziție de Plată',
                'template_view' => 'documents.templates.dispozitie-plata',
                'prefix' => 'DP',
            ],
            [
                'code' => 'DISP_INCASARE',
                'name' => 'Dispoziție de Încasare',
                'template_view' => 'documents.templates.dispozitie-incasare',
                'prefix' => 'DI',
            ],
            [
                'code' => 'ORD_DEPLASARE',
                'name' => 'Ordin de Deplasare',
                'template_view' => 'documents.templates.ordin-deplasare',
                'prefix' => 'OD',
            ],
            [
                'code' => 'DECONT',
                'name' => 'Decont Cheltuieli Deplasare',
                'template_view' => 'documents.templates.decont',
                'prefix' => 'DC',
            ],
            [
                'code' => 'ADEVERINTA',
                'name' => 'Adeverință Salariat',
                'template_view' => 'documents.templates.adeverinta',
                'prefix' => 'ADV',
            ],
            [
                'code' => 'ADEVERINTA_VEC',
                'name' => 'Adeverință Vechime',
                'template_view' => 'documents.templates.adeverinta-vechime',
                'prefix' => 'AV',
            ],
            [
                'code' => 'PROC_VERBAL',
                'name' => 'Proces Verbal',
                'template_view' => 'documents.templates.proces-verbal',
                'prefix' => 'PV',
            ],
            [
                'code' => 'NIR',
                'name' => 'Notă de Intrare-Recepție',
                'template_view' => 'documents.templates.nir',
                'prefix' => 'NIR',
            ],
        ];

        foreach ($types as $type) {
            DocumentType::firstOrCreate(['code' => $type['code']], $type);
        }
    }
}