<?php
/**
 * CONTROLLER: SearchDoneeFRAController  |  Story: #24
 * BCE Layer : Control
 */
class SearchDoneeFRAController
{
    public function searchFRAs(string $search = '', string $categoryId = ''): array
    {
        return Donee::searchFRAs($search, $categoryId);
    }
}
