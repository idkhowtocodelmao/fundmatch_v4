<?php
/**
 * CONTROLLER: UpdateUserProfileController  |  Story: #3
 * BCE Layer : Control
 */
class UpdateUserProfileController
{
    public function updateUserProfile(string $id, string $name = '', string $email = '', string $password = ''): UserAdmin
    {
        return UserAdmin::update($id, $name, $email, $password);
    }
}
