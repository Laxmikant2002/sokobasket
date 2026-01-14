<?php

namespace App\Helpers;

/**
 * Image Helper - Centralized image path management for production-level e-commerce
 * 
 * This helper provides consistent image paths throughout the application,
 * similar to how Amazon/major e-commerce sites handle image assets.
 */
class ImageHelper
{
    /**
     * Default Images Paths
     * Used when no custom image is uploaded
     */
    public const DEFAULT_IMAGES = [
        'product' => [
            'cover' => '/images/default/product/cover.png',
            'preview' => '/images/default/product/preview.png',
            'thumb' => '/images/default/product/thumb.png',
        ],
        'category' => [
            'cover' => '/images/default/category/cover.png',
            'thumb' => '/images/default/category/thumb.png',
        ],
        'brand' => [
            'cover' => '/images/default/brand/cover.png',
            'thumb' => '/images/default/brand/thumb.png',
        ],
        'promotion' => [
            'cover' => '/images/default/promotion/cover.png',
            'preview' => '/images/default/promotion/preview.png',
        ],
        'benefit' => [
            'icon' => '/images/default/benefit/icon.png',
        ],
        'coupon' => [
            'cover' => '/images/default/coupon/cover.png',
        ],
        'slider' => [
            'banner' => '/images/default/slider/banner.png',
        ],
        'seo' => [
            'cover' => '/images/default/seo/cover.png',
            'thumb' => '/images/default/seo/thumb.png',
        ],
        'language' => [
            'flag' => '/images/default/language/flag.png',
        ],
        'payment-gateway' => [
            'icon' => '/images/default/payment-gateway/icon.png',
        ],
        'profile' => [
            'avatar' => '/images/required/profile.png',
        ],
    ];

    /**
     * Required Images Paths
     * System images that must always exist
     */
    public const REQUIRED_IMAGES = [
        'error' => [
            '403' => '/images/required/403.png',
            '404' => '/images/required/404.png',
        ],
        'empty_states' => [
            'cart' => '/images/required/empty-cart.gif',
            'wishlist' => '/images/required/empty-wishlist.gif',
        ],
        'app_stores' => [
            'play_store' => '/images/required/play-store.png',
            'app_store' => '/images/required/app-store.png',
        ],
        'auth' => [
            'background' => '/images/required/auth.jpg',
        ],
        'payment' => [
            'loading' => '/images/required/payment-loading.gif',
            'confirm' => '/images/required/confirm.gif',
        ],
        'branding' => [
            'logo' => '/images/required/theme-logo.png',
            'favicon' => '/images/required/theme-favicon-logo.png',
            'footer_logo' => '/images/required/theme-footer-logo.png',
        ],
        'installer' => [
            'background' => '/images/required/installer.jpg',
        ],
        'firebase' => [
            'logo' => '/images/required/firebase-logo.png',
        ],
    ];

    /**
     * Audio Assets Paths
     */
    public const AUDIO = [
        'notification' => '/audio/notification.mp3',
    ];

    /**
     * Seeder Images Paths (for demo data)
     */
    public const SEEDER_BASE_PATH = '/images/seeder';

    /**
     * Storage Upload Paths
     */
    public const STORAGE_PATHS = [
        'products' => 'uploads/products',
        'categories' => 'uploads/categories',
        'brands' => 'uploads/brands',
        'promotions' => 'uploads/promotions',
        'sliders' => 'uploads/sliders',
        'users' => 'uploads/users',
        'coupons' => 'uploads/coupons',
        'pages' => 'uploads/pages',
    ];

    /**
     * Get default image for a type
     *
     * @param string $type Type of image (product, category, etc.)
     * @param string $variant Variant (cover, thumb, etc.)
     * @return string
     */
    public static function getDefault(string $type, string $variant = 'cover'): string
    {
        if (isset(self::DEFAULT_IMAGES[$type][$variant])) {
            return asset(self::DEFAULT_IMAGES[$type][$variant]);
        }
        
        // Fallback to product cover as ultimate default
        return asset(self::DEFAULT_IMAGES['product']['cover']);
    }

    /**
     * Get required image
     *
     * @param string $category Category (error, empty_states, etc.)
     * @param string $name Name of the image
     * @return string
     */
    public static function getRequired(string $category, string $name): string
    {
        if (isset(self::REQUIRED_IMAGES[$category][$name])) {
            return asset(self::REQUIRED_IMAGES[$category][$name]);
        }
        
        return '';
    }

    /**
     * Get audio asset path
     *
     * @param string $name Audio name
     * @return string
     */
    public static function getAudio(string $name): string
    {
        if (isset(self::AUDIO[$name])) {
            return asset(self::AUDIO[$name]);
        }
        
        return '';
    }

    /**
     * Get seeder image path
     *
     * @param string $type Type (product, brand, etc.)
     * @param string $display Display theme (fashion, grocery, etc.)
     * @param string $name Image filename
     * @return string
     */
    public static function getSeederImage(string $type, string $display, string $name): string
    {
        $path = self::SEEDER_BASE_PATH . '/' . $type . '/' . $display . '/' . strtolower(str_replace(' ', '_', $name)) . '.png';
        
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        
        return self::getDefault($type);
    }

    /**
     * Get benefit icons mapping
     *
     * @return array
     */
    public static function getBenefitIcons(): array
    {
        return [
            'Professional Service' => asset('/images/seeder/benefit/professional_service.png'),
            'Secure Payment' => asset('/images/seeder/benefit/secure_payment.png'),
            'Fast Delivery' => asset('/images/seeder/benefit/fast_delivery.png'),
            'Quality & Savings' => asset('/images/seeder/benefit/quality_&_savings.png'),
        ];
    }

    /**
     * Check if image exists and return it, otherwise return default
     *
     * @param string|null $imagePath Custom image path
     * @param string $type Default image type
     * @param string $variant Default image variant
     * @return string
     */
    public static function getOrDefault(?string $imagePath, string $type, string $variant = 'cover'): string
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            return asset($imagePath);
        }
        
        return self::getDefault($type, $variant);
    }

    /**
     * Get all slider images for fashion theme
     *
     * @return array
     */
    public static function getFashionSliders(): array
    {
        return [
            [
                'image' => asset('/images/seeder/slider/fashion/slider_one.png'),
                'title' => 'Discover Your Style',
                'description' => 'Shop the latest trends in fashion and sportswear with amazing deals',
            ],
            [
                'image' => asset('/images/seeder/slider/fashion/slider_two.png'),
                'title' => 'Premium Quality',
                'description' => 'Experience the finest quality products at unbeatable prices',
            ],
            [
                'image' => asset('/images/seeder/slider/fashion/slider_three.png'),
                'title' => 'Exclusive Offers',
                'description' => 'Get exclusive discounts on your favorite brands and products',
            ],
        ];
    }

    /**
     * Get promotion images
     *
     * @param string $display Theme display name
     * @return array
     */
    public static function getPromotionImages(string $display = 'fashion'): array
    {
        $promotions = [
            'winter_exclusive_for_man' => asset('/images/seeder/promotion/' . $display . '/winter_exclusive_for_man.png'),
            'winter_exclusive_for_woman' => asset('/images/seeder/promotion/' . $display . '/winter_exclusive_for_woman.png'),
            'winter_exclusive_for_kids' => asset('/images/seeder/promotion/' . $display . '/winter_exclusive_for_kids.png'),
            'winter_collection' => asset('/images/seeder/promotion/' . $display . '/winter_collection.png'),
        ];

        return $promotions;
    }

    /**
     * Get category images mapping
     *
     * @param string $display Theme display name
     * @return array
     */
    public static function getCategoryImages(string $display = 'fashion'): array
    {
        $basePath = '/images/seeder/product-category/' . $display . '/';
        $images = [];
        
        $categoryFiles = [
            'men', 'women', 'juniors', 'clothing', 'shoes', 'accessories',
            'hoodies_&_sweatshirts', 'jackets_&_vests', 'pants_&_tights', 'shorts',
            'tops_&_t-shirts', 'basket_ball', 'running', 'sandals_&_slides', 
            'sneakers', 'soccer', 'bags_&_backpacks', 'hat_&_beanies', 'socks',
            'underwear', 'dresses_&_skirts', 'pants', 'tights_&_leggings',
            'training_&_gym', 'hats'
        ];

        foreach ($categoryFiles as $category) {
            $path = $basePath . $category . '.png';
            if (file_exists(public_path($path))) {
                $images[$category] = asset($path);
            }
        }

        return $images;
    }

    /**
     * Get brand images mapping
     *
     * @param string $display Theme display name
     * @return array
     */
    public static function getBrandImages(string $display = 'fashion'): array
    {
        $basePath = '/images/seeder/brand/' . $display . '/';
        
        return [
            'babymel' => asset($basePath . 'babymel.png'),
            'burberry' => asset($basePath . 'burberry.png'),
            'camper' => asset($basePath . 'camper.png'),
            'chanel' => asset($basePath . 'chanel.png'),
            'dr._martens' => asset($basePath . 'dr._martens.png'),
            'fila' => asset($basePath . 'fila.png'),
            'levis' => asset($basePath . "levi's.png"),
            'puma' => asset($basePath . 'puma.png'),
        ];
    }
}
