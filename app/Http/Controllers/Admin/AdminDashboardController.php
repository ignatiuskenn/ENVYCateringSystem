<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminAnalyticsService $analyticsService
    ) {}

    public function index(Request $request): View|StreamedResponse
    {
        if ($request->query('download_csv') === 'true') {
            $filterMonth = $request->input('filter_month', now()->month);
            $filterYear = (int) $request->input('filter_year', now()->year);

            return $this->analyticsService->streamAnalyticsCsv($filterMonth, $filterYear);
        }

        $data = $this->analyticsService->buildDashboardData(
            $request->only(['search', 'date', 'filter_month', 'filter_year', 'month', 'year'])
        );

        return view('admin.admindashboard', $data);
    }
}
