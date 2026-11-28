<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CustomerPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function __construct(
        private readonly CustomerPortalService $customerPortal
    ) {}

    public function index(Request $request): View
    {
        return view('customer.main', $this->customerPortal->buildPortalData($request->user()));
    }
}
