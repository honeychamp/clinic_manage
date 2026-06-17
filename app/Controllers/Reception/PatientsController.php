<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\TokenModel;

class PatientsController extends BaseController
{
    public function index()
    {
        $model = new PatientModel();
        $patients = $model->orderBy('created_at','DESC')->paginate(10);
        return view('reception/patients/index', [
            'patients' => $patients,
            'pager' => $model->pager
        ]);
    }

   public function create()
{
    if ($this->request->getMethod() === 'POST') {

        $data = [
            'name'       => $this->request->getPost('name'),
            'dob'        => $this->request->getPost('dob'),
            'gender'     => $this->request->getPost('gender'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => null
        ];

        $model = new PatientModel();

        // INSERT & GET ID
        $id = $model->insert($data);

        if ($id) {
            return redirect()
                ->to('/reception/patients/patientprofile/' . $id)
                ->with('success', 'Patient added.');
        }

        return redirect()->back()->with('error', 'Failed to add patient.');
    }

    return view('reception/patients/create');
}


    public function edit($id)
    {
        $model = new PatientModel();
        $patient = $model->find($id);
        if (!$patient) return redirect()->to('/reception/patients')->with('error','Not found');

        if ($this->request->getMethod()==='POST') {
$data = [
        'name'       => $this->request->getPost('name'),
        'dob'        => $this->request->getPost('dob'),
        'gender'     => $this->request->getPost('gender'),
        'phone'      => $this->request->getPost('phone'),
        'address'    => $this->request->getPost('address'),
        'updated_at' => date('Y-m-d H:i:s')
    ];            if ($model->update($id, $data)) {
                return redirect()->to('/reception/patients')->with('success','Updated.');
            }
            return redirect()->back()->with('error','Update failed.');
        }
        return view('reception/patients/edit', compact('patient'));
    }

    public function delete($id)
    {
        (new PatientModel())->delete($id);
        return redirect()->to('/reception/patients')->with('success','Deleted.');
    }

    public function view($id)
    {
        $patient = (new PatientModel())->find($id);
        if (!$patient) return redirect()->to('/reception/patients')->with('error','Not found');
        // patient token history
        $tokens = (new TokenModel())
            ->where('patient_id',$id)
            ->orderBy('visit_date','DESC')
            ->findAll();
        return view('reception/patients/view', compact('patient','tokens'));
    }
}
