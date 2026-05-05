<?php
/**
 * CONTROLLER: MonthlyReportController  |  Story: #42
 * BCE Layer : Control
 */
class MonthlyReportController
{
    public function generate(string $yearMonth = ''): array
    {
        return PlatformManagement::monthlyReport($yearMonth);
    }
}
