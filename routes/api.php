<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Main
use App\Http\Controllers\Main\DashboardController;
use App\Http\Controllers\Main\HomeController;
use App\Http\Controllers\Main\AuthController;
use App\Http\Controllers\Main\UserController;
use App\Http\Controllers\Main\MovementPermitController;
use App\Http\Controllers\Main\PaymentController;
use App\Http\Controllers\Main\LicenseController;
use App\Http\Controllers\Main\DealerRegistrationController;
use App\Http\Controllers\Main\CoffeePlotController;
use App\Http\Controllers\Main\CoffeeDeliveryController;
// use App\Http\Controllers\Main\CoffeeOperationController;
use App\Http\Controllers\Main\TraceabilityController;
use App\Http\Controllers\Main\FarmerController;
// Settings
use App\Http\Controllers\Settings\RoleController;
use App\Http\Controllers\Settings\CommitteeController;
// Others
use App\Http\Controllers\Others\ProcessDealerRegistrationController;
use App\Http\Controllers\Others\ProcessMovementPermitController;
use App\Http\Controllers\Others\ProcessLicenseController;
use App\Http\Controllers\Others\ProcessTraceabilitySController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



/*
|======================================================================
| DashboardController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('forms-and-resources', [DashboardController::class, 'formsAndResourcesItem']);
});
Route::get('forms-and-resources/{type_id}/{filename}', [DashboardController::class, 'downloadFormsAndResourcesItemItem']);


/*
|======================================================================
| HomeController
|======================================================================
*/
Route::get('home', [HomeController::class, 'index']);


/*
|======================================================================
| AuthController
|======================================================================
*/
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);
Route::post('recover-password/{id}', [AuthController::class, 'recoverPassword']);
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::post('verify-email', [AuthController::class, 'verifyEmail']);
    Route::get('resend-verification-code', [AuthController::class, 'resendVerificationCode']);
    Route::get('resend-otp', [AuthController::class, 'resendOTP']);
    Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
});


// /*
// |======================================================================
// | CoffeeOperationController
// |======================================================================
// */
// Route::group(['middleware' => ['auth:sanctum']], function() {
//     Route::resource('coffee-operations', CoffeeOperationController::class);
//     Route::post('search-coffee-operations', [CoffeeOperationController::class, 'searchItems']);
//     Route::get('unpaginated-items-coffee-operations', [CoffeeOperationController::class, 'unpaginatedItems']);

//     Route::post('filter-batches-and-deliveries-coffee-operations', [CoffeeOperationController::class, 'filterBatchesAndDeliveriesItem']);
//     Route::get('filter-coffee-processing-method-types/{id}', [CoffeeOperationController::class, 'filterCoffeeProcessingMethodTypesItem']);
//     Route::post('filter-coffee-bulking-milling-batches/{id}', [CoffeeOperationController::class, 'filterBulkingMillingBatchesItem']);

//     Route::post('aggregation-coffee-operations/{id}', [CoffeeOperationController::class, 'aggregationItem']);
//     Route::post('processing-coffee-operations/{id}', [CoffeeOperationController::class, 'processingItem']);
//     Route::post('milling-coffee-operations/{id}', [CoffeeOperationController::class, 'millingItem']);
//     Route::post('warehousing-coffee-operations/{id}', [CoffeeOperationController::class, 'warehousingItem']);
//     Route::post('dispatching-coffee-operations/{id}', [CoffeeOperationController::class, 'dispatchingItem']);
// });
// Route::post('trace-coffee-operations', [CoffeeOperationController::class, 'traceItem']);

/*
|======================================================================
| TraceabilityController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('traceabilities', TraceabilityController::class);
    Route::post('search-traceabilities', [TraceabilityController::class, 'searchItems']);
    Route::get('unpaginated-items-traceabilities', [TraceabilityController::class, 'unpaginatedItems']);

    Route::get('filter-factories-traceabilities/{id}', [TraceabilityController::class, 'filterFactoriesItem']);
    Route::post('filter-deliveries-and-batches-traceabilities', [TraceabilityController::class, 'filterDeliveriesAndBatchesItem']);
    Route::get('filter-coffee-market-destinations/{id}', [TraceabilityController::class, 'filterCoffeeMarketDestinationsItem']);
});
Route::post('trace-traceabilities', [TraceabilityController::class, 'traceItem']);


/*
|======================================================================
| ProcessTraceabilitySController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::post('filter-batches-and-deliveries-traceabilities', [ProcessTraceabilitySController::class, 'filterBatchesAndDeliveriesItem']);
    Route::get('filter-coffee-processing-method-types/{id}', [ProcessTraceabilitySController::class, 'filterCoffeeProcessingMethodTypesItem']);
    Route::post('filter-coffee-bulking-milling-batches/{id}', [ProcessTraceabilitySController::class, 'filterBulkingMillingBatchesItem']);

    Route::post('aggregation-traceabilities/{id}', [ProcessTraceabilitySController::class, 'aggregationItem']);
    Route::post('processing-traceabilities/{id}', [ProcessTraceabilitySController::class, 'processingItem']);
    Route::post('milling-traceabilities/{id}', [ProcessTraceabilitySController::class, 'millingItem']);
    Route::post('milling-scheduling-traceabilities/{id}', [ProcessTraceabilitySController::class, 'millingSchedulingItem']);
    Route::post('warehousing-traceabilities/{id}', [ProcessTraceabilitySController::class, 'warehousingItem']);
    Route::post('warehousing-scheduling-traceabilities/{id}', [ProcessTraceabilitySController::class, 'warehousingSchedulingItem']);
    Route::post('dispatching-traceabilities/{id}', [ProcessTraceabilitySController::class, 'dispatchingItem']);
});


/*
|======================================================================
| CoffeeDeliveryController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('coffee-deliveries', CoffeeDeliveryController::class);
    Route::post('search-coffee-deliveries', [CoffeeDeliveryController::class, 'searchItems']);
    Route::get('unpaginated-items-coffee-deliveries', [CoffeeDeliveryController::class, 'unpaginatedItems']);

    Route::get('filter-factories-coffee-deliveries/{id}', [CoffeeDeliveryController::class, 'filterFactories']);
    Route::get('filter-farmer-plots-coffee-deliveries/{id}', [CoffeeDeliveryController::class, 'filterFarmerPlots']);
    Route::get('filter-farmers-coffee-deliveries/{id}', [CoffeeDeliveryController::class, 'filterFarmers']);

    Route::get('receipt-in-pdf-coffee-deliveries/{id}', [CoffeeDeliveryController::class, 'generateReceiptPdf']);
});
// Route::get('receipt-in-pdf-coffee-deliveries/{id}', [CoffeeDeliveryController::class, 'generateReceiptPdf']);

/*
|======================================================================
| CoffeePlotController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('coffee-plots', CoffeePlotController::class);
    Route::post('search-coffee-plots', [CoffeePlotController::class, 'searchItems']);
    Route::get('unpaginated-items-coffee-plots', [CoffeePlotController::class, 'unpaginatedItems']);

    Route::get('locations-coffee-plots', [CoffeePlotController::class, 'locationsItem']);
    Route::post('sync-gis-coffee-plots', [CoffeePlotController::class, 'syncGisCoffeePlotItems']);

    Route::post('filter-coffee-plots', [CoffeePlotController::class, 'filterCoffeePlotItems']);
});

/*
|======================================================================
| DealerRegistrationController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('dealer-registrations', DealerRegistrationController::class);
    Route::post('search-dealer-registrations', [DealerRegistrationController::class, 'searchItems']);
    Route::get('unpaginated-items-dealer-registrations', [DealerRegistrationController::class, 'unpaginatedItems']);

    Route::get('certificate-pdf/{id}', [DealerRegistrationController::class, 'generateCertificatePdf']);
    Route::post('import-registered-dealers-dealer-registrations', [DealerRegistrationController::class, 'importRegisteredDealersItems']);
});
// Route::get('certificate-pdf/{id}', [DealerRegistrationController::class, 'generateCertificatePdf']);
Route::get('verify-certificate/{id}', [DealerRegistrationController::class, 'verifyCertificate']);

/*
|======================================================================
| ProcessDealerRegistrationController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::get('next-previous-status-process-dealer-registrations/{id}', [ProcessDealerRegistrationController::class, 'nextPreviousItems']);
    Route::post('review-process-dealer-registrations/{id}', [ProcessDealerRegistrationController::class, 'reviewApplicationItem']);
});


/*
|======================================================================
| MovementPermitController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('movement-permits', MovementPermitController::class);
    Route::post('search-movement-permits', [MovementPermitController::class, 'searchItems']);
    Route::get('unpaginated-items-movement-permits', [MovementPermitController::class, 'unpaginatedItems']);
    Route::get('movement-permits-pdf/{id}', [MovementPermitController::class, 'generatePermitPdf']);

    Route::get('filter-permit-types/{id}', [MovementPermitController::class, 'filterPermitTypes']);
});
// Route::get('movement-permits-pdf/{id}', [MovementPermitController::class, 'generatePermitPdf']);
Route::get('verify-permit/{id}', [MovementPermitController::class, 'verifyPermit']);

/*
|======================================================================
| ProcessMovementPermitController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::get('next-previous-status-process-movement-permits/{id}', [ProcessMovementPermitController::class, 'nextPreviousItems']);
    Route::post('review-process-movement-permits/{id}', [ProcessMovementPermitController::class, 'reviewApplicationItem']);
    Route::post('approve-process-movement-permits/{id}', [ProcessMovementPermitController::class, 'approveApplicationItem']);
});


/*
|======================================================================
| LicenseController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('licenses', LicenseController::class);
    Route::post('search-licenses', [LicenseController::class, 'searchItems']);
    Route::get('unpaginated-items-licenses', [LicenseController::class, 'unpaginatedItems']);
    // Route::get('licenses-pdf/{id}', [LicenseController::class, 'generateLicensePdf']);

    Route::get('filter-license-types/{id}', [LicenseController::class, 'filterLicenseTypes']);
});
Route::get('licenses-pdf/{id}', [LicenseController::class, 'generateLicensePdf']);
Route::get('verify-license/{id}', [LicenseController::class, 'verifyLicense']);

/*
|======================================================================
| ProcessLicenseController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::get('next-previous-status-process-licenses/{id}', [ProcessLicenseController::class, 'nextPreviousItems']);
    Route::post('review-process-licenses/{id}', [ProcessLicenseController::class, 'reviewApplicationItem']);
    Route::post('approve-process-licenses/{id}', [ProcessLicenseController::class, 'approveApplicationItem']);
});


/*
|======================================================================
| PaymentController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('payments', PaymentController::class);
    Route::post('search-payments', [PaymentController::class, 'searchItems']);
    Route::get('unpaginated-items-payments', [PaymentController::class, 'unpaginatedItems']);

    Route::get('generate-invoice-payments/{id}', [PaymentController::class, 'invoiceItem']);
    Route::get('invoice-receipt-pdf/{id}', [PaymentController::class, 'invoiceReceiptPdf']);
    Route::get('settled-payments/{id}', [PaymentController::class, 'settledItem']);
});
// Route::get('receipt-pdf/{id}', [PaymentController::class, 'receiptPdf']);


/*
|======================================================================
| UserController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('users', UserController::class);
    Route::post('search-users', [UserController::class, 'searchItems']);
    Route::get('unpaginated-items-users', [UserController::class, 'unpaginatedItems']);

    Route::post('update-profile-users/{id}', [UserController::class, 'profileItem']);
    Route::get('filter-counties/{id}', [UserController::class, 'filterCounties']);
    Route::get('filter-sub-counties/{id}', [UserController::class, 'filterSubCounties']);
    Route::get('filter-wards/{id}', [UserController::class, 'filterWards']);

    Route::get('sync-farmer-related-dealers', [UserController::class, 'syncFarmerRelatedDealersItems']);
});


/*
|======================================================================
| FarmerController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('farmers', FarmerController::class);
    Route::post('search-farmers', [FarmerController::class, 'searchItems']);
    Route::get('unpaginated-items-farmers', [FarmerController::class, 'unpaginatedItems']);

    Route::post('import-farmers-items', [FarmerController::class, 'importFarmerItems']);
});


/*
|======================================================================
| CommitteeController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('committees', CommitteeController::class);
    Route::post('search-committees', [CommitteeController::class, 'searchItems']);
    Route::get('unpaginated-items-committees', [CommitteeController::class, 'unpaginatedItems']);

    Route::post('add-member-committees', [CommitteeController::class, 'addMember']);
    Route::delete('remove-member-committees/{id}', [CommitteeController::class, 'removeMember']);
});

/*
|======================================================================
| RoleController
|======================================================================
*/
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::resource('roles', RoleController::class);
    Route::post('search-roles', [RoleController::class, 'searchItems']);
    Route::get('unpaginated-items-roles', [RoleController::class, 'unpaginatedItems']);
});
