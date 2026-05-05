<?php
/**
 * CONTROLLER: DailyReportController  |  Story: #40
 * BCE Layer : Control
 */
class DailyReportController
{
    public function generate(string $date = ''): array
    {
        return PlatformManagement::dailyReport($date);
    }
}
