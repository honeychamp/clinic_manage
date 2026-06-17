<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\DoctorModel;
use App\Models\TokenModel;

class DoctorsController extends BaseController
{
    public function index()
    {
        $doctors = (new DoctorModel())->orderBy('name')->findAll();
        return view('reception/doctors/index', compact('doctors'));
    }

    public function view($id)
    {
        $doctor = (new DoctorModel())->find($id);
        if (!$doctor) return redirect()->to('/reception/doctors')->with('error','Not found');

        $today = date('Y-m-d');
        $queue = (new TokenModel())
            ->select('tokens.*, patients.name as patient_name')
            ->join('patients','patients.id = tokens.patient_id')
            ->where('doctor_id',$id)
            ->where('visit_date',$today)
            ->orderBy('token_no','ASC')
            ->findAll();

        return view('reception/doctors/view', compact('doctor','queue','today'));
    }
}
