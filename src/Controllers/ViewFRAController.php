<?php
/**
 * CONTROLLER: ViewFRAController  |  Story: #14
 * BCE Layer : Control
 */
class ViewFRAController
{
    public function viewFRA(string $id): Fundraiser
    {
        return Fundraiser::assertExists($id);
    }
}
