<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            // Guest site identity
            $table->string('subdomain')->nullable()->unique()->after('slug');       // optional Strategy A
            $table->string('theme_name')->default('luxury')->after('subdomain');    // chosen guest theme
            $table->string('cover_image')->nullable()->after('theme_name');         // hero image
            $table->text('description')->nullable()->after('cover_image');          // branch description

            // Geolocation
            $table->decimal('latitude', 10, 7)->nullable()->after('description');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            // Regional settings
            $table->string('timezone')->default('UTC')->after('longitude');
            $table->string('currency', 3)->nullable()->after('timezone');           // override hotel currency
            $table->string('primary_color', 7)->nullable()->after('currency');      // #RRGGBB

            // Flexible data
            $table->json('contact_info')->nullable()->after('primary_color');       // {phone, whatsapp, instagram...}
            $table->json('settings')->nullable()->after('contact_info');            // arbitrary settings
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn([
                'subdomain', 'theme_name', 'cover_image', 'description',
                'latitude', 'longitude', 'timezone', 'currency', 'primary_color',
                'contact_info', 'settings',
            ]);
        });
    }
};
