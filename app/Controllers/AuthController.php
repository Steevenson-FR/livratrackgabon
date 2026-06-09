<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Client;
use App\Models\Livreur;
use App\Models\User;

class AuthController extends Controller
{
    public function home(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::dashboardPath(Auth::user()['role']));
        }

        $this->render('auth/home', ['title' => 'Accueil'], 'layouts/auth');
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::dashboardPath(Auth::user()['role']));
        }

        $this->render('auth/login', ['title' => 'Connexion'], 'layouts/auth');
    }

    public function registerClient(): void
    {
        $this->render('auth/register-client', ['title' => 'Compte client'], 'layouts/auth');
    }

    public function storeClientAccount(): void
    {
        $data = $this->required(['nom', 'telephone', 'adresse', 'username', 'password']);
        if ($data === null) {
            $this->redirect('/register/client');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/register/client');
        }

        try {
            (new Client())->create($data);
        } catch (\Throwable $exception) {
            flash('error', 'Ce nom utilisateur est deja utilise.');
            $this->redirect('/register/client');
        }

        flash('success', 'Compte client cree. Vous pouvez vous connecter.');
        $this->redirect('/login');
    }

    public function registerLivreur(): void
    {
        $this->render('auth/register-livreur', ['title' => 'Compte livreur'], 'layouts/auth');
    }

    public function storeLivreurAccount(): void
    {
        $data = $this->required(['nom', 'telephone', 'zone', 'username', 'password']);
        if ($data === null) {
            $this->redirect('/register/livreur');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/register/livreur');
        }

        try {
            (new Livreur())->create($data);
        } catch (\Throwable $exception) {
            flash('error', 'Ce nom utilisateur est deja utilise.');
            $this->redirect('/register/livreur');
        }

        flash('success', 'Compte livreur cree. Vous pouvez vous connecter.');
        $this->redirect('/login');
    }

    public function authenticate(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            flash('error', 'Veuillez renseigner le nom utilisateur et le mot de passe.');
            $this->redirect('/login');
        }

        if (!Auth::attempt($username, $password)) {
            flash('error', 'Identifiants incorrects ou compte inactif.');
            $this->redirect('/login');
        }

        $this->redirect(Auth::dashboardPath(Auth::user()['role']));
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Vous etes deconnecte.');
        $this->redirect('/login');
    }

    public function forgotPassword(): void
    {
        $this->render('auth/forgot-password', ['title' => 'Mot de passe oublié'], 'layouts/auth');
    }

    public function sendResetLink(): void
    {
        $email = trim($_POST['email'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Adresse email invalide.');
            $this->redirect('/forgot-password');
        }

        $user = (new User())->findByEmail($email);

        // On répond toujours "succès" pour ne pas divulguer si l'email existe
        if ($user) {
            $token    = (new User())->createResetToken($email);
            $resetUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http')
                      . '://' . $_SERVER['HTTP_HOST']
                      . url('/reset-password?token=' . $token);
            Mailer::resetPassword($email, $resetUrl);
        }

        flash('success', 'Si cet email existe, un lien de réinitialisation a été envoyé. Vérifiez aussi storage/mail.log en local.');
        $this->redirect('/forgot-password');
    }

    public function resetPasswordForm(): void
    {
        $token = trim($_GET['token'] ?? '');
        $reset = (new User())->findValidResetToken($token);

        if (!$reset) {
            flash('error', 'Lien invalide ou expiré.');
            $this->redirect('/forgot-password');
        }

        $this->render('auth/reset-password', [
            'title' => 'Nouveau mot de passe',
            'token' => $token,
        ], 'layouts/auth');
    }

    public function resetPassword(): void
    {
        $token    = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        $reset = (new User())->findValidResetToken($token);

        if (!$reset) {
            flash('error', 'Lien invalide ou expiré.');
            $this->redirect('/forgot-password');
        }

        if (strlen($password) < 4 || !preg_match('/[A-Z]/', $password)) {
            flash('error', 'Le mot de passe doit avoir au moins 4 caractères et une majuscule.');
            $this->redirect('/reset-password?token=' . $token);
        }

        if ($password !== $confirm) {
            flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect('/reset-password?token=' . $token);
        }

        $user = (new User())->findByEmail($reset['email']);
        if ($user) {
            (new User())->updatePassword((int) $user['id'], $password);
            (new User())->deleteResetToken($token);
        }

        flash('success', 'Mot de passe réinitialisé. Vous pouvez vous connecter.');
        $this->redirect('/login');
    }

    private function required(array $fields): ?array
    {
        $data = [];

        foreach ($fields as $field) {
            $value = trim($_POST[$field] ?? '');
            if ($value === '') {
                flash('error', 'Tous les champs obligatoires doivent etre remplis.');
                return null;
            }
            $data[$field] = $value;
        }

        return $data;
    }

    private function validPhone(string $phone): bool
    {
        return (bool) preg_match('/^[0-9 +().-]{6,30}$/', $phone);
    }
}
