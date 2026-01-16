<?php



namespace App\Providers;



use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;



class AppServiceProvider extends ServiceProvider

{

    /**

     * Register any application services.

     */

    public function register(): void

    {

        //

    }



    /**

     * Bootstrap any application services.

     */

    public function boot(): void

    {

        Schema::defaultStringLength(191);



        // Optimize images on upload

        \Spatie\MediaLibrary\MediaCollections\Models\Media::observe(new class {

            public function created(\Spatie\MediaLibrary\MediaCollections\Models\Media $media)

            {

                // Convert images to WebP format for better performance

                if (in_array($media->mime_type, ['image/jpeg', 'image/png', 'image/gif'])) {

                    $media->addMediaConversion('webp')

                        ->format('webp')

                        ->quality(85)

                        ->nonQueued();

                }

            }

        });

    }

}

