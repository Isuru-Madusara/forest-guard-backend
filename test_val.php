<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = new \Illuminate\Http\Request();
$req->merge([
    'forest_area_id' => 1,
    'requested_trees' => 9,
    'species_name' => 'kottamba',
    'reason' => 'make doors',
    'planned_date' => '07/18/2026',
    'planned_time' => '12:31 AM'
]);

$validator = \Illuminate\Support\Facades\Validator::make($req->all(), [
    'forest_area_id' => 'required|exists:forest_areas,area_id',
    'requested_trees' => 'required|integer|min:1',
    'planned_date' => 'required|date',
    'planned_time' => 'required',
]);

if ($validator->fails()) {
    print_r($validator->errors()->toArray());
} else {
    echo "Validation passed\n";
    try {
        // test db insertion
        // wait we need a company_id
        $company_id = \App\Models\Company::first()->id;
        $data = $req->all();
        $data['company_id'] = $company_id;
        // The planned_date is 07/18/2026. PostgreSQL date format is YYYY-MM-DD. 
        // Let's see if Laravel casts it properly or if DB fails
        $reqObj = \App\Models\CuttingRequest::create($data);
        echo "Inserted successfully, id: " . $reqObj->request_id;
    } catch (\Exception $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
