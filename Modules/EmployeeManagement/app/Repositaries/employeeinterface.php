<?php

namespace Modules\EmployeeManagement\app\Repositaries;

interface employeeinterface
{
    //get data to view
    public function viewData();

    //Delete data
    public function deleteData($id);

    //add data to employee table
    public function addFormData($data);
    //update the employee table
    public function updateFormData($data);

    //find data using phone no
    public function findData($data);

    //get designation of count
    public function getDesignation();
    

}
