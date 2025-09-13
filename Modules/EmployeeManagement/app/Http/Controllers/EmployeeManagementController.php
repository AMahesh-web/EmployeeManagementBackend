<?php

namespace Modules\EmployeeManagement\app\Http\Controllers;


use Exception;
use App\Http\Controllers\Controller;
use Modules\EmployeeManagement\app\Repositaries\employeeinterface;
use Modules\EmployeeManagement\app\Http\Requests\addFormRequest;
use Modules\EmployeeManagement\app\Http\Requests\updateFormRequest;


use Illuminate\Http\Request;

class EmployeeManagementController extends Controller

{
     protected $interface;

    public function __construct(employeeinterface $employeeInterface)
    {
        $this->interface= $employeeInterface;
    }
    /**
     * Display a listing of the resource.
     */
    public function viewData()
    {
         try{
         $getAllDetails=$this->interface->viewData();
         return response()->json(['data' => $getAllDetails],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    
    //  Remove the specified resource from storage.
     
    public function deleteData($id) {
        
         try{
         $detmsg=$this->interface->deleteData($id);
         return response()->json(['data' =>$detmsg],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * add data to emplyee table
     */
    public function addData(addFormRequest $data)
    {
        $validate=$data->validated();
        try{
         $response=$this->interface->addFormData($validate);
         return response()->json(['data' =>$response],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function edit(updateFormRequest $data )
    {
         $validate=$data->validated();
        try{
         $response=$this->interface->updateFormData($validate);
         return response()->json(['data' =>$response],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    //find data using phone no

    public function findData (Request $data)
    {
       $validate=$data->validate([
            'phone' => 'required|string'
        ]);

       try{
         $response=$this->interface->findData($validate);
         return response()->json(['data' =>$response],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['status' => false,
                'message' => 'Employee not found'
            ], 404);
        }
    }

    //get Count of Designation
     public function countOfDEsignation()
    {
         try{
         $getAllDetails=$this->interface->getDesignation();
         return response()->json(['data' => $getAllDetails],200);            

        }
        catch(Exception $e)
        {
        return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
