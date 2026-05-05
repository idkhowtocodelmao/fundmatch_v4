<?php
/**
 * CONTROLLER: CreateCategoryController  |  Story: #33
 * BCE Layer : Control
 */
class CreateCategoryController
{
    public function createCategory(string $name, string $description = ''): array
    {
        return PlatformManagement::createCategory($name, $description);
    }
}
