<?php
/**
 * CONTROLLER: ViewDonationController  |  Story: #32
 * BCE Layer : Control
 */
class ViewDonationController
{
    public function viewDonation(string $doneeId, string $id): array
    {
        return Donee::viewDonation($doneeId, $id);
    }
}
