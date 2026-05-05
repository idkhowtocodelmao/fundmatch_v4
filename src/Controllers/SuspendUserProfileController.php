<?php
/**
 * CONTROLLER: SuspendUserProfileController  |  Story: #4
 * BCE Layer : Control
 */
class SuspendUserProfileController
{
    public function suspendUserProfile(string $id): UserAdmin
    {
        return UserAdmin::suspend($id);
    }
}
