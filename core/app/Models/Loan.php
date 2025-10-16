<?php

namespace App\Models;

use App\Entities\AccountingAccount;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory,BelongsToTenant;

    protected $casts=[
        'periodic_fees'=>'json',
    ];

    public function member() {
        return $this->hasOne(Member::class, 'id', 'member_id');
    }

    public function staff() {
        return $this->hasOne(StaffMember::class, 'id', 'staff_id');
    }

    public function group() {
        return $this->hasOne(Group::class, 'id', 'group_id');
    }

    public function loanproduct() {
        return $this->hasOne(LoanProduct::class, 'id', 'loanproduct_id');
    }
    public function loanfees()
    {
        return $this->belongsToMany(Fee::class, 'fees_id');
    }
    // Custom method to get the related fees
    public function getRelatedFees()
    {
        $feeIds = explode(',', $this->fees_id);
        return Fee::whereIn('id', $feeIds)->get(); 
    }
    
    public function officers(){
        return $this->hasMany(LoanOfficer::class,'loan_id');
    }
    public function account(){
        return $this->hasOne(AccountingAccount::class,'name','loan_no');
    }
}