<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Application;

class DashboardController extends Controller
{
    private Application $applicationModel;

    public function __construct()
    {
        $this->applicationModel = new Application();
    }

    public function index(): void
    {
        $this->requireAuth();

        $this->view('dashboard/index', [
            'stats' => $this->applicationModel->getStatsForUser(Session::get('user_id')),
            'recentApplications' => $this->applicationModel->getRecentForUser(Session::get('user_id')),
            'statusBreakdown' => $this->applicationModel->getStatusBreakdownForUser(Session::get('user_id')),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }
}