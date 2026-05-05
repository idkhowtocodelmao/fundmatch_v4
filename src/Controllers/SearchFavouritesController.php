<?php
/**
 * CONTROLLER: SearchFavouritesController  |  Story: #27
 * BCE Layer : Control
 */
class SearchFavouritesController
{
    public function searchFavourites(string $doneeId, string $search = '', string $categoryId = ''): array
    {
        return Donee::searchFavourites($doneeId, $search, $categoryId);
    }
}
