<?php
/**
 * CONTROLLER: ViewUserProfileController  |  Story: #2
 * BCE Layer : Control
 */
class ViewUserProfileController
{
    public function viewUserProfile(string $id): UserAdmin
    {
        return UserAdmin::assertExists($id);
    }
}
