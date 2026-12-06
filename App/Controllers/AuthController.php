<?php

namespace App\Controllers;

use App\Configuration;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\DB\Connection;
use PDOException;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the home page.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $username = $request->value('username');
            $password = $request->value('password');

            if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '') {
                $message = 'Zadajte prihlasovacie meno a heslo.';
            } elseif ($this->app->getAuthenticator()->login(trim($username), $password)) {
                return $this->redirect($this->url('home.index'));
            } else {
                $message = 'Nesprávne prihlasovacie meno alebo heslo.';
            }
        }

        return $this->html(compact('message'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $nameValue = $request->value('name');
            $usernameValue = $request->value('username');
            $emailValue = $request->value('email');
            $passwordValue = $request->value('password');
            $passwordConfirmValue = $request->value('passwordConfirm');
            $validInputTypes = is_string($nameValue)
                && is_string($usernameValue)
                && is_string($emailValue)
                && is_string($passwordValue)
                && is_string($passwordConfirmValue);

            $name = is_string($nameValue) ? trim($nameValue) : '';
            $username = is_string($usernameValue) ? trim($usernameValue) : '';
            $email = is_string($emailValue) ? trim($emailValue) : '';
            $password = is_string($passwordValue) ? $passwordValue : '';
            $passwordConfirm = is_string($passwordConfirmValue) ? $passwordConfirmValue : '';

            if (!$validInputTypes) {
                $message = 'Skontrolujte zadané údaje.';
            } elseif ($name === '' || $username === '' || $email === '' || $password === '') {
                $message = 'Vyplňte všetky polia.';
            } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
                $message = 'Prihlasovacie meno musí mať 3-50 znakov a môže obsahovať iba písmená, číslice, '
                    . 'bodku, pomlčku alebo podčiarkovník.';
            } elseif (mb_strlen($name) > 100 || strlen($email) > 255) {
                $message = 'Meno môže mať najviac 100 znakov a e-mail najviac 255 znakov.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = 'Zadajte platnú e-mailovú adresu.';
            } elseif (strlen($password) < 8) {
                $message = 'Heslo musí mať najmenej 8 znakov.';
            } elseif ($password !== $passwordConfirm) {
                $message = 'Heslá sa nezhodujú.';
            } else {
                $connection = Connection::getInstance();
                $stmt = $connection->prepare(
                    'SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1'
                );
                $stmt->execute([$username, $email]);
                if ($stmt->fetch() !== false) {
                    $message = 'Používateľské meno alebo e-mail už existuje.';
                } else {
                    try {
                        $stmt = $connection->prepare(
                            'INSERT INTO users (name, username, email, password_hash, `role`)
                             VALUES (?, ?, ?, ?, ?)'
                        );
                        $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
                        $this->app->getAuthenticator()->login($username, $password);
                        return $this->redirect($this->url('home.index'));
                    } catch (PDOException $exception) {
                        if ((int)($exception->errorInfo[1] ?? 0) !== 1062) {
                            throw $exception;
                        }
                        $message = 'Používateľské meno alebo e-mail už existuje.';
                    }
                }
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}
