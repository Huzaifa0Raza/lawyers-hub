<?php

use Illuminate\Database\Seeder;
use App\Models\Lawyer;

class LawyerSeeder extends Seeder
{
    public function run()
    {
        $lawyers = [
            [
                'name' => 'Mr. Zain Ahmed',
                'specialty' => 'Corporate Law',
                'image' => 'IMG/Lawyer_1.png',
            ],
            [
                'name' => 'Mr. Hassan Raza',
                'specialty' => 'Criminal Defense',
                'image' => 'IMG/Lawyer_2.png',
            ],
            [
                'name' => 'Mr. Ali Faroo',
                'specialty' => 'Family Law',
                'image' => 'IMG/Lawyer_3.png',
            ],
            [
                'name' => 'Mr. Usman Tariq',
                'specialty' => 'Civil Litigation',
                'image' => 'IMG/Lawyer_4.png',
            ],
            [
                'name' => 'Mr. Farhan Qureshi',
                'specialty' => 'Intellectual Property',
                'image' => 'IMG/Lawyer_5.png',
            ],
            [
                'name' => 'Mr. Salman Malik',
                'specialty' => 'Immigration Law',
                'image' => 'IMG/Lawyer_6.png',
            ],
            [
                'name' => 'Mr. Danish Khan',
                'specialty' => 'Real Estate Law',
                'image' => 'IMG/Lawyer_7.png',
            ],
            [
                'name' => 'Mr. Imran Shah',
                'specialty' => 'Banking Law',
                'image' => 'IMG/Lawyer_8.png',
            ],
            [
                'name' => 'Mr. Taha Khalid',
                'specialty' => 'Constitutional Law',
                'image' => 'IMG/Lawyer_9.png',
            ],
        ];

        foreach ($lawyers as $lawyer) {
            Lawyer::create($lawyer);
        }
    }
}

?>