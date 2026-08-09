<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showRegister(): void
    {
        $this->view('auth/register');
    }

    public function register(): void
    {
        $name = $this->input('name');
        $email = $this->input('email');
        $password = $this->input('password');
        $confirm = $this->input('confirm_password');
        $errors = [];

        if (strlen($name) < 2) {
            $errors[] = "Name must be at least 2 characters.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email.";
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = "That email is already registered.";
        }
        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters.";
        }
        if ($password !== $confirm) {
            $errors[] = "Passwords do not match.";
        }

        if (!empty($errors)) {
            $this->view('auth/register', ['errors' => $errors, 'old' => compact('name', 'email')]);
            return;
        }

        $this->userModel->create($name, $email, $password);
        Session::flash('success', 'Account created. You can log in now.');
        $this->redirect('/login');
    }

    public function showLogin(): void
    {
        $this->view('auth/login');
    }

    public function login(): void
    {
        $email = $this->input('email');
        $password = $this->input('password');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', ['error' => 'Invalid email or password.', 'old' => compact('email')]);
            return;
        }

        // Rotate the session ID on every successful login (session fixation defense)
        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);

        Session::flash('success', "Welcome back, {$user['name']}!");
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Session::destroy();
        $this->redirect('/login');
    }
}