<?php
/**
 * CONTROLLER: SearchUserAccountsController  |  Story: #10
 * BCE Layer : Control
 */
class SearchUserAccountsController
{
    public function searchUserAccounts(string $search = '', string $role = '', string $status = ''): array
    {
        return UserAdmin::search($search, $role, $status);
    }

    public function getSummary(): array
    {
        return UserAdmin::summary();
    }
}
