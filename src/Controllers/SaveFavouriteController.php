<?php
/**
 * CONTROLLER: SaveFavouriteController  |  Story: #26
 * BCE Layer : Control
 */
class SaveFavouriteController
{
    public function saveFavourite(string $doneeId, string $fraId): void
    {
        Donee::saveFavourite($doneeId, $fraId);
    }
}
