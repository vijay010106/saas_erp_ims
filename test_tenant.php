<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$dto = new \App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData(
    name: 'Alpha High School',
    subdomain: 'alpha-'.time(),
    udise_code: 'UDISE123-'.time(),
    admin_email: 'admin@alpha.edu',
    admin_password: 'password123',
    plan_id: 1,
    address: [],
    contact_info: []
);

$service = app(\App\Modules\SuperAdmin\Application\Services\SchoolCreatorService::class);
try {
    $school = $service->execute($dto);
    echo "Success: Created Tenant DB -> " . $school->tenant_id . "\n";
    
    // Test if user was correctly assigned role inside tenant
    $tenant = \App\Models\Tenant::find($school->tenant_id);
    $tenant->run(function () {
        $user = \App\Models\User::where('email', 'admin@alpha.edu')->first();
        if ($user) {
            echo "Admin User Found in Tenant DB.\n";
            echo "Role: " . $user->roles->first()->name . "\n";
        } else {
            echo "Error: Admin User missing in Tenant DB!\n";
        }
    });

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
