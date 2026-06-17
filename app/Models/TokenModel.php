<?php
namespace App\Models;
use CodeIgniter\Model;

class TokenModel extends Model
{
    protected $table = 'tokens';
    protected $allowedFields = ['token_no','patient_id','doctor_id','visit_date','status','doctor_fee','created_at','updated_at'];
    protected $useTimestamps = true;

    public function nextTokenNo($doctorId, $visitDate)
    {
        $last = $this->where('doctor_id',$doctorId)->where('visit_date',$visitDate)->orderBy('token_no','DESC')->first();
        return $last ? ($last['token_no'] + 1) : 1;
    }
}
