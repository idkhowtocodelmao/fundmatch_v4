<?php
/**
 * CONTROLLER: ViewClosedFRAController  |  Story: #23
 * BCE Layer : Control
 */
class ViewClosedFRAController
{
    public function viewClosedFRA(string $id): Fundraiser
    {
        return Fundraiser::assertExists($id);
    }
}
