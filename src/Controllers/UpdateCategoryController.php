<?php
/**
 * CONTROLLER: UpdateCategoryController  |  Story: #35
 * BCE Layer : Control
 */
class UpdateCategoryController
{
    public function updateCategory(string $id, string $name = '', string $description = ''): array
    {
        return PlatformManagement::updateCategory($id, $name, $description);
    }
}
