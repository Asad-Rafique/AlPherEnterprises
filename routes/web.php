<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\OemController;
use App\Http\Controllers\ManufacturingController;
use App\Http\Controllers\IndustriesController;
use App\Http\Controllers\IndustryQuoteRequestController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InnovationController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\GlobalProjectController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\CompareController;

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GalleryProductController;
use App\Http\Controllers\GalleryCartController2;
use App\Http\Controllers\GalleryCheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\InspirationController;
use App\Http\Controllers\Admin\InspirationStoryController;
use App\Http\Controllers\Admin\JourneyTimelineController;
use App\Http\Controllers\Admin\CraftProcessController;
use App\Http\Controllers\Admin\InspirationCategoryController;
use App\Http\Controllers\Admin\InspirationGalleryController;

// ── FRONTEND ─────────────────────────────────────────────
Route::get('/inspiration', [InspirationController::class, 'index'])->name('inspiration');

// ── ADMIN (protect with your auth/admin middleware as needed) ──
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('inspiration-stories', InspirationStoryController::class);
    Route::resource('journey-timelines', JourneyTimelineController::class);
    Route::resource('craft-processes', CraftProcessController::class);
    Route::resource('inspiration-categories', InspirationCategoryController::class);
    Route::resource('inspiration-gallery', InspirationGalleryController::class);
});


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ======================================================
// HOME
// ======================================================

Route::get('/', [HomeController::class, 'index'])->name('home');


// ======================================================
// PRODUCTS / SHOP
// ======================================================

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/shop', [ProductController::class, 'index'])
    ->name('shop');


// ======================================================
// GALLERY
// ======================================================

Route::get('/gallery', [GalleryController::class, 'index'])
    ->name('gallery');

Route::get('/gallery/products/{product}', [GalleryProductController::class, 'show'])
    ->name('gallery.product.show');

Route::post('/gallery/cart/add', [GalleryCartController2::class, 'add'])
    ->name('gallery.cart.add');

Route::get('/gallery/cart/count', [GalleryCartController2::class, 'count'])
    ->name('gallery.cart.count');

Route::delete('/gallery/cart/{item}', [GalleryCartController2::class, 'remove'])
    ->name('gallery.cart.remove');


// ======================================================
// QUOTE REQUEST
// ======================================================

Route::post('/quote', [QuoteRequestController::class, 'store'])
    ->name('quote.store');


// ======================================================
// DESIGNER / CUSTOMIZER
// ======================================================

Route::get('/designer', [DesignerController::class, 'index'])
    ->name('designer');

Route::post('/customizer/save', [DesignerController::class, 'save'])
    ->name('customizer.save');

Route::post('/customizer/upload-logo', [DesignerController::class, 'uploadLogo'])
    ->name('customizer.upload-logo');

Route::post('/customizer/order', [DesignerController::class, 'order'])
    ->name('customizer.order');

Route::get('/customizer/export-mockup', [DesignerController::class, 'exportMockup'])
    ->name('customizer.export');


// ======================================================
// OEM
// ======================================================

Route::get('/oem', [OemController::class, 'index'])
    ->name('oem');

Route::post('/oem/inquiry', [OemController::class, 'inquiry'])
    ->name('oem.inquiry');

Route::get('/oem/case-studies', [OemController::class, 'caseStudies'])
    ->name('oem.case-studies');


// ======================================================
// MANUFACTURING
// ======================================================

Route::get('/manufacturing', [ManufacturingController::class, 'index'])
    ->name('manufacturing');

Route::post('/manufacturing/tour', [ManufacturingController::class, 'bookTour'])
    ->name('manufacturing.tour');


// ======================================================
// INDUSTRY SOLUTIONS
// ======================================================

Route::get('/industry-solutions', [IndustriesController::class, 'index'])
    ->name('industries');

Route::post('/industry-solutions/quote', [IndustriesController::class, 'quote'])
    ->name('industries.quote');
    // ======================================================
// INDUSTRY QUOTE REQUEST
// ======================================================
Route::post('/industry-quote-request', [IndustryQuoteRequestController::class, 'store'])
    ->name('industry-quote-request.store');


// ======================================================
// PARTNER PROGRAM
// ======================================================

Route::get('/partner', [PartnerController::class, 'index'])
    ->name('partner');

Route::post('/partner/apply', [PartnerController::class, 'apply'])
    ->name('partner.apply');


// ======================================================
// BRAND STORY
// ======================================================

Route::get('/brand-story', [BrandController::class, 'index'])
    ->name('brand-story');

Route::get('/about', [BrandController::class, 'index'])
    ->name('about');


// ======================================================
// CONTACT
// ======================================================

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact/send', [ContactController::class, 'send'])
    ->name('contact.send');


// ======================================================
// INNOVATION
// ======================================================

Route::get('/innovation', [InnovationController::class, 'index'])
    ->name('innovation');

Route::post('/innovation/collab', [InnovationController::class, 'collab'])
    ->name('innovation.collab');
    

/*
|--------------------------------------------------------------------------
| Certifications & Compliance route
|--------------------------------------------------------------------------

*/
Route::get('/certifications', [CertificationController::class, 'index'])
    ->name('certifications');


/*global projects route*/

Route::get('/global-projects', [GlobalProjectController::class, 'index'])
    ->name('global-projects');

/*
|--------------------------------------------------------------------------
| Distributor & Franchise Portal routes
|--------------------------------------------------------------------------
| Add these two lines into your existing routes/web.php file.
*/
Route::get('/distributors', [DistributorController::class, 'index'])
    ->name('distributors.index');

Route::post('/distributors', [DistributorController::class, 'store'])
    ->name('distributors.store');

/*
|--------------------------------------------------------------------------
| Football Comparison Tool route
|--------------------------------------------------------------------------
| Add this line into your existing routes/web.php file.
*/
Route::get('/compare', [CompareController::class, 'index'])
    ->name('compare.index');
    /*cart item routes*/
    Route::get('/gallery/cart', [GalleryCartController2::class, 'index'])
    ->name('gallery.cart.index');

Route::post('/gallery/cart/add', [GalleryCartController2::class, 'add'])
    ->name('gallery.cart.add');

Route::patch('/gallery/cart/{item}', [GalleryCartController2::class, 'updateQty'])
    ->name('gallery.cart.update');

Route::get('/gallery/cart/count', [GalleryCartController2::class, 'count'])
    ->name('gallery.cart.count');

Route::delete('/gallery/cart/{item}', [GalleryCartController2::class, 'remove'])
    ->name('gallery.cart.remove');
/*checkout routes*/

Route::get('/gallery/checkout', [GalleryCheckoutController::class, 'index'])
    ->name('gallery.checkout.index');

Route::post('/gallery/checkout', [GalleryCheckoutController::class, 'store'])
    ->name('gallery.checkout.store');

Route::get('/gallery/checkout/success/{orderNumber}', [GalleryCheckoutController::class, 'success'])
    ->name('gallery.checkout.success');
    /*dashboard routes*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
/*authentication routes*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');




// ======================================================
// STATIC PAGES
// ======================================================
/*

Route::view('/collections', 'home.collections')
    ->name('collections');

Route::view('/media-center', 'home.media-center')
    ->name('media-center');*/

Route::view('/quote-builder', 'home.quote-builder')
    ->name('quote-builder');

