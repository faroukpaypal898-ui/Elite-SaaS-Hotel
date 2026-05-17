<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'display_name', 'group', 'type', 'hotel_id'];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    /**
     * Get a setting value by its key.
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Seed default settings for a specific hotel.
     */
    public static function seedForHotel($hotelId)
    {
        $hotel = \App\Models\Hotel::find($hotelId);
        if (!$hotel) return;

        $defaults = [
            ['key' => 'site_name', 'value' => $hotel->name, 'display_name' => 'Site Name', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => 'assets/frontend/img/logo.png', 'display_name' => 'Site Logo', 'group' => 'general', 'type' => 'file'],
            ['key' => 'site_favicon', 'value' => 'assets/frontend/img/favicon.png', 'display_name' => 'Setting Favicon', 'group' => 'general', 'type' => 'file'],
            ['key' => 'meta_keywords', 'value' => 'luxury hotel, royal suites', 'display_name' => 'Meta Keywords', 'group' => 'seo', 'type' => 'textarea'],
            ['key' => 'meta_description', 'value' => "Experience luxury at {$hotel->name}.", 'display_name' => 'Meta Description', 'group' => 'seo', 'type' => 'textarea'],
            ['key' => 'contact_email', 'value' => $hotel->email ?? 'contact@hotel.com', 'display_name' => 'Contact Email', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => $hotel->phone ?? '+1 (000) 000-000', 'display_name' => 'Contact Phone', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'whatsapp_number', 'value' => $hotel->phone ?? '+0000000000', 'display_name' => 'WhatsApp Number', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Hotel Address Here', 'display_name' => 'Physical Address', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'primary_color', 'value' => '#BD945A', 'display_name' => 'Primary Brand Color', 'group' => 'branding', 'type' => 'color'],
            ['key' => 'secondary_color', 'value' => '#aa8453', 'display_name' => 'Secondary Accent Color', 'group' => 'branding', 'type' => 'color'],
            ['key' => 'check_in_time', 'value' => '14:00', 'display_name' => 'Standard Check-in Time', 'group' => 'policies', 'type' => 'text'],
            ['key' => 'check_out_time', 'value' => '12:00', 'display_name' => 'Standard Check-out Time', 'group' => 'policies', 'type' => 'text'],
            ['key' => 'maintenance_mode', 'value' => '0', 'display_name' => 'Maintenance Mode Status', 'group' => 'status', 'type' => 'toggle'],
            ['key' => 'default_locale', 'value' => 'en', 'display_name' => 'Default Language', 'group' => 'general', 'type' => 'select'],
            ['key' => 'tax_rate', 'value' => '15', 'display_name' => 'VAT/Tax Rate (%)', 'group' => 'finance', 'type' => 'number'],
            ['key' => 'tax_name', 'value' => 'VAT', 'display_name' => 'Tax Name', 'group' => 'finance', 'type' => 'text'],
        ];

        foreach ($defaults as $s) {
            $s['hotel_id'] = $hotelId;
            self::withoutGlobalScopes()->updateOrCreate(
                ['key' => $s['key'], 'hotel_id' => $hotelId],
                $s
            );
        }
    }
}
