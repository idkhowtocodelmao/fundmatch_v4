<?php
/**
 * CONTROLLER: ViewUserAccountController  |  Story: #7
 * BCE Layer : Control
 */
class ViewUserAccountController
{
    public function viewUserAccount(string $id): UserAdmin
    {
        return UserAdmin::assertExists($id);
    }
}
