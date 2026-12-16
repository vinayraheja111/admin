<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppSetting;

class AppSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            // GENERAL SETTINGS
            [
                'key' => 'restaurant_name',
                'value' => 'My Dhaba',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Restaurant Name',
                'description' => 'Application restaurant name',
            ],
            [
                'key' => 'support_phone',
                'value' => '',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Support Phone',
                'description' => 'Customer support contact number',
            ],
            [
                'key' => 'support_email',
                'value' => '',
                'group' => 'general',
                'type' => 'email',
                'label' => 'Support Email',
                'description' => 'Customer support email address',
            ],
            [
                'key' => 'currency',
                'value' => 'INR',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Currency',
                'description' => 'Application currency',
            ],

            // ORDER SETTINGS
            [
                'key' => 'minimum_order_amount',
                'value' => '100',
                'group' => 'order',
                'type' => 'number',
                'label' => 'Minimum Order Amount',
                'description' => 'Minimum amount required to place an order',
            ],
            [
                'key' => 'allow_delivery',
                'value' => '1',
                'group' => 'order',
                'type' => 'toggle',
                'label' => 'Allow Delivery',
                'description' => 'Enable or disable delivery orders',
            ],
            [
                'key' => 'allow_pickup',
                'value' => '1',
                'group' => 'order',
                'type' => 'toggle',
                'label' => 'Allow Pickup',
                'description' => 'Enable or disable pickup orders',
            ],
            [
                'key' => 'preparation_time',
                'value' => '30',
                'group' => 'order',
                'type' => 'number',
                'label' => 'Preparation Time (Minutes)',
                'description' => 'Default food preparation time',
            ],

            // DELIVERY SETTINGS
            [
                'key' => 'default_delivery_charge',
                'value' => '30',
                'group' => 'delivery',
                'type' => 'number',
                'label' => 'Default Delivery Charge',
                'description' => 'Default delivery fee',
            ],
            [
                'key' => 'free_delivery_above',
                'value' => '500',
                'group' => 'delivery',
                'type' => 'number',
                'label' => 'Free Delivery Above',
                'description' => 'Order amount for free delivery',
            ],
            [
                'key' => 'delivery_partner_earning',
                'value' => '30',
                'group' => 'delivery',
                'type' => 'number',
                'label' => 'Partner Earning',
                'description' => 'Partner earning per successful delivery',
            ],
            [
                'key' => 'partner_assignment_radius',
                'value' => '5',
                'group' => 'delivery',
                'type' => 'number',
                'label' => 'Partner Assignment Radius (KM)',
                'description' => 'Maximum radius to search delivery partners',
            ],
            [
                'key' => 'partner_response_timeout',
                'value' => '60',
                'group' => 'delivery',
                'type' => 'number',
                'label' => 'Partner Response Timeout (Seconds)',
                'description' => 'Time allowed to accept an order offer',
            ],

            // PAYMENT SETTINGS
            [
                'key' => 'cod_enabled',
                'value' => '1',
                'group' => 'payment',
                'type' => 'toggle',
                'label' => 'Cash on Delivery',
                'description' => 'Enable or disable cash payments',
            ],
            [
                'key' => 'online_payment_enabled',
                'value' => '0',
                'group' => 'payment',
                'type' => 'toggle',
                'label' => 'Online Payment',
                'description' => 'Enable or disable online payments',
            ],
            [
                'key' => 'gst_percentage',
                'value' => '0',
                'group' => 'payment',
                'type' => 'number',
                'label' => 'GST Percentage',
                'description' => 'Tax percentage applied to orders',
            ],

            
            // NOTIFICATION SETTINGS
            [
                'key' => 'order_confirmation_sms',
                'value' => '1',
                'group' => 'notification',
                'type' => 'toggle',
                'label' => 'Order Confirmation SMS',
                'description' => 'Send SMS when customer places an order',
            ],
            [
                'key' => 'order_status_notifications',
                'value' => '1',
                'group' => 'notification',
                'type' => 'toggle',
                'label' => 'Order Status Notifications',
                'description' => 'Notify customers about order status changes',
            ],
            [
                'key' => 'delivery_partner_notifications',
                'value' => '1',
                'group' => 'notification',
                'type' => 'toggle',
                'label' => 'Delivery Partner Notifications',
                'description' => 'Notify delivery partners about new orders',
            ],
            [
                'key' => 'email_notifications',
                'value' => '1',
                'group' => 'notification',
                'type' => 'toggle',
                'label' => 'Email Notifications',
                'description' => 'Enable application email notifications',
            ],

            // SECURITY SETTINGS
            [
                'key' => 'customer_otp_login',
                'value' => '0',
                'group' => 'security',
                'type' => 'toggle',
                'label' => 'Customer OTP Login',
                'description' => 'Enable mobile OTP login for customers',
            ],
            [
                'key' => 'admin_login_notification',
                'value' => '0',
                'group' => 'security',
                'type' => 'toggle',
                'label' => 'Admin Login Notification',
                'description' => 'Notify when an admin logs in',
            ],
            [
                'key' => 'session_timeout',
                'value' => '120',
                'group' => 'security',
                'type' => 'number',
                'label' => 'Session Timeout (Minutes)',
                'description' => 'Maximum session inactivity duration',
            ],

            // MAINTENANCE SETTINGS
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'group' => 'maintenance',
                'type' => 'toggle',
                'label' => 'Maintenance Mode',
                'description' => 'Temporarily disable customer application access',
            ],
            [
                'key' => 'maintenance_message',
                'value' => 'We are upgrading our application. Please visit again shortly.',
                'group' => 'maintenance',
                'type' => 'text',
                'label' => 'Maintenance Message',
                'description' => 'Message displayed to customers during maintenance',
            ],

        ];

        foreach ($settings as $setting) {
            AppSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
