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
            'name'=>[
                'rules'  => 'required|alpha|min_length[3]|max_length[50]',
            'errors' => [
                'required'    => 'Name is required.',
                'alpha_space' => 'Name can only contain letters and spaces.',
            ],],
            'email'=>[
                'rules'  => 'required|valid_email|regex_match[/^[a-zA-Z0-9.]+@gmail\.com$/]|is_unique[users.email]',
            'errors' => [
                'required'    => 'Email is required.',
                'regex_match' => 'Email must only contain letters, numbers, or dots, and end with @gmail.com.',
                'is_unique'   => 'This email is already registered.',
            ],],
            'phone'=>[
                'rules'  =>'required|numeric|min_length[10]|max_length[10]',
                'errors' =>[
                    'required'    => 'Email is required.',
                ],
            ],
            'designation'=>[
                'rules'  => 'required|in_list[tester,developer,lead]',
                'errors' => [
                    'required' => 'Please select a designation.',
                    'in_list'  => 'Invalid designation selected.',
            ],
            ],
            'salary'=>[
                'rules'  => 'required|numeric|min_length[4]|max_length[10]',
                'errors' => [
                    'required' => 'Please enter salary with minimum 4 digit and maximum 10.',
                    
            ],

            ],
            'access_level'=>[
                'rules'  => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
                'errors' => [
                    'required' => 'Please select a role.',
                    'in_list'  => 'Invalid role selected.',
            ],],
            'status'=>[
                'rules'  => 'required|in_list[active,inactive]',
                'errors' => [
                    'required' => 'Please select a status.',
                    'in_list'  => 'Invalid status selected.',
            ],

            ],
        ];
        if (!$this->validate($rules)) {
            return view('submission_form', [
                'validation' => $this->validator
            ]);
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
        return redirect()->to('/')->with('success','new employee added successfully !');
        // return "data submitted !";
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
        // return "employee data deleted successfully!";
        return redirect()->to(site_url('/'))->with('success','employee data deleted successfully!');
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
            'name'=>[
                'rules'  => 'required|alpha_space|min_length[3]|max_length[50]',
            'errors' => [
                'required'    => 'Name is required.',
                'alpha_space' => 'Name can only contain letters and spaces.',
            ],],
            'email'=>[
                'rules'  => 'required|valid_email|regex_match[/^[a-zA-Z0-9.]+@gmail\.com$/]|is_unique[users.email,id,{$id}]',
            'errors' => [
                'required'    => 'Email is required.',
                'regex_match' => 'Email must only contain letters, numbers, or dots, and end with @gmail.com.',
                'is_unique'   => 'This email is already registered.',
            ],],
            'phone'=>[
                'rules'  =>'required|numeric|min_length[10]|max_length[10]',
                'errors' =>[
                    'required'    => 'Email is required.',
                ],
            ],
            'designation'=>[
                'rules'  => 'required|in_list[tester,developer,lead]',
                'errors' => [
                    'required' => 'Please select a role.',
                    'in_list'  => 'Invalid role selected.',
            ],
            ],
            'salary'=>[
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Please enter salary.',
                    
            ],

            ],
            'access_level'=>[
                'rules'  => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
                'errors' => [
                    'required' => 'Please select a role.',
                    'in_list'  => 'Invalid role selected.',
            ],],
            'status'=>[
                'rules'  => 'required|in_list[active,inactive]',
                'errors' => [
                    'required' => 'Please select a status.',
                    'in_list'  => 'Invalid status selected.',
            ],

            ],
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
