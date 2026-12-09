<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\User\StudentController;
use App\Http\Controllers\User\FrontendController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\WorkController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\InquiryController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Frontend Routes
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/training-register', [FrontendController::class, 'registerTrainingStudent'])->name('registerTrainingStudent');
Route::resource('/student-register', StudentController::class);
Route::get('/training-certificate', [FrontendController::class, 'trainingCertificate'])->name('trainingCertificate');
Route::get('/contact-us',[FrontendController::class,'contact'])->name('contact');
Route::post('/contact-us', [FrontendController::class, 'enquiry'])->middleware('throttle:public-forms')->name('enquiry');

Route::get('/get-quote',[FrontendController::class,'getQuote'])->name('get-quote');
Route::post('/get-quote', [FrontendController::class, 'quote'])->middleware('throttle:public-forms')->name('quote');

Route::get('/services',[FrontendController::class,'services'])->name('services');
Route::get('service-details/{slug}',[FrontendController::class,'serviceDetails'])->name('service_details');
Route::get('/works',[FrontendController::class,'works'])->name('works');
Route::get('/project-details/{slug}',[FrontendController::class,'projectDetails'])->name('project-details');
Route::get('/about',[FrontendController::class,'about'])->name('about');
Route::post('news-letter', [FrontendController::class, 'news_letter'])->middleware('throttle:public-forms')->name('newsletter');
Route::get('blog',[FrontendController::class,'blog'])->name('blog');
Route::get('blog-details/{slug}',[FrontendController::class,'blogDetails'])->name('blog-details');

// Flagship Software & SaaS Products
Route::get('/products', [FrontendController::class, 'products'])->name('products.index');
Route::get('/products/itrove-school', [FrontendController::class, 'productSchool'])->name('products.school');
Route::get('/products/itrove-pos', [FrontendController::class, 'productPos'])->name('products.pos');
Route::get('/products/itrove-bill', [FrontendController::class, 'productBill'])->name('products.bill');
Route::get('/products/itrove-hms', [FrontendController::class, 'productHms'])->name('products.hms');

//Policy URL
Route::get('/privacy-policy',[FrontendController::class,'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-of-service',[FrontendController::class,'termsOfService'])->name('terms-of-service');
Route::get('/data-deletion',[FrontendController::class,'dataDeletion'])->name('data-deletion');

//Backend Routes
Route::get('/admin', [AdminController::class, 'admin'])->name('admin');
Route::get('/login', [AdminController::class, 'admin'])->name('login');
Route::post('/login', [AdminController::class, 'login']);

Route::group(['prefix'=>'admin','as'=>'admin.', 'middleware' => 'auth'],function(){
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('logout',[AdminController::class,'logout'])->name('logout');

    Route::resource('user',UserController::class);
    Route::resource('role',RoleController::class);
    Route::resource('permission',PermissionController::class);
    Route::get('user-permission',[PermissionController::class,'userPermission'])->name('userPermission');
    Route::post('assign-permission',[PermissionController::class,'assignPermission'])->name('assignPermission');
    Route::get('roles-has-permission',[PermissionController::class,'roleHasPermission'])->name('roleHasPermission');
    Route::get('view-role/{id}',[RoleController::class,'viewRole'])->name('viewRole');

    Route::get('change-password',[UserController::class, 'changePassword'])->name('fileuser.changepassword');
    Route::post('update-profile',[UserController::class, 'updateProfile'])->name('fileuser.updateProfile');
    Route::post('update-password',[UserController::class, 'updatePassword'])->name('fileuser.updatePassword');

    Route::get('blog', [BlogController::class, 'index'])->name('blog');
    Route::post('blog-store',[BlogController::class,'store'])->name('blog-store');
    Route::post('blog-delete/{id}',[BlogController::class,'destroy'])->name('blog-delete');
    Route::get('blog-edit/{id}',[BlogController::class,'edit'])->name('blog-edit');
    Route::patch('blog-update/{id}',[BlogController::class,'update'])->name('blog-update');
    Route::resource('student',AdminStudentController::class);
    Route::resource('service',ServicesController::class);
    Route::resource('work',WorkController::class);
    Route::get('work-data', [WorkController::class, 'getWorkData'])->name('work.data');
    
    Route::resource('blog-category',BlogCategoryController::class);
    Route::resource('pricing', PriceController::class);

    // Lead Management Routes
    Route::resource('lead', LeadController::class);
    Route::post('lead/{id}/status', [LeadController::class, 'updateStatus'])->name('lead.updateStatus');
    Route::post('lead/{id}/activity', [LeadController::class, 'addActivity'])->name('lead.addActivity');
    Route::get('lead-send-digest', [LeadController::class, 'sendDailyDigest'])->name('lead.sendDigest');

    // Client Inquiries & Quote Requests
    Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::delete('inquiries/contact/{id}', [InquiryController::class, 'deleteContact'])->name('inquiries.deleteContact');
    Route::delete('inquiries/quote/{id}', [InquiryController::class, 'deleteQuote'])->name('inquiries.deleteQuote');

});


Route::get('/optimize', function(){
    Artisan::call('optimize');
});
Route::get('/optimize-clear', function(){
    Artisan::call('optimize:clear');
});
