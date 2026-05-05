<?php
/**
 * CONTROLLER: CreateUserAccountController  |  Story: #6
 * BCE Layer : Control
 */
class CreateUserAccountController
{
    public function createUserAccount(string $name, string $email, string $password, string $role): UserAdmin
    {
        return UserAdmin::create($name, $email, $password, $role);
    }
}
