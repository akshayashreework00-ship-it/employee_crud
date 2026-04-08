<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class Employee extends BaseController
{
    public function __construct()
    {
        if(!session()->get('logged_in'))
        {
            header("Location: ".base_url('login'));
            exit();
        }
    }

    public function index()
    {
        $model = new EmployeeModel();
        $data['employees'] = $model->findAll();
        return view('employee/index', $data);
    }


    public function store()
    {
        $model = new EmployeeModel();

        $first = strtolower($this->request->getPost('first_name'));
        $last  = strtolower($this->request->getPost('last_name'));

        // Generate username
        $user_name = $first.$last.rand(100,999);

        // Check duplicate username
        while($model->where('user_name',$user_name)->first()){
            $user_name = $first.$last.rand(100,999);
        }

        $data = [

            'user_name'    => $user_name,
            'first_name'   => $this->request->getPost('first_name'),
            'last_name'    => $this->request->getPost('last_name'),
            'age'          => $this->request->getPost('age'),
            'email_id'     => $this->request->getPost('email_id'),
            'desigination' => $this->request->getPost('desigination'),
            'contact_no'   => $this->request->getPost('contact_no'),
            'city'         => $this->request->getPost('city'),
            ];

        $model->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Employee added successfully!',
            'data' => $data,
            'employee_id' => $model->getInsertID()
        ]);
    }

    public function delete($id)
    {
        $model = new EmployeeModel();
        $model->delete($id);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Employee deleted successfully!'
        ]);
    }
    
    public function update($id)
    {
        $model = new \App\Models\EmployeeModel();

        $data = [
            'first_name'   => $this->request->getPost('first_name'),
            'last_name'    => $this->request->getPost('last_name'),
            'age'          => $this->request->getPost('age'),
            'email_id'     => $this->request->getPost('email_id'),
            'desigination' => $this->request->getPost('desigination'),
            'contact_no'   => $this->request->getPost('contact_no'),
            'city'         => $this->request->getPost('city')
        ];

        $model->update($id,$data);

        return $this->response->setJSON([
            "status" => "success"
        ]);

        
    }

}