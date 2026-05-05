<?php
/**
 * CONTROLLER: TrackViewsController  |  Story: #20
 * BCE Layer : Control
 */
class TrackViewsController
{
    public function getViewStats(string $frId): array
    {
        return Fundraiser::getTrackingStats($frId);
    }
}
