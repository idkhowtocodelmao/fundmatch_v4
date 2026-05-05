<?php
/**
 * CONTROLLER: SearchDonationsController  |  Story: #31
 * BCE Layer : Control
 */
class SearchDonationsController
{
    public function searchDonations(string $doneeId, string $search = '', string $category = '', string $status = '', string $fromDate = '', string $toDate = ''): array
    {
        return Donee::searchDonations($doneeId, $search, $category, $status, $fromDate, $toDate);
    }
}
