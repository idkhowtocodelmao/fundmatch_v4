<?php
/**
 * ENTITY: Fundraiser
 * BCE Layer : Entity
 * Stories   : #13-#23 (Fundraiser – FRA management, tracking, history)
 *
 * Sole class that talks to the `fundraising_activities` table for the
 * fundraiser role. No controller or boundary file may reference Database directly.
 */
class Fundraiser
{
    private static ?Database $db = null;

    public static function setDatabase(Database $db): void { self::$db = $db; }

    private static function db(): Database
    {
        if (self::$db === null) throw new RuntimeException('Fundraiser: database not initialised.');
        return self::$db;
    }

    public function __construct(
        public readonly string $id,
        public string          $title,
        public string          $description,
        public string          $categoryId,
        public string          $categoryName = '',
        public float           $goal         = 0,
        public string          $status       = 'Active',
        public string          $frId         = '',
        public string          $frName       = '',
        public int             $views        = 0,
        public int             $shortlists   = 0,
        public readonly string $createdAt    = '',
        public ?string         $endDate      = null,
    ) {}

    // ── Factory / mutating static methods ──────────────────────────────────

    /**
     * Story #13 – Create a new fundraising activity.
     * SQL validation: category must exist and be active.
     */
    public static function create(string $frId, string $title, string $description, string $categoryId, float $goal, string $endDate = ''): self
    {
        // SQL validation: category exists and is active
        $cat = self::db()->fetchOne('SELECT * FROM fra_categories WHERE id = ?', [$categoryId]);
        if (!$cat) throw new InvalidArgumentException('Category not found.');
        if (!$cat['active']) throw new InvalidArgumentException('Category is inactive.');

        $fra = new self(
            id:          substr(bin2hex(random_bytes(8)), 0, 16),
            title:       trim($title),
            description: trim($description),
            categoryId:  $categoryId,
            goal:        $goal,
            frId:        $frId,
            endDate:     $endDate ?: null,
        );
        self::db()->execute(
            "INSERT INTO fundraising_activities
             (id, title, description, category_id, goal, status, fr_id, end_date)
             VALUES (?, ?, ?, ?, ?, 'Active', ?, ?)",
            [$fra->id, $fra->title, $fra->description, $fra->categoryId,
             $fra->goal, $fra->frId, $fra->endDate]
        );
        return self::assertExists($fra->id);
    }

    /**
     * Story #15 – Update a fundraising activity.
     * SQL validation: FRA and category must exist; fundraiser owns the FRA.
     */
    public static function update(string $frId, string $id, array $fields): self
    {
        $fra = self::assertExists($id);
        if ($fra->frId !== $frId) throw new RuntimeException('You can only edit your own campaigns.');

        if (isset($fields['category_id'])) {
            $cat = self::db()->fetchOne('SELECT * FROM fra_categories WHERE id = ?', [$fields['category_id']]);
            if (!$cat) throw new InvalidArgumentException('Category not found.');
            if (!$cat['active']) throw new InvalidArgumentException('Category is inactive.');
        }

        $allowed = ['title', 'description', 'category_id', 'goal', 'end_date'];
        $sets    = [];
        $params  = [];
        foreach ($fields as $col => $val) {
            if (!in_array($col, $allowed)) continue;
            $sets[]   = "`{$col}` = ?";
            $params[] = $val;
        }
        if (!empty($sets)) {
            $params[] = $id;
            self::db()->execute('UPDATE fundraising_activities SET ' . implode(', ', $sets) . ' WHERE id = ?', $params);
        }
        return self::assertExists($id);
    }

    /**
     * Story #16 – Suspend a fundraising activity.
     * SQL validation: FRA must exist, not already suspended, and be owned by this fundraiser.
     */
    public static function suspend(string $frId, string $id): self
    {
        $fra = self::assertExists($id);
        if ($fra->frId !== $frId) throw new RuntimeException('You can only suspend your own campaigns.');
        if ($fra->status === 'Suspended') throw new InvalidArgumentException('Campaign is already suspended.');
        self::db()->execute("UPDATE fundraising_activities SET status = 'Suspended' WHERE id = ?", [$id]);
        $fra->status = 'Suspended';
        return $fra;
    }

    // ── Query methods ───────────────────────────────────────────────────────

    /**
     * Story #14 – View a single FRA by ID.
     */
    public static function assertExists(string $id): self
    {
        $row = self::db()->fetchOne(
            'SELECT f.*, c.name AS category_name, u.name AS fr_name
             FROM fundraising_activities f
             JOIN fra_categories c ON f.category_id = c.id
             JOIN users u ON f.fr_id = u.id
             WHERE f.id = ?',
            [$id]
        );
        if (!$row) throw new InvalidArgumentException('Campaign not found.');
        return self::fromRow($row);
    }

    /**
     * Story #17 – Search fundraiser's own FRAs.
     */
    public static function search(string $frId, string $search = '', string $status = '', string $categoryId = ''): array
    {
        $sql    = 'SELECT f.*, c.name AS category_name, u.name AS fr_name
                   FROM fundraising_activities f
                   JOIN fra_categories c ON f.category_id = c.id
                   JOIN users u ON f.fr_id = u.id
                   WHERE f.fr_id = ?';
        $params = [$frId];
        if ($status !== '')     { $sql .= ' AND f.status = ?';       $params[] = $status; }
        if ($categoryId !== '') { $sql .= ' AND f.category_id = ?';  $params[] = $categoryId; }
        if ($search !== '') {
            $sql     .= ' AND (LOWER(f.title) LIKE ? OR LOWER(f.description) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        $sql .= ' ORDER BY f.created_at DESC';
        return array_map(fn($row) => self::fromRow($row), self::db()->fetchAll($sql, $params));
    }

    /**
     * Stories #20 / #21 – Get view and shortlist tracking stats for a fundraiser's campaigns.
     */
    public static function getTrackingStats(string $frId): array
    {
        return self::db()->fetchAll(
            'SELECT f.id, f.title, f.status, f.views, f.shortlists, f.goal, f.end_date, c.name AS category_name
             FROM fundraising_activities f
             JOIN fra_categories c ON f.category_id = c.id
             WHERE f.fr_id = ?
             ORDER BY f.views DESC',
            [$frId]
        );
    }

    /**
     * Stories #22 / #23 – Search/view closed (completed or past end date) FRAs.
     */
    public static function searchClosed(string $frId, string $search = '', string $categoryId = ''): array
    {
        $sql    = "SELECT f.*, c.name AS category_name, u.name AS fr_name
                   FROM fundraising_activities f
                   JOIN fra_categories c ON f.category_id = c.id
                   JOIN users u ON f.fr_id = u.id
                   WHERE f.fr_id = ?
                   AND (f.status = 'Completed' OR (f.end_date IS NOT NULL AND f.end_date < CURDATE()))";
        $params = [$frId];
        if ($categoryId !== '') { $sql .= ' AND f.category_id = ?'; $params[] = $categoryId; }
        if ($search !== '') {
            $sql     .= ' AND (LOWER(f.title) LIKE ? OR LOWER(f.description) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        $sql .= ' ORDER BY f.created_at DESC';
        return array_map(fn($row) => self::fromRow($row), self::db()->fetchAll($sql, $params));
    }

    // ── Accessors ───────────────────────────────────────────────────────────

    public function getDaysRemaining(): ?int
    {
        if (!$this->endDate) return null;
        return max(0, (int)ceil((strtotime($this->endDate) - time()) / 86400));
    }

    public function isClosed(): bool
    {
        if ($this->status === 'Completed') return true;
        if ($this->endDate && strtotime($this->endDate) < time()) return true;
        return false;
    }

    public function toArray(): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'category_id'    => $this->categoryId,
            'category_name'  => $this->categoryName,
            'goal'           => $this->goal,
            'status'         => $this->status,
            'fr_id'          => $this->frId,
            'fr_name'        => $this->frName,
            'views'          => $this->views,
            'shortlists'     => $this->shortlists,
            'days_remaining' => $this->getDaysRemaining(),
            'is_closed'      => $this->isClosed(),
            'created_at'     => $this->createdAt,
            'end_date'       => $this->endDate,
        ];
    }

    private static function fromRow(array $row): self
    {
        return new self(
            id:           $row['id'],
            title:        $row['title'],
            description:  $row['description'],
            categoryId:   $row['category_id'],
            categoryName: $row['category_name'] ?? '',
            goal:         (float)$row['goal'],
            status:       $row['status'],
            frId:         $row['fr_id'],
            frName:       $row['fr_name'] ?? '',
            views:        (int)$row['views'],
            shortlists:   (int)$row['shortlists'],
            createdAt:    $row['created_at'] ?? '',
            endDate:      $row['end_date'] ?? null,
        );
    }
}
