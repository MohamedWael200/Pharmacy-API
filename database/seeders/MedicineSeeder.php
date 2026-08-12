<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\Pharmacy;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = Pharmacy::all();

        $medicines = [
            [
                'name' => 'Panadol Extra',
                'scientific_name' => 'Paracetamol + Caffeine',
                'barcode' => '6224000000011',
                'category' => 'Pain Relief',
                'manufacturer' => 'GSK',
                'dosage' => '500mg',
                'type' => 'tablet',
            ],
            [
                'name' => 'Augmentin 1g',
                'scientific_name' => 'Amoxicillin + Clavulanic Acid',
                'barcode' => '6224000000028',
                'category' => 'Antibiotics',
                'manufacturer' => 'GSK',
                'dosage' => '1g',
                'type' => 'tablet',
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'scientific_name' => 'Ascorbic Acid',
                'barcode' => '6224000000035',
                'category' => 'Vitamins & Supplements',
                'manufacturer' => 'Sandoz',
                'dosage' => '1000mg',
                'type' => 'tablet',
            ],
            [
                'name' => 'Congestal',
                'scientific_name' => 'Paracetamol + Phenylephrine + Chlorpheniramine',
                'barcode' => '6224000000042',
                'category' => 'Cold & Flu',
                'manufacturer' => 'EIPICO',
                'dosage' => 'Standard',
                'type' => 'tablet',
            ],
            [
                'name' => 'Brufen Syrup',
                'scientific_name' => 'Ibuprofen',
                'barcode' => '6224000000059',
                'category' => 'Pain Relief',
                'manufacturer' => 'Abbott',
                'dosage' => '100mg/5ml',
                'type' => 'syrup',
            ],
        ];

        foreach ($medicines as $data) {
            $category = Category::where('name', $data['category'])->first();

            $medicine = Medicine::create([
                'category_id' => $category->id,
                'name' => $data['name'],
                'scientific_name' => $data['scientific_name'],
                'barcode' => $data['barcode'],
                'manufacturer' => $data['manufacturer'],
                'dosage' => $data['dosage'],
                'type' => $data['type'],
            ]);

            // stock it at every seeded pharmacy with slightly different price/qty
            foreach ($pharmacies as $i => $pharmacy) {
                Inventory::create([
                    'pharmacy_id' => $pharmacy->id,
                    'medicine_id' => $medicine->id,
                    'quantity' => 50 + ($i * 10),
                    'price' => rand(20, 200),
                    'expiration_date' => now()->addMonths(12 + $i),
                    'batch_number' => 'BATCH-' . $medicine->id . '-' . ($i + 1),
                ]);
            }
        }
    }
}
