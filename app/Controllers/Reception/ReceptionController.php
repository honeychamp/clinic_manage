<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\TokenModel;

class ReceptionController extends BaseController
{
    public function profile($id)
    {
        date_default_timezone_set('Asia/Karachi');

        $patientModel = new PatientModel();
        $doctorModel  = new DoctorModel();
        $tokenModel   = new TokenModel();

        // FETCH PATIENT
        $patient = $patientModel->find($id);
        if (!$patient) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Patient not found.");
        }

        // FETCH DOCTORS
        $doctors = $doctorModel->findAll();

        // LAST VISIT
        $lastVisits = [];
        foreach ($doctors as $d) {
            $lastToken = $tokenModel
                ->where('patient_id', $id)
                ->where('doctor_id', $d['id'])
                ->orderBy('visit_date', 'DESC')
                ->first();

            $lastVisits[$d['id']] = $lastToken;
        }

        // BOOK TOKEN
        if ($this->request->getMethod() === 'POST') {

            $doctor_id  = $this->request->getPost('doctor_id');
            $visit_date = $this->request->getPost('visit_date');

            // Find last token no
            $lastTokenRow = $tokenModel
                ->where('doctor_id', $doctor_id)
                ->where('visit_date', $visit_date)
                ->select('token_no')
                ->orderBy('token_no', 'DESC')
                ->first();

            $token_no = ($lastTokenRow) ? $lastTokenRow['token_no'] + 1 : 1;

            // Insert token and return ID
            $tokenModel->insert([
                'patient_id'  => $id,
                'doctor_id'   => $doctor_id,
                'token_no'    => $token_no,
                'visit_date'  => $visit_date,
                'token_time'  => date("h:i A"),
                'status'      => 'waiting',
                'doctor_fee'  => 300,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            $token_id = $tokenModel->getInsertID();

            // return redirect()->to('/reception/tokens/' . $token_id);
            return redirect()->to(base_url('reception/tokens/'.$token_id));

        }

        // ❗❗ YOU MISSED THIS — THAT'S WHY PAGE WAS BLANK ❗❗
        return view('reception/patients/patientprofile', [
            'patient'    => $patient,
            'doctors'    => $doctors,
            'lastVisits' => $lastVisits
        ]);
    }

    public function token($token_id)
    {
        $tokenModel   = new TokenModel();
        $patientModel = new PatientModel();
        $doctorModel  = new DoctorModel();

        $token = $tokenModel->find($token_id);

        if (!$token) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Token not found.");
        }

        $patient = $patientModel->find($token['patient_id']);
        $doctor  = $doctorModel->find($token['doctor_id']);

        return view('reception/tokens/details', [
            'token'   => $token,
            'patient' => $patient,
            'doctor'  => $doctor
        ]);
    }
}
