<?php
/**
 * CONTROLLER: UpdateUserAccountController  |  Story: #8
 * BCE Layer : Control
 */
class UpdateUserAccountController
{
    public function updateUserAccount(string $id, string $name = '', string $email = '', string $password = '', string $role = ''): UserAdmin
    {
        return UserAdmin::update($id, $name, $email, $password, $role);
    }
}
