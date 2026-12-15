<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        //
    }
    public function signin(){
    return view('signin');

}
public function signup(){
    return view('signup');

}


public function goToSignup(){
    return view('signup');

}

public function register(){
    $model = new UserModel();

    $rules = [
            'name'=>'required',
            'email'=>'required|valid_email|is_unique[employees.email]',
            'password'=>'required'
        ];
        if(!$this->validate($rules)){
            return view('signup',["error"=>$this->validator]);
        }

    $data = [
        'name'=>$this->request->getPost('name'),
        'email'=>$this->request->getPost('email'),
        'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),
    ];

        $model->save($data);
        return "data submitted!";
        return redirect()->to('signin');



    

}
public function login(){
    $model = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');
    $user = $model->where('email',$email)->first();
    if($user && password_verify($password,$user['password'])){
        session()->regenerate();
        session()->set('logged_in',true);
        return redirect()->to('/');
    }else{
        return redirect()->to('signin/')->with('error','wrong user');
    }

}

public function logout(){
    session()->set('logged_in',false);
    return redirect()->to('/');


}
}
