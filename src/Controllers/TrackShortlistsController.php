<?php
/**
 * CONTROLLER: TrackShortlistsController  |  Story: #21
 * BCE Layer : Control
 */
class TrackShortlistsController
{
    public function getShortlistStats(string $frId): array
    {
        return Fundraiser::getTrackingStats($frId);
    }
}
