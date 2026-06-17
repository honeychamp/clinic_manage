<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\TokenModel;
use App\Models\PatientModel;
use App\Models\DoctorModel;

class TokensController extends BaseController
{
    public function index()
    {
        $today = date('Y-m-d');
        $tokens = (new TokenModel())
            ->select('tokens.*, patients.name as patient_name, doctors.name as doctor_name')
            ->join('patients','patients.id = tokens.patient_id')
            ->join('doctors','doctors.id = tokens.doctor_id')
            ->where('visit_date',$today)
            ->orderBy('token_no','ASC')
            ->findAll();

        return view('reception/tokens/index', compact('tokens','today'));
    }

    public function book()
    {
        $patients = (new PatientModel())->findAll();
        $doctors  = (new DoctorModel())->findAll();

        if ($this->request->getMethod()==='post') {
            $patientId = (int)$this->request->getPost('patient_id');
            $doctorId  = (int)$this->request->getPost('doctor_id');
            $visitDate = $this->request->getPost('visit_date') ?: date('Y-m-d');

            $tm = new TokenModel();
            $tokenNo = $tm->nextTokenNo($doctorId, $visitDate);

            $payload = [
                'token_no'   => $tokenNo,
                'patient_id' => $patientId,
                'doctor_id'  => $doctorId,
                'visit_date' => $visitDate,
                'status'     => 'waiting',
                'doctor_fee' => 300.00,
            ];
            if ($tm->insert($payload)) {
                return redirect()->to('/reception/tokens')->with('success', "Token #{$tokenNo} booked.");
            }
            return redirect()->back()->with('error','Failed to book token.');
        }

        return view('reception/tokens/book', compact('patients','doctors'));
    }

    public function cancel($id)
    {
        (new TokenModel())->update($id, ['status' => 'cancelled']);
        return redirect()->to('/reception/tokens')->with('success','Token cancelled.');
    }

    public function complete($id)
    {
        (new TokenModel())->update($id, ['status' => 'completed']);
        return redirect()->to('/reception/tokens')->with('success','Marked completed.');
    }
}
