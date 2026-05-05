<?php
/**
 * CONTROLLER: ViewFavouritesController  |  Story: #28
 * BCE Layer : Control
 */
class ViewFavouritesController
{
    public function viewFavourites(string $doneeId, string $search = '', string $categoryId = ''): array
    {
        return Donee::searchFavourites($doneeId, $search, $categoryId);
    }
}
