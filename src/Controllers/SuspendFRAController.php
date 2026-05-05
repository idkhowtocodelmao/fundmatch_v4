<?php
/**
 * CONTROLLER: SuspendFRAController  |  Story: #16
 * BCE Layer : Control
 */
class SuspendFRAController
{
    public function suspendFRA(string $frId, string $id): Fundraiser
    {
        return Fundraiser::suspend($frId, $id);
    }
}
