<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StaffPosition;

class StaffPositionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $positions = [
            // Executive & Management
            ['id' => '1', 'name' => 'Chief Executive Officer (CEO)'],
            ['id' => '2', 'name' => 'Chief Operating Officer (COO)'],
            ['id' => '3', 'name' => 'Chief Financial Officer (CFO)'],
            ['id' => '4', 'name' => 'Chief Marketing Officer (CMO)'],
            ['id' => '5', 'name' => 'Chief Technology Officer (CTO)'],
            ['id' => '6', 'name' => 'General Manager'],
            ['id' => '7', 'name' => 'Operations Manager'],
            ['id' => '8', 'name' => 'Business Development Manager'],
            
            // Finance & Accounting
            ['id' => '9', 'name' => 'Finance Manager'],
            ['id' => '10', 'name' => 'Accountant'],
            ['id' => '11', 'name' => 'Auditor'],
            ['id' => '12', 'name' => 'Payroll Specialist'],
            ['id' => '13', 'name' => 'Tax Consultant'],
        
            // Human Resources
            ['id' => '14', 'name' => 'Human Resources Manager'],
            ['id' => '15', 'name' => 'Recruitment Specialist'],
            ['id' => '16', 'name' => 'Training & Development Manager'],
            ['id' => '17', 'name' => 'HR Coordinator'],
        
            // Sales & Marketing
            ['id' => '18', 'name' => 'Sales Manager'],
            ['id' => '19', 'name' => 'Sales Representative'],
            ['id' => '20', 'name' => 'Marketing Manager'],
            ['id' => '21', 'name' => 'Digital Marketing Specialist'],
            ['id' => '22', 'name' => 'Content Creator'],
            ['id' => '23', 'name' => 'Public Relations Manager'],
            
            // Technology & IT
            ['id' => '24', 'name' => 'Software Developer'],
            ['id' => '25', 'name' => 'IT Technician'],
            ['id' => '26', 'name' => 'IT Administrator'],
            ['id' => '27', 'name' => 'IT Support Specialist'],
            ['id' => '28', 'name' => 'Cybersecurity Analyst'],
            ['id' => '29', 'name' => 'Data Analyst'],
            ['id' => '30', 'name' => 'Web Developer'],
            ['id' => '31', 'name' => 'UX/UI Designer'],
            
            // Retail & Customer Service
            ['id' => '32', 'name' => 'Store Manager'],
            ['id' => '33', 'name' => 'Retail Sales Associate'],
            ['id' => '34', 'name' => 'Cashier'],
            ['id' => '35', 'name' => 'Customer Service Representative'],
            
            // Hospitality & Food Industry
            ['id' => '36', 'name' => 'Hotel Manager'],
            ['id' => '37', 'name' => 'Front Desk Receptionist'],
            ['id' => '38', 'name' => 'Housekeeping Supervisor'],
            ['id' => '39', 'name' => 'Restaurant Manager'],
            ['id' => '40', 'name' => 'Head Chef'],
            ['id' => '41', 'name' => 'Sous Chef'],
            ['id' => '42', 'name' => 'Waiter/Waitress'],
            ['id' => '43', 'name' => 'Bartender'],
        
            // Healthcare Industry
            ['id' => '44', 'name' => 'Doctor'],
            ['id' => '45', 'name' => 'Nurse'],
            ['id' => '46', 'name' => 'Medical Assistant'],
            ['id' => '47', 'name' => 'Pharmacist'],
            ['id' => '48', 'name' => 'Radiologist'],
            ['id' => '49', 'name' => 'Physical Therapist'],
        
            // Logistics & Supply Chain
            ['id' => '50', 'name' => 'Warehouse Supervisor'],
            ['id' => '51', 'name' => 'Logistics Coordinator'],
            ['id' => '52', 'name' => 'Supply Chain Manager'],
            ['id' => '53', 'name' => 'Procurement Officer'],
            ['id' => '54', 'name' => 'Delivery Driver'],
        
            // Legal & Compliance
            ['id' => '55', 'name' => 'Legal Advisor'],
            ['id' => '56', 'name' => 'Compliance Officer'],
            ['id' => '57', 'name' => 'Paralegal'],
            
            // Education & Training
            ['id' => '58', 'name' => 'Teacher'],
            ['id' => '59', 'name' => 'Professor'],
            ['id' => '60', 'name' => 'Academic Counselor'],
            ['id' => '61', 'name' => 'Corporate Trainer'],
            
            // Creative & Media
            ['id' => '62', 'name' => 'Graphic Designer'],
            ['id' => '63', 'name' => 'Videographer'],
            ['id' => '64', 'name' => 'Photographer'],
            ['id' => '65', 'name' => 'Social Media Manager'],
            ['id' => '66', 'name' => 'Event Coordinator'],
        
            // Construction & Engineering
            ['id' => '67', 'name' => 'Civil Engineer'],
            ['id' => '68', 'name' => 'Architect'],
            ['id' => '69', 'name' => 'Project Engineer'],
            ['id' => '70', 'name' => 'Construction Manager'],
        ];
        

        //run it once when running seeders
        foreach ($positions as $position) {
            StaffPosition::firstOrCreate(
            ['id' => $position['id']],
            [
                'name' => $position['name'],
                'created_by' => 1,
                'status' => 1,
                'updated_by' => 1
            ]
            );
        }



    }
}
