<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\User;
use PDOException;

class ProfileController extends Controller
{
    public function show(): void
    {
        $userId = $this->userId();
        $users  = new User();
        $user   = $users->find($userId);
        if ($user === null) {
            Auth::logout();
            $this->redirect('/login');
        }
        $this->view('profile/index', [
            'title'  => 'Your profile',
            'user'   => $user,
            'counts' => $users->counts($userId),
        ]);
    }

    public function update(): void
    {
        $userId = $this->userId();
        $users  = new User();

        $name  = $this->post('name');
        $email = strtolower($this->post('email'));

        $v = new Validator(['name' => $name, 'email' => $email]);
        $v->required('name', 'Name')->minLength('name', 2, 'Name')->maxLength('name', 100, 'Name')
          ->required('email', 'Email')->email('email')->maxLength('email', 150, 'Email');
        if (!$v->fails() && $users->emailTaken($email, $userId)) {
            $v->addError('email', 'Another account already uses this email.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v, ['name' => $name, 'email' => $email], '/profile');
        }

        try {
            $users->updateProfile($userId, $name, $email);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $v->addError('email', 'Another account already uses this email.');
                $this->backWithErrors($v, ['name' => $name, 'email' => $email], '/profile');
            }
            throw $e;
        }

        Auth::setName($name);
        Flash::add('success', 'Your profile was updated.');
        $this->redirect('/profile');
    }

    public function changePassword(): void
    {
        $userId = $this->userId();
        $users  = new User();
        $user   = $users->find($userId);
        if ($user === null) {
            Auth::logout();
            $this->redirect('/login');
        }

        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $new     = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
        $confirm = is_string($_POST['new_password_confirm'] ?? null) ? $_POST['new_password_confirm'] : '';

        $v = new Validator(['current_password' => $current, 'new_password' => $new, 'new_password_confirm' => $confirm]);
        $v->required('current_password', 'Current password')
          ->required('new_password', 'New password')->minLength('new_password', 8, 'New password')
          ->maxLength('new_password', 72, 'New password')
          ->required('new_password_confirm', 'Password confirmation')
          ->matches('new_password_confirm', 'new_password', 'The two passwords do not match.');

        if ($new !== '' && !preg_match('/[A-Za-z]/', $new)) {
            $v->addError('new_password', 'Password must include at least one letter.');
        }
        if ($new !== '' && !preg_match('/\d/', $new)) {
            $v->addError('new_password', 'Password must include at least one number.');
        }
        if ($current !== '' && !password_verify($current, $user['password_hash'])) {
            $v->addError('current_password', 'Your current password is not correct.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v, [], '/profile');
        }

        $users->updatePassword($userId, password_hash($new, PASSWORD_DEFAULT));
        session_regenerate_id(true);
        Flash::add('success', 'Your password was changed.');
        $this->redirect('/profile');
    }
}
