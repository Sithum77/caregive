<?php

namespace Database\Seeders;

use App\Models\Caregiver;
use Illuminate\Database\Seeder;

class CaregiverSeeder extends Seeder
{
    /**
     * Seed the caregivers table with Care Link's initial caregivers.
     */
    public function run(): void
    {
        $caregivers = [
            [
                'name' => 'Warni Silva',
                'specialty' => 'Elder Care & Companionship (Certified Nurse Assistant)',
                'experience_years' => 5,
                'rate_per_day' => 4500,
                'service_area' => 'Colombo',
                'image' => 'images/c2.jpg',
            ],
            [
                'name' => 'Shashi Fernando',
                'specialty' => 'Mobility Support & Daily Task Assistance',
                'experience_years' => 4,
                'rate_per_day' => 4000,
                'service_area' => 'Gampaha',
                'image' => 'images/c1.jpg',
            ],
            [
                'name' => 'Anjala Perera',
                'specialty' => "Dementia & Alzheimer's Care",
                'experience_years' => 7,
                'rate_per_day' => 5500,
                'service_area' => 'Colombo',
                'image' => 'images/c3.jpg',
            ],
            [
                'name' => 'Dilani Hettiarachchi',
                'specialty' => 'Post-Surgery Recovery & Mobility Support',
                'experience_years' => 6,
                'rate_per_day' => 5000,
                'service_area' => 'Kandy',
                'image' => 'images/c4.jpg',
            ],
            [
                'name' => 'Nirosha Weerasinghe',
                'specialty' => 'Daily Task Assistance & Elder Care',
                'experience_years' => 4,
                'rate_per_day' => 3800,
                'service_area' => 'Kalutara',
                'image' => 'images/c5.jpg',
            ],
            [
                'name' => 'Sanduni Jayasuriya',
                'specialty' => 'Senior Companionship & Medication Support',
                'experience_years' => 3,
                'rate_per_day' => 3500,
                'service_area' => 'Matara',
                'image' => 'images/c6.jpg',
            ],
            [
                'name' => 'Ishara Ranasinghe',
                'specialty' => 'Mobility Support & Physiotherapy Aid',
                'experience_years' => 5,
                'rate_per_day' => 4500,
                'service_area' => 'Colombo',
                'image' => 'images/c7.jpg',
            ],
            [
                'name' => 'Kumari Dissanayake',
                'specialty' => 'Palliative & Bedridden Patient Care',
                'experience_years' => 8,
                'rate_per_day' => 5800,
                'service_area' => 'Gampaha',
                'image' => 'images/c8.jpg',
            ],
            [
                'name' => 'Thilini Abeysekara',
                'specialty' => 'Elder Care & Nutrition Support',
                'experience_years' => 4,
                'rate_per_day' => 4000,
                'service_area' => 'Galle',
                'image' => 'images/c9.jpg',
            ],
            [
                'name' => 'Nadeeka Samarasinghe',
                'specialty' => 'Disability Support & Daily Living Assistance',
                'experience_years' => 6,
                'rate_per_day' => 4800,
                'service_area' => 'Kurunegala',
                'image' => 'images/c10.jpg',
            ],
            [
                'name' => 'Dinusha Gunawardena',
                'specialty' => 'Post-Hospitalization Home Nursing',
                'experience_years' => 7,
                'rate_per_day' => 5200,
                'service_area' => 'Kandy',
                'image' => 'images/c11.jpg',
            ],
            [
                'name' => 'Harshini Wickramasinghe',
                'specialty' => 'Mobility Support & Senior Companionship',
                'experience_years' => 5,
                'rate_per_day' => 4200,
                'service_area' => 'Colombo',
                'image' => 'images/c12.jpg',
            ],
            [
                'name' => 'Ruwani Rathnayake',
                'specialty' => 'Chronic Illness & Elder Care',
                'experience_years' => 6,
                'rate_per_day' => 4700,
                'service_area' => 'Anuradhapura',
                'image' => 'images/c1.jpg',
            ],
            [
                'name' => 'Nilakshi Senanayake',
                'specialty' => 'Daily Task & Mobility Assistance',
                'experience_years' => 3,
                'rate_per_day' => 3600,
                'service_area' => 'Gampaha',
                'image' => 'images/c5.jpg',
            ],
            [
                'name' => 'Chamari Rodrigo',
                'specialty' => 'Stroke Recovery & Rehabilitation Support',
                'experience_years' => 7,
                'rate_per_day' => 5400,
                'service_area' => 'Colombo',
                'image' => 'images/c4.jpg',
            ],
            [
                'name' => 'Malsha Jayawardena',
                'specialty' => 'Memory Care & Companionship',
                'experience_years' => 4,
                'rate_per_day' => 4100,
                'service_area' => 'Badulla',
                'image' => 'images/c9.jpg',
            ],
            [
                'name' => 'Hiruni Bandara',
                'specialty' => 'Post-Surgery & Wound Care Support',
                'experience_years' => 5,
                'rate_per_day' => 4600,
                'service_area' => 'Kandy',
                'image' => 'images/c2.jpg',
            ],
            [
                'name' => 'Pavithra Fonseka',
                'specialty' => 'Senior Mobility & Home Assistance',
                'experience_years' => 4,
                'rate_per_day' => 3900,
                'service_area' => 'Kalutara',
                'image' => 'images/c5.jpg',
            ],
            [
                'name' => 'Oshadi Ekanayake',
                'specialty' => 'Live-in Elder Care & Companionship',
                'experience_years' => 6,
                'rate_per_day' => 5000,
                'service_area' => 'Jaffna',
                'image' => 'images/c1.jpg',
            ],
            [
                'name' => 'Shehani Perera',
                'specialty' => 'Daily Task Assistance & Wellness Monitoring',
                'experience_years' => 5,
                'rate_per_day' => 4400,
                'service_area' => 'Matara',
                'image' => 'images/c8.jpg',
            ],
        ];

        foreach ($caregivers as $caregiver) {
            Caregiver::updateOrCreate(
                ['name' => $caregiver['name']],
                $caregiver
            );
        }
    }
}
