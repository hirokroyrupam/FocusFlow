<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\User;
use PDOException;

class AuthController extends Controller
{
    
    
    private const DUMMY_HASH = '$2y$10$DPuooU4HDs/TUD2lw2UxbuHxZCHXZ.TzgxNiwQVXJIru6Rb6iwAx6';

    public function showSignup(): void
    {
        $this->guestOnly();
        $this->view('auth/signup', ['title' => 'Create your account']);
    }

    public function signup(): void
    {
        $this->guestOnly();
        $users = new User();

        $name     = $this->post('name');
        $email    = strtolower($this->post('email'));
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $confirm  = is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '';

        $v = new Validator(['name' => $name, 'email' => $email, 'password' => $password, 'password_confirm' => $confirm]);
        $v->required('name', 'Name')->minLength('name', 2, 'Name')->maxLength('name', 100, 'Name')
          ->required('email', 'Email')->email('email')->maxLength('email', 150, 'Email')
          ->required('password', 'Password')->minLength('password', 8, 'Password')
          ->maxLength('password', 72, 'Password')
          ->required('password_confirm', 'Password confirmation')
          ->matches('password_confirm', 'password', 'The two passwords do not match.');

        if ($password !== '' && !preg_match('/[A-Za-z]/', $password)) {
            $v->addError('password', 'Password must include at least one letter.');
        }
        if ($password !== '' && !preg_match('/\d/', $password)) {
            $v->addError('password', 'Password must include at least one number.');
        }
        if (!$v->fails() && $users->emailTaken($email)) {
            $v->addError('email', 'An account with this email already exists. Try logging in.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v, ['name' => $name, 'email' => $email], '/signup');
        }

        try {
            $id = $users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {   
                $v->addError('email', 'An account with this email already exists. Try logging in.');
                $this->backWithErrors($v, ['name' => $name, 'email' => $email], '/signup');
            }
            throw $e;
        }

        Auth::login(['id' => $id, 'name' => $name]);
        Flash::add('success', 'Welcome to FocusFlow, ' . $name . '! Start by adding your first course.');
        $this->redirect('/courses/create');
    }

    public function showLogin(): void
    {
        $this->guestOnly();
        $this->view('auth/login', ['title' => 'Log in']);
    }

    public function login(): void
    {
        $this->guestOnly();
        $users = new User();

        $email    = strtolower($this->post('email'));
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        $v = new Validator(['email' => $email, 'password' => $password]);
        $v->required('email', 'Email')->email('email')->required('password', 'Password');
        if ($v->fails()) {
            $this->backWithErrors($v, ['email' => $email], '/login');
        }

        $user = $users->findByEmail($email);

        
        if ($user !== null && !empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            $minutes = (int) ceil((strtotime($user['locked_until']) - time()) / 60);
            $v->addError('form', "Too many failed attempts. Try again in $minutes minute" . ($minutes === 1 ? '' : 's') . '.');
            $this->backWithErrors($v, ['email' => $email], '/login');
        }

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            if ($user !== null) {
                $users->registerFailedLogin((int) $user['id'], (int) config('max_login_attempts'), (int) config('lock_minutes'));
            } else {
                password_verify($password, self::DUMMY_HASH);
            }
            $v->addError('form', 'Email or password is incorrect.');
            $this->backWithErrors($v, ['email' => $email], '/login');
        }

        $users->clearFailedLogins((int) $user['id']);
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $users->updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        Auth::login($user);
        Flash::add('success', 'Welcome back, ' . $user['name'] . '.');
        $this->redirect('/dashboard');
    }

    public function google(): void
    {
        $this->guestOnly();
        $clientId = trim(\App\Core\Env::get('GOOGLE_CLIENT_ID'));
        $credential = is_string($_POST['credential'] ?? null) ? trim($_POST['credential']) : '';
        if ($clientId === '' || $credential === '' || !function_exists('curl_init')) {
            Flash::add('danger', 'Google login is not configured. Check the Google client ID and PHP cURL extension.');
            $this->redirect('/login');
        }

        $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($credential));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $claims = is_string($response) ? json_decode($response, true) : null;

        if ($status !== 200 || !is_array($claims)
            || !hash_equals($clientId, (string) ($claims['aud'] ?? ''))
            || !in_array((string) ($claims['iss'] ?? ''), ['accounts.google.com', 'https://accounts.google.com'], true)
            || ($claims['email_verified'] ?? '') !== 'true'
            || empty($claims['sub']) || empty($claims['email'])) {
            Flash::add('danger', 'Google sign-in could not be verified. Please try again.');
            $this->redirect('/login');
        }

        $email = strtolower((string) $claims['email']);
        $name = trim((string) ($claims['name'] ?? ''));
        if ($name === '') {
            $name = strstr($email, '@', true) ?: 'Google user';
        }
        $users = new User();
        $user = $users->findByEmail($email);
        if ($user === null) {
            try {
                $id = $users->createGoogleUser(mb_substr($name, 0, 100), $email);
                $user = ['id' => $id, 'name' => mb_substr($name, 0, 100)];
            } catch (PDOException $e) {
                $user = $users->findByEmail($email);
                if ($user === null) {
                    throw $e;
                }
            }
        }

        Auth::login($user);
        Flash::add('success', 'Signed in with Google. Welcome, ' . $user['name'] . '!');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Flash::add('success', 'You have been logged out.');
        $this->redirect('/login');
    }
}
