<?php

namespace App\Http\Resources;

use App\Helpers\ImageHelper;
use App\Models\ThemeSetting;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{

    public array $info;

    public function __construct($info)
    {
        parent::__construct($info);
        $this->info = $info;
    }

    public function toArray($request): array
    {
        return [
            // Company Information
            'company_name'                          => $this->info['company_name'],
            'company_email'                         => $this->info['company_email'],
            "company_calling_code"                  => $this->info['company_calling_code'],
            'company_phone'                         => $this->info['company_phone'],
            'company_country_code'                  => $this->info['company_country_code'],
            'company_address'                       => $this->info['company_address'],
            
            // Site Configuration
            'site_default_language'                 => $this->info['site_default_language'],
            'site_android_app_link'                 => $this->info['site_android_app_link'],
            'site_ios_app_link'                     => $this->info['site_ios_app_link'],
            'site_copyright'                        => $this->info['site_copyright'],
            'site_currency_position'                => $this->info['site_currency_position'],
            'site_digit_after_decimal_point'        => $this->info['site_digit_after_decimal_point'],
            'site_default_currency_symbol'          => $this->info['site_default_currency_symbol'],
            'site_phone_verification'               => $this->info['site_phone_verification'],
            'site_email_verification'               => $this->info['site_email_verification'],
            'site_language_switch'                  => $this->info['site_language_switch'],
            'site_online_payment_gateway'           => $this->info['site_online_payment_gateway'],
            'site_cash_on_delivery'                 => $this->info['site_cash_on_delivery'],
            
            // Vendor Site URL - for multi-vendor marketplace
            'vendor_site_url'                       => $this->info['vendor_site_url'] ?? null,
            
            // Shipping Configuration
            'shipping_setup_method'                 => $this->info['shipping_setup_method'],
            'shipping_setup_flat_rate_wise_cost'    => $this->info['shipping_setup_flat_rate_wise_cost'],
            'shipping_setup_area_wise_default_cost' => $this->info['shipping_setup_area_wise_default_cost'],
            
            // Theme Images - Using ImageHelper for consistent paths
            'theme_logo'                            => $this->themeImage('theme_logo')->logo,
            'theme_footer_logo'                     => $this->themeImage('theme_footer_logo')->footerLogo,
            'theme_favicon_logo'                    => $this->themeImage('theme_favicon_logo')->faviconLogo,
            
            // OTP Configuration
            'otp_type'                              => $this->info['otp_type'],
            'otp_digit_limit'                       => $this->info['otp_digit_limit'],
            'otp_expire_time'                       => $this->info['otp_expire_time'],
            
            // Social Media
            'social_media_facebook'                 => $this->info['social_media_facebook'],
            'social_media_tiktok'                   => $this->info['social_media_tiktok'],
            'social_media_instagram'                => $this->info['social_media_instagram'],
            'social_media_twitter'                  => $this->info['social_media_twitter'],
            'social_media_youtube'                  => $this->info['social_media_youtube'],
            
            // Cookies
            'cookies_details_page_id'               => $this->info['cookies_details_page_id'],
            'cookies_summary'                       => $this->info['cookies_summary'],
            
            // Firebase Notification Configuration
            'notification_fcm_api_key'              => $this->info['notification_fcm_api_key'],
            'notification_fcm_auth_domain'          => $this->info['notification_fcm_auth_domain'],
            'notification_fcm_project_id'           => $this->info['notification_fcm_project_id'],
            'notification_fcm_storage_bucket'       => $this->info['notification_fcm_storage_bucket'],
            'notification_fcm_messaging_sender_id'  => $this->info['notification_fcm_messaging_sender_id'],
            'notification_fcm_app_id'               => $this->info['notification_fcm_app_id'],
            'notification_fcm_measurement_id'       => $this->info['notification_fcm_measurement_id'],
            'notification_fcm_public_vapid_key'     => $this->info['notification_fcm_public_vapid_key'],
            
            // Audio Assets - for notifications
            'notification_audio'                    => ImageHelper::getAudio('notification'),
            
            // Empty State Images - used across the app
            'image_cart'                            => ImageHelper::getRequired('empty_states', 'cart'),
            'image_wishlist'                        => ImageHelper::getRequired('empty_states', 'wishlist'),
            
            // App Store Images
            'image_app_store'                       => ImageHelper::getRequired('app_stores', 'app_store'),
            'image_play_store'                      => ImageHelper::getRequired('app_stores', 'play_store'),
            
            // Transaction & Payment Images
            'image_confirm'                         => ImageHelper::getRequired('payment', 'confirm'),
            'image_payment_loading'                 => ImageHelper::getRequired('payment', 'loading'),
            
            // Error Page Images
            'image_403'                             => ImageHelper::getRequired('error', '403'),
            'image_404'                             => ImageHelper::getRequired('error', '404'),
            
            // Auth Images
            'image_auth_background'                 => ImageHelper::getRequired('auth', 'background'),
            
            // Default Images for fallbacks
            'default_product_image'                 => ImageHelper::getDefault('product', 'cover'),
            'default_category_image'                => ImageHelper::getDefault('category', 'cover'),
            'default_brand_image'                   => ImageHelper::getDefault('brand', 'cover'),
            'default_promotion_image'               => ImageHelper::getDefault('promotion', 'cover'),
            'default_profile_image'                 => ImageHelper::getDefault('profile', 'avatar'),
            
            // Branding Images
            'image_logo'                            => ImageHelper::getRequired('branding', 'logo'),
            'image_favicon'                         => ImageHelper::getRequired('branding', 'favicon'),
            'image_footer_logo'                     => ImageHelper::getRequired('branding', 'footer_logo'),
        ];
    }

    public function themeImage($key)
    {
        return ThemeSetting::where(['key' => $key])->first();
    }
}
