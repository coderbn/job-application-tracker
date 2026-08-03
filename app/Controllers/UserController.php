<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        $this->requireAuth();

        $this->view('users/index', [
            'users' => $this->userModel->all(),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }

    public function showCreate(): void
    {
        $this->requireAuth();
        $this->view('users/create');
    }

    public function store(): void
    {
        $this->requireAuth();

        $name = $this->input('name');
        $email = $this->input('email');
        $password = $this->input('password');
        $role = $this->input('role', 'user');
        $errors = $this->validate($name, $email, $password);

        if (!empty($errors)) {
            $this->view('users/create', ['errors' => $errors, 'old' => compact('name', 'email', 'role')]);
            return;
        }

        $this->userModel->create($name, $email, $password, $role);
        Session::flash('success', 'User created successfully.');
        $this->redirect('/users');
    }

    public function showEdit(string $id): void
    {
        $this->requireAuth();

        $user = $this->userModel->find((int) $id);
        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/users');
        }

        $this->view('users/edit', ['user' => $user]);
    }

    public function update(string $id): void
    {
        $this->requireAuth();
        $id = (int) $id;

        $name = $this->input('name');
        $email = $this->input('email');
        $role = $this->input('role', 'user');
        $errors = $this->validate($name, $email, null);

        if (!empty($errors)) {
            $this->view('users/edit', ['user' => compact('id', 'name', 'email', 'role'), 'errors' => $errors]);
            return;
        }

        $this->userModel->update($id, $name, $email, $role);
        Session::flash('success', 'User updated successfully.');
        $this->redirect('/users');
    }

    public function destroy(string $id): void
    {
        $this->requireAuth();
        $id = (int) $id;

        if ($id === Session::get('user_id')) {
            Session::flash('error', 'You cannot delete your own account.');
            $this->redirect('/users');
        }

        $this->userModel->delete($id);
        Session::flash('success', 'User deleted.');
        $this->redirect('/users');
    }

    private function validate(string $name, string $email, ?string $password): array
    {
        $errors = [];

        if (strlen($name) < 2) {
            $errors[] = "Name must be at least 2 characters.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email.";
        }
        if ($password !== null && strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        return $errors;
    }
}