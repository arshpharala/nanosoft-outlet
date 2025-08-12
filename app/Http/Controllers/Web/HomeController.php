<?php

namespace App\Http\Controllers\Web;

use App\Models\CMS\Page;
use Illuminate\Http\Request;
use App\Models\Catalog\Brand;
use App\Models\Catalog\Category;
use App\Http\Controllers\Controller;
use App\Models\Catalog\ProductVariant;
use App\Repositories\PageRepository;
use App\Repositories\ProductRepository;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProductRepository $productRepository)
    {
        $locale     = app()->getLocale();
        $categories = Category::leftJoin('category_translations', function ($join) use ($locale) {
            $join->on('category_translations.category_id', 'categories.id')->where('locale', $locale);
        })
            ->select('categories.id', 'categories.slug', 'categories.icon', 'categories.image', 'categories.created_at', 'category_translations.name')
            ->orderBy('categories.position')
            ->limit(6)
            ->get();

        $highlightedVariants = ProductVariant::withJoins()
            ->withSelection()
            ->whereHas('offers', fn($q) => $q->active())
            ->with(['offers' => fn($q) => $q->active()])
            ->limit(2)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));


        $dealProducts = ProductVariant::withJoins()
            ->withSelection()
            ->whereHas('offers', fn($q) => $q->active()->whereIn('id', ['01986b9f-0add-7219-acba-870cb8057258']))
            ->withFilters(['offer' => true])
            ->limit(10)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));

        $onSaleProducts = ProductVariant::withJoins()
            ->withSelection()
            ->withFilters(['offer' => true])
            ->limit(10)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));

        $offerProducts = ProductVariant::withJoins()
            ->withSelection()
            ->withFilters(['offer' => true])
            ->limit(10)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));

        $featuredProducts = ProductVariant::withJoins()
            ->withSelection()
            ->withFilters(['is_featured' => true])
            ->limit(10)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));

        $trendingProducts = ProductVariant::withJoins()
            ->withSelection()
            ->withFilters(['is_featured' => true])
            ->limit(10)
            ->get()
            ->map(fn($variant) => $productRepository->transform($variant));


        $brands = Brand::whereNotNull('logo')->active()->orderBy('position')->get();


        $data['locale']     = $locale;
        $data['categories'] = $categories;
        $data['offerProducts'] = $offerProducts;
        $data['dealProducts'] = $dealProducts;
        $data['onSaleProducts'] = $onSaleProducts;
        $data['featuredProducts'] = $featuredProducts;
        $data['highlightedVariants'] = $highlightedVariants;
        $data['trendingProducts'] = $trendingProducts;


        $data['brands']     = $brands;


        return view('theme.nanosoft.home', $data);
    }

    function contact()
    {

        return view('theme.nanosoft.contact');
    }


    public function page()
    {
        $slug = request()->segment(1);

        $page = (new PageRepository())->findOrFailBySlug($slug);

        $data['page'] = $page;

        return view('theme.xtremez.page', $data);
    }
}
