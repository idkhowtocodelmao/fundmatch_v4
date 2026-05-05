<?php
/**
 * CONTROLLER: ViewCategoryController  |  Story: #34
 * BCE Layer : Control
 */
class ViewCategoryController
{
    public function viewCategory(string $id): array
    {
        return PlatformManagement::assertCategoryExists($id);
    }
}
