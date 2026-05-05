<?php
/**
 * CONTROLLER: CreateUserProfileController  |  Story: #1
 * BCE Layer : Control
 */
class CreateUserProfileController
{
    public function createUserProfile(string $name, string $email, string $password, string $role): UserAdmin
    {
        return UserAdmin::create($name, $email, $password, $role);
    }
}
