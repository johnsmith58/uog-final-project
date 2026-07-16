<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // 'dept_code',
        // 'name',
        // 'desc'
        //
        $departments = [
            [
                'dept_code' => 'DEP001',
                'name' => 'Property Management',
                'desc' => 'Oversees daily property operations and manages staff, tenants, and owners.',
            ],
            [
                'dept_code' => 'DEP002',
                'name' => 'Customer Service',
                'desc' => 'Handles inquiries, complaints, and service requests from tenants and owners.',
            ],
            [
                'dept_code' => 'DEP003',
                'name' => 'Finance & Accounting',
                'desc' => 'Manages invoices, payments, receipts, financial records, and budgeting.',
            ],
            [
                'dept_code' => 'DEP004',
                'name' => 'Maintenance',
                'desc' => 'Responsible for repairs, preventive maintenance, and maintenance requests.',
            ],
            [
                'dept_code' => 'DEP005',
                'name' => 'Security',
                'desc' => 'Ensures the safety of residents, visitors, and property assets.',
            ],
            [
                'dept_code' => 'DEP006',
                'name' => 'Housekeeping',
                'desc' => 'Maintains cleanliness of common areas and shared facilities.',
            ],
            [
                'dept_code' => 'DEP007',
                'name' => 'Facility Management',
                'desc' => 'Manages shared facilities such as the gym, swimming pool, clubhouse, and parking.',
            ],
            [
                'dept_code' => 'DEP008',
                'name' => 'Administration',
                'desc' => 'Handles administrative tasks, documentation, and staff records.',
            ],
            [
                'dept_code' => 'DEP009',
                'name' => 'IT Support',
                'desc' => 'Maintains computer systems, network infrastructure, and property management software.',
            ],
            [
                'dept_code' => 'DEP010',
                'name' => 'Engineering',
                'desc' => 'Maintains building systems including electrical, plumbing, HVAC, and elevators.',
            ],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['dept_code' => $dept['dept_code']],
                ['name' => $dept['name'], 'desc' => $dept['desc']]
            );
        }
    }
}
