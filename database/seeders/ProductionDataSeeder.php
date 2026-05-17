<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProductionDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $now = Carbon::now();

        // 0. currencies
        DB::table('currencies')->delete();
        DB::table('currencies')->insert([
            ['code' => 'USD', 'name' => 'US Dollar',       'symbol' => '$',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'EUR', 'name' => 'Euro',            'symbol' => '€',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'AED', 'name' => 'UAE Dirham',      'symbol' => 'د.إ', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'GBP', 'name' => 'British Pound',   'symbol' => '£',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'EGP', 'name' => 'Egyptian Pound',  'symbol' => 'ج.م', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SAR', 'name' => 'Saudi Riyal',     'symbol' => '﷼',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 1. subscription_plans
        DB::table('subscription_plans')->delete();
        DB::table('subscription_plans')->insert([
            ['id' => 1, 'name' => 'Basic', 'description' => 'For small boutique hotels', 'price_monthly' => 49.99, 'price_yearly' => 499.99, 'stripe_price_id' => 'price_basic_monthly', 'max_rooms' => 30, 'max_branches' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Professional', 'description' => 'For growing hotel chains', 'price_monthly' => 149.99, 'price_yearly' => 1499.99, 'stripe_price_id' => 'price_pro_monthly', 'max_rooms' => 150, 'max_branches' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Enterprise', 'description' => 'For large hotel groups', 'price_monthly' => 499.99, 'price_yearly' => 4999.99, 'stripe_price_id' => 'price_enterprise_monthly', 'max_rooms' => 1000, 'max_branches' => 50, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. hotels
        DB::table('hotels')->delete();
        DB::table('hotels')->insert([
            [
                'id' => 1, 'name' => 'Dubai Marina Vista', 'slug' => 'dubai-marina-vista', 'subdomain' => 'marinavista', 
                'theme_name' => 'luxury', 'subscription_plan' => 'Enterprise', 'subscription_status' => 'active', 
                'description' => 'Luxury hotel overlooking the stunning Dubai Marina with world-class amenities', 
                'address' => 'Dubai Marina, Plot JLT-01', 'latitude' => 25.07480000, 'longitude' => 55.13870000, 
                'city' => 'Dubai', 'country' => 'UAE', 'phone' => '+971 4 123 4567', 'email' => 'info@marinavista.ae', 
                'timezone' => 'Asia/Dubai', 'currency' => 'AED', 'primary_color' => '#2C3E50', 'is_active' => 1, 
                'created_at' => $now, 'updated_at' => $now, 'subscription_plan_id' => 3
            ],
            [
                'id' => 2, 'name' => 'Nile Crystal Hotel Cairo', 'slug' => 'nile-crystal-cairo', 'subdomain' => 'nilecrystal', 
                'theme_name' => 'luxury', 'subscription_plan' => 'Professional', 'subscription_status' => 'active', 
                'description' => '5-star hotel on the banks of the Nile River with breathtaking views', 
                'address' => '15 Nile Corniche, Zamalek', 'latitude' => 30.05850000, 'longitude' => 31.22470000, 
                'city' => 'Cairo', 'country' => 'Egypt', 'phone' => '+20 2 2735 1234', 'email' => 'info@nilecrystal.com', 
                'timezone' => 'Africa/Cairo', 'currency' => 'EGP', 'primary_color' => '#1A5276', 'is_active' => 1, 
                'created_at' => $now, 'updated_at' => $now, 'subscription_plan_id' => 2
            ],
            [
                'id' => 3, 'name' => 'Athens Acropolis Grand', 'slug' => 'athens-acropolis-grand', 'subdomain' => 'acropolisgrand', 
                'theme_name' => 'luxury', 'subscription_plan' => 'Professional', 'subscription_status' => 'active', 
                'description' => 'Historic hotel with direct view of the Acropolis', 
                'address' => '10 Dionysiou Areopagitou', 'latitude' => 37.97150000, 'longitude' => 23.72570000, 
                'city' => 'Athens', 'country' => 'Greece', 'phone' => '+30 21 0321 1234', 'email' => 'info@acropolisgrand.gr', 
                'timezone' => 'Europe/Athens', 'currency' => 'EUR', 'primary_color' => '#8B4513', 'is_active' => 1, 
                'created_at' => $now, 'updated_at' => $now, 'subscription_plan_id' => 2
            ],
        ]);

        // 3. branches
        DB::table('branches')->delete();
        DB::table('branches')->insert([
            ['id' => 1, 'hotel_id' => 1, 'name' => 'Marina Main Wing', 'slug' => 'marina-main-wing', 'theme_name' => 'luxury', 'description' => 'Main building with sea view rooms', 'latitude' => 25.0748000, 'longitude' => 55.1387000, 'timezone' => 'Asia/Dubai', 'currency' => 'AED', 'primary_color' => '#2C3E50', 'city' => 'Dubai', 'address' => 'Dubai Marina, Main Tower', 'phone' => '+971 4 123 4567', 'email' => 'main@marinavista.ae', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'name' => 'Palm View Suites', 'slug' => 'palm-view-suites', 'theme_name' => 'luxury', 'description' => 'Luxury suites with Palm Jumeirah view', 'latitude' => 25.0862000, 'longitude' => 55.1398000, 'timezone' => 'Asia/Dubai', 'currency' => 'AED', 'primary_color' => '#2C3E50', 'city' => 'Dubai', 'address' => 'Palm Jumeirah, Shoreline', 'phone' => '+971 4 123 4568', 'email' => 'palm@marinavista.ae', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 2, 'name' => 'Zamalek Branch', 'slug' => 'zamalek-branch', 'theme_name' => 'luxury', 'description' => 'Main branch in Zamalek island', 'latitude' => 30.0585000, 'longitude' => 31.2247000, 'timezone' => 'Africa/Cairo', 'currency' => 'EGP', 'primary_color' => '#1A5276', 'city' => 'Cairo', 'address' => 'Zamalek, Nile Corniche', 'phone' => '+20 2 2735 1234', 'email' => 'zamalek@nilecrystal.com', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 2, 'name' => 'Pyramids View Branch', 'slug' => 'pyramids-view', 'theme_name' => 'luxury', 'description' => 'Branch overlooking the Pyramids', 'latitude' => 29.9792000, 'longitude' => 31.1342000, 'timezone' => 'Africa/Cairo', 'currency' => 'EGP', 'primary_color' => '#1A5276', 'city' => 'Giza', 'address' => 'Pyramids Road, Giza', 'phone' => '+20 2 3388 1234', 'email' => 'giza@nilecrystal.com', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 3, 'name' => 'Acropolis Main', 'slug' => 'acropolis-main', 'theme_name' => 'luxury', 'description' => 'Historic building with Acropolis view', 'latitude' => 37.9715000, 'longitude' => 23.7257000, 'timezone' => 'Europe/Athens', 'currency' => 'EUR', 'primary_color' => '#8B4513', 'city' => 'Athens', 'address' => 'Makrigianni District', 'phone' => '+30 21 0321 1234', 'email' => 'main@acropolisgrand.gr', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. users
        DB::table('users')->delete();
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Master Admin', 'email' => 'master@elite.com', 'whatsapp_phone' => '+971501112233', 'hotel_id' => null, 'branch_id' => null, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$3XVRH6ECQ5gc/91nYuq0NuMjsOJ6xVegDlS6ag0cKZpacttPlJrQi', 'loyalty_points_balance' => 500, 'loyalty_tier' => 'platinum', 'loyalty_points_total_earned' => 500.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 2, 'name' => 'Leila Ahmed', 'email' => 'leila@marinavista.com', 'whatsapp_phone' => '+971501234567', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$BoJDJBvr9ZPXNU7l2deqfO8cXjIrxFiFy9wv45LMBOW6OanWpFoYC', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 3, 'name' => 'Omar Farouk', 'email' => 'omar@nilecrystal.com', 'whatsapp_phone' => '+201001234567', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$rzzSGqEUWrzggOeKZ.AJ8ed6k2P0KfD1AxdqVKgWRquNGz8BI8/DS', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 4, 'name' => 'Nikos Papadopoulos', 'email' => 'nikos@acropolisgrand.gr', 'whatsapp_phone' => '+306971234567', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$ZMTN6k0JikjVjfa7fr8BguMXuVqjKv0UeWWmgpkOVEssCvrNpAUcG', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 5, 'name' => 'Paolo Rossi', 'email' => 'paolo@marinavista.com', 'whatsapp_phone' => '+971502345678', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$EG/UzvnaRt4rAKwxKASaau/RkHbOW5XzKff0Nz2Xxpv33YSyBFqcq', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 6, 'name' => 'Yasmine Alaa', 'email' => 'yasmine@nilecrystal.com', 'whatsapp_phone' => '+201002345678', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$l7ypwhAAV7cMzIfrb/3/fOuZPH2NEHirLgOTC3jbNxy75h.lmg3Iy', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 7, 'name' => 'Elena Christou', 'email' => 'elena@acropolisgrand.gr', 'whatsapp_phone' => '+306982345678', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$s82U7wNMewrkwFTNBVVwW.9IiiruV0VeOQOxmp1Tmw5bE93t06u4K', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 8, 'name' => 'John Smith', 'email' => 'john.smith@gmail.com', 'whatsapp_phone' => '+971558765432', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$iVTb0jAgOhmH2aV9U4gRxOQLA67xSgWYDYVmx2ZkIzAS87RV/n.jK', 'loyalty_points_balance' => 450, 'loyalty_tier' => 'gold', 'loyalty_points_total_earned' => 450.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 9, 'name' => 'Sarah Johnson', 'email' => 'sarah.johnson@gmail.com', 'whatsapp_phone' => '+971502345679', 'hotel_id' => 1, 'branch_id' => 2, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$DN.8LJKxZJ1lML78XizKIOa6RDrXXzL2tbAu9FuHNsj67XPLsupoG', 'loyalty_points_balance' => 280, 'loyalty_tier' => 'silver', 'loyalty_points_total_earned' => 280.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 10, 'name' => 'Michael Brown', 'email' => 'michael.brown@yahoo.com', 'whatsapp_phone' => '+201009876543', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$8kJOxg1Q/AROhz62clijg.lm55vDjyY9BqXK96UQq6NEPsIR1.yte', 'loyalty_points_balance' => 150, 'loyalty_tier' => 'silver', 'loyalty_points_total_earned' => 150.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 11, 'name' => 'Fatima El-Sayed', 'email' => 'fatima.elsayed@gmail.com', 'whatsapp_phone' => '+201001234568', 'hotel_id' => 2, 'branch_id' => 4, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$0IRZjMS7TjGvqi.TIWuZ..KB4ynIFn9JaSzUAoVRJuhbjA5Ino/8G', 'loyalty_points_balance' => 320, 'loyalty_tier' => 'gold', 'loyalty_points_total_earned' => 320.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 12, 'name' => 'David Wilson', 'email' => 'david.wilson@gmail.com', 'whatsapp_phone' => '+306944567890', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$wqAbTE.ek3Hw6uglHmFq7OcoGcbSbsfaQHMp3o9d/MJk3rBtBwPGi', 'loyalty_points_balance' => 95, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 95.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 13, 'name' => 'Maria Lopez', 'email' => 'maria.lopez@gmail.com', 'whatsapp_phone' => '+306955678901', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$hGnoMBALT8rtN7a.4vNWqOUpNyvrjEGeCTOVQ2PP.5H9AMstDV0Qm', 'loyalty_points_balance' => 520, 'loyalty_tier' => 'platinum', 'loyalty_points_total_earned' => 520.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 14, 'name' => 'Ahmed Khaled', 'email' => 'ahmed.khaled@hotmail.com', 'whatsapp_phone' => '+201003456789', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$OQPjQMh7nygO7uig0sU1M.xYAXfRVGkQNJGiy9QLd8Uq5i0QDgJ..', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 15, 'name' => 'Emily Chen', 'email' => 'emily.chen@gmail.com', 'whatsapp_phone' => '+971504567890', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 680, 'loyalty_tier' => 'platinum', 'loyalty_points_total_earned' => 680.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 16, 'name' => 'Mohammed Adel', 'email' => 'mohammed.housekeeping@marinavista.com', 'whatsapp_phone' => '+971503456789', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$XwOlBl8wbS7445BcdYhrv.zhP0yhaoSl2F9VQz.G7lquWSaxEEVp2', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 1, 'job_title_id' => 1],
            ['id' => 17, 'name' => 'Hassan Youssef', 'email' => 'hassan.frontdesk@nilecrystal.com', 'whatsapp_phone' => '+201004567890', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$P/dKrhsxzZ6d2pxNqL2MmOouSi51e7pkMjhSgNE/.tWdtACH8XNA6', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 12, 'job_title_id' => 3],
            ['id' => 18, 'name' => 'George Athanasiou', 'email' => 'fb.manager@acropolisgrand.gr', 'whatsapp_phone' => '+306966789012', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$3XVRH6ECQ5gc/91nYuq0NuMjsOJ6xVegDlS6ag0cKZpacttPlJrQi', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 24, 'job_title_id' => null],
            ['id' => 19, 'name' => 'Sophie Turner', 'email' => 'sophie.turner@gmail.com', 'whatsapp_phone' => '+971505678901', 'hotel_id' => 1, 'branch_id' => 2, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$BoJDJBvr9ZPXNU7l2deqfO8cXjIrxFiFy9wv45LMBOW6OanWpFoYC', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 20, 'name' => 'Ali Mansour', 'email' => 'ali.mansour@gmail.com', 'whatsapp_phone' => '+201005678901', 'hotel_id' => 2, 'branch_id' => 4, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$rzzSGqEUWrzggOeKZ.AJ8ed6k2P0KfD1AxdqVKgWRquNGz8BI8/DS', 'loyalty_points_balance' => 210, 'loyalty_tier' => 'silver', 'loyalty_points_total_earned' => 210.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 21, 'name' => 'Emma Watson', 'email' => 'emma.watson@gmail.com', 'whatsapp_phone' => '+306977890123', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$ZMTN6k0JikjVjfa7fr8BguMXuVqjKv0UeWWmgpkOVEssCvrNpAUcG', 'loyalty_points_balance' => 410, 'loyalty_tier' => 'gold', 'loyalty_points_total_earned' => 410.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 22, 'name' => 'Omar El-Sherif', 'email' => 'omar.elsherif@gmail.com', 'whatsapp_phone' => '+201006789012', 'hotel_id' => 2, 'branch_id' => 3, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$EG/UzvnaRt4rAKwxKASaau/RkHbOW5XzKff0Nz2Xxpv33YSyBFqcq', 'loyalty_points_balance' => 750, 'loyalty_tier' => 'platinum', 'loyalty_points_total_earned' => 750.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 23, 'name' => 'Nora Hassan', 'email' => 'nora.reception@marinavista.com', 'whatsapp_phone' => '+971506789012', 'hotel_id' => 1, 'branch_id' => 2, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$l7ypwhAAV7cMzIfrb/3/fOuZPH2NEHirLgOTC3jbNxy75h.lmg3Iy', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 2, 'job_title_id' => 2],
            ['id' => 24, 'name' => 'Khaled Abdelrahman', 'email' => 'khaled.security@nilecrystal.com', 'whatsapp_phone' => '+201007890123', 'hotel_id' => 2, 'branch_id' => 4, 'locale' => 'ar', 'email_verified_at' => $now, 'password' => '$2y$12$s82U7wNMewrkwFTNBVVwW.9IiiruV0VeOQOxmp1Tmw5bE93t06u4K', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 13, 'job_title_id' => 4],
            ['id' => 25, 'name' => 'Dimitris Papandreou', 'email' => 'dimitris.maintenance@acropolisgrand.gr', 'whatsapp_phone' => '+306988901234', 'hotel_id' => 3, 'branch_id' => 5, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$Ozk17JaPVdNtIJvYEYOd3ea2QyMSNHqo6mctxCUWVABvzx8sZ03Gq', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 26, 'job_title_id' => 6],
            ['id' => 26, 'name' => 'Mario Rossi', 'email' => 'fb.manager@marinavista.com', 'whatsapp_phone' => '+971509999999', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 4, 'job_title_id' => null],
            ['id' => 27, 'name' => 'Cleaning Sarah', 'email' => 'housekeeper@marinavista.com', 'whatsapp_phone' => '+971508888888', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 28, 'name' => 'John Fixer', 'email' => 'maintenance@marinavista.com', 'whatsapp_phone' => '+971507777777', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 6, 'job_title_id' => 47],
            ['id' => 29, 'name' => 'Alice Concierge', 'email' => 'concierge@marinavista.com', 'whatsapp_phone' => '+971506666666', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => null, 'job_title_id' => null],
            ['id' => 30, 'name' => 'Sergei Guard', 'email' => 'security@marinavista.com', 'whatsapp_phone' => '+971505555555', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 9, 'job_title_id' => 61],
            ['id' => 31, 'name' => 'Ray Revenue', 'email' => 'revenue@marinavista.com', 'whatsapp_phone' => '+971504444444', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 5, 'job_title_id' => 38],
            ['id' => 32, 'name' => 'Linda Laundry', 'email' => 'laundry@marinavista.com', 'whatsapp_phone' => '+971503333333', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 3, 'job_title_id' => 18],
            // Missing role users (ids 33-38)
            ['id' => 33, 'name' => 'Linda HR', 'email' => 'hr.manager@marinavista.com', 'whatsapp_phone' => '+971500000033', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 7, 'job_title_id' => null],
            ['id' => 34, 'name' => 'Frank Finance', 'email' => 'finance.manager@marinavista.com', 'whatsapp_phone' => '+971500000034', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 5, 'job_title_id' => null],
            ['id' => 35, 'name' => 'Sara Spa', 'email' => 'spa.manager@marinavista.com', 'whatsapp_phone' => '+971500000035', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 10, 'job_title_id' => null],
            ['id' => 36, 'name' => 'Eva Events', 'email' => 'events@marinavista.com', 'whatsapp_phone' => '+971500000036', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 8, 'job_title_id' => null],
            ['id' => 37, 'name' => 'Peter Purchasing', 'email' => 'purchasing@marinavista.com', 'whatsapp_phone' => '+971500000037', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 5, 'job_title_id' => null],
            ['id' => 38, 'name' => 'Grace Guest Relations', 'email' => 'guest.relations@marinavista.com', 'whatsapp_phone' => '+971500000038', 'hotel_id' => 1, 'branch_id' => 1, 'locale' => 'en', 'email_verified_at' => $now, 'password' => '$2y$12$P1mN.BZv83n8NF39wf15yOM5EAhbV/ptyHG97qgvJ.k5/UUk788rO', 'loyalty_points_balance' => 0, 'loyalty_tier' => 'basic', 'loyalty_points_total_earned' => 0.00, 'created_at' => $now, 'updated_at' => $now, 'department_id' => 2, 'job_title_id' => null],
        ]);

        // 5. roles
        DB::table('roles')->delete();
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Super Admin', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Hotel Admin', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Accountant', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Front Desk Staff', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Customer', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'HR Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Department Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'name' => 'Finance Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'name' => 'Employee', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'name' => 'Chef', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'name' => 'Housekeeper', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'name' => 'Maintenance Technician', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'name' => 'Concierge', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'name' => 'Security Officer', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'name' => 'Spa Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'name' => 'Event Coordinator', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 17, 'name' => 'Revenue Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'name' => 'Laundry Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'name' => 'Purchasing Officer', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 20, 'name' => 'Guest Relations Manager', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. model_has_roles
        DB::table('model_has_roles')->delete();
        DB::table('model_has_roles')->insert([
            ['role_id' => 1, 'model_type' => 'App\\Models\\User', 'model_id' => 1],
            ['role_id' => 2, 'model_type' => 'App\\Models\\User', 'model_id' => 2],
            ['role_id' => 2, 'model_type' => 'App\\Models\\User', 'model_id' => 3],
            ['role_id' => 2, 'model_type' => 'App\\Models\\User', 'model_id' => 4],
            ['role_id' => 3, 'model_type' => 'App\\Models\\User', 'model_id' => 5],
            ['role_id' => 3, 'model_type' => 'App\\Models\\User', 'model_id' => 6],
            ['role_id' => 3, 'model_type' => 'App\\Models\\User', 'model_id' => 7],
            ['role_id' => 4, 'model_type' => 'App\\Models\\User', 'model_id' => 17],
            ['role_id' => 4, 'model_type' => 'App\\Models\\User', 'model_id' => 23],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 8],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 9],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 10],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 11],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 12],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 13],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 14],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 15],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 19],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 20],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 21],
            ['role_id' => 5, 'model_type' => 'App\\Models\\User', 'model_id' => 22],
            ['role_id' => 9, 'model_type' => 'App\\Models\\User', 'model_id' => 16],
            ['role_id' => 9, 'model_type' => 'App\\Models\\User', 'model_id' => 18],
            ['role_id' => 9, 'model_type' => 'App\\Models\\User', 'model_id' => 24],
            ['role_id' => 9, 'model_type' => 'App\\Models\\User', 'model_id' => 25],
            ['role_id' => 10, 'model_type' => 'App\\Models\\User', 'model_id' => 26],
            ['role_id' => 11, 'model_type' => 'App\\Models\\User', 'model_id' => 27],
            ['role_id' => 12, 'model_type' => 'App\\Models\\User', 'model_id' => 28],
            ['role_id' => 13, 'model_type' => 'App\\Models\\User', 'model_id' => 29],
            ['role_id' => 14, 'model_type' => 'App\\Models\\User', 'model_id' => 30],
            ['role_id' => 17, 'model_type' => 'App\\Models\\User', 'model_id' => 31],
            ['role_id' => 7, 'model_type' => 'App\\Models\\User', 'model_id' => 18],
            ['role_id' => 18, 'model_type' => 'App\\Models\\User', 'model_id' => 32],
            ['role_id' => 7, 'model_type' => 'App\\Models\\User', 'model_id' => 26],
            // Missing role assignments
            ['role_id' => 6,  'model_type' => 'App\\Models\\User', 'model_id' => 33], // HR Manager
            ['role_id' => 8,  'model_type' => 'App\\Models\\User', 'model_id' => 34], // Finance Manager
            ['role_id' => 15, 'model_type' => 'App\\Models\\User', 'model_id' => 35], // Spa Manager
            ['role_id' => 16, 'model_type' => 'App\\Models\\User', 'model_id' => 36], // Event Coordinator
            ['role_id' => 19, 'model_type' => 'App\\Models\\User', 'model_id' => 37], // Purchasing Officer
            ['role_id' => 20, 'model_type' => 'App\\Models\\User', 'model_id' => 38], // Guest Relations Manager
        ]);

        // 6b. permissions + role_has_permissions
        DB::table('permissions')->delete();
        DB::table('role_has_permissions')->delete();

        $permissions = [
            // Finance
            ['id' =>  1, 'name' => 'view finance reports', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' =>  2, 'name' => 'manage finance',       'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // HR
            ['id' =>  3, 'name' => 'view hr',              'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' =>  4, 'name' => 'manage hr',            'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Bookings
            ['id' =>  5, 'name' => 'view bookings',        'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' =>  6, 'name' => 'manage bookings',      'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Settings
            ['id' =>  7, 'name' => 'manage settings',      'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Rooms
            ['id' =>  8, 'name' => 'manage rooms',         'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Analytics
            ['id' =>  9, 'name' => 'view analytics',       'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Housekeeping
            ['id' => 10, 'name' => 'manage housekeeping',  'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Kitchen
            ['id' => 11, 'name' => 'manage kitchen',       'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Inventory
            ['id' => 12, 'name' => 'manage inventory',     'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Marketing
            ['id' => 13, 'name' => 'manage marketing',     'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // OTA Channels
            ['id' => 14, 'name' => 'manage ota channels',  'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            // Expansion Permissions
            ['id' => 15, 'name' => 'manage maintenance',   'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'name' => 'manage guest services','guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 17, 'name' => 'manage security',       'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'name' => 'manage spa',            'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'name' => 'manage events',         'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 20, 'name' => 'manage revenue',        'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 21, 'name' => 'manage laundry',        'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 22, 'name' => 'manage procurement',    'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 23, 'name' => 'manage quality',        'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('permissions')->insert($permissions);

        // Assign permissions to roles
        // Role 1 = Super Admin, 2 = Hotel Admin
        $allPermIds = range(1, 23);

        $rolePermissions = [];
        // Super Admin & Hotel Admin → all permissions
        foreach ([1, 2] as $roleId) {
            foreach ($allPermIds as $permId) {
                $rolePermissions[] = ['permission_id' => $permId, 'role_id' => $roleId];
            }
        }
        // Accountant & Finance Manager → finance permissions
        foreach ([3, 8] as $roleId) {
            foreach ([1, 2] as $permId) {
                $rolePermissions[] = ['permission_id' => $permId, 'role_id' => $roleId];
            }
        }
        // HR Manager (6) → hr permissions
        foreach ([3, 4] as $permId) {
            $rolePermissions[] = ['permission_id' => $permId, 'role_id' => 6];
        }
        // Front Desk (4) → bookings, rooms, guest services, partial housekeeping
        foreach ([5, 6, 8, 10, 16] as $permId) {
            $rolePermissions[] = ['permission_id' => $permId, 'role_id' => 4];
        }

        // Chef (10) & Department Manager (7) → kitchen + inventory
        foreach ([7, 10] as $roleId) {
            foreach ([11, 12] as $permId) {
                $rolePermissions[] = ['permission_id' => $permId, 'role_id' => $roleId];
            }
        }

        // Housekeeper (11) → housekeeping
        foreach ([10] as $permId) {
            $rolePermissions[] = ['permission_id' => $permId, 'role_id' => 11];
        }

        // Maintenance (12) → maintenance
        $rolePermissions[] = ['permission_id' => 15, 'role_id' => 12];
        
        // Concierge (13) → guest services
        $rolePermissions[] = ['permission_id' => 16, 'role_id' => 13];
        
        // Security (14) → security
        $rolePermissions[] = ['permission_id' => 17, 'role_id' => 14];

        // Spa Manager (15) → spa
        $rolePermissions[] = ['permission_id' => 18, 'role_id' => 15];

        // Event Coordinator (16) → events
        $rolePermissions[] = ['permission_id' => 19, 'role_id' => 16];

        // Revenue Manager (17) → revenue
        $rolePermissions[] = ['permission_id' => 20, 'role_id' => 17];

        // Laundry Manager (18) → laundry
        $rolePermissions[] = ['permission_id' => 21, 'role_id' => 18];

        // Purchasing Officer (19) → procurement
        $rolePermissions[] = ['permission_id' => 22, 'role_id' => 19];

        // Guest Relations (20) → quality
        $rolePermissions[] = ['permission_id' => 23, 'role_id' => 20];

        DB::table('role_has_permissions')->insert($rolePermissions);

        // Clear Spatie permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 7. amenities
        DB::table('amenities')->delete();
        DB::table('amenities')->insert([
            ['id' => 1, 'name' => 'Free WiFi', 'icon' => 'fa-wifi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Air Conditioning', 'icon' => 'fa-snowflake', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Mini Bar', 'icon' => 'fa-glass-martini', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Sea View', 'icon' => 'fa-water', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Smart TV', 'icon' => 'fa-tv', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Coffee Maker', 'icon' => 'fa-coffee', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Safe Box', 'icon' => 'fa-vault', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'name' => 'Room Service', 'icon' => 'fa-concierge-bell', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'name' => 'Private Pool', 'icon' => 'fa-swimming-pool', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'name' => 'Butler Service', 'icon' => 'fa-user-tie', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'name' => 'Nile View', 'icon' => 'fa-water', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'name' => 'Acropolis View', 'icon' => 'fa-landmark', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 8. rooms
        DB::table('rooms')->delete();
        DB::table('rooms')->insert([
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Marina Classic Room', 'slug' => 'marina-classic-room', 'description' => 'Comfortable room with marina view', 'short_description' => 'Standard comfort room', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'dirty', 'operational_status' => 'available', 'branch_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Marina Deluxe Suite', 'slug' => 'marina-deluxe-suite', 'description' => 'Spacious suite with separate living area', 'short_description' => 'Luxury suite with living room', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'maintenance', 'operational_status' => 'out_of_order', 'branch_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Palm View Studio', 'slug' => 'palm-view-studio', 'description' => 'Studio with Palm Jumeirah view', 'short_description' => 'Palm view studio', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'occupied', 'branch_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Palm Royal Suite', 'slug' => 'palm-royal-suite', 'description' => 'Ultimate luxury with private pool', 'short_description' => 'Royal suite with private pool', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'dirty', 'operational_status' => 'available', 'branch_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Nile Classic Room', 'slug' => 'nile-classic-room', 'description' => 'Room overlooking the Nile River', 'short_description' => 'Nile view room', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Nile Executive Suite', 'slug' => 'nile-executive-suite', 'description' => 'Spacious suite with panoramic Nile views', 'short_description' => 'Executive suite with balcony', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Pyramids View Room', 'slug' => 'pyramids-view-room', 'description' => 'Room facing the Great Pyramids', 'short_description' => 'Pyramids view', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Pharaoh Suite', 'slug' => 'pharaoh-suite', 'description' => 'Luxury suite with ancient Egyptian decor', 'short_description' => 'Thematic luxury suite', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Acropolis View Room', 'slug' => 'acropolis-view-room', 'description' => 'Room with direct Acropolis view', 'short_description' => 'Historic view room', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Parthenon Suite', 'slug' => 'parthenon-suite', 'description' => 'Premium suite named after Parthenon', 'short_description' => 'Premium suite', 'main_image' => null, 'status' => 1, 'cleaning_status' => 'clean', 'operational_status' => 'available', 'branch_id' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 9. room_variants
        DB::table('room_variants')->delete();
        DB::table('room_variants')->insert([
            ['id' => 1, 'room_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Single Bed', 'price' => 450.00, 'total_inventory' => 5, 'capacity_adults' => 1, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'room_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Twin Beds', 'price' => 550.00, 'total_inventory' => 8, 'capacity_adults' => 2, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'room_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'King Bed', 'price' => 650.00, 'total_inventory' => 6, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'room_id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'King Suite', 'price' => 950.00, 'total_inventory' => 4, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'room_id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Family Suite', 'price' => 1250.00, 'total_inventory' => 3, 'capacity_adults' => 4, 'capacity_children' => 3, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'room_id' => 3, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Studio - King', 'price' => 800.00, 'total_inventory' => 6, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'room_id' => 3, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Studio - Twin', 'price' => 700.00, 'total_inventory' => 4, 'capacity_adults' => 2, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'room_id' => 4, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Royal Suite - King', 'price' => 2500.00, 'total_inventory' => 2, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'room_id' => 4, 'hotel_id' => 1, 'branch_id' => 2, 'name' => 'Presidential Suite', 'price' => 5000.00, 'total_inventory' => 1, 'capacity_adults' => 4, 'capacity_children' => 4, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'room_id' => 5, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Single Bed', 'price' => 85.00, 'total_inventory' => 10, 'capacity_adults' => 1, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'room_id' => 5, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Double Bed', 'price' => 120.00, 'total_inventory' => 12, 'capacity_adults' => 2, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'room_id' => 5, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Twin Beds', 'price' => 150.00, 'total_inventory' => 8, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'room_id' => 6, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Executive - King', 'price' => 250.00, 'total_inventory' => 5, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'room_id' => 6, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Executive - Family', 'price' => 380.00, 'total_inventory' => 3, 'capacity_adults' => 4, 'capacity_children' => 3, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'room_id' => 7, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Single - Pyramids View', 'price' => 95.00, 'total_inventory' => 8, 'capacity_adults' => 1, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'room_id' => 7, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Double - Pyramids View', 'price' => 160.00, 'total_inventory' => 10, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 17, 'room_id' => 8, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Pharaoh Suite - King', 'price' => 350.00, 'total_inventory' => 4, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'room_id' => 8, 'hotel_id' => 2, 'branch_id' => 4, 'name' => 'Nefertiti Suite', 'price' => 550.00, 'total_inventory' => 2, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'room_id' => 9, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Single - Acropolis View', 'price' => 120.00, 'total_inventory' => 8, 'capacity_adults' => 1, 'capacity_children' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 20, 'room_id' => 9, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Double - Acropolis View', 'price' => 180.00, 'total_inventory' => 12, 'capacity_adults' => 2, 'capacity_children' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 21, 'room_id' => 10, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Parthenon Suite - King', 'price' => 320.00, 'total_inventory' => 4, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 22, 'room_id' => 10, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Zeus Suite', 'price' => 480.00, 'total_inventory' => 2, 'capacity_adults' => 2, 'capacity_children' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 10. room_amenity
        DB::table('room_amenity')->delete();
        DB::table('room_amenity')->insert([
            ['room_id' => 1, 'amenity_id' => 1], ['room_id' => 1, 'amenity_id' => 2], ['room_id' => 1, 'amenity_id' => 5], ['room_id' => 1, 'amenity_id' => 7],
            ['room_id' => 2, 'amenity_id' => 1], ['room_id' => 2, 'amenity_id' => 2], ['room_id' => 2, 'amenity_id' => 3], ['room_id' => 2, 'amenity_id' => 5], ['room_id' => 2, 'amenity_id' => 6], ['room_id' => 2, 'amenity_id' => 7], ['room_id' => 2, 'amenity_id' => 8],
            ['room_id' => 3, 'amenity_id' => 1], ['room_id' => 3, 'amenity_id' => 2], ['room_id' => 3, 'amenity_id' => 4], ['room_id' => 3, 'amenity_id' => 5], ['room_id' => 3, 'amenity_id' => 6], ['room_id' => 3, 'amenity_id' => 7],
            ['room_id' => 4, 'amenity_id' => 1], ['room_id' => 4, 'amenity_id' => 2], ['room_id' => 4, 'amenity_id' => 3], ['room_id' => 4, 'amenity_id' => 4], ['room_id' => 4, 'amenity_id' => 5], ['room_id' => 4, 'amenity_id' => 7], ['room_id' => 4, 'amenity_id' => 8], ['room_id' => 4, 'amenity_id' => 9], ['room_id' => 4, 'amenity_id' => 10],
            ['room_id' => 5, 'amenity_id' => 1], ['room_id' => 5, 'amenity_id' => 2], ['room_id' => 5, 'amenity_id' => 5], ['room_id' => 5, 'amenity_id' => 6], ['room_id' => 5, 'amenity_id' => 11],
            ['room_id' => 6, 'amenity_id' => 1], ['room_id' => 6, 'amenity_id' => 2], ['room_id' => 6, 'amenity_id' => 3], ['room_id' => 6, 'amenity_id' => 5], ['room_id' => 6, 'amenity_id' => 7], ['room_id' => 6, 'amenity_id' => 8], ['room_id' => 6, 'amenity_id' => 11],
            ['room_id' => 7, 'amenity_id' => 1], ['room_id' => 7, 'amenity_id' => 2], ['room_id' => 7, 'amenity_id' => 5], ['room_id' => 7, 'amenity_id' => 7],
            ['room_id' => 8, 'amenity_id' => 1], ['room_id' => 8, 'amenity_id' => 2], ['room_id' => 8, 'amenity_id' => 3], ['room_id' => 8, 'amenity_id' => 5], ['room_id' => 8, 'amenity_id' => 6], ['room_id' => 8, 'amenity_id' => 7], ['room_id' => 8, 'amenity_id' => 8],
            ['room_id' => 9, 'amenity_id' => 1], ['room_id' => 9, 'amenity_id' => 2], ['room_id' => 9, 'amenity_id' => 5], ['room_id' => 9, 'amenity_id' => 7], ['room_id' => 9, 'amenity_id' => 12],
            ['room_id' => 10, 'amenity_id' => 1], ['room_id' => 10, 'amenity_id' => 2], ['room_id' => 10, 'amenity_id' => 3], ['room_id' => 10, 'amenity_id' => 5], ['room_id' => 10, 'amenity_id' => 7], ['room_id' => 10, 'amenity_id' => 12],
        ]);

        // 11. bookings
        DB::table('bookings')->delete();
        DB::table('bookings')->insert([
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'user_id' => 8, 'room_variant_id' => 3, 'coupon_id' => null, 'check_in' => $now->format('Y-m-d'), 'check_out' => $now->copy()->addDays(3)->format('Y-m-d'), 'total_amount' => 1950.00, 'discount_amount' => 0.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 1950.00, 'payment_status' => 'paid', 'status' => 'checked_in', 'booking_number' => 'BK-MAR-001', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'branch_id' => 2, 'user_id' => 9, 'room_variant_id' => 6, 'coupon_id' => null, 'check_in' => $now->format('Y-m-d'), 'check_out' => $now->copy()->addDays(5)->format('Y-m-d'), 'total_amount' => 4000.00, 'discount_amount' => 200.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 3800.00, 'payment_status' => 'paid', 'status' => 'checked_in', 'booking_number' => 'BK-MAR-002', 'created_at' => $now->copy()->subDays(1), 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'branch_id' => 1, 'user_id' => 15, 'room_variant_id' => 4, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(15)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(20)->format('Y-m-d'), 'total_amount' => 3800.00, 'discount_amount' => 0.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 3800.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-MAR-003', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 1, 'branch_id' => 2, 'user_id' => 19, 'room_variant_id' => 8, 'coupon_id' => null, 'check_in' => $now->format('Y-m-d'), 'check_out' => $now->copy()->addDays(2)->format('Y-m-d'), 'total_amount' => 7500.00, 'discount_amount' => 0.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 7500.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-MAR-004', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 2, 'branch_id' => 3, 'user_id' => 10, 'room_variant_id' => 11, 'coupon_id' => null, 'check_in' => $now->copy()->subDays(2)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(2)->format('Y-m-d'), 'total_amount' => 600.00, 'discount_amount' => 0.00, 'currency_code' => 'EGP', 'exchange_rate' => 1.000000, 'base_amount' => 600.00, 'payment_status' => 'paid', 'status' => 'completed', 'booking_number' => 'BK-NILE-001', 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 2, 'branch_id' => 3, 'user_id' => 11, 'room_variant_id' => 13, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(10)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(15)->format('Y-m-d'), 'total_amount' => 1250.00, 'discount_amount' => 0.00, 'currency_code' => 'EGP', 'exchange_rate' => 1.000000, 'base_amount' => 1250.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-NILE-002', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 2, 'branch_id' => 4, 'user_id' => 14, 'room_variant_id' => 16, 'coupon_id' => null, 'check_in' => $now->copy()->subDays(20)->format('Y-m-d'), 'check_out' => $now->copy()->subDays(18)->format('Y-m-d'), 'total_amount' => 480.00, 'discount_amount' => 0.00, 'currency_code' => 'EGP', 'exchange_rate' => 1.000000, 'base_amount' => 480.00, 'payment_status' => 'paid', 'status' => 'completed', 'booking_number' => 'BK-NILE-003', 'created_at' => $now->copy()->subDays(25), 'updated_at' => $now],
            ['id' => 8, 'hotel_id' => 2, 'branch_id' => 4, 'user_id' => 20, 'room_variant_id' => 18, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(30)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(32)->format('Y-m-d'), 'total_amount' => 1100.00, 'discount_amount' => 0.00, 'currency_code' => 'EGP', 'exchange_rate' => 1.000000, 'base_amount' => 1100.00, 'payment_status' => 'pending', 'status' => 'pending', 'booking_number' => 'BK-NILE-004', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'hotel_id' => 3, 'branch_id' => 5, 'user_id' => 12, 'room_variant_id' => 20, 'coupon_id' => null, 'check_in' => $now->copy()->subDays(4)->format('Y-m-d'), 'check_out' => $now->copy()->format('Y-m-d'), 'total_amount' => 720.00, 'discount_amount' => 0.00, 'currency_code' => 'EUR', 'exchange_rate' => 1.000000, 'base_amount' => 720.00, 'payment_status' => 'paid', 'status' => 'completed', 'booking_number' => 'BK-ACR-001', 'created_at' => $now->copy()->subDays(6), 'updated_at' => $now],
            ['id' => 10, 'hotel_id' => 3, 'branch_id' => 5, 'user_id' => 13, 'room_variant_id' => 21, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(12)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(17)->format('Y-m-d'), 'total_amount' => 1600.00, 'discount_amount' => 0.00, 'currency_code' => 'EUR', 'exchange_rate' => 1.000000, 'base_amount' => 1600.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-ACR-002', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'hotel_id' => 3, 'branch_id' => 5, 'user_id' => 21, 'room_variant_id' => 19, 'coupon_id' => null, 'check_in' => $now->copy()->subDays(15)->format('Y-m-d'), 'check_out' => $now->copy()->subDays(13)->format('Y-m-d'), 'total_amount' => 240.00, 'discount_amount' => 0.00, 'currency_code' => 'EUR', 'exchange_rate' => 1.000000, 'base_amount' => 240.00, 'payment_status' => 'paid', 'status' => 'completed', 'booking_number' => 'BK-ACR-003', 'created_at' => $now->copy()->subDays(20), 'updated_at' => $now],
            ['id' => 12, 'hotel_id' => 1, 'branch_id' => 1, 'user_id' => 8, 'room_variant_id' => 2, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(40)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(45)->format('Y-m-d'), 'total_amount' => 2750.00, 'discount_amount' => 0.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 2750.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-MAR-005', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'hotel_id' => 1, 'branch_id' => 2, 'user_id' => 9, 'room_variant_id' => 7, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(50)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(55)->format('Y-m-d'), 'total_amount' => 3500.00, 'discount_amount' => 0.00, 'currency_code' => 'AED', 'exchange_rate' => 1.000000, 'base_amount' => 3500.00, 'payment_status' => 'pending', 'status' => 'pending', 'booking_number' => 'BK-MAR-006', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'hotel_id' => 2, 'branch_id' => 3, 'user_id' => 22, 'room_variant_id' => 12, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(35)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(40)->format('Y-m-d'), 'total_amount' => 750.00, 'discount_amount' => 0.00, 'currency_code' => 'EGP', 'exchange_rate' => 1.000000, 'base_amount' => 750.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-NILE-005', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'hotel_id' => 3, 'branch_id' => 5, 'user_id' => 13, 'room_variant_id' => 22, 'coupon_id' => null, 'check_in' => $now->copy()->addDays(45)->format('Y-m-d'), 'check_out' => $now->copy()->addDays(50)->format('Y-m-d'), 'total_amount' => 2400.00, 'discount_amount' => 0.00, 'currency_code' => 'EUR', 'exchange_rate' => 1.000000, 'base_amount' => 2400.00, 'payment_status' => 'paid', 'status' => 'confirmed', 'booking_number' => 'BK-ACR-004', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 12. upsell_items
        DB::table('upsell_items')->delete();
        DB::table('upsell_items')->insert([
            ['id' => 1, 'hotel_id' => 1, 'name' => 'Luxury Airport Transfer', 'description' => 'BMW 7-series pickup from airport', 'price' => 150.00, 'pricing_type' => 'once', 'icon' => 'fa-car-side', 'image' => null, 'category' => 'transport', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'name' => 'Breakfast Buffet', 'description' => 'International breakfast buffet', 'price' => 45.00, 'pricing_type' => 'per_night', 'icon' => 'fa-mug-hot', 'image' => null, 'category' => 'dining', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'name' => 'Spa Access', 'description' => 'Full day access to spa facilities', 'price' => 120.00, 'pricing_type' => 'once', 'icon' => 'fa-spa', 'image' => null, 'category' => 'wellness', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 1, 'name' => 'Desert Safari', 'description' => 'Evening desert safari with dinner', 'price' => 250.00, 'pricing_type' => 'once', 'icon' => 'fa-camel', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 1, 'name' => 'Yacht Rental', 'description' => 'Private yacht for 4 hours', 'price' => 1200.00, 'pricing_type' => 'once', 'icon' => 'fa-ship', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 2, 'name' => 'Nile Dinner Cruise', 'description' => 'Evening cruise with dinner and show', 'price' => 35.00, 'pricing_type' => 'once', 'icon' => 'fa-ship', 'image' => null, 'category' => 'dining', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 2, 'name' => 'Pyramids Tour', 'description' => 'Full day tour to Giza Pyramids', 'price' => 45.00, 'pricing_type' => 'once', 'icon' => 'fa-landmark', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'hotel_id' => 2, 'name' => 'Egyptian Museum Guide', 'description' => 'Private guided tour', 'price' => 30.00, 'pricing_type' => 'once', 'icon' => 'fa-archway', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'hotel_id' => 2, 'name' => 'Felucca Ride', 'description' => 'Traditional boat ride on the Nile', 'price' => 15.00, 'pricing_type' => 'once', 'icon' => 'fa-sailboat', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'hotel_id' => 3, 'name' => 'Acropolis Tour', 'description' => 'Guided tour of Acropolis Museum', 'price' => 35.00, 'pricing_type' => 'once', 'icon' => 'fa-landmark', 'image' => null, 'category' => 'experiences', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'hotel_id' => 3, 'name' => 'Greek Wine Tasting', 'description' => 'Premium Greek wine tasting', 'price' => 40.00, 'pricing_type' => 'once', 'icon' => 'fa-wine-bottle', 'image' => null, 'category' => 'dining', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'hotel_id' => 3, 'name' => 'Sunset Dinner', 'description' => 'Romantic dinner with sunset view', 'price' => 85.00, 'pricing_type' => 'once', 'icon' => 'fa-utensils', 'image' => null, 'category' => 'dining', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 13. booking_upsells
        DB::table('booking_upsells')->delete();
        DB::table('booking_upsells')->insert([
            ['id' => 1, 'booking_id' => 1, 'upsell_item_id' => 2, 'quantity' => 3, 'price_at_booking' => 45.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'booking_id' => 1, 'upsell_item_id' => 3, 'quantity' => 1, 'price_at_booking' => 120.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'booking_id' => 2, 'upsell_item_id' => 4, 'quantity' => 2, 'price_at_booking' => 250.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'booking_id' => 3, 'upsell_item_id' => 1, 'quantity' => 1, 'price_at_booking' => 150.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'booking_id' => 5, 'upsell_item_id' => 6, 'quantity' => 2, 'price_at_booking' => 35.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'booking_id' => 5, 'upsell_item_id' => 7, 'quantity' => 1, 'price_at_booking' => 45.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'booking_id' => 6, 'upsell_item_id' => 8, 'quantity' => 1, 'price_at_booking' => 30.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'booking_id' => 9, 'upsell_item_id' => 10, 'quantity' => 2, 'price_at_booking' => 35.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'booking_id' => 10, 'upsell_item_id' => 11, 'quantity' => 2, 'price_at_booking' => 40.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'booking_id' => 10, 'upsell_item_id' => 12, 'quantity' => 1, 'price_at_booking' => 85.00, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 14. departments
        DB::table('departments')->delete();
        DB::table('departments')->insert([
            // Hotel 1 (Dubai Marina Vista) - Branch 1
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Executive Office', 'slug' => 'executive-office', 'color' => '#1e293b', 'icon' => 'fa-user-tie', 'description' => 'Strategic management', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Front Office', 'slug' => 'front-office', 'color' => '#10b981', 'icon' => 'fa-desktop', 'description' => 'Reception and guest services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Housekeeping', 'slug' => 'housekeeping', 'color' => '#4f46e5', 'icon' => 'fa-broom', 'description' => 'Room cleaning and maintenance', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Food & Beverage', 'slug' => 'fb', 'color' => '#f59e0b', 'icon' => 'fa-utensils', 'description' => 'Dining and kitchen services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Finance & Revenue', 'slug' => 'finance-revenue', 'color' => '#06b6d4', 'icon' => 'fa-money-bill-trend-up', 'description' => 'Accounting and yield management', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Engineering', 'slug' => 'engineering', 'color' => '#f43f5e', 'icon' => 'fa-screwdriver-wrench', 'description' => 'Building maintenance', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Human Resources', 'slug' => 'hr', 'color' => '#8b5cf6', 'icon' => 'fa-people-group', 'description' => 'Staff and training', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Sales & Marketing', 'slug' => 'sales-marketing', 'color' => '#ec4899', 'icon' => 'fa bullhorn', 'description' => 'Business development', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Security', 'slug' => 'security', 'color' => '#ef4444', 'icon' => 'fa-shield-halved', 'description' => 'Safety and loss prevention', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Spa & Recreation', 'slug' => 'spa-recreation', 'color' => '#14b8a6', 'icon' => 'fa-spa', 'description' => 'Wellness and sports', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            // Hotel 2 (Nile Crystal) - Branch 3
            ['id' => 11, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Executive Office', 'slug' => 'executive-office-2', 'color' => '#1e293b', 'icon' => 'fa-user-tie', 'description' => 'Strategic management', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Front Office', 'slug' => 'front-office-2', 'color' => '#10b981', 'icon' => 'fa-desktop', 'description' => 'Reception and guest services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Housekeeping', 'slug' => 'housekeeping-2', 'color' => '#4f46e5', 'icon' => 'fa-broom', 'description' => 'Room cleaning and maintenance', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Food & Beverage', 'slug' => 'fb-2', 'color' => '#f59e0b', 'icon' => 'fa-utensils', 'description' => 'Dining and kitchen services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Finance & Revenue', 'slug' => 'finance-revenue-2', 'color' => '#06b6d4', 'icon' => 'fa-money-bill-trend-up', 'description' => 'Accounting and yield management', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            // Hotel 3 (Acropolis Grand) - Branch 5
            ['id' => 21, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Executive Office', 'slug' => 'executive-office-3', 'color' => '#1e293b', 'icon' => 'fa-user-tie', 'description' => 'Strategic management', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 22, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Front Office', 'slug' => 'front-office-3', 'color' => '#10b981', 'icon' => 'fa-desktop', 'description' => 'Reception and guest services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 23, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Housekeeping', 'slug' => 'housekeeping-3', 'color' => '#4f46e5', 'icon' => 'fa-broom', 'description' => 'Room cleaning and maintenance', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 24, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Food & Beverage', 'slug' => 'fb-3', 'color' => '#f59e0b', 'icon' => 'fa-utensils', 'description' => 'Dining and kitchen services', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 26, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Engineering', 'slug' => 'engineering-3', 'color' => '#f43f5e', 'icon' => 'fa-screwdriver-wrench', 'description' => 'Building maintenance', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 14b. job_titles
        DB::table('job_titles')->delete();
        DB::table('job_titles')->insert([
            // --- DIVISION: EXECUTIVE (Dept 1) ---
            ['id' => 1, 'hotel_id' => 1, 'department_id' => 1, 'name' => 'General Manager', 'level' => 1, 'created_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'department_id' => 1, 'name' => 'Hotel Manager (EAM)', 'level' => 1, 'created_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'department_id' => 1, 'name' => 'Director of Operations', 'level' => 2, 'created_at' => $now],

            // --- DIVISION: ROOMS (Dept 2: Front Office) ---
            ['id' => 4, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Front Office Manager', 'level' => 2, 'created_at' => $now],
            ['id' => 5, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Asst. Front Office Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 6, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Duty Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 7, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Front Desk Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 8, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Senior Guest Service Agent', 'level' => 5, 'created_at' => $now],
            ['id' => 9, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Receptionist', 'level' => 6, 'created_at' => $now],
            ['id' => 10, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Night Auditor', 'level' => 6, 'created_at' => $now],
            ['id' => 11, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Bell Captain', 'level' => 4, 'created_at' => $now],
            ['id' => 12, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Bellman', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: HOUSEKEEPING (Dept 3) ---
            ['id' => 13, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Executive Housekeeper', 'level' => 2, 'created_at' => $now],
            ['id' => 14, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Asst. Executive Housekeeper', 'level' => 3, 'created_at' => $now],
            ['id' => 15, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Housekeeping Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 16, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Floor Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 17, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Public Area Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 18, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Room Attendant', 'level' => 6, 'created_at' => $now],
            ['id' => 19, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Linen Room Attendant', 'level' => 6, 'created_at' => $now],
            ['id' => 20, 'hotel_id' => 1, 'department_id' => 3, 'name' => 'Houseman', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: F&B (Dept 4) ---
            ['id' => 21, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Director of Food & Beverage', 'level' => 2, 'created_at' => $now],
            ['id' => 22, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Executive Chef', 'level' => 2, 'created_at' => $now],
            ['id' => 23, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Executive Sous Chef', 'level' => 3, 'created_at' => $now],
            ['id' => 24, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Sous Chef', 'level' => 3, 'created_at' => $now],
            ['id' => 25, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Chef de Partie', 'level' => 4, 'created_at' => $now],
            ['id' => 26, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Demi Chef de Partie', 'level' => 5, 'created_at' => $now],
            ['id' => 27, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Commis I', 'level' => 5, 'created_at' => $now],
            ['id' => 28, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Commis II', 'level' => 6, 'created_at' => $now],
            ['id' => 29, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Commis III', 'level' => 6, 'created_at' => $now],
            ['id' => 30, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Kitchen Steward', 'level' => 6, 'created_at' => $now],
            ['id' => 31, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Restaurant Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 32, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Restaurant Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 33, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Captain', 'level' => 5, 'created_at' => $now],
            ['id' => 34, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Waiter / Waitress', 'level' => 6, 'created_at' => $now],
            ['id' => 35, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Hostess', 'level' => 6, 'created_at' => $now],
            ['id' => 36, 'hotel_id' => 1, 'department_id' => 4, 'name' => 'Sommelier', 'level' => 5, 'created_at' => $now],

            // --- DIVISION: FINANCE (Dept 5) ---
            ['id' => 37, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Financial Controller', 'level' => 2, 'created_at' => $now],
            ['id' => 38, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Revenue Manager', 'level' => 2, 'created_at' => $now],
            ['id' => 39, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Chief Accountant', 'level' => 3, 'created_at' => $now],
            ['id' => 40, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Income Auditor', 'level' => 4, 'created_at' => $now],
            ['id' => 41, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Cost Controller', 'level' => 4, 'created_at' => $now],
            ['id' => 42, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Accounts Payable', 'level' => 6, 'created_at' => $now],
            ['id' => 43, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Purchasing Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 44, 'hotel_id' => 1, 'department_id' => 5, 'name' => 'Storekeeper', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: ENGINEERING (Dept 6) ---
            ['id' => 45, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Director of Engineering', 'level' => 2, 'created_at' => $now],
            ['id' => 46, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Chief Engineer', 'level' => 3, 'created_at' => $now],
            ['id' => 47, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Maintenance Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 48, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Electrician', 'level' => 6, 'created_at' => $now],
            ['id' => 49, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Plumber', 'level' => 6, 'created_at' => $now],
            ['id' => 50, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'HVAC Technician', 'level' => 6, 'created_at' => $now],
            ['id' => 51, 'hotel_id' => 1, 'department_id' => 6, 'name' => 'Gardener', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: HR (Dept 7) ---
            ['id' => 52, 'hotel_id' => 1, 'department_id' => 7, 'name' => 'Director of Human Resources', 'level' => 2, 'created_at' => $now],
            ['id' => 53, 'hotel_id' => 1, 'department_id' => 7, 'name' => 'HR Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 54, 'hotel_id' => 1, 'department_id' => 7, 'name' => 'Training Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 55, 'hotel_id' => 1, 'department_id' => 7, 'name' => 'HR Coordinator', 'level' => 5, 'created_at' => $now],

            // --- DIVISION: SALES & MARKETING (Dept 8) ---
            ['id' => 56, 'hotel_id' => 1, 'department_id' => 8, 'name' => 'Director of Sales & Marketing', 'level' => 2, 'created_at' => $now],
            ['id' => 57, 'hotel_id' => 1, 'department_id' => 8, 'name' => 'Sales Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 58, 'hotel_id' => 1, 'department_id' => 8, 'name' => 'Digital Marketing Executive', 'level' => 5, 'created_at' => $now],
            ['id' => 59, 'hotel_id' => 1, 'department_id' => 8, 'name' => 'Sales Coordinator', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: SECURITY (Dept 9) ---
            ['id' => 60, 'hotel_id' => 1, 'department_id' => 9, 'name' => 'Director of Security', 'level' => 2, 'created_at' => $now],
            ['id' => 61, 'hotel_id' => 1, 'department_id' => 9, 'name' => 'Security Supervisor', 'level' => 4, 'created_at' => $now],
            ['id' => 62, 'hotel_id' => 1, 'department_id' => 9, 'name' => 'Security Officer', 'level' => 6, 'created_at' => $now],
            ['id' => 63, 'hotel_id' => 1, 'department_id' => 9, 'name' => 'CCTV Operator', 'level' => 6, 'created_at' => $now],

            // --- DIVISION: WELLNESS (Dept 10) ---
            ['id' => 64, 'hotel_id' => 1, 'department_id' => 10, 'name' => 'Spa Manager', 'level' => 3, 'created_at' => $now],
            ['id' => 65, 'hotel_id' => 1, 'department_id' => 10, 'name' => 'Therapist', 'level' => 6, 'created_at' => $now],
            ['id' => 66, 'hotel_id' => 1, 'department_id' => 10, 'name' => 'Lifeguard', 'level' => 6, 'created_at' => $now],
        ]);

        // 14.5 job_titles
        DB::table('job_titles')->delete();
        DB::table('job_titles')->insert([
            ['id' => 1, 'hotel_id' => 1, 'department_id' => 1, 'name' => 'Senior Housekeeper', 'level' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'department_id' => 2, 'name' => 'Receptionist', 'level' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 2, 'department_id' => 12, 'name' => 'Front Desk Supervisor', 'level' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 2, 'department_id' => 13, 'name' => 'Housekeeper', 'level' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 3, 'department_id' => 23, 'name' => 'Head of Housekeeping', 'level' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 3, 'department_id' => 26, 'name' => 'Maintenance Technician', 'level' => 4, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 15. employee_profiles
        DB::table('employee_profiles')->delete();
        DB::table('employee_profiles')->insert([
            ['id' => 1, 'user_id' => 16, 'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 1, 'national_id' => encrypt('784-123456789'), 'job_title' => 'Senior Housekeeper', 'employment_type' => 'full_time', 'hire_date' => '2025-01-15', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 3500.00, 'salary_currency' => 'AED', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'Emirates NBD', 'iban' => 'AE123456789']), 'emergency_contact_name' => 'Fatima Ahmed', 'emergency_contact_phone' => '+971501234567', 'profile_photo' => null, 'bio' => 'Experienced housekeeper with 5 years in 5-star hotels', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-DXB-001', 'pin_code' => '1234', 'qr_token' => 'qr_token_001', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'user_id' => 17, 'hotel_id' => 2, 'branch_id' => 3, 'department_id' => 12, 'national_id' => encrypt('298-1011121314'), 'job_title' => 'Front Desk Supervisor', 'employment_type' => 'full_time', 'hire_date' => '2025-03-01', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 4500.00, 'salary_currency' => 'EGP', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'CIB Egypt', 'iban' => 'EG123456789']), 'emergency_contact_name' => 'Youssef Hassan', 'emergency_contact_phone' => '+201002345678', 'profile_photo' => null, 'bio' => 'Guest service expert with excellent communication skills', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-CAI-001', 'pin_code' => '5678', 'qr_token' => 'qr_token_002', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'user_id' => 18, 'hotel_id' => 3, 'branch_id' => 5, 'department_id' => 23, 'national_id' => encrypt('AK-567890123'), 'job_title' => 'Head of Housekeeping', 'employment_type' => 'full_time', 'hire_date' => '2025-02-10', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 1800.00, 'salary_currency' => 'EUR', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'National Bank of Greece', 'iban' => 'GR123456789']), 'emergency_contact_name' => 'Maria Athanasiou', 'emergency_contact_phone' => '+306901234567', 'profile_photo' => null, 'bio' => 'Team leader with 8 years experience', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-ATH-001', 'pin_code' => '9012', 'qr_token' => 'qr_token_003', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'user_id' => 23, 'hotel_id' => 1, 'branch_id' => 2, 'department_id' => 2, 'national_id' => encrypt('784-234567890'), 'job_title' => 'Receptionist', 'employment_type' => 'full_time', 'hire_date' => '2025-04-01', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 2800.00, 'salary_currency' => 'AED', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'ADCB', 'iban' => 'AE234567890']), 'emergency_contact_name' => 'Ahmed Ali', 'emergency_contact_phone' => '+971502345678', 'profile_photo' => null, 'bio' => 'Friendly and professional receptionist', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-DXB-002', 'pin_code' => '3456', 'qr_token' => 'qr_token_004', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'user_id' => 24, 'hotel_id' => 2, 'branch_id' => 4, 'department_id' => 13, 'national_id' => encrypt('298-1516171819'), 'job_title' => 'Housekeeper', 'employment_type' => 'full_time', 'hire_date' => '2025-05-01', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 2000.00, 'salary_currency' => 'EGP', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'Banque Misr', 'iban' => 'EG234567890']), 'emergency_contact_name' => 'Nadia Mahmoud', 'emergency_contact_phone' => '+201003456789', 'profile_photo' => null, 'bio' => 'Diligent housekeeper', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-CAI-002', 'pin_code' => '7890', 'qr_token' => 'qr_token_005', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'user_id' => 25, 'hotel_id' => 3, 'branch_id' => 5, 'department_id' => 26, 'national_id' => encrypt('AK-678901234'), 'job_title' => 'Maintenance Technician', 'employment_type' => 'full_time', 'hire_date' => '2025-03-15', 'probation_end_date' => null, 'contract_end_date' => null, 'base_salary' => 1500.00, 'salary_currency' => 'EUR', 'salary_cycle' => 'monthly', 'bank_account_details' => encrypt(['bank' => 'Alpha Bank', 'iban' => 'GR234567890']), 'emergency_contact_name' => 'Kostas Papadopoulos', 'emergency_contact_phone' => '+306902345678', 'profile_photo' => null, 'bio' => 'Skilled maintenance professional', 'annual_leave_balance' => 21.00, 'sick_leave_balance' => 14.00, 'employee_code' => 'EMP-ATH-002', 'pin_code' => '2345', 'qr_token' => 'qr_token_006', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 16. shifts
        DB::table('shifts')->delete();
        DB::table('shifts')->insert([
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 1, 'name' => 'Morning Shift', 'color' => '#10b981', 'start_time' => '08:00:00', 'end_time' => '17:00:00', 'break_duration_minutes' => 60, 'days_of_week' => '["monday","tuesday","wednesday","thursday","friday","saturday","sunday"]', 'is_overnight' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 1, 'name' => 'Evening Shift', 'color' => '#f59e0b', 'start_time' => '15:00:00', 'end_time' => '23:00:00', 'break_duration_minutes' => 60, 'days_of_week' => '["monday","tuesday","wednesday","thursday","friday","saturday","sunday"]', 'is_overnight' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 1, 'name' => 'Night Shift', 'color' => '#6366f1', 'start_time' => '22:00:00', 'end_time' => '07:00:00', 'break_duration_minutes' => 60, 'days_of_week' => '["monday","tuesday","wednesday","thursday","friday","saturday","sunday"]', 'is_overnight' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 2, 'branch_id' => 3, 'department_id' => 12, 'name' => 'Morning Shift', 'color' => '#10b981', 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'break_duration_minutes' => 60, 'days_of_week' => '["monday","tuesday","wednesday","thursday","friday","saturday","sunday"]', 'is_overnight' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 17. attendance_logs
        DB::table('attendance_logs')->delete();
        DB::table('attendance_logs')->insert([
            ['id' => 1, 'employee_profile_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'attendance_date' => '2026-05-01', 'expected_clock_in' => '08:00:00', 'expected_clock_out' => '17:00:00', 'clock_in' => '2026-05-01 08:05:00', 'clock_out' => '2026-05-01 17:00:00', 'break_minutes' => 45, 'late_minutes' => 5, 'early_departure_minutes' => 0, 'overtime_minutes' => 0, 'status' => 'present', 'clock_in_method' => 'qrcode', 'clock_out_method' => 'qrcode', 'logged_by' => null, 'notes' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'employee_profile_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'attendance_date' => '2026-05-02', 'expected_clock_in' => '08:00:00', 'expected_clock_out' => '17:00:00', 'clock_in' => '2026-05-02 07:55:00', 'clock_out' => '2026-05-02 17:00:00', 'break_minutes' => 60, 'late_minutes' => 0, 'early_departure_minutes' => 0, 'overtime_minutes' => 0, 'status' => 'present', 'clock_in_method' => 'qrcode', 'clock_out_method' => null, 'logged_by' => null, 'notes' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'employee_profile_id' => 2, 'hotel_id' => 2, 'branch_id' => 3, 'attendance_date' => '2026-05-01', 'expected_clock_in' => '09:00:00', 'expected_clock_out' => '18:00:00', 'clock_in' => '2026-05-01 09:10:00', 'clock_out' => '2026-05-01 18:15:00', 'break_minutes' => 60, 'late_minutes' => 10, 'early_departure_minutes' => 0, 'overtime_minutes' => 15, 'status' => 'present', 'clock_in_method' => 'pin', 'clock_out_method' => 'pin', 'logged_by' => null, 'notes' => 'Traffic delay', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'employee_profile_id' => 3, 'hotel_id' => 3, 'branch_id' => 5, 'attendance_date' => '2026-05-01', 'expected_clock_in' => '08:00:00', 'expected_clock_out' => '17:00:00', 'clock_in' => '2026-05-01 08:00:00', 'clock_out' => '2026-05-01 17:30:00', 'break_minutes' => 60, 'late_minutes' => 0, 'early_departure_minutes' => 0, 'overtime_minutes' => 30, 'status' => 'present', 'clock_in_method' => 'qrcode', 'clock_out_method' => 'qrcode', 'logged_by' => null, 'notes' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'employee_profile_id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'attendance_date' => '2026-05-03', 'expected_clock_in' => '08:00:00', 'expected_clock_out' => '17:00:00', 'clock_in' => null, 'clock_out' => null, 'break_minutes' => 0, 'late_minutes' => 0, 'early_departure_minutes' => 0, 'overtime_minutes' => 0, 'status' => 'absent', 'clock_in_method' => null, 'clock_out_method' => null, 'logged_by' => null, 'notes' => 'Sick leave', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 18. restaurants
        DB::table('restaurants')->delete();
        DB::table('restaurants')->insert([
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'Azure', 'slug' => 'azure-restaurant', 'description' => 'Fine dining seafood restaurant with marina view', 'image' => null, 'type' => 'Seafood', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'branch_id' => 1, 'name' => 'The Terrace', 'slug' => 'terrace-restaurant', 'description' => 'All-day dining international buffet', 'image' => null, 'type' => 'Buffet', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 2, 'branch_id' => 3, 'name' => 'Nile Terrace', 'slug' => 'nile-terrace', 'description' => 'Egyptian and international cuisine', 'image' => null, 'type' => 'Buffet', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 3, 'branch_id' => 5, 'name' => 'Olympus', 'slug' => 'olympus-restaurant', 'description' => 'Greek traditional cuisine', 'image' => null, 'type' => 'Greek', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 19. menu_categories
        DB::table('menu_categories')->delete();
        DB::table('menu_categories')->insert([
            ['id' => 1, 'restaurant_id' => 1, 'name' => 'Appetizers', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'restaurant_id' => 1, 'name' => 'Main Courses', 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'restaurant_id' => 2, 'name' => 'Breakfast', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'restaurant_id' => 3, 'name' => 'Appetizers', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'restaurant_id' => 4, 'name' => 'Starters', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 20. menu_items
        DB::table('menu_items')->delete();
        DB::table('menu_items')->insert([
            ['id' => 1, 'menu_category_id' => 1, 'name' => 'Grilled Octopus', 'description' => 'Fresh octopus with lemon and herbs', 'price' => 45.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'menu_category_id' => 2, 'name' => 'Lobster Thermidor', 'description' => 'Grilled lobster with creamy sauce', 'price' => 95.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'menu_category_id' => 2, 'name' => 'Beef Tenderloin', 'description' => 'Australian beef with truffle sauce', 'price' => 85.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'menu_category_id' => 3, 'name' => 'International Breakfast', 'description' => 'Buffet breakfast', 'price' => 35.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'menu_category_id' => 4, 'name' => 'Hummus', 'description' => 'Traditional Egyptian hummus', 'price' => 8.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'menu_category_id' => 4, 'name' => 'Baba Ghanoush', 'description' => 'Smoked eggplant dip', 'price' => 10.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'menu_category_id' => 5, 'name' => 'Feta Cheese', 'description' => 'Greek feta with olive oil', 'price' => 6.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'menu_category_id' => 5, 'name' => 'Greek Salad', 'description' => 'Traditional horiatiki salad', 'price' => 9.00, 'image' => null, 'is_available' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 21. inventory_items
        DB::table('inventory_items')->delete();
        DB::table('inventory_items')->insert([
            ['id' => 1, 'hotel_id' => 1, 'name' => 'San Marzano Tomatoes', 'category' => 'Food', 'unit' => 'kg', 'current_stock' => 45.00, 'min_stock_level' => 20.00, 'last_purchase_price' => 12.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'name' => 'Lobster', 'category' => 'Seafood', 'unit' => 'kg', 'current_stock' => 15.00, 'min_stock_level' => 10.00, 'last_purchase_price' => 85.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'name' => 'Premium Beef', 'category' => 'Meat', 'unit' => 'kg', 'current_stock' => 30.00, 'min_stock_level' => 15.00, 'last_purchase_price' => 65.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 2, 'name' => 'Olive Oil', 'category' => 'Pantry', 'unit' => 'liters', 'current_stock' => 100.00, 'min_stock_level' => 50.00, 'last_purchase_price' => 8.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 2, 'name' => 'Chickpeas', 'category' => 'Pantry', 'unit' => 'kg', 'current_stock' => 80.00, 'min_stock_level' => 30.00, 'last_purchase_price' => 3.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 3, 'name' => 'Feta Cheese', 'category' => 'Dairy', 'unit' => 'kg', 'current_stock' => 40.00, 'min_stock_level' => 20.00, 'last_purchase_price' => 8.00, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 3, 'name' => 'Olives', 'category' => 'Pantry', 'unit' => 'kg', 'current_stock' => 60.00, 'min_stock_level' => 25.00, 'last_purchase_price' => 5.00, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 22. menu_item_ingredients
        DB::table('menu_item_ingredients')->delete();
        DB::table('menu_item_ingredients')->insert([
            ['id' => 1, 'menu_item_id' => 2, 'inventory_item_id' => 2, 'quantity_needed' => 0.5000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'menu_item_id' => 3, 'inventory_item_id' => 3, 'quantity_needed' => 0.3000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'menu_item_id' => 5, 'inventory_item_id' => 5, 'quantity_needed' => 0.2000, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'menu_item_id' => 5, 'inventory_item_id' => 4, 'quantity_needed' => 0.0500, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 23. restaurant_orders
        DB::table('restaurant_orders')->delete();
        DB::table('restaurant_orders')->insert([
            ['id' => 1, 'restaurant_id' => 1, 'hotel_id' => 1, 'user_id' => 8, 'booking_id' => 1, 'table_number' => '12', 'type' => 'table', 'status' => 'delivered', 'total_amount' => 140.00, 'payment_status' => 'paid', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'restaurant_id' => 3, 'hotel_id' => 2, 'user_id' => 10, 'booking_id' => 5, 'table_number' => '5', 'type' => 'table', 'status' => 'delivered', 'total_amount' => 18.00, 'payment_status' => 'charged_to_room', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'restaurant_id' => 4, 'hotel_id' => 3, 'user_id' => 12, 'booking_id' => 9, 'table_number' => '8', 'type' => 'table', 'status' => 'preparing', 'total_amount' => 15.00, 'payment_status' => 'unpaid', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 24. restaurant_order_items
        DB::table('restaurant_order_items')->delete();
        DB::table('restaurant_order_items')->insert([
            ['id' => 1, 'restaurant_order_id' => 1, 'menu_item_id' => 1, 'quantity' => 2, 'unit_price' => 45.00, 'notes' => 'Extra lemon', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'restaurant_order_id' => 1, 'menu_item_id' => 3, 'quantity' => 1, 'unit_price' => 85.00, 'notes' => 'Medium rare', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'restaurant_order_id' => 2, 'menu_item_id' => 5, 'quantity' => 2, 'unit_price' => 8.00, 'notes' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'restaurant_order_id' => 3, 'menu_item_id' => 7, 'quantity' => 2, 'unit_price' => 6.00, 'notes' => 'Extra olives', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 25. accounts
        DB::table('accounts')->delete();
        DB::table('accounts')->insert([
            ['id' => 1, 'hotel_id' => 1, 'name' => 'Main Bank Account', 'code' => '1000', 'type' => 'asset', 'description' => 'Dubai Islamic Bank Account', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'name' => 'Petty Cash', 'code' => '1010', 'type' => 'asset', 'description' => 'Cash in hand', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 1, 'name' => 'Accounts Receivable', 'code' => '1200', 'type' => 'asset', 'description' => 'Guest balances', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'hotel_id' => 1, 'name' => 'Room Revenue', 'code' => '4000', 'type' => 'income', 'description' => 'Revenue from room sales', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'hotel_id' => 1, 'name' => 'F&B Revenue', 'code' => '4100', 'type' => 'income', 'description' => 'Restaurant and bar revenue', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'hotel_id' => 1, 'name' => 'Upsell Revenue', 'code' => '4200', 'type' => 'income', 'description' => 'Additional services revenue', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'hotel_id' => 2, 'name' => 'Main Bank Account', 'code' => '1000', 'type' => 'asset', 'description' => 'Bank of Alexandria Account', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'hotel_id' => 2, 'name' => 'Room Revenue', 'code' => '4000', 'type' => 'income', 'description' => 'Room sales revenue', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'hotel_id' => 3, 'name' => 'Main Bank Account', 'code' => '1000', 'type' => 'asset', 'description' => 'National Bank of Greece', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'hotel_id' => 3, 'name' => 'Room Revenue', 'code' => '4000', 'type' => 'income', 'description' => 'Room sales revenue', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 26. journal_entries
        DB::table('journal_entries')->delete();
        DB::table('journal_entries')->insert([
            ['id' => 1, 'hotel_id' => 1, 'branch_id' => 1, 'date' => '2026-05-15', 'description' => 'Revenue from booking BK-MAR-001', 'reference_type' => 'Booking', 'reference_id' => 1, 'created_by' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 2, 'branch_id' => 3, 'date' => '2026-05-18', 'description' => 'Revenue from booking BK-NILE-001', 'reference_type' => 'Booking', 'reference_id' => 5, 'created_by' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 3, 'branch_id' => 5, 'date' => '2026-05-22', 'description' => 'Revenue from booking BK-ACR-001', 'reference_type' => 'Booking', 'reference_id' => 9, 'created_by' => 7, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 27. ledger_entries
        DB::table('ledger_entries')->delete();
        DB::table('ledger_entries')->insert([
            ['id' => 1, 'journal_entry_id' => 1, 'account_id' => 3, 'amount' => 1950.00, 'direction' => 'debit', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'journal_entry_id' => 1, 'account_id' => 4, 'amount' => 1950.00, 'direction' => 'credit', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'journal_entry_id' => 2, 'account_id' => 7, 'amount' => 600.00, 'direction' => 'debit', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'journal_entry_id' => 2, 'account_id' => 8, 'amount' => 600.00, 'direction' => 'credit', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'journal_entry_id' => 3, 'account_id' => 9, 'amount' => 720.00, 'direction' => 'debit', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'journal_entry_id' => 3, 'account_id' => 10, 'amount' => 720.00, 'direction' => 'credit', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 28. pricing_rules
        DB::table('pricing_rules')->delete();
        DB::table('pricing_rules')->insert([
            ['id' => 1, 'hotel_id' => 1, 'name' => 'Summer Peak', 'type' => 'season', 'adjustment_type' => 'percentage', 'adjustment_value' => 20.00, 'start_date' => '2026-06-01', 'end_date' => '2026-08-31', 'min_occupancy_percentage' => null, 'max_occupancy_percentage' => null, 'priority' => 10, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'hotel_id' => 1, 'name' => 'Weekend Premium', 'type' => 'weekend', 'adjustment_type' => 'percentage', 'adjustment_value' => 15.00, 'start_date' => null, 'end_date' => null, 'min_occupancy_percentage' => null, 'max_occupancy_percentage' => null, 'priority' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'hotel_id' => 2, 'name' => 'Winter Peak', 'type' => 'season', 'adjustment_type' => 'percentage', 'adjustment_value' => 25.00, 'start_date' => '2026-12-01', 'end_date' => '2026-02-28', 'min_occupancy_percentage' => null, 'max_occupancy_percentage' => null, 'priority' => 10, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 29. support_tickets
        DB::table('support_tickets')->delete();
        DB::table('support_tickets')->insert([
            ['id' => 1, 'user_id' => 8, 'hotel_id' => 1, 'ticket_number' => 'TKT-1001', 'subject' => 'Unable to modify booking dates', 'priority' => 'high', 'status' => 'open', 'category' => 'technical', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'user_id' => 10, 'hotel_id' => 2, 'ticket_number' => 'TKT-1002', 'subject' => 'Issue with payment processing', 'priority' => 'high', 'status' => 'pending', 'category' => 'billing', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'user_id' => 12, 'hotel_id' => 3, 'ticket_number' => 'TKT-1003', 'subject' => 'Question about loyalty points', 'priority' => 'medium', 'status' => 'closed', 'category' => 'general', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'user_id' => 2, 'hotel_id' => 1, 'ticket_number' => 'TKT-1004', 'subject' => 'Need help with price configuration', 'priority' => 'high', 'status' => 'open', 'category' => 'technical', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 30. activity_logs
        DB::table('activity_logs')->delete();
        DB::table('activity_logs')->insert([
            ['id' => 1, 'user_id' => 1, 'hotel_id' => null, 'action' => 'system_startup', 'subject_type' => null, 'subject_id' => null, 'properties' => '{"message":"Database initialized"}', 'ip_address' => '127.0.0.1', 'user_agent' => 'System', 'created_at' => $now],
            ['id' => 2, 'user_id' => 2, 'hotel_id' => 1, 'action' => 'hotel_settings_updated', 'subject_type' => 'App\\Models\\Hotel', 'subject_id' => 1, 'properties' => '{"updated_fields":["currency","timezone"]}', 'ip_address' => '192.168.1.1', 'user_agent' => 'Mozilla/5.0', 'created_at' => $now],
            ['id' => 3, 'user_id' => 8, 'hotel_id' => 1, 'action' => 'booking_created', 'subject_type' => 'App\\Models\\Booking', 'subject_id' => 1, 'properties' => '{"booking_number":"BK-MAR-001"}', 'ip_address' => '192.168.1.2', 'user_agent' => 'Mobile Safari', 'created_at' => $now],
        ]);

        // 31. settings
        DB::table('settings')->delete();
        \App\Models\Setting::seedForHotel(1);
        \App\Models\Setting::seedForHotel(2);
        \App\Models\Setting::seedForHotel(3);

        // 32. payment_gateways
        DB::table('payment_gateways')->delete();
        foreach ([1, 2, 3] as $hotelId) {
            \App\Models\PaymentGateway::withoutGlobalScopes()->create(['hotel_id' => $hotelId, 'name' => 'stripe', 'display_name' => 'Stripe (Credit/Debit Cards)', 'is_active' => false, 'credentials' => ['public_key' => '', 'secret_key' => ''], 'environment' => 'sandbox']);
            \App\Models\PaymentGateway::withoutGlobalScopes()->create(['hotel_id' => $hotelId, 'name' => 'paypal', 'display_name' => 'PayPal', 'is_active' => false, 'credentials' => ['client_id' => '', 'secret' => ''], 'environment' => 'sandbox']);
            \App\Models\PaymentGateway::withoutGlobalScopes()->create(['hotel_id' => $hotelId, 'name' => 'visa', 'display_name' => 'Visa', 'is_active' => false, 'credentials' => [], 'environment' => 'production']);
            \App\Models\PaymentGateway::withoutGlobalScopes()->create(['hotel_id' => $hotelId, 'name' => 'mastercard', 'display_name' => 'Mastercard', 'is_active' => false, 'credentials' => [], 'environment' => 'production']);
            \App\Models\PaymentGateway::withoutGlobalScopes()->create(['hotel_id' => $hotelId, 'name' => 'cash', 'display_name' => 'Pay at Desk (Cash)', 'is_active' => true, 'credentials' => [], 'environment' => 'production']);
        }

        // 33. subscriptions
        DB::table('subscriptions')->delete();
        $subs = [
            ['hotel_id' => 1, 'subscription_plan_id' => 3, 'status' => 'active', 'stripe_customer_id' => 'cus_demo123', 'stripe_subscription_id' => 'sub_demo123', 'current_period_end' => \Carbon\Carbon::parse($now)->addDays(30), 'cancel_at_period_end' => false, 'created_at' => \Carbon\Carbon::parse($now)->subDays(60), 'updated_at' => $now],
            ['hotel_id' => 2, 'subscription_plan_id' => 2, 'status' => 'active', 'stripe_customer_id' => 'cus_demo456', 'stripe_subscription_id' => 'sub_demo456', 'current_period_end' => \Carbon\Carbon::parse($now)->addDays(15), 'cancel_at_period_end' => false, 'created_at' => \Carbon\Carbon::parse($now)->subDays(45), 'updated_at' => $now],
            ['hotel_id' => 3, 'subscription_plan_id' => 3, 'status' => 'active', 'stripe_customer_id' => 'cus_demo789', 'stripe_subscription_id' => 'sub_demo789', 'current_period_end' => \Carbon\Carbon::parse($now)->addDays(20), 'cancel_at_period_end' => false, 'created_at' => \Carbon\Carbon::parse($now)->subDays(10), 'updated_at' => $now],
        ];
        foreach ($subs as $sub) {
            \App\Models\Subscription::create($sub);
        }

        // 34. Subscription Invoices (Bookings with source = 'subscription')
        $bookings = [
            ['hotel_id' => 1, 'branch_id' => 1, 'user_id' => 1, 'room_variant_id' => 1, 'booking_number' => 'INV-SUB-1001', 'check_in' => \Carbon\Carbon::parse($now)->subDays(60)->format('Y-m-d'), 'check_out' => \Carbon\Carbon::parse($now)->subDays(60)->format('Y-m-d'), 'total_amount' => 299, 'payment_status' => 'paid', 'status' => 'completed', 'source' => 'subscription', 'created_at' => \Carbon\Carbon::parse($now)->subDays(60), 'updated_at' => \Carbon\Carbon::parse($now)->subDays(60)],
            ['hotel_id' => 1, 'branch_id' => 1, 'user_id' => 1, 'room_variant_id' => 1, 'booking_number' => 'INV-SUB-1002', 'check_in' => \Carbon\Carbon::parse($now)->subDays(30)->format('Y-m-d'), 'check_out' => \Carbon\Carbon::parse($now)->subDays(30)->format('Y-m-d'), 'total_amount' => 299, 'payment_status' => 'paid', 'status' => 'completed', 'source' => 'subscription', 'created_at' => \Carbon\Carbon::parse($now)->subDays(30), 'updated_at' => \Carbon\Carbon::parse($now)->subDays(30)],
            ['hotel_id' => 1, 'branch_id' => 1, 'user_id' => 1, 'room_variant_id' => 1, 'booking_number' => 'INV-SUB-1003', 'check_in' => \Carbon\Carbon::parse($now)->format('Y-m-d'), 'check_out' => \Carbon\Carbon::parse($now)->format('Y-m-d'), 'total_amount' => 299, 'payment_status' => 'paid', 'status' => 'completed', 'source' => 'subscription', 'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($bookings as $booking) {
            \App\Models\Booking::create($booking);
        }

        // 35. expenses
        DB::table('expenses')->delete();
        DB::table('expenses')->insert([
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Salary',      'amount' => 12500.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-01', 'description' => 'April salary for housekeeping staff',      'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Utilities',   'amount' =>  3200.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-05', 'description' => 'Monthly electricity and water bill',         'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Maintenance', 'amount' =>  1850.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-10', 'description' => 'Pool maintenance and cleaning equipment',     'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Marketing',   'amount' =>  2400.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-15', 'description' => 'Social media and online advertising',         'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Supplies',    'amount' =>   980.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-18', 'description' => 'Linen, toiletries, and cleaning supplies',    'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 2, 'category' => 'Salary',      'amount' =>  9800.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-01', 'description' => 'April salary for Palm View Suites staff',    'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 2, 'category' => 'Maintenance', 'amount' =>   750.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-20', 'description' => 'HVAC servicing and elevator inspection',     'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'branch_id' => 1, 'category' => 'Other',       'amount' =>   350.00, 'currency_code' => 'AED', 'expense_date' => '2026-04-28', 'description' => 'Staff training and certification fees',       'created_at' => $now, 'updated_at' => $now],
        ]);

        // Re-enable foreign key checks
        // 17. department_tasks
        DB::table('department_tasks')->delete();
        DB::table('department_tasks')->insert([
            [
                'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 6, // Engineering
                'assigned_by' => 28, 'assigned_to' => 28,
                'title' => 'Chiller #2 Maintenance', 'description' => 'Check compressor pressure and oil levels.',
                'priority' => 'high', 'status' => 'pending', 'due_at' => $now->copy()->addHours(4), 'completed_at' => null, 'created_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 3, // Housekeeping
                'assigned_by' => 16, 'assigned_to' => 32, // Mohammed Adel -> Linda Laundry
                'title' => 'Suite 502 Deep Clean', 'description' => 'Platinum Guest arrival at 2 PM. Ensure all amenities are replenished.',
                'priority' => 'emergency', 'status' => 'in_progress', 'due_at' => $now->copy()->addHours(2), 'completed_at' => null, 'created_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 2, // Front Office
                'assigned_by' => 17, 'assigned_to' => 17, // Hassan Youssef
                'title' => 'Verify Night Audit Report', 'description' => 'Cross-check room charges with POS totals.',
                'priority' => 'medium', 'status' => 'completed', 'due_at' => $now->copy()->subHours(1), 'completed_at' => $now->copy()->subMinutes(10), 'created_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 9, // Security
                'assigned_by' => 30, 'assigned_to' => 30, // Sergei Guard
                'title' => 'Perimeter Patrol - Parking B', 'description' => 'Check for unauthorized vehicles in loading bay.',
                'priority' => 'high', 'status' => 'pending', 'due_at' => $now->copy()->addHours(1), 'completed_at' => null, 'created_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 1, 'department_id' => 4, // F&B
                'assigned_by' => 18, 'assigned_to' => 18, // George Athanasiou
                'title' => 'Grand Ballroom Setup', 'description' => 'IBM Dinner setup for 45 PAX. Verify linen quality.',
                'priority' => 'medium', 'status' => 'pending', 'due_at' => $now->copy()->addHours(6), 'completed_at' => null, 'created_at' => $now
            ],
        ]);

        // 18. preventive_maintenances
        DB::table('preventive_maintenances')->delete();
        DB::table('preventive_maintenances')->insert([
            ['hotel_id' => 1, 'title' => 'Elevator Inspection', 'description' => 'Monthly check for main lobby elevators', 'scheduled_date' => $now->copy()->addDays(1), 'assigned_contractor' => 'ThyssenKrupp', 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'title' => 'Fire Alarm Testing', 'description' => 'System-wide alarm and sprinkler test', 'scheduled_date' => $now->copy()->addDays(3), 'assigned_contractor' => null, 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 2, 'title' => 'Pool Filter Maintenance', 'description' => 'Clean and replace main pool filters', 'scheduled_date' => $now->copy()->addDays(2), 'assigned_contractor' => 'AquaTech', 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 18.5 service_requests (Operations Phase 3)
        DB::table('service_requests')->delete();
        DB::table('service_requests')->insert([
            [
                'hotel_id' => 1, 'branch_id' => 1, 'type' => 'cleaning',
                'title' => 'Express Cleaning - Room 101', 'description' => 'Guest requested early check-in. Priority clean.',
                'status' => 'open', 'priority' => 'high', 'requested_by' => 1, 'assigned_to' => 16,
                'room_id' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 1, 'type' => 'maintenance',
                'title' => 'AC Leak - Suite 102', 'description' => 'Water dripping from unit. Possible clogged drain.',
                'status' => 'in_progress', 'priority' => 'urgent', 'requested_by' => 1, 'assigned_to' => 28,
                'room_id' => 2, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'hotel_id' => 1, 'branch_id' => 2, 'type' => 'cleaning',
                'title' => 'Routine Clean - Room 104', 'description' => 'Daily housekeeping service.',
                'status' => 'open', 'priority' => 'normal', 'requested_by' => 1, 'assigned_to' => 32,
                'room_id' => 4, 'created_at' => $now, 'updated_at' => $now
            ]
        ]);

        // 19. system_health_logs
        DB::table('system_health_logs')->delete();
        DB::table('system_health_logs')->insert([
            ['hotel_id' => 1, 'system_name' => 'Main Water Pump', 'status' => 'Normal', 'status_color' => 'emerald', 'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'system_name' => 'Backup Generator', 'status' => 'Ready', 'status_color' => 'emerald', 'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 1, 'system_name' => 'Server Room Temp', 'status' => 'High (24°C)', 'status_color' => 'rose', 'created_at' => $now, 'updated_at' => $now],
            ['hotel_id' => 2, 'system_name' => 'HVAC Chiller 1', 'status' => 'Warning', 'status_color' => 'amber', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
