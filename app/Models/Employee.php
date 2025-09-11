<?php
//
//namespace App\Models;
//
//use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
//
//class Employee extends Model
//{
//    protected $fillable = [
//        'matricule', 'nom', 'prenom', 'email', 'telephone',
//        'date_naissance', 'date_arrivee', 'date_depart',
//        'salaire_base', 'statut'
//    ];
//
//    public function contracts()
//    {
//        return $this->hasMany(Contract::class);
//    }
//
//    public function salaryAdvances()
//    {
//        return $this->hasMany(SalaryAdvance::class);
//    }
//
//    public function payrolls()
//    {
//        return $this->hasMany(Payroll::class);
//    }
//
//    public function leaves()
//    {
//        return $this->hasMany(Leave::class);
//    }
//}
