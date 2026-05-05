<?php
/**
 * CONTROLLER: WeeklyReportController  |  Story: #41
 * BCE Layer : Control
 */
class WeeklyReportController
{
    public function generate(string $weekStart = ''): array
    {
        return PlatformManagement::weeklyReport($weekStart);
    }
}
