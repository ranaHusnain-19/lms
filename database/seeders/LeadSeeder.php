<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Str;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $realtorIds = User::where('role', 'user')->pluck('id')->toArray();

        $leadTypes = ['Buyer', 'Seller', 'Buyer/Seller', 'Rental (Tenant)', 'Rental (Listing)'];
        $yesNo = ['Yes', 'No'];
        $ownership = ['Self', 'Co-Own'];
        $timeframes = ['ASAP', 'Will decide later', 'N/A'];
        $generators = ['Marry Addision', 'Michael Brown', 'Christopher Mark', 'Ryan Carter', 'Max Robert', 'Jessica Brian', 'Edwin Brown', 'Eric Johnson', 'Neil Williams'];

        for ($i = 1; $i <= 20; $i++) {
            Lead::create([
                'name' => fake()->name(),
                'lead_type' => fake()->randomElement($leadTypes),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->safeEmail(),
                'address' => fake()->address(),
                'zillow_estimate' => fake()->numberBetween(100000, 1000000),
                'owner_occupied' => fake()->randomElement($yesNo),
                'tenant_present' => fake()->randomElement($yesNo),
                'property_ownership' => fake()->randomElement($ownership),
                'time_frame_to_sell' => fake()->randomElement($timeframes),
                'appoint_time' => now()->addDays(fake()->numberBetween(1, 10))->format('Y-m-d H:i:s'),
                'lead_generator_name' => fake()->randomElement($generators),
                'additional_notes' => fake()->sentence(),
                'lead_status' => 'Assigned',
                'realtor_id' => fake()->randomElement($realtorIds),
            ]);
        }
    }
}
