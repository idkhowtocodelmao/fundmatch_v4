<?php
/**
 * CONTROLLER: SearchFRAController  |  Story: #17
 * BCE Layer : Control
 */
class SearchFRAController
{
    public function searchFRAs(string $frId, string $search = '', string $status = '', string $categoryId = ''): array
    {
        return Fundraiser::search($frId, $search, $status, $categoryId);
    }
}
