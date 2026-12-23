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
    public function signin()
    {
        return view('signin');
    }
    public function signup()
    {
        return view('signup');
    }


    public function goToSignup()
    {
        return view('signup');
    }

    public function goToSignIn()
    {
        return view('signin');
    }

    public function register()
    {
        $model = new UserModel();

        $rules = [
            'name' => [
                'rules'  => 'required|alpha_space|min_length[3]|max_length[50]',
                'errors' => [
                    'required'    => 'Name is required.',
                    'alpha_space' => 'Name can only contain letters and spaces.',
                ],
            ],

            'email' => [
                'rules'  => 'required|valid_email|regex_match[/^[a-zA-Z0-9.]+@gmail\.com$/]|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email is required.',
                    'regex_match' => 'Email must only contain letters, numbers, or dots, and end with @gmail.com.',
                    'is_unique'   => 'This email is already registered.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required'    => 'Password is required.',
                    'min_length'  => 'Password must be at least 8 characters long.',
                    'regex_match' => 'Password must include uppercase, lowercase, a number, and a special character.',
                ],
            ],
        ];
        if (!$this->validate($rules)) {
            return view('signup', ["error" => $this->validator]);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $model->save($data);
        // return "data submitted!";
        return redirect()->to('signup')->with('success','registration done successfull !!');
    }
    public function login()
    {
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user = $model->where('email', $email)->first();
        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate();
            session()->set('logged_in', true);
            return redirect()->to('/');
        } else {
            return redirect()->to('signin/')->with('error', 'wrong user');
        }
    }

    public function logout()
    {
        session()->set('logged_in', false);
        return redirect()->to('/');
    }
}
