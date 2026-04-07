<?php

namespace Database\Seeders;

use App\Models\HelplineContact;
use App\Models\Registration;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@reunion.test'],
            [
                'name' => 'Admin',
                'email' => 'admin@reunion.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Settings
        Setting::set('registration_open', 'yes', 'general');
        Setting::set('bkash_number', '01712345678', 'payment');
        Setting::set('nagad_number', '01812345678', 'payment');
        Setting::set('rocket_number', '01612345678', 'payment');
        Setting::set('event_date', '2027-03-20 10:00:00', 'event');
        Setting::set('bank_account_name', 'DAKSHIN SRIPUR KUSHLIA HIGHER SECONDARY SCHOOL', 'payment');
        Setting::set('bank_account_no', '20507770232860116', 'payment');

        // Sample helpline contacts
        $contacts = [
            ['name' => 'মোঃ আব্দুল করিম', 'designation' => 'সভাপতি, পুনর্মিলনী কমিটি', 'mobile' => '01700000001', 'area' => 'ঢাকা', 'sort_order' => 1],
            ['name' => 'মোঃ রফিকুল ইসলাম', 'designation' => 'সাধারণ সম্পাদক', 'mobile' => '01700000002', 'area' => 'চট্টগ্রাম', 'sort_order' => 2],
            ['name' => 'মোঃ শাহাদাৎ হোসেন', 'designation' => 'কোষাধ্যক্ষ', 'mobile' => '01700000003', 'area' => 'ময়মনসিংহ', 'sort_order' => 3],
            ['name' => 'মোঃ জহিরুল ইসলাম', 'designation' => 'সহ-সম্পাদক', 'mobile' => '01700000004', 'area' => 'সিলেট', 'sort_order' => 4],
        ];

        foreach ($contacts as $c) {
            HelplineContact::updateOrCreate(['mobile' => $c['mobile']], array_merge($c, ['is_active' => true]));
        }

        // Sample registrations
        $sampleData = [
            ['name' => 'Mohammad Ali', 'name_bn' => 'মোঃ আলী', 'passing_year' => 1998, 'class_group' => 'Science', 'mobile' => '01711111111', 'district' => 'ঢাকা', 'payment_status' => 'verified', 'tshirt_size' => 'L', 'blood_group' => 'A+'],
            ['name' => 'Karim Uddin', 'name_bn' => 'করিম উদ্দিন', 'passing_year' => 2002, 'class_group' => 'Arts', 'mobile' => '01722222222', 'district' => 'চট্টগ্রাম', 'payment_status' => 'paid', 'tshirt_size' => 'M', 'blood_group' => 'B+'],
            ['name' => 'Rahim Hossain', 'name_bn' => 'রহিম হোসেন', 'passing_year' => 1995, 'class_group' => 'Commerce', 'mobile' => '01733333333', 'district' => 'সিলেট', 'payment_status' => 'verified', 'tshirt_size' => 'XL'],
            ['name' => 'Sumaiya Begum', 'name_bn' => 'সুমাইয়া বেগম', 'passing_year' => 2005, 'class_group' => 'Science', 'mobile' => '01744444444', 'district' => 'ময়মনসিংহ', 'payment_status' => 'verified', 'tshirt_size' => 'S', 'blood_group' => 'O+'],
            ['name' => 'Nasrin Akter', 'name_bn' => 'নাসরিন আক্তার', 'passing_year' => 2000, 'class_group' => 'Arts', 'mobile' => '01755555555', 'district' => 'রাজশাহী', 'payment_status' => 'paid', 'tshirt_size' => 'M'],
        ];

        foreach ($sampleData as $i => $data) {
            $regNo = 'DSKUMB-2026-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            Registration::updateOrCreate(
                ['mobile' => $data['mobile']],
                array_merge($data, [
                    'reg_no' => $regNo,
                    'batch' => $data['passing_year'] . ' Batch',
                    'registration_fee' => 510,
                    'payment_method' => 'bkash',
                    'payment_amount' => 510,
                    'is_active' => true,
                ])
            );
        }
    }
}
