<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\TokenModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $today = date('Y-m-d');
        $tokenModel = new TokenModel();

        $stats = [
            'totalPatients'   => 0, // can compute via patients table if needed
            'newPatients'     => 0,
            'waitingPatients' => $tokenModel->where('visit_date',$today)->where('status','waiting')->countAllResults(),
            'completedTokens' => $tokenModel->where('visit_date',$today)->where('status','completed')->countAllResults(),
        ];

        return view('reception/dashboard', compact('stats'));
    }
}
