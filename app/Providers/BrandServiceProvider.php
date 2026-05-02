<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Frontend\Brands\Brand;
use Illuminate\Support\Facades\View;

class BrandServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        /**
         * MARKALARI TÜM SAYFALARA PAYLAŞ
         * (isteğe göre yalnızca belirli view’lara da sınırlandırılabilir)
         */
        View::composer(
            [
                'layouts.main',
                'frontend.product.index',
                'frontend.category.show',
                'includes.filters.*',
                'includes.brands.*',
            ],
            function ($view) {
                $view->with('brands', Brand::active()->ordered()->get());
            }
        );
    }
}
