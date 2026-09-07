<?php

use Illuminate\Support\Facades\Route;

// Main Controllers
use App\Http\Controllers\main\HomeController;
use App\Http\Controllers\main\AboutController;
use App\Http\Controllers\main\ContactController;
use App\Http\Controllers\main\MenuController;
use App\Http\Controllers\main\ProductdetailsController;


// Mail
use App\Http\Controllers\MailController;

// Order Controllers
use App\Http\Controllers\order\CheckoutController;
use App\Http\Controllers\order\OrderController;
use App\Http\Controllers\order\CyberSourceController;
use App\Http\Controllers\order\BankTransferController;
use App\Http\Controllers\order\CartitemsController;

// Payment Controllers
use App\Http\Controllers\StripeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaypalController;

// Admin Controllers


use App\Http\Controllers\Admin\PaymentGatewaySettingController;


// QR Controllers
use App\Http\Controllers\QrTableController;
use App\Http\Controllers\QrOrderController;



// Auth Controllers
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Dashboard Controllers
use App\Http\Controllers\dashboard\DashboardController;
use App\Http\Controllers\dashboard\ProfileController;

// Backend Controllers
use App\Http\Controllers\backend\SpecialOfferController;
use App\Http\Controllers\backend\HomeheroController;
use App\Http\Controllers\backend\ServicesController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\TestimonialController;
use App\Http\Controllers\backend\AboutlController;
use App\Http\Controllers\backend\MenuItemController;
use App\Http\Controllers\backend\ComboMealController;
use App\Http\Controllers\backend\MenuheroController;
use App\Http\Controllers\backend\ContsController;



use App\Http\Controllers\Admin\OrderdetailsController;
use App\Http\Controllers\Admin\OrderitemsdetailsController;
use App\Http\Controllers\Admin\PaymentdetailsController;


use App\Http\Controllers\SmsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\UserCategoryController;
use App\Http\Controllers\Admin\QrOrderHistoryController;
use App\Http\Controllers\Admin\QrSessionController;

use App\Http\Controllers\Dashboard\SmsLenzSettingController;
use App\Http\Controllers\Dashboard\TextLkSettingController;

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/settings/sms', [SettingsController::class, 'edit'])
        ->name('admin.settings.sms');
    Route::post('/admin/settings/sms', [SettingsController::class, 'update'])
        ->name('admin.settings.sms.update');
});

Route::get('/sms/test', function () {
    return view('sms.test');
})->name('sms.test');

Route::post('/sms/send', [SmsController::class, 'sendTestSms'])
    ->name('sms.send');

//login
Route::get('/login', function () {return redirect()->route('home');})->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('auth.login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Register
Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');


Route::post('/send', [MailController::class, 'sendContactMail'])->name('send.contact_mail');

/*
|--------------------------------------------------------------------------
| HOME / FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

//website
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/menu', [MenuController::class, 'menu'])->name('menu');
Route::get('/productdetails/{id}', [ProductdetailsController::class, 'productdetails'])->name('productdetails');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');

//ORDER TYPE ROUTES

Route::get('/dinein', function () {
    return view('order.dinein');
})->name('dinein');

Route::get('/takeaway', function () {
    return view('order.takeaway');
})->name('takeaway');

Route::get('/homedelivery', function () {
    return view('order.homedelivery');
})->name('homedelivery');

Route::get('/treservation', function () {
    return view('order.treservation');
})->name('treservation');



/*
|--------------------------------------------------------------------------
| CART ROUTES
|--------------------------------------------------------------------------
|
| NOTE: cart.add-க்கு auth middleware வேணாம் என்பதால் அகற்றப்பட்டது.
| Guest users cart-ல் add பண்ண முடியும்.
|
*/


//CART ROUTES
Route::get('/cartitems/{id}', [CartitemsController::class, 'cartitems'])->name('cartitems');
Route::post('/cart/add/{id}', [CartitemsController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartitemsController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/remove/{id}', [CartitemsController::class, 'remove'])->name('cart.remove.delete');
Route::post('/cart/update/{id}', [CartitemsController::class, 'updateQty'])->name('cart.updateQty');

// ORDER ROUTES
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/success', function () {
    $order = \App\Models\Order::find(session('last_order_id'));
    return view('order.success', compact('order'));})->name('order.success');

Route::get('/order/success', function () {
    $order = \App\Models\Order::find(session('last_order_id'));
    return view('order.success', compact('order'));
})->name('order.success');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/


//PROFILE ROUTES
Route::middleware('auth')->group(function () {

    Route::get('/profile', function () {
        $user = auth()->user();
        return view('order.profile', compact('user'));
    })->name('profile');
Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::put('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
|
| IMPORTANT: 'login' route இப்போ active ஆக்கப்பட்டிருக்கு (இல்லைன்னா
| auth middleware வேற எங்கயாவது trigger ஆனா இதே "Route [login] not
| defined" error மறுபடி வரும்). தற்போதைக்கு home-க்கு redirect
| பண்றது — உங்களுக்கு தனி login page/modal இருந்தா அதுக்கு மாத்திக்கோங்க,
| உதாரணமா: return view('auth.login'); அல்லது AuthController-ல
| இருக்கிற showLoginForm() method.
|
*/





Route::get('/paypal/success', [PaypalController::class, 'success'])
    ->name('paypal.success');

Route::get('/paypal/cancel', [PaypalController::class, 'cancel'])
    ->name('paypal.cancel');

Route::post('/paypal/capture', [PaypalController::class, 'capture'])
    ->name('paypal.capture');    

//stripe
Route::get('/stripe/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');
Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
    
//cybersource
Route::get('/cybersource/checkout', [CyberSourceController::class, 'checkout'])->name('cybersource.checkout');

//Bank Transfer Receipt Upload Route
Route::post('/orders/{order}/bank-transfer/receipt',[BankTransferController::class, 'uploadReceipt'])->name('bank-transfer.receipt');






//payhere
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/payment/checkout', [PaymentController::class, 'checkout'])->name('payhere.checkout');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payhere/notify', [PaymentController::class, 'notify'])->name('payhere.notify');

//admin - paymentgateway
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/payment-gateways', [PaymentGatewaySettingController::class, 'index'])->name('payment-gateways.index');
    Route::get('/payment-gateways/{gateway}/edit', [PaymentGatewaySettingController::class, 'edit'])->name('payment-gateways.edit');
    Route::put('/payment-gateways/{gateway}', [PaymentGatewaySettingController::class, 'update'])->name('payment-gateways.update');
    Route::post('/payment-gateways/{gateway}/toggle', [PaymentGatewaySettingController::class, 'toggle'])->name('payment-gateways.toggle');
});


// PAYPAL ROUTES



Route::get('/takeaway', function () {
    return view('order.takeaway');
})->name ('takeaway');

Route::get('/homedelivery', function () {
    return view('order.homedelivery');
})->name ('homedelivery');


Route::get('/treservation', function () {
    return view('order.treservation');
})->name ('treservation');





Route::get('/', [HomeController::class, 'index'])->name('home');
//Route::get('/homehero', [HomeController::class, 'hero'])->name('homehero');
Route::get('/about', [AboutController::class, 'about'])->name('about'); //frontend
Route::get('/menu', [MenuController::class, 'menu'])->name('menu');
//Route::get('/productdetails', [ProductdetailsController::class, 'productdetails'])->name('productdetails');
Route::get('/productdetails/{id}', [ProductdetailsController::class, 'productdetails'])->name('productdetails');
Route::get('/cartitems/{id}', [CartitemsController::class, 'cartitems'])->name('cartitems');
// Route::post('/cart/add/{id}', [CartitemsController::class, 'add'])->name('cart.add');

Route::post('/cart/remove/{id}',[CartitemsController::class, 'remove'])
->name('cart.remove');
Route::post('/cart/update/{id}', [CartitemsController::class, 'updateQty'])->name('cart.updateQty');
// routes/web.php
Route::delete('/cart/remove/{id}', [CartitemsController::class, 'remove'])
     ->name('cart.remove');



Route::post('/order/store', [OrderController::class, 'store'])
    ->name('order.store');

Route::get('/order/success', function () {
    $order = \App\Models\Order::find(session('last_order_id'));
    return view('order.success', compact('order'));
})->name('order.success');


Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
// Route::get('/contact_form', function () {
//     return view('contact_form');
// });

//login
Route::get('/login', function () {return redirect()->route('home');})->name('login');


// Route::get('/login', function () {return redirect()->route('home');})->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])->name('auth.login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/register', [AuthController::class, 'store'])->name('register.store');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');


/*
|--------------------------------------------------------------------------
| MAIL ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/send', [MailController::class, 'sendContactMail'])->name('send.contact_mail');


/*
|--------------------------------------------------------------------------
| PAYPAL ROUTES
|--------------------------------------------------------------------------
*/


Route::get('/paypal/checkout', [PaypalController::class, 'checkout'])->name('paypal.checkout');
Route::get('/paypal/success', [PaypalController::class, 'success'])->name('paypal.success');
Route::get('/paypal/cancel', [PaypalController::class, 'cancel'])->name('paypal.cancel');
Route::post('/paypal/capture', [PaypalController::class, 'capture'])->name('paypal.capture');


/*
|--------------------------------------------------------------------------
| STRIPE ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/stripe/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');

Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');

Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');


/*
|--------------------------------------------------------------------------
| CYBERSOURCE
|--------------------------------------------------------------------------
*/

Route::get('/cybersource/checkout', [CyberSourceController::class, 'checkout'])->name('cybersource.checkout');


/*
|--------------------------------------------------------------------------
| BANK TRANSFER
|--------------------------------------------------------------------------
*/

Route::post('/orders/{order}/bank-transfer/receipt', [BankTransferController::class, 'uploadReceipt'])->name('bank-transfer.receipt');


/*
|--------------------------------------------------------------------------
| PAYHERE ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/payment/checkout', [PaymentController::class, 'checkout'])->name('payhere.checkout');

Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

Route::post('/payhere/notify', [PaymentController::class, 'notify'])->name('payhere.notify');


/*
|--------------------------------------------------------------------------
| ADMIN PAYMENT GATEWAY ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/payment-gateways', [PaymentGatewaySettingController::class, 'index'])->name('payment-gateways.index');

        Route::get('/payment-gateways/{gateway}/edit', [PaymentGatewaySettingController::class, 'edit'])->name('payment-gateways.edit');

        Route::put('/payment-gateways/{gateway}', [PaymentGatewaySettingController::class, 'update'])->name('payment-gateways.update');

        Route::post('/payment-gateways/{gateway}/toggle', [PaymentGatewaySettingController::class, 'toggle'])->name('payment-gateways.toggle');


       });



/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['admin', 'prevent-back'])->group(function () {
   

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

 });
    /*
    |--------------------------------------------------------------------------
    | HOME HERO
    |--------------------------------------------------------------------------
    */

    Route::get('/homehero/create', [HomeheroController::class, 'homehero_create'])->name('homehero.create');
    Route::post('/homehero/store', [HomeheroController::class, 'homehero_store'])->name('homehero.store');
    Route::get('/homehero/list', [HomeheroController::class, 'homehero_list'])->name('homehero.list');
    Route::get('/homehero/edit/{id}', [HomeheroController::class, 'edit'])->name('homehero.edit');
    Route::put('/homehero/update/{id}', [HomeheroController::class, 'update'])->name('homehero.update');
    Route::delete('/homehero/delete/{id}', [HomeheroController::class, 'destroy'])->name('homehero.destroy');


    /*
    |--------------------------------------------------------------------------
    | TESTIMONIAL
    |--------------------------------------------------------------------------
    */

    Route::get('/testimonial/create', [TestimonialController::class, 'testimonial_create'])->name('testimonial.create');
    Route::post('/testimonial/store', [TestimonialController::class, 'testimonial_store'])->name('testimonial.store');
    Route::get('/testimonial/list', [TestimonialController::class, 'testimonial_list'])->name('testimonial.list');
    Route::get('/testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonial.edit');
    Route::put('/testimonial/update/{id}', [TestimonialController::class, 'update'])->name('testimonial.update');
    Route::delete('/testimonial/delete/{id}', [TestimonialController::class, 'destroy'])->name('testimonial.destroy');


    /*
    |--------------------------------------------------------------------------
    | ABOUT PAGE
    |--------------------------------------------------------------------------
    */

    Route::get('/about/create', [AboutlController::class, 'about_create'])->name('about.create');
    Route::post('/about/store', [AboutlController::class, 'about_store'])->name('about.store');
    Route::get('/about/list', [AboutlController::class, 'about_list'])->name('about.list');
    Route::get('/about/edit/{id}', [AboutlController::class, 'edit'])->name('about.edit');
    Route::put('/about/update/{id}', [AboutlController::class, 'update'])->name('about.update');
    Route::delete('/about/delete/{id}', [AboutlController::class, 'destroy'])->name('about.destroy');


    /*
    |--------------------------------------------------------------------------
    | CONTACT PAGE
    |--------------------------------------------------------------------------
    */

    Route::get('/contact/create', [ContsController::class, 'contact_create'])->name('contact.create');
    Route::post('/contact/store', [ContsController::class, 'contact_store'])->name('contact.store');
    Route::get('/contact/list', [ContsController::class, 'contact_list'])->name('contact.list');
    Route::get('/contact/edit/{id}', [ContsController::class, 'edit'])->name('contact.edit');
    Route::put('/contact/update/{id}', [ContsController::class, 'update'])->name('contact.update');
    Route::delete('/contact/delete/{id}', [ContsController::class, 'destroy'])->name('contact.destroy');


    /*
    |--------------------------------------------------------------------------
    | SERVICES
    |--------------------------------------------------------------------------
    */

    Route::get('/services/create', [ServicesController::class, 'Services_create'])->name('services.create');
    Route::post('/services/store', [ServicesController::class, 'Services_store'])->name('services.store');
    Route::get('/services/list', [ServicesController::class, 'Services_list'])->name('services.list');
    Route::get('/services/edit/{id}', [ServicesController::class, 'edit'])->name('services.edit');
    Route::put('/services/update/{id}', [ServicesController::class, 'update'])->name('services.update');
    Route::delete('/services/delete/{id}', [ServicesController::class, 'destroy'])->name('services.destroy');


    /*
    |--------------------------------------------------------------------------
    | CATEGORIES
    |--------------------------------------------------------------------------
    */

    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/list', [CategoryController::class, 'list'])->name('categories.list');
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


    /*
    |--------------------------------------------------------------------------
    | MENU ITEMS
    |--------------------------------------------------------------------------
    */

    Route::get('/menuitem/create', [MenuItemController::class, 'create'])->name('menuitem.create');
    Route::post('/menuitem/store', [MenuItemController::class, 'store'])->name('menuitem.store');
    Route::get('/menuitem/list', [MenuItemController::class, 'list'])->name('menuitem.list');
    Route::get('/menuitem/edit/{id}', [MenuItemController::class, 'edit'])->name('menuitem.edit');
    Route::put('/menuitem/update/{id}', [MenuItemController::class, 'update'])->name('menuitem.update');
    Route::delete('/menuitem/delete/{id}', [MenuItemController::class, 'destroy'])->name('menuitem.destroy');
    Route::post('/menuitems/{id}/toggle-featured', [MenuItemController::class, 'toggleFeatured'])->name('menuitems.toggleFeatured');


    /*
    |--------------------------------------------------------------------------
    | SPECIAL OFFERS
    |--------------------------------------------------------------------------
    */

    Route::get('/specialoffers/list', [SpecialOfferController::class, 'list'])->name('specialoffers.list');
    Route::get('/specialoffers/create', [SpecialOfferController::class, 'create'])->name('specialoffers.create');
    Route::post('/specialoffers/store', [SpecialOfferController::class, 'store'])->name('specialoffers.store');
    Route::get('/specialoffers/edit/{id}', [SpecialOfferController::class, 'edit'])->name('specialoffers.edit');
    Route::put('/specialoffers/update/{id}', [SpecialOfferController::class, 'update'])->name('specialoffers.update');
    Route::delete('/specialoffers/delete/{id}', [SpecialOfferController::class, 'destroy'])->name('specialoffers.destroy');


    /*
    |--------------------------------------------------------------------------
    | COMBO MEALS
    |--------------------------------------------------------------------------
    */

    Route::get('/combomeals/create', [ComboMealController::class, 'create'])->name('combomeals.create');
    Route::post('/combomeals/store', [ComboMealController::class, 'store'])->name('combomeals.store');
    Route::get('/combomeals/list', [ComboMealController::class, 'list'])->name('combomeals.list');
    Route::get('/combomeals/edit/{id}', [ComboMealController::class, 'edit'])->name('combomeals.edit');
    Route::put('/combomeals/update/{id}', [ComboMealController::class, 'update'])->name('combomeals.update');
    Route::delete('/combomeals/delete/{id}', [ComboMealController::class, 'destroy'])->name('combomeals.destroy');


    /*
    |--------------------------------------------------------------------------
    | MENU HERO
    |--------------------------------------------------------------------------
    */

    Route::get('/menuhero/create', [MenuheroController::class, 'create'])->name('menuhero.create');
    Route::post('/menuhero/store', [MenuheroController::class, 'store'])->name('menuhero.store');
    Route::get('/menuhero/list', [MenuheroController::class, 'list'])->name('menuhero.list');
    Route::get('/menuhero/edit/{id}', [MenuheroController::class, 'edit'])->name('menuhero.edit');
    Route::put('/menuhero/update/{id}', [MenuheroController::class, 'update'])->name('menuhero.update');
    Route::delete('/menuhero/delete/{id}', [MenuheroController::class, 'destroy'])->name('menuhero.destroy');


    /*
    |--------------------------------------------------------------------------
    | ORDER DETAILS (ADMIN)
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/orders', [OrderdetailsController::class, 'list'])->name('admin.orders');
    Route::get('/admin/orders/{order}', [OrderdetailsController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{order}/status', [OrderdetailsController::class, 'updateStatus'])->name('admin.orders.status');
    Route::patch('/admin/orders/{order}/payment/verify', [OrderdetailsController::class, 'verifyPayment'])->name('admin.orders.payment.verify');
    Route::patch('/admin/orders/{order}/payment/status', [OrderdetailsController::class, 'updatePaymentStatus'])->name('admin.orders.payment.status');


    // Route::get('/admin/order-items', [OrderitemsdetailsController::class, 'list'])->name('admin.order-items');

    //order items details
    Route::get('/admin/ordersitems', [OrderitemsdetailsController::class, 'list'])->name('admin.ordersitems');

    //payment details
    Route::get('/admin/payments', [PaymentdetailsController::class, 'list'])->name('admin.payments');

    //bill generation
    Route::get('admin/orders/{order}/invoice',[OrderdetailsController::class, 'invoice'])->name('admin.orders.invoice');

    //smslenz settings
    Route::get('/admin/smslenz-settings', [SmsLenzSettingController::class, 'index'])->name('admin.smslenz.settings');

    Route::put('/admin/smslenz-settings', [SmsLenzSettingController::class, 'update'])->name('admin.smslenz.settings.update');
    Route::post('/admin/smslenz-settings/test', [SmsLenzSettingController::class, 'sendTestSms'])->name('admin.smslenz.settings.test');

     // TextLK settings
    Route::get('/admin/textlk-settings', [TextLkSettingController::class, 'index'])->name('admin.textlk.settings');
    Route::put('/admin/textlk-settings', [TextLkSettingController::class, 'update'])->name('admin.textlk.settings.update');
    Route::post('/admin/textlk-settings/test', [TextLkSettingController::class, 'sendTestSms'])->name('admin.textlk.settings.test');


    //user 
    Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/create', [UserManagementController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
    Route::patch('/admin/users/{user}/status', [UserManagementController::class, 'toggleStatus'])->name('admin.users.status');

    // user-categories
    Route::get('/admin/user-categories', [UserCategoryController::class, 'index'])->name('admin.usercategories');
    Route::post('/admin/user-categories', [UserCategoryController::class, 'store'])->name('admin.usercategories.store');
    Route::patch('/admin/user-categories/{category}/status', [UserCategoryController::class, 'toggleStatus'])->name('admin.usercategories.status');
    Route::delete('/admin/user-categories/{category}', [UserCategoryController::class, 'destroy'])->name('admin.usercategories.destroy');

    //Rounded session
    Route::get('/admin/qr-sessions', [QrSessionController::class, 'index'])->name('admin.qrsessions');
    Route::post('/admin/qr-sessions/{session}/confirm-cash', [QrSessionController::class, 'confirmCash'])->name('admin.qrsessions.confirmCash');

    // Handle Paypal Payment Route 
    // Route::get('handle-payment', [PaypalController::class, 'handlePayment'])->name('make.payment');
    // Route::get('payment-success', [PaypalController::class, 'paymentSuccess'])->name('success.payment');
    // Route::get('payment-failed', [PaypalController::class, 'paymentFailed'])->name('failed.payment');


     // QR TABLE MANAGEMENT
    Route::get('/admin/tables', [QrTableController::class, 'index'])->name('admin.tables.index');
    Route::get('/admin/tables/create', [QrTableController::class, 'create'])->name('admin.tables.create');
    Route::post('/admin/tables', [QrTableController::class, 'store'])->name('admin.tables.store');
    Route::get('/admin/tables/{table}/edit', [QrTableController::class, 'edit'])->name('admin.tables.edit');
    Route::put('/admin/tables/{table}', [QrTableController::class, 'update'])->name('admin.tables.update');
    Route::delete('/admin/tables/{table}', [QrTableController::class, 'destroy'])->name('admin.tables.destroy');
    Route::get('/admin/tables/{table}/qr/download',[QrTableController::class, 'downloadQr'])->name('admin.tables.qr.download');


    //qr order History
    Route::get('/admin/qr-order-history',[QrOrderHistoryController::class, 'index'])->name('admin.qr.order.history');
    Route::get('/admin/qr-order-history/{order}/bill',[QrOrderHistoryController::class, 'bill'])->name('admin.qr.order.bill');


    /*
    |--------------------------------------------------------------------------
    | QR TABLE ADMIN ROUTES
    |--------------------------------------------------------------------------
    |
    | Only admin can manage tables and download QR codes.
    |
    */

    //scan the qr
    Route::get('/dine-in/table/{tableNumber}', [QrOrderController::class, 'checkIn'])->name('dinein.table.scan');


    //qr website page
    Route::prefix('qr')->name('qr.')->group(function () {
        Route::get('/menu', [QrOrderController::class, 'menu'])->name('menu');
        Route::post('/cart/add', [QrOrderController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/update', [QrOrderController::class, 'updateCart'])->name('cart.update');
        Route::post('/cart/remove', [QrOrderController::class, 'removeFromCart'])->name('cart.remove');

        Route::post('/order', [QrOrderController::class, 'placeOrder'])->name('order.place');

        Route::get('/bill', [QrOrderController::class, 'bill'])->name('bill');
        Route::post('/pay/cash', [QrOrderController::class, 'payCash'])->name('pay.cash');

        Route::get('/pay/stripe', [QrOrderController::class, 'payOnlineStripe'])->name('pay.stripe');
        Route::get('/pay/stripe/success', [QrOrderController::class, 'stripeSuccess'])->name('pay.stripe.success');
        Route::get('/pay/stripe/cancel', [QrOrderController::class, 'stripeCancel'])->name('pay.stripe.cancel');
    });


/*
|--------------------------------------------------------------------------
| QR DINE-IN CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/

// 1. QR Scan
// Route::get('/dine-in/table/{tableNumber}', [QrDineInController::class, 'handle'])->name('dinein.table.scan');
