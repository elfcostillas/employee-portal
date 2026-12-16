<?php

use App\Livewire\DTR\FTP\CreateFTPRequest;
use App\Livewire\DTR\FTP\EditFTPRequest;
use App\Livewire\DTR\FTP\MainComponent as FTPMainComponent;
use App\Livewire\DTR\FTPApproval\FTPApprovalViewing;
use App\Livewire\DTR\FTPApproval\MainComponent as FTPApprovalMainComponent;
use App\Livewire\DTR\Logs\MainComponent as LogsMainComponent;
use App\Livewire\DTR\Logs\MainDTRTableComponent;
use App\Livewire\IndexPage;
use App\Livewire\LeaveCredits\MainComponent;
use App\Livewire\Leaves\CreateLeaveRequest;
use App\Livewire\Leaves\EditLeaveRequest;
use App\Livewire\Leaves\LeaveApproval;
use App\Livewire\Leaves\LeaveApprovalViewing;
use App\Livewire\Leaves\LeaveBalance;
use App\Livewire\Leaves\LeaveBalanceDetailed;
use App\Livewire\Leaves\MainComponent as LeavesMainComponent;
use App\Livewire\Loans\CompanyLoan;
use App\Livewire\Loans\GovernmentLoan;
use App\Livewire\Loans\ViewLoan;
use App\Livewire\Payroll\Payslip;
use App\Livewire\Payroll\PayslipThirteenthMonth;
use App\Livewire\UserManagement\MainComponent as UserManagementMainComponent;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
  
    return view('welcome');
});


Route::get('dashboard', function () {
    return redirect('/');
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get('employee-portal/livewire/livewire.js', $handle);
    // return Route::get('e-portal/livewire/livewire.js', $handle);
});

Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/employee-portal/livewire/update', $handle);
    // return Route::post('/e-portal/livewire/update', $handle);
});

Route::get('print',[Payslip::class,'downloadPdf']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/',IndexPage::class );


    // Route::get('dtr/ftp-request',FTPMainComponent::class);
    // Route::get('dtr/ftp-request-create',CreateFTPRequest::class);
    // Route::get('dtr/ftp-request-edit/{id}',EditFTPRequest::class);
    // Route::get('dtr/ftp-approval',FTPApprovalMainComponent::class);

    Route::get('dtr/view-dtr',LogsMainComponent::class);

    Route::get('dtr/view-dtr-table',MainDTRTableComponent::class);

    Route::prefix('dtr')->group(function(){
        Route::get('ftp-request',FTPMainComponent::class);
        Route::get('ftp-request-create',CreateFTPRequest::class);
        Route::get('ftp-request-edit/{id}',EditFTPRequest::class);
        Route::get('ftp-approval',FTPApprovalMainComponent::class);
        Route::get('ftp-approval-view/{id}',FTPApprovalViewing::class);
    });


    Route::prefix('leave')->group(function(){
        Route::get('leave-request',LeavesMainComponent::class);
        Route::get('leave-request-create',CreateLeaveRequest::class);
        Route::get('leave-request-edit/{id}',EditLeaveRequest::class);

        Route::get('leave-approval',LeaveApproval::class);
        Route::get('leave-approval-view/{id}',LeaveApprovalViewing::class);

        Route::get('leave-balance',LeaveBalance::class);
        Route::get('leave-balance-detailed',LeaveBalanceDetailed::class);

    });


    Route::prefix('management')->group(function(){
        Route::get('user-rights',UserManagementMainComponent::class);
    });

    Route::prefix('payroll')->group(function(){
        Route::prefix('payslip')->group(function(){
            Route::get('/',Payslip::class);
        });

        Route::prefix('payslip-13th-month')->group(function(){
            Route::get('/',PayslipThirteenthMonth::class);
        });

        Route::prefix('gov-loans')->group(function(){
            Route::get('/',GovernmentLoan::class);
            Route::get('view/{id}',ViewLoan::class);
        });

        Route::prefix('company-loans')->group(function(){
            Route::get('/',CompanyLoan::class);
            Route::get('view/{id}',ViewLoan::class);
        });

    });


});
