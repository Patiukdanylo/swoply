<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\UserDashboard;
use App\Livewire\AdminDashboard;
use App\Livewire\ListingsIndex;
use App\Livewire\CreateListing;
use App\Livewire\ShowListing;
use App\Livewire\EditListing;
use App\Livewire\SwipeBrowser;
use App\Livewire\Inbox;
use App\Livewire\Conversation;
use App\Livewire\Checkout;
use App\Livewire\Notifications;
use App\Livewire\MyOrders;
use App\Livewire\SellerOrders;
use App\Livewire\Admin\AdminListings;
use App\Livewire\Admin\AdminCategories;
use App\Livewire\Admin\AdminUsers;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\MarketplaceController;
use App\Livewire\Contact;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::name('public.')->group(function () {
    Route::get('/', [MarketplaceController::class, 'index'])->name('home');
    Route::get('/listings', ListingsIndex::class)->name('listings.index');
});

// Listing routes (create must come before {listing} wildcard)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/listing/create', CreateListing::class)->name('listing.create');
    Route::get('/listing/{listing}/edit', EditListing::class)->name('listing.edit');
    Route::get('/swipe', SwipeBrowser::class)->name('swipe');
});

// Public listing detail page
Route::get('/listing/{listing}', ShowListing::class)->name('listing.show');

// Alias for home route
Route::get('/', [MarketplaceController::class, 'index'])->name('home');

// Contact page
Route::get('/contact', Contact::class)->name('contact');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', UserDashboard::class)->name('dashboard');
    Route::get('/inbox', Inbox::class)->name('inbox');
    Route::get('/conversation/{user}/{listing?}', Conversation::class)->name('conversation');
    Route::get('/notifications', Notifications::class)->name('notifications');
    
    // Orders
    Route::get('/checkout/{product}', Checkout::class)->name('checkout');
    Route::get('/orders', MyOrders::class)->name('orders.my');
    Route::get('/orders/selling', SellerOrders::class)->name('orders.selling');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/listings', AdminListings::class)->name('listings');
    Route::get('/categories', AdminCategories::class)->name('categories');
    Route::get('/users', AdminUsers::class)->name('users');
});

require __DIR__.'/auth.php';
