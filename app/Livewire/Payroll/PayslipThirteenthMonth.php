<?php

namespace App\Livewire\Payroll;

use App\Repository\PayrollPeriodRepository;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('custom-layout.app')]

class PayslipThirteenthMonth extends Component
{
    private $repo;

    public $period_label;
    public $period_id;
    public $data;

    public function boot(PayrollPeriodRepository $repo)
    {
        $this->repo = $repo;


    }

    public function render()
    {
        $this->period_label = $this->repo->get_posted_13monthmonth();
        
        return view('livewire.payroll.payslip-thirteenth-month',['e' => $this->data]);
    }

    public function updated($property)
    {
        if($property == 'period_id' && $this->period_id != ""){
           
            $values = explode('-',$this->period_id);

            /*
            0 - half
            1 - year
            */

            $data = $this->repo->get_posted_13monthmonth_period($values[0],$values[1]);
            $this->data = $data;
            return view('livewire.payroll.payslip-thirteenth-month',[
                'e' => $this->data,
            ]);
        }else{
            $this->data = null;
            
            return view('livewire.payroll.payslip-thirteenth-month',[
                'e' => $this->data,
            ]);
        }
    }
}
