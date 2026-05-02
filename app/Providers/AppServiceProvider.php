<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Models\Frontend\HaliModelleri\HaliModel;
use Illuminate\Support\Str;
use App\Models\Frontend\Brands\Brand;
use App\View\Composers\HeaderCartComposer;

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

        View::composer('*', HeaderCartComposer::class);

        if ($this->app->runningInConsole()) {
            return;
        }

        // Mevcut locale default URL parametresini koru (senin kodun)
        $locale = session('locale') ?? app()->getLocale() ?? config('locales.fallback');
        if ($locale) {
            URL::defaults(['locale' => $locale]);
        }

        // Header/menu için categories paylaşımı (locale bazlı, cache'li)
        $this->shareCategoryMenu();

        Str::macro('cleanHtml', function ($value) {
            if (!$value) return $value;

            // <font> taglarını sil
            $value = preg_replace('/<\/?font[^>]*>/i', '', $value);

            // inline style temizle (color, bgcolor vs.)
            $value = preg_replace('/style="[^"]*"/i', '', $value);

            // span içindeki inline renkleri de temizle
            $value = preg_replace('/<span[^>]*>(.*?)<\/span>/i', '$1', $value);

            return $value;
        });

        view()->composer('*', function ($view) {
            $view->with('brands', Brand::active()->ordered()->get());
        });

        View::composer('*', function ($view) {
            $view->with('currency', '₺');   // Varsayılan TL
        });
    }

    /**
     * Menü verisini tüm view'lara paylaş.
     */
    protected function shareCategoryMenu(): void
    {
        $locale = request()->route('locale')
            ?? session('locale')
            ?? app()->getLocale()
            ?? config('locales.fallback', 'tr');
        $cacheKey = "hali_menu_v2_{$locale}";

        $categories = Cache::remember($cacheKey, 3600, function () use ($locale) {
            return HaliModel::with(['children' => function ($q) {
                $q->active()->orderBy('order');
            }])
                ->whereNull('parent_id')
                ->active()
                ->orderBy('order')
                ->get()
                ->map(function (HaliModel $cat) use ($locale) {

                    return collect([
                        'id' => $cat->id,
                        'slug' => $cat->slug,
                        // Locale bağımlı string cachelemek yerine tüm çevirileri taşı.
                        'name' => $cat->name,
                        'url'  => $this->makeCategoryUrl($cat->slug),

                        'children' => $cat->children->map(function (HaliModel $child) use ($locale) {
                            return collect([
                                'id' => $child->id,
                                'slug' => $child->slug,
                                'name' => $child->name,
                                'url'  => $this->makeCategoryUrl($child->slug),
                            ]);
                        }),
                    ]);
                });
        });

        View::share('globalMenuCategories', $categories);
    }


    /**
     * Locale'a göre name alanını çözümle (güvenlik/fallback ile)
     */
    protected function resolveName(HaliModel $model, string $locale): string
    {
        $name = method_exists($model, 'getName') ? $model->getName($locale) : null;

        if (!empty($name)) {
            return $name;
        }

        if (is_array($model->name)) {
            foreach ($model->name as $val) {
                if (!empty($val)) return $val;
            }
        }

        $slug = $model->slug;

        if (is_array($slug)) {
            return $slug[$locale]
                ?? $slug['tr']
                ?? reset($slug)
                ?? '';
        }

        return (string) $slug;
    }

    /**
     * Kategori URL'si üret (named route varsa kullan; yoksa locale prefixed fallback)
     */
    protected function makeCategoryUrl(string|array $slug): string
    {
        $locale = request()->route('locale')
            ?? app()->getLocale()
            ?? config('locales.fallback', '');

        $segment = config('locales.route_segments.category.' . $locale);

        // Eğer slug array ise locale'e göre seç
        if (is_array($slug)) {
            $slug = $slug[$locale]
                ?? $slug['tr']
                ?? reset($slug);
        }

        if (Route::has('category.show')) {
            try {
                return route('category.show', [
                    'locale'  => $locale,
                    'segment' => $segment,
                    'slug'    => $slug
                ]);
            } catch (\Throwable $e) {
                // fallback
            }
        }

        return url($locale . '/' . $segment . '/' . $slug);
    }
}
