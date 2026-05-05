<?php
/**
 * CONTROLLER: SuspendUserAccountController  |  Story: #9
 * BCE Layer : Control
 */
class SuspendUserAccountController
{
    public function suspendUserAccount(string $id): UserAdmin
    {
        return UserAdmin::suspend($id);
    }
}
