<?php
/**
 * CONTROLLER: CreateFRAController  |  Story: #13
 * BCE Layer : Control
 */
class CreateFRAController
{
    public function createFRA(string $frId, string $title, string $description, string $categoryId, float $goal, string $endDate = ''): Fundraiser
    {
        return Fundraiser::create($frId, $title, $description, $categoryId, $goal, $endDate);
    }
}
