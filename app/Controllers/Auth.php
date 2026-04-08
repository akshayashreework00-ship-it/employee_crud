<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class Auth extends BaseController
{

    public function login()
    {
        return view('login');
    }

    public function checkLogin()
    {

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Prevent empty submit
        if(empty($username) || empty($password)){
            return redirect()->back()->with('error','Username and Password required');
        }

        // ADMIN LOGIN
        if($username == "Akshaya_admin"){

            if($password == "qwerty12345"){

                session()->set([
                    'username' => $username,
                    'role' => 'admin',
                    'logged_in' => true
                ]);

                return redirect()->to('/employee');

            }else{

                return redirect()->back()->with('error','Invalid Admin Password');
            }

        }

        // MEMBER LOGIN
        $model = new EmployeeModel();

        $member = $model->where('user_name',$username)->first();

        // username not found
        if(!$member){
            return redirect()->back()->with('error','Invalid Username');
        }

        // password check
        if($password != "1234"){
            return redirect()->back()->with('error','Password is 1234');
        }

        // login success
        session()->set([
            'username' => $username,
            'role' => 'member',
            'logged_in' => true
        ]);

        return redirect()->to('/employee');

    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

}