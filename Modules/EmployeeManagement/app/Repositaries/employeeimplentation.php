<?php
namespace Modules\EmployeeManagement\app\Repositaries;
use Modules\EmployeeManagement\app\Models\employee;
use Illuminate\Validation\ValidationException;




class employeeimplentation implements employeeinterface
{
    protected $employeeTable;

    //create a employee table
    public function __construct(employee $employee)
    {
        $this->employeeTable=$employee;
    }

    //get designation of count
    public function getDesignation(){
    $tableData = $this->employeeTable::select('designation')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('designation')        
        ->orderBy('designation', 'asc')
        ->get();

    return $tableData;
    }
    //get data to view
    public function viewData()
    {

        $tableData= $this->employeeTable::select('id','empid','name','email','phone','designation','monthly_salary_package','monthly_tax_value', 'yearly_increasing_bonus',
    'monthly_net_salary','yearly_net_salary',)->get();
       
        return $tableData;
        
    }

    //Delete data
    public function deleteData($id)
    {
        $employee = $this->employeeTable::find($id);
    if (!$employee) {
        return 'Employee not found';
        
    }

    $employee->delete();
     return 'Successfully Deleted';

    }

    //add data to employee table
    public function addFormData($data)
    {
         // set the value of employee tax
        $empTax=0;
        $empBonus=0;
        $monthlyNetSalary=0;
        $yearNetSalary=0;
         if($data['monthly_salary_package']>=150000)
        {
            $empTax=150000*0.05;
        }
        else if($data['monthly_salary_package'] <150000 && $data['monthly_salary_package'] >=100000 )
        {
             $empTax=150000*0.03;
        }
        else if($data['monthly_salary_package'] <100000 )
        {
            $empTax=0 ;
        }

          // set the value of employee bonus
         if($data['designation']=='Manager')
        {
            $empBonus=$data['monthly_salary_package']*0.05;
        }
        else if($data['designation']=='Senior' )
        {
             $empBonus=$data['monthly_salary_package']*0.03;
        }
        else if($data['designation']=='Associate' )
        {
            $empBonus=$data['monthly_salary_package']*0.01;
        }
        else if($data['designation']=='Intern' )
        {
            $empBonus=0;
        }
        //set the monthly net salary
        $monthlyNetSalary=$data['monthly_salary_package']- $empTax;
        
        //set the Yearly net salary
        $yearNetSalary= $monthlyNetSalary+$empBonus;
        //pass the data
       $this->employeeTable->empid=$data['empid'];
       $this->employeeTable->name=$data['name'];
       $this->employeeTable->email=$data['email'];
       $this->employeeTable->phone=$data['phone'];
       $this->employeeTable->designation=$data['designation'];
       $this->employeeTable->monthly_salary_package=$data['monthly_salary_package'];
       $this->employeeTable->monthly_tax_value=$empTax;
       $this->employeeTable->yearly_increasing_bonus=$empBonus;
       $this->employeeTable->monthly_net_salary=$monthlyNetSalary;
       $this->employeeTable->yearly_net_salary=$yearNetSalary;
       
        $this->employeeTable->save();

        return  $this->employeeTable;    
    }
    //update the employee table (phone and salary)
    public function updateFormData($data)
    {
        $empTax=0;
        $empBonus=0;
        $monthlyNetSalary=0;
        $yearNetSalary=0;
        $employee=$this->employeeTable::where('empid',$data['empid'])->first();
       //set the tax to employee
        if($data['monthly_salary_package']>=150000)
        {
            $empTax=150000*0.05;
        }
        else if($data['monthly_salary_package'] <150000 && $data['monthly_salary_package'] >=100000 )
        {
             $empTax=150000*0.03;
        }
        else if($data['monthly_salary_package'] <100000 )
        {
            $empTax=0 ;
        }

          // set the value of employee bonus
         if($data['designation']=='Manager')
        {
            $empBonus=$data['monthly_salary_package']*0.05;
        }
        else if($data['designation']=='Senior' )
        {
             $empBonus=$data['monthly_salary_package']*0.03;
        }
        else if($data['designation']=='Associate' )
        {
            $empBonus=$data['monthly_salary_package']*0.01;
        }
        else if($data['designation']=='Intern' )
        {
            $empBonus=0;
        }
        //set the monthly net salary
        $monthlyNetSalary=$data['monthly_salary_package']- $empTax;
        
        //set the Yearly net salary
        $yearNetSalary= $monthlyNetSalary+$empBonus;
       //update table
       $employee['phone']=$data['phone'];
       $employee['monthly_salary_package']=$data['monthly_salary_package'];
       $employee['monthly_tax_value']=$empTax;
       $employee['yearly_increasing_bonus']=$empBonus;
       $employee['monthly_net_salary']=$monthlyNetSalary;
       $employee['yearly_net_salary']=$yearNetSalary;
       
       $employee->save();
       return 'Updated Successfully';
    }

    //find data using phone no
    public function findData($data)
    {
        $tableData= $this->employeeTable::where('phone',$data['phone'])->select('id','empid','name','email','phone','designation','monthly_salary_package','monthly_tax_value', 'yearly_increasing_bonus',
    'monthly_net_salary','yearly_net_salary')->first();

       return $tableData;   
    }

}