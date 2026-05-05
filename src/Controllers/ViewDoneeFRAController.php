<?php
/**
 * CONTROLLER: ViewDoneeFRAController  |  Story: #25
 * BCE Layer : Control
 */
class ViewDoneeFRAController
{
    public function viewFRA(string $id): array
    {
        return Donee::viewFRA($id);
    }
}
