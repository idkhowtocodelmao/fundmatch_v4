<?php
/**
 * CONTROLLER: UpdateFRAController  |  Story: #15
 * BCE Layer : Control
 */
class UpdateFRAController
{
    public function updateFRA(string $frId, string $id, array $fields): Fundraiser
    {
        return Fundraiser::update($frId, $id, $fields);
    }
}
