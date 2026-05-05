<?php
/**
 * CONTROLLER: LoginController  |  Story: #11 #18 #29 #38
 * BCE Layer : Control
 * Delegates authentication to UserAdmin entity.
 */
class LoginController
{
    public function login(string $email, string $password): UserAdmin
    {
        return UserAdmin::login($email, $password);
    }
}
