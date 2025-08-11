<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Path to your data file
        $dataFile = storage_path('app\cities-data.txt');
        
        // Read the file
        $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        // Skip the header row if it exists
        array_shift($lines);
        
        $batch = [];
        $batchSize = 1000;
        $total = 0;
        
        // First, get all countries from the database to map names to IDs
        $countries = DB::table('countries')->pluck('id', 'name')->all();
        
        foreach ($lines as $line) {
            // Split the line by tabs (since it's a TSV file)
            $parts = explode("\t", $line);
            
            if (count($parts) < 2) {
                continue; // Skip invalid lines
            }
            
            $stateName = trim($parts[0]);
            $countryName = trim($parts[1]);
            
            // Clean up any encoding issues
            $stateName = $this->cleanString($stateName);
            $countryName = $this->cleanString($countryName);
            
            // Find or create country
            $countryId = $this->getCountryId($countryName, $countries);
            
            // Add to batch
            $batch[] = [
                'name' => $stateName,
                'country_id' => $countryId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Insert in batches
            if (count($batch) >= $batchSize) {
                DB::table('cities')->insert($batch);
                $total += count($batch);
                $this->command->info("Inserted {$total} records...");
                $batch = [];
            }
        }
        
        // Insert remaining records
        if (!empty($batch)) {
            DB::table('cities')->insert($batch);
            $total += count($batch);
        }
        
        $this->command->info("Total of {$total} cities inserted.");
    }
    
    /**
     * Get country ID by name, create if doesn't exist
     */
    protected function getCountryId($countryName, &$countries)
    {
        // Check if we already have this country in our array
        if (isset($countries[$countryName])) {
            return $countries[$countryName];
        }
        
        // Create new country
        $countryId = DB::table('countries')->insertGetId([
            'name' => $countryName,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Add to our countries array for future reference
        $countries[$countryName] = $countryId;
        
        return $countryId;
    }
    
    /**
     * Clean up string encoding issues
     */
    protected function cleanString($string)
    {
        // Fix common encoding issues seen in the data
        $replacements = [
            '脜聧' => 'ā',
            '脙芦' => 'ë',
            '脙搂' => 'ç',
            '脙聽' => 'í',
            '脙虏' => 'ò',
            '脙隆' => 'ú',
            '脙漏' => 'é',
            '脙颅' => 'í',
            '脙鲁' => 'ó',
            '脢禄' => 'ū',
            '脙篓' => 'è',
            '脙炉' => 'â',
            '脙漏' => 'é',
            '脙颅' => 'í',
            '脙隆' => 'ú',
            '脙芦' => 'ë',
            '脙搂' => 'ç',
            '脙聽' => 'í',
            '脙虏' => 'ò',
        ];
        
        return strtr($string, $replacements);
    }
}
