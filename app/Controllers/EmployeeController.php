<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;

class EmployeeController extends BaseController
{
    public function index()
    {
        //
        // return view('signin');

        // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }

        $employeeModel = new EmployeeModel();

        $employee = $employeeModel->orderBy('id', 'DESC')
                                ->findAll();
        return view('home',['employees'=>$employee]);
    }

    public function display(){

         // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }

        $employeeModel = new EmployeeModel();

        $employee = $employeeModel->orderBy('id', 'DESC')
                                ->findAll();
        return view('home',['employees'=>$employee]);

    }



    public function addEmployee(){
         // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }

        return view('submission_form');
    }
    public function store(){

         // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }

        $employeeModel = new EmployeeModel();
        // $data = [
        //     'name'=>'nisith khawas',
        //     'email'=>'ns@gmail.com',
        //     'phone'=>'1234567899',
        //     'designation'=>'dev',
        //     'salary'=>'9000',
        //     'access_level'=>'EMPLOYEE',
        //     'status'=>'active'

        // ];
        $rules = [
            'name'=>'required',
            'email'=>'required|valid_email|is_unique[employees.email]',
            'phone'=>'required|min_length[10]',
            'designation'=>'required',
            'salary'=>'required|numeric',
            'access_level'=>'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'=>'required|in_list[active,inactive]',
        ];
        if(!$this->validate($rules)){
            return view('submission_form',["error"=>$this->validator]);

        }
        $data=[
            'name'=>$this->request->getPost('name'),
            'email'=>$this->request->getPost('email'),
            'phone'=>$this->request->getPost('phone'),
            'designation'=>$this->request->getPost('designation'),
            'salary'=>$this->request->getPost('salary'),
            'access_level'=>$this->request->getPost('access_level'),
            'status'=>$this->request->getPost('status'),

        ];
        
        $employeeModel->insert($data);
        return "data submitted !";
    }

    public function delete($id){

         // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }



        $employeeModel = new EmployeeModel();

        $employee = $employeeModel->find($id);
        if(!$employee){
            return redirect()->to(site_url('home'))
                            ->with('error','no employee found');
        }
        $employeeModel->delete($id);
        return "employee data deleted successfully!";
        return redirect()->to(site_url('home'))->with('success','employee data deleted successfully!');
    }
    
public function edit($id){

     // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('signin/');
        }

        
    $employeeModel = new EmployeeModel();

   
    $employee = $employeeModel->find($id);

    if (!$employee) {
        return redirect()->to(site_url('/'))
            ->with('error', 'Employee not found');
    }

    
    if ($this->request->getMethod() === 'POST') {

        $rules = [
            'name'         => 'required',
            'email'        => "required|valid_email|is_unique[employees.email,id,{$id}]",
            'phone'        => 'required|min_length[10]',
            'designation'  => 'required',
            'salary'       => 'required|numeric',
            'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'       => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return view('edit_form', [
                'employee'   => array_merge($employee, $this->request->getPost()),
                'validation' => $this->validator
            ]);
        }

        
        $data = [
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'designation'  => $this->request->getPost('designation'),
            'salary'       => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status'       => $this->request->getPost('status'),
        ];

       
        if ($employeeModel->update($id, $data)) {

            return redirect()->to(site_url('/'))
                ->with('success', 'Employee updated successfully!');
        }

        
        return redirect()->back()
            ->withInput()
            ->with('error', 'Unable to update employee!');
    }

    return view('edit_form', [
        'employee' => $employee
    ]);
}



}       
