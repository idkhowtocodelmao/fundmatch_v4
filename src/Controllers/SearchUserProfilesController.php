<?php
/**
 * CONTROLLER: SearchUserProfilesController  |  Story: #5
 * BCE Layer : Control
 */
class SearchUserProfilesController
{
    public function searchUserProfiles(string $search = '', string $role = '', string $status = ''): array
    {
        return UserAdmin::search($search, $role, $status);
    }

    public function getSummary(): array
    {
        return UserAdmin::summary();
    }
}
