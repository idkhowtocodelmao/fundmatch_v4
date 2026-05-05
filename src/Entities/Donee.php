<?php
/**
 * ENTITY: Donee
 * BCE Layer : Entity
 * Stories   : #24-#32 (Donee – discover FRAs, favourites, donations)
 *
 * Sole class that talks to the database for the donee role.
 * No controller or boundary file may reference Database directly.
 * All methods return plain arrays ready for JSON output.
 */
class Donee
{
    private static ?Database $db = null;

    public static function setDatabase(Database $db): void { self::$db = $db; }

    private static function db(): Database
    {
        if (self::$db === null) throw new RuntimeException('Donee: database not initialised.');
        return self::$db;
    }

    // ── FRA discovery ───────────────────────────────────────────────────────

    /**
     * Story #24 – Search active FRAs (donee discovery feed).
     */
    public static function searchFRAs(string $search = '', string $categoryId = ''): array
    {
        $sql    = "SELECT f.*, c.name AS category_name, u.name AS fr_name
                   FROM fundraising_activities f
                   JOIN fra_categories c ON f.category_id = c.id
                   JOIN users u ON f.fr_id = u.id
                   WHERE f.status = 'Active'";
        $params = [];
        if ($categoryId !== '') { $sql .= ' AND f.category_id = ?'; $params[] = $categoryId; }
        if ($search !== '') {
            $sql     .= ' AND (LOWER(f.title) LIKE ? OR LOWER(f.description) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        $sql .= ' ORDER BY f.created_at DESC';
        return array_map([self::class, 'fraRowToArray'], self::db()->fetchAll($sql, $params));
    }

    /**
     * Story #25 – View a single active FRA and record the view.
     * SQL validation: FRA must exist and be active.
     */
    public static function viewFRA(string $id): array
    {
        $row = self::db()->fetchOne(
            "SELECT f.*, c.name AS category_name, u.name AS fr_name
             FROM fundraising_activities f
             JOIN fra_categories c ON f.category_id = c.id
             JOIN users u ON f.fr_id = u.id
             WHERE f.id = ? AND f.status = 'Active'",
            [$id]
        );
        if (!$row) throw new InvalidArgumentException('Campaign not found or not available.');
        self::db()->execute('UPDATE fundraising_activities SET views = views + 1 WHERE id = ?', [$id]);
        $row['views']++;
        return self::fraRowToArray($row);
    }

    /**
     * Ensures the donee_favourites table exists (safe to call repeatedly).
     */
    private static function ensureFavouritesTable(): void
    {
        self::db()->execute(
            "CREATE TABLE IF NOT EXISTS `donee_favourites` (
                `donee_id` VARCHAR(16)  NOT NULL,
                `fra_id`   VARCHAR(16)  NOT NULL,
                `saved_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`donee_id`, `fra_id`),
                KEY `idx_donee_id` (`donee_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    /**
     * Story #26 – Save an active FRA to favourites.
     * SQL validation: FRA must exist and be active. Duplicate saves are silently ignored.
     */
    public static function saveFavourite(string $doneeId, string $fraId): void
    {
        self::ensureFavouritesTable();
        $row = self::db()->fetchOne(
            "SELECT id FROM fundraising_activities WHERE id = ? AND status = 'Active'",
            [$fraId]
        );
        if (!$row) throw new InvalidArgumentException('Campaign not found or not available.');
        self::db()->execute(
            'INSERT IGNORE INTO donee_favourites (donee_id, fra_id) VALUES (?, ?)',
            [$doneeId, $fraId]
        );
        self::db()->execute('UPDATE fundraising_activities SET shortlists = shortlists + 1 WHERE id = ?', [$fraId]);
    }

    /**
     * Stories #27 / #28 – Search / view saved FRAs for this donee.
     * Only returns FRAs the donee has explicitly saved via saveFavourite().
     */
    public static function searchFavourites(string $doneeId, string $search = '', string $categoryId = ''): array
    {
        self::ensureFavouritesTable();
        $sql    = "SELECT f.*, c.name AS category_name, u.name AS fr_name
                   FROM donee_favourites df
                   JOIN fundraising_activities f ON f.id = df.fra_id
                   JOIN fra_categories c ON f.category_id = c.id
                   JOIN users u ON f.fr_id = u.id
                   WHERE df.donee_id = ? AND f.status = 'Active'";
        $params = [$doneeId];
        if ($categoryId !== '') { $sql .= ' AND f.category_id = ?'; $params[] = $categoryId; }
        if ($search !== '') {
            $sql     .= ' AND (LOWER(f.title) LIKE ? OR LOWER(f.description) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        $sql .= ' ORDER BY df.saved_at DESC';
        return array_map([self::class, 'fraRowToArray'], self::db()->fetchAll($sql, $params));
    }

    // ── Donations ───────────────────────────────────────────────────────────

    /**
     * Story #31 – Search a donee's past donations.
     */
    public static function searchDonations(string $doneeId, string $search = '', string $category = '', string $status = '', string $fromDate = '', string $toDate = ''): array
    {
        $sql    = 'SELECT * FROM donations WHERE donee_id = ?';
        $params = [$doneeId];
        if ($search !== '') {
            $sql     .= ' AND (LOWER(fra_title) LIKE ? OR LOWER(category) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        if ($category !== '') { $sql .= ' AND category = ?';    $params[] = $category; }
        if ($status !== '')   { $sql .= ' AND status = ?';      $params[] = $status; }
        if ($fromDate !== '') { $sql .= ' AND created_at >= ?'; $params[] = $fromDate . ' 00:00:00'; }
        if ($toDate !== '')   { $sql .= ' AND created_at <= ?'; $params[] = $toDate   . ' 23:59:59'; }
        $sql .= ' ORDER BY created_at DESC';
        return array_map([self::class, 'donationRowToArray'], self::db()->fetchAll($sql, $params));
    }

    /**
     * Story #32 – View a single donation belonging to this donee.
     * SQL validation: donation must exist and belong to this donee.
     */
    public static function viewDonation(string $doneeId, string $id): array
    {
        $row = self::db()->fetchOne('SELECT * FROM donations WHERE id = ? AND donee_id = ?', [$id, $doneeId]);
        if (!$row) throw new InvalidArgumentException('Donation not found.');
        return self::donationRowToArray($row);
    }

    // ── Row-to-array helpers ────────────────────────────────────────────────

    private static function fraRowToArray(array $row): array
    {
        $endDate       = $row['end_date'] ?? null;
        $daysRemaining = $endDate ? max(0, (int)ceil((strtotime($endDate) - time()) / 86400)) : null;
        $isClosed      = ($row['status'] === 'Completed') || ($endDate && strtotime($endDate) < time());
        return [
            'id'             => $row['id'],
            'title'          => $row['title'],
            'description'    => $row['description'],
            'category_id'    => $row['category_id'],
            'category_name'  => $row['category_name'] ?? '',
            'goal'           => (float)$row['goal'],
            'status'         => $row['status'],
            'fr_id'          => $row['fr_id'],
            'fr_name'        => $row['fr_name'] ?? '',
            'views'          => (int)$row['views'],
            'shortlists'     => (int)$row['shortlists'],
            'days_remaining' => $daysRemaining,
            'is_closed'      => $isClosed,
            'created_at'     => $row['created_at'] ?? '',
            'end_date'       => $endDate,
        ];
    }

    private static function donationRowToArray(array $row): array
    {
        return [
            'id'         => $row['id'],
            'donee_id'   => $row['donee_id'],
            'donee_name' => $row['donee_name'],
            'fr_id'      => $row['fr_id'],
            'fra_id'     => $row['fra_id'],
            'fra_title'  => $row['fra_title'],
            'category'   => $row['category'],
            'amount'     => (float)$row['amount'],
            'status'     => $row['status'],
            'created_at' => $row['created_at'] ?? '',
        ];
    }
}
