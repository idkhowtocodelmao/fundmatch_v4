<?php
/**
 * CONTROLLER: SearchClosedFRAController  |  Story: #22
 * BCE Layer : Control
 */
class SearchClosedFRAController
{
    public function searchClosedFRAs(string $frId, string $search = '', string $categoryId = ''): array
    {
        return Fundraiser::searchClosed($frId, $search, $categoryId);
    }
}
