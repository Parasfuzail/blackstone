<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authenticate;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GlobalSettingsController;
use App\Http\Controllers\Admin\CompanySettingsController;

Route::get( '/', function () {
    return view( 'welcome' );
});

Route::prefix('admin')->controller(AuthController::class)->group( function() {
   Route::get( '/login', 'login' )->name( 'login.index' );
   Route::post( '/login-post', 'loginPost' )->name( 'login.post' );
   Route::post( '/logout', 'logout' )->name( 'logout' );
   Route::get( '/forgot-password', 'forgotPassword' )->name( 'forgot.password' );
   Route::post( '/send-otp', 'sendOtp' )->name( 'send.otp' );
   Route::get( '/verify-otp', 'verifyOtp' )->name( 'verify.otp' );
   Route::post( '/otp-verification', 'otpVerification' )->name( 'otp.verification' );
   Route::get( '/reset-password', 'resetPassword' )->name( 'reset.password' );
   Route::post( '/update-password', 'updatePassword' )->name( 'update.password' );
   
});

Route::prefix( 'admin' )->middleware( 'Authenticate' )->controller( AdminController::class )->group( function() {
    Route::get( '/dashboard', 'dashboard' )->name( 'dashboard' );
    Route::get( '/customer', 'customer' )->name( 'customer' );
    Route::get( '/estimate', 'estimate' )->name( 'estimate' );
    Route::get( '/users', 'users' )->name( 'users' );
    Route::get( '/roles', 'roles' )->name( 'roles' );
    Route::get( '/add-roles', 'addRoles' )->name( 'add.roles' );
    Route::get( '/edit-roles', 'editRoles' )->name( 'edit.roles' );
    Route::get( '/terms-conditions', 'termConditions' )->name( 'terms.conditions' );
    Route::get( '/company-settings', 'companySettings' )->name( 'company.settings' );
    Route::get( '/global-unit', 'globalUnit' )->name( 'global.unit' );
    Route::post( '/add-unit', 'addUnit' )->name( 'add.unit' );
    Route::post( '/edit-unit/{id}', 'editUnit' )->name( 'edit.unit' );
    Route::post( '/delete-unit/{id}', 'deleteUnit' )->name( 'delete.unit' );
    Route::get( '/project-type', 'projectType' )->name( 'project.type' );
    Route::post( '/add-project-type', 'addProjectType' )->name( 'add.project' );
    Route::post( '/edit-project-type/{id}', 'editProjectType' )->name( 'edit.project' );
    Route::post( '/delete-project-type/{id}', 'deleteProjectType' )->name( 'delete.project' );
    Route::get( '/lead-source', 'leadSource' )->name( 'lead.source' );
    Route::post( '/add-lead-source', 'addleadSource' )->name( 'add.source' );
    Route::post( '/edit-lead-source/{id}', 'editleadSource' )->name( 'edit.source' );
    Route::post( '/delete-lead-source/{id}', 'deleteleadSource' )->name( 'delete.source' );
 
    Route::get( '/estimate-template', 'estimateTemplate' )->name( 'estimate.template' );
    Route::get( '/category-dropdown', 'categoryDropdown' )->name( 'category.dropdown' );
    Route::post( '/add-category', 'addCategory' )->name( 'add.category' );
    Route::post( '/edit-category/{id}', 'editCategory' )->name( 'edit.category' );
    Route::post( '/category/{id}', 'deleteCategory' )->name( 'delete.category' );
    Route::get( '/sub-category-dropdown', 'subCategoryDropdown' )->name( 'sub.category.dropdown' );
    Route::post( '/add-sub-category', 'addSubCategory' )->name( 'add.sub.category' );
    Route::post( '/edit-sub-category/{id}', 'editSubCategory' )->name( 'edit.sub.category' );
    Route::post( '/delete-sub-category/{id}', 'deleteSubCategory' )->name( 'delete.sub.category' );
    Route::get( '/duration', 'duration' )->name( 'duration' );
    Route::post( '/add-duration', 'addDuration' )->name( 'add.duration' );
    Route::post( '/edit-duration/{id}', 'editDuration' )->name( 'edit.duration');
    Route::post( '/delete-duration/{id}', 'deleteDuration' )->name( 'delete.duration' );
    Route::get( '/todo-type', 'todoType' )->name( 'todo.type');
    Route::post( '/add-type', 'addTodoType' )->name( 'add.type' );
    Route::post( '/edit-type/{id}', 'editTodoType' )->name( 'edit.type' );
    Route::post( '/delete-type/{id}', 'deleteTodoType' )->name( 'delete.type' );
    Route::get( '/finance-company', 'financeCompany' )->name( 'finance.company' );
    Route::post( '/add-finance-company', 'addFinanceCompany' )->name( 'add.finance.company' );
    Route::post( '/edit-finance-company/{id}', 'editFinanceCompany' )->name( 'edit.finance.company' );
    Route::post( '/delete-finance-company/{id}', 'deleteFinanceCompany' )->name( 'delete.finance.company' );
    Route::post( '/add-finance-tenure', 'addFinanceTenure' )->name( 'add.finance.tenure' );
    Route::post( '/edit-finance-tenure/{id}', 'editFinanceTenure' )->name( 'edit.finance.tenure' );
    Route::post( '/delete-finance-tenure/{id}', 'deleteFinanceTenure' )->name( 'delete.finance.tenure' );
   
    // Route::post('/customer-status/store', [CustomerStatusController::class, 'store'])->name('customer-status.store');
    // Route::post( '/questions', 'index' )->name( 'questions.index' );
    Route::get( '/department', 'department' )->name( 'department' );
    Route::post( '/add-department', 'addDepartment' )->name( 'add.department' );
    Route::post( '/edit-department/{id}', 'editDepartment' )->name( 'edit.department' );
    Route::post( '/delete-department/{id}', 'deleteDepartment' )->name( 'delete.department' );
    Route::get( '/edit-profile', 'editProfile' )->name( 'edit.profile' );
    Route::post( '/update-profile', 'updateProfile' )->name( 'update.profile' );
    
});

//Global settings group routes
Route::prefix( 'admin' )->middleware( 'Authenticate' )->controller(GlobalSettingsController::class )->group( function() {
    
    //Customer status routes starts
    Route::get( '/customer-status', 'customerStatus' )->name( 'customer.status' );
    Route::post( '/customer-status/store', 'customerStatusSave' )->name( 'customer-status.store' );
    Route::post( '/delete-customer-status/{id}', 'deleteCustomerStatus' )->name( 'delete.customer-status' );
    Route::post( '/update-customer-status', 'updateCustomerStatus' )->name( 'update.customer-status' );
    //Customer status routes ends
    
    //Estimate status routes starts
    Route::get( '/estimate-status', 'estimateStatus' )->name('estimate.status' );
    Route::post( '/estimate-status/store', 'estimateStatusSave' )->name('estimate-status.store');
    Route::post( '/delete-estimate-status/{id}', 'deleteEstimateStatus' )->name('delete.estimate-status');
    Route::post( '/update-estimate-status', 'updateEstimateStatus' )->name('update.estimate-status');
    
    //Estimate status routes ends
    
    //Questionnaire routes starts
    Route::get( '/questionnaire', 'questionnaire' )->name( 'questionnaire' );
    Route::post( '/add-questionnaire', 'addQuestionnaire' )->name( 'add.questionnaire');
    Route::post( '/delete-questionnaire/{id}', 'deleteQuestionnaire' )->name( 'delete.questionnaire' );
    Route::post( '/questionnaire/{id}/update', 'updateQuestionnaire' )->name( 'update.questionnaire' );
    Route::post( '/questions/save', 'saveQuestion' )->name( 'questions.save' );
    Route::get('/questionnaire/{id}/questions','getQuestions')->name('questionnaire.questions');
    Route::delete('/question/{id}','deleteQuestion')->name('delete.question');
    //Questionnaire routes ends
    
    // Change Order status Routes starts
    Route::get('/change-order-status', 'changeOrderStatus' )->name( 'change.order.status' );
    Route::post( '/change-order-status/store', 'changeOrderStatusSave' )->name( 'change-order-status.store');
    Route::post( '/delete-order-status/{id}', 'deleteChangeOrderStatus' )->name( 'delete.change-order-status');
    Route::post( '/update-change-order-status', 'updateChangeOrderStatus' )->name( 'update.change-order-status' );
    // Change Order status Routes ends
    
    //Todo status Routes starts
    Route::get( '/todo-status', 'todoStatus' )->name( 'todo.status' );
    Route::post( '/todo-status', 'todoStatusSave' )->name( 'todo-status.store');
    Route::post( '/delete-todo-status/{id}', 'deleteTodoStatus' )->name('delete.todo-status');
    Route::post( '/todo-status/{id}/update', 'updateTodoStatus' )->name( 'update.todo-status' );
    //Todo status Routes ends
    
    
    //Assembly routes starts
    Route::get( '/assembly', 'assembly' )->name( 'assembly' );
    Route::post('/assembly', 'storeAssembly')->name('assembly.store'); 
    Route::post( '/assembly/{id}/update', 'updateAssembly' )->name( 'update.assembly');
    Route::get('/assemblies/{assembly}/items','getAssemblyItems')->name('assembly.items'); 
    Route::post('/assemblies/{id}','deleteAssembly')->name('assembly.delete');
    Route::get('/items','getAllItems')->name('items');
    Route::post('/assemblies/{assembly}/items',  'addItems')->name('assembly.addItems');
    Route::delete('/assemblies/{assembly}/items/{item}','removeItem')->name('assembly.items.delete');


    //Assembly routes ends
    
    //Items routes starts
    Route::get('/global-settings', 'globalSettings')->name('global.settings');
    Route::post('/add-item', 'addItem')->name('item.store');
    Route::get('/categories/{id}/subcategories', 'getSubcategories')->name('categories.subcategories');
    Route::post('/delete-item/{id}', 'deleteItem' )->name('delete.item');
    Route::get('/items/{id}/edit', 'editItem')->name('item.edit');
    Route::post('/items/{id}', 'updateItem')->name('item.update');
    //Items routes starts
});
//Global settings group routes Ends




//Global settings group routes
Route::prefix( 'admin' )->middleware( 'Authenticate' )->controller(CompanySettingsController::class )->group( function() {
    Route::post('/save-company-settings', 'saveCompanySettings')->name('save.company.settings');
    Route::post('/company-locations', 'saveCompanyLocations' )->name( 'company.location' );
    Route::post( '/delete-company-location/{id}', 'deleteCompanyLocation' )->name( 'delete.company.location' );

    // Route::post('/company/logo-upload','uploadLogo')->name('company.logo.upload');
    
});
//Global settings group routes Ends
