<?php

namespace App\Http\Controllers\Frontend\HaliModelleri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Models\Frontend\HaliModelleri\HaliModel;

class HaliModelController extends Controller
{
    /**
     * Header/menu ve ana liste için kullanılacak index.
     *
     * - Cache: locale bazlı (key: hali_menu_{locale}), TTL = 60 dakika
     * - Dönen veri: parents (parent_id == null) + children (aktif)
     * - Eğer istek JSON istiyorsa JSON döner; aksi halde view döner.
     *
     * Not: Daha hızlı header render için view composer veya middleware ile de bu veri
     * paylaşılabilir — istersen onu da hazırlayayım.
     */
    public function index(Request $request)
    {
        $locale = app()->getLocale();
        $cacheKey = "hali_menu_{$locale}";

        // Cache'de varsa al, yoksa sorgula ve cache'e koy
        $categories = Cache::remember($cacheKey, 60 * 60, function () use ($locale) {
            $parents = HaliModel::with(['children' => function ($q) {
                $q->active()->orderBy('order');
            }])
                ->whereNull('parent_id')
                ->active()
                ->orderBy('order')
                ->get();

            return $parents->map(function (HaliModel $cat) use ($locale) {
                return [
                    'id' => $cat->id,
                    'slug' => $cat->slug,
                    'name' => $this->resolveName($cat, $locale),
                    'type' => $cat->type,
                    'order' => (int) $cat->order,
                    'url' => $this->makeCategoryUrl($cat->slug),
                    'children' => $cat->children->map(function (HaliModel $child) use ($locale) {
                        return [
                            'id' => $child->id,
                            'slug' => $child->slug,
                            'name' => $this->resolveName($child, $locale),
                            'type' => $child->type,
                            'order' => (int) $child->order,
                            'url' => $this->makeCategoryUrl($child->slug),
                        ];
                    })->toArray(),
                ];
            })->toArray();
        });

        // Eğer AJAX / API çağrısıysa JSON döndür (header JS ihtiyaçları için)
        if ($request->wantsJson() || $request->ajax() || $request->query('format') === 'json') {
            return response()->json([
                'status' => 'ok',
                'locale' => $locale,
                'data' => $categories,
            ]);
        }

        // Normal sayfa isteği: view'a gönder (header partial veya index view)
        // Varsayılan view: frontend.hali_modelleri.index (senin yapıya göre değiştir)
        // Eğer header için partial kullanacaksan 'partials.header.hali_menu' gibi bir view tercih et.
        return view('frontend.hali_modelleri.index', compact('categories'));
    }

    /**
     * Locale'a göre name alanını çözümle (model->getName() zaten aynı işi yapıyor ama burada ek güvenlik)
     */
    protected function resolveName(HaliModel $model, string $locale): string
    {
        $name = $model->getName($locale);
        if (!empty($name)) {
            return $name;
        }
        // fallback: tüm dillerde ilk bulunan değer
        if (is_array($model->name)) {
            foreach ($model->name as $val) {
                if (!empty($val)) return $val;
            }
        }
        return (string) ($model->slug ?? ''); // en son çare slug döndür
    }

    /**
     * Güvenli URL üretimi: eğer named route tanımlıysa kullan, yoksa /kategori/{slug} temel URL'si üret.
     * - Eğer farklı route ismi tercih ediyorsan, Route::has kontrolünü güncelle.
     */
    protected function makeCategoryUrl(string $slug): string
    {
        $locale = app()->getLocale() ?? config('locales.fallback', 'en');

        // Eğer named route varsa, parametreleri associative array ile ver (locale öncelikli)
        if (Route::has('halimodel.show')) {
            try {
                return route('halimodel.show', ['locale' => $locale, 'slug' => $slug]);
            } catch (\Throwable $e) {
                // fallback'a düşecek
            }
        }

        if (Route::has('category.show')) {
            try {
                return route('category.show', ['locale' => $locale, 'slug' => $slug]);
            } catch (\Throwable $e) {
                // fallback
            }
        }

        // Son çare: manuel locale-eklenmiş yol
        return url($locale . '/kategori/' . $slug);
    }
}
