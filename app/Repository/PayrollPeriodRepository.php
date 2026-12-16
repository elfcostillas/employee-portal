<?php

namespace App\Repository;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use App\Models\Me;

class PayrollPeriodRepository
{
    //

    public function mainQuery(){
        return DB::connection('hris')->table("payroll_period");
    }

    public function get_payroll_period()
    {
        return $this->mainQuery()
                ->where('date_from','>=','2025-01-01')
                ->select(DB::raw("id,CONCAT(DATE_FORMAT(date_from,'%m/%d/%Y'),' - ',DATE_FORMAT(date_to,'%m/%d/%Y')) AS period_label"))
                ->orderBy('id','desc')
                ->get();
    }

    public function get_current_period()
    {
       $result = $this->mainQuery()
                // ->whereBetweenColumns(now()->format('Y-m-d'),['date_from','date_to'])
                ->whereRaw("now() between date_from and date_to")
                ->first();
        return $result;
    }

    public function get_last_posted()
    {
        $me = new Me();

        if($me->att->emp_level < 5){
            $result = DB::connection('hris')->table('posting_info')
                        ->where('trans_type','=','confi')
                        ->select('period_id')
                        ->orderBy('period_id','desc')
                        ->first();
        }else{

            $result = DB::connection('hris')->table('posting_info')
                    ->where('trans_type','=','non-confi')
                    ->select('period_id')
                    ->orderBy('period_id','desc')
                    ->first();
        }

        return $result;
    }

    public function get_payroll_viewableperiod()
    {

        $last_posted = $this->get_last_posted();

        // dd($last_posted,Auth::user()->biometric_id);
        return $this->mainQuery()
                ->where('date_from','>=','2025-01-01')
                ->where('id','<=',$last_posted->period_id)
                ->select(DB::raw("id,CONCAT(DATE_FORMAT(date_from,'%m/%d/%Y'),' - ',DATE_FORMAT(date_to,'%m/%d/%Y')) AS period_label"))
                ->orderBy('id','desc')
                ->get();
    }

    public function get_payroll_posted_viewableperiod()
    {

        $last_posted = $this->get_last_posted();

        // dd($last_posted,Auth::user()->biometric_id);
        $periods = DB::connection('hris')
            ->table('payrollregister_posted_s')
            ->select('period_id')
            ->where('biometric_id',Auth::user()->biometric_id);

        return $this->mainQuery()
                ->where('date_from','>=','2025-01-01')
                ->where('id','<=',$last_posted->period_id)
                ->whereIn('id',$periods->pluck('period_id'))
                ->select(DB::raw("id,CONCAT(DATE_FORMAT(date_from,'%m/%d/%Y'),' - ',DATE_FORMAT(date_to,'%m/%d/%Y')) AS period_label"))
                ->orderBy('id','desc')
                ->get();
    }

    public function get_posted_13monthmonth()
    {
        $result = DB::connection('hris')
                ->table('thirteenth_month')
                ->where('biometric_id',Auth::user()->biometric_id)
                ->where('stat','POSTED')
                ->select(DB::raw("concat(IF(semi_annual =1 ,'December - April', 'May - November'),' ',pyear) as label,concat(semi_annual,'-',pyear) as label_value,semi_annual,pyear"))
                ->get();

        return $result;
    }

    public function get_posted_13monthmonth_period($semi_annual,$pyear)
    {
        $result = DB::connection('hris')
                ->table('thirteenth_month')
                ->join('employees','employees.biometric_id','=','thirteenth_month.biometric_id')
                ->where('thirteenth_month.biometric_id',Auth::user()->biometric_id)
                ->where('stat','POSTED')
                ->where('semi_annual',$semi_annual)
                ->where('pyear',$pyear)
                ->select(DB::raw("
                    concat(IF(semi_annual =1 ,'December - April', 'May - November'),' ',pyear) as label,concat(semi_annual,'-',pyear) as label_value,semi_annual,pyear,
                    concat(ifnull(employees.lastname,''),', ',IFNULL(employees.firstname,''),' ',IFNULL(employees.middlename,''),' ',IFNULL(employees.suffixname,'')) as emp_name,
                    gross_pay,net_pay
                "))
                ->first();

        return $result;
    }

}
