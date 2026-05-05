<?php
/**
 * CONTROLLER: SearchCategoryController  |  Story: #37
 * BCE Layer : Control
 */
class SearchCategoryController
{
    public function searchCategories(string $search = '', string $status = ''): array
    {
        return PlatformManagement::searchCategories($search, $status);
    }
}
