<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LawyerProfileController extends Controller
{
    public function show()
    {
        $lawyers = [
            ['name' => 'Mr. Zain Ahmed', 'slug' => 'zain', 'specialty' => 'Corporate Law Specialist', 'img' => 'images/Lawyer_1.png', 'desc' => '12+ years experience of advising multinational firms.'],
            ['name' => 'Mr. Hassan Raza', 'slug' => 'hassan', 'specialty' => 'Criminal Defense Attorney', 'img' => 'images/Lawyer_2.png', 'desc' => 'Focused on High-Profile, Corporate & Federal Defense'],
            ['name' => 'Mr. Ali Farooq', 'slug' => 'ali', 'specialty' => 'Family & Civil Law Expert', 'img' => 'images/Lawyer_3.png', 'desc' => 'Experienced in family disputes and civil litigation.'],
            ['name' => 'Mr. Usman Tariq', 'slug' => 'usman', 'specialty' => 'Immigration Lawyer', 'img' => 'images/Lawyer_4.png', 'desc' => 'Specialist in visa, asylum & deportation defense.'],
            ['name' => 'Mr. Farhan Qureshi', 'slug' => 'farhan', 'specialty' => 'Tax Consultant', 'img' => 'images/Lawyer_5.png', 'desc' => 'Handles corporate and personal tax strategies.'],
            ['name' => 'Mr. Salman Malik', 'slug' => 'salman', 'specialty' => 'Intellectual Property', 'img' => 'images/Lawyer_6.png', 'desc' => 'Protects your patents, copyrights & trademarks.'],
            ['name' => 'Mr. Danish Khan', 'slug' => 'danish', 'specialty' => 'Real Estate Law', 'img' => 'images/Lawyer_7.png', 'desc' => 'Expert in property transactions and disputes.'],
            ['name' => 'Mr. Imran Shah', 'slug' => 'imran', 'specialty' => 'Environmental Law', 'img' => 'images/Lawyer_8.png', 'desc' => 'Protecting environment through legal advocacy.'],
            ['name' => 'Mr. Taha Khalid', 'slug' => 'taha', 'specialty' => 'Cyber Crime & IT Law', 'img' => 'images/Lawyer_9.png', 'desc' => 'Deals with online fraud, defamation & privacy.']
        ];
        // $lawyer = collect($lawyers)->firstWhere('slug', $slug);

        // if (!$lawyer) {
        //     abort(404);
        // }

        return view('lawyers', compact('lawyers'));
    }
}
