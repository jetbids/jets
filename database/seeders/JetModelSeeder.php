<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JetModel;

class JetModelSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            // Gulfstream
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G650', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2012],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G650ER', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2014],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G700', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2022],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G550', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2003],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G500', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2018],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G450', 'jet_type' => 'Heavy', 'year_introduced' => 2001],
            ['manufacturer' => 'Gulfstream', 'model_name' => 'G280', 'jet_type' => 'Super Midsize', 'year_introduced' => 2011],
            
            // Bombardier
            ['manufacturer' => 'Bombardier', 'model_name' => 'Global 7500', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2018],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Global 6000', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2012],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Global 5500', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2019],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Global 5000', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2003],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Challenger 650', 'jet_type' => 'Super Midsize', 'year_introduced' => 2015],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Challenger 605', 'jet_type' => 'Super Midsize', 'year_introduced' => 2006],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Challenger 350', 'jet_type' => 'Super Midsize', 'year_introduced' => 2014],
            ['manufacturer' => 'Bombardier', 'model_name' => 'Learjet 75', 'jet_type' => 'Light', 'year_introduced' => 2013],
            
            // Dassault
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 8X', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2016],
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 7X', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2007],
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 6X', 'jet_type' => 'Ultra Long Range', 'year_introduced' => 2023],
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 2000LXS', 'jet_type' => 'Heavy', 'year_introduced' => 2013],
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 2000S', 'jet_type' => 'Heavy', 'year_introduced' => 2011],
            ['manufacturer' => 'Dassault', 'model_name' => 'Falcon 900LX', 'jet_type' => 'Heavy', 'year_introduced' => 2010],
            
            // Cessna
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation Longitude', 'jet_type' => 'Super Midsize', 'year_introduced' => 2017],
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation Latitude', 'jet_type' => 'Super Midsize', 'year_introduced' => 2015],
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation Sovereign+', 'jet_type' => 'Super Midsize', 'year_introduced' => 2014],
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation X+', 'jet_type' => 'Heavy', 'year_introduced' => 2014],
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation CJ4', 'jet_type' => 'Light', 'year_introduced' => 2010],
            ['manufacturer' => 'Cessna', 'model_name' => 'Citation M2', 'jet_type' => 'Light', 'year_introduced' => 2013],
            
            // Embraer
            ['manufacturer' => 'Embraer', 'model_name' => 'Praetor 600', 'jet_type' => 'Super Midsize', 'year_introduced' => 2019],
            ['manufacturer' => 'Embraer', 'model_name' => 'Praetor 500', 'jet_type' => 'Midsize', 'year_introduced' => 2019],
            ['manufacturer' => 'Embraer', 'model_name' => 'Legacy 650E', 'jet_type' => 'Heavy', 'year_introduced' => 2015],
            ['manufacturer' => 'Embraer', 'model_name' => 'Legacy 500', 'jet_type' => 'Midsize', 'year_introduced' => 2014],
            ['manufacturer' => 'Embraer', 'model_name' => 'Phenom 300E', 'jet_type' => 'Light', 'year_introduced' => 2018],
            ['manufacturer' => 'Embraer', 'model_name' => 'Phenom 100EV', 'jet_type' => 'Light', 'year_introduced' => 2017],
            
            // Honda
            ['manufacturer' => 'Honda', 'model_name' => 'HA-420 HondaJet', 'jet_type' => 'Light', 'year_introduced' => 2015],
            
            // Pilatus
            ['manufacturer' => 'Pilatus', 'model_name' => 'PC-24', 'jet_type' => 'Light', 'year_introduced' => 2017],
            
            // Textron (Beechcraft/Hawker)
            ['manufacturer' => 'Textron', 'model_name' => 'Beechjet 400A', 'jet_type' => 'Light', 'year_introduced' => 1986],
            ['manufacturer' => 'Textron', 'model_name' => 'Hawker 800XP', 'jet_type' => 'Midsize', 'year_introduced' => 1995],
            ['manufacturer' => 'Textron', 'model_name' => 'Hawker 4000', 'jet_type' => 'Super Midsize', 'year_introduced' => 2006],
        ];

        foreach ($models as $model) {
            JetModel::create($model);
        }
    }
}