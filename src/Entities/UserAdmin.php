<?php
/**
 * ENTITY: UserAdmin
 * BCE Layer : Entity
 * Stories   : #1-#12 (User Admin – profiles, accounts, login)
 *
 * Sole class that talks to the `users` table.
 * No controller or boundary file may reference Database directly.
 */
class UserAdmin
{
    private static ?Database $db = null;

    public static function setDatabase(Database $db): void { self::$db = $db; }

    private static function db(): Database
    {
        if (self::$db === null) throw new RuntimeException('UserAdmin: database not initialised.');
        return self::$db;
    }

    public function __construct(
        public readonly string $id,
        public string          $name,
        public string          $email,
        public string          $password,
        public string          $role,
        public bool            $active    = true,
        public readonly string $createdAt = '',
    ) {}

    // ── Factory / mutating static methods ──────────────────────────────────

    /**
     * Stories #1 / #6 – Create a user (profile or account).
     * SQL validation: duplicate email check.
     */
    public static function create(string $name, string $email, string $password, string $role): self
    {
        $email = strtolower(trim($email));

        // SQL-level uniqueness check (DB query needed – belongs in entity)
        self::assertEmailUnique($email);

        $user = new self(
            id:       substr(bin2hex(random_bytes(8)), 0, 16),
            name:     trim($name),
            email:    $email,
            password: password_hash($password, PASSWORD_BCRYPT),
            role:     $role,
        );
        self::db()->execute(
            'INSERT INTO users (id, name, email, password, role, active) VALUES (?, ?, ?, ?, ?, 1)',
            [$user->id, $user->name, $user->email, $user->password, $user->role]
        );
        return $user;
    }

    /**
     * Stories #11 / #18 / #29 / #38 – Authenticate a user.
     * SQL validation: verify credentials against DB hash.
     */
    public static function login(string $email, string $password): self
    {
        $user = self::findByEmail(strtolower(trim($email)));
        if (!$user || !password_verify($password, $user->password))
            throw new InvalidArgumentException('Invalid email or password.');
        if (!$user->active)
            throw new InvalidArgumentException('Account suspended. Contact an administrator.');
        return $user;
    }

    /**
     * Stories #3 / #8 – Update a user's details.
     * SQL validation: duplicate email check when changing email.
     */
    public static function update(string $id, string $name = '', string $email = '', string $password = '', string $role = ''): self
    {
        $user = self::assertExists($id);

        if ($email !== '') {
            $email = strtolower(trim($email));
            self::assertEmailUnique($email, $id);
        }

        $sets   = [];
        $params = [];

        if ($name !== '') {
            $user->name = trim($name);
            $sets[]     = 'name = ?';
            $params[]   = $user->name;
        }
        if ($email !== '') {
            $user->email = $email;
            $sets[]      = 'email = ?';
            $params[]    = $user->email;
        }
        if ($password !== '') {
            $user->password = password_hash($password, PASSWORD_BCRYPT);
            $sets[]         = 'password = ?';
            $params[]       = $user->password;
        }
        if ($role !== '' && $role !== $user->role) {
            $user->role = $role;
            $sets[]     = 'role = ?';
            $params[]   = $user->role;
        }

        if (!empty($sets)) {
            $params[] = $user->id;
            self::db()->execute('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?', $params);
        }

        return $user;
    }

    /**
     * Stories #4 / #9 – Suspend a user.
     * SQL validation: check user exists and is not already suspended.
     */
    public static function suspend(string $id): self
    {
        $user = self::assertExists($id);
        if (!$user->active) throw new InvalidArgumentException('User is already suspended.');
        $user->active = false;
        self::db()->execute('UPDATE users SET active = 0 WHERE id = ?', [$id]);
        return $user;
    }

    // ── Query methods ───────────────────────────────────────────────────────

    /**
     * Stories #2 / #7 – Find a single user by ID.
     * Throws if not found.
     */
    public static function assertExists(string $id): self
    {
        $row = self::db()->fetchOne('SELECT * FROM users WHERE id = ?', [$id]);
        if (!$row) throw new InvalidArgumentException('User not found.');
        return self::fromRow($row);
    }

    /**
     * Stories #5 / #10 – Search users with optional filters.
     */
    public static function search(string $search = '', string $role = '', string $status = ''): array
    {
        $sql    = 'SELECT * FROM users WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $sql     .= ' AND (LOWER(name) LIKE ? OR LOWER(email) LIKE ?)';
            $params[] = '%' . strtolower($search) . '%';
            $params[] = '%' . strtolower($search) . '%';
        }
        if ($role !== '')          { $sql .= ' AND role = ?'; $params[] = $role; }
        if ($status === 'active')    $sql .= ' AND active = 1';
        if ($status === 'suspended') $sql .= ' AND active = 0';
        $sql .= ' ORDER BY name';
        return array_map(fn($row) => self::fromRow($row), self::db()->fetchAll($sql, $params));
    }

    /**
     * Stories #5 / #10 – Summary counts for dashboard.
     */
    public static function summary(): array
    {
        $row = self::db()->fetchOne(
            "SELECT COUNT(*) AS total, SUM(active=1) AS active,
                    SUM(role='admin') AS admin, SUM(role='platform') AS platform,
                    SUM(role='fundraiser') AS fundraiser, SUM(role='donee') AS donee
             FROM users"
        );
        return [
            'total'      => (int)($row['total']      ?? 0),
            'active'     => (int)($row['active']     ?? 0),
            'admin'      => (int)($row['admin']      ?? 0),
            'platform'   => (int)($row['platform']   ?? 0),
            'fundraiser' => (int)($row['fundraiser'] ?? 0),
            'donee'      => (int)($row['donee']      ?? 0),
        ];
    }

    // ── SQL Validation (DB queries – belong in entity) ──────────────────────

    private static function findByEmail(string $email): ?self
    {
        $row = self::db()->fetchOne('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);
        return $row ? self::fromRow($row) : null;
    }

    private static function assertEmailUnique(string $email, string $excludeId = ''): void
    {
        $existing = self::findByEmail($email);
        if ($existing && $existing->id !== $excludeId)
            throw new InvalidArgumentException("Email '{$email}' is already registered.");
    }

    // ── Accessors ───────────────────────────────────────────────────────────

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'role'       => $this->role,
            'active'     => $this->active,
            'created_at' => $this->createdAt,
            'initials'   => $this->getInitials(),
        ];
    }

    public function getInitials(): string
    {
        $parts = explode(' ', trim($this->name));
        return strtoupper(implode('', array_map(fn($p) => $p[0] ?? '', array_slice($parts, 0, 2))));
    }

    private static function fromRow(array $row): self
    {
        return new self(
            id:        $row['id'],
            name:      $row['name'],
            email:     $row['email'],
            password:  $row['password'],
            role:      $row['role'],
            active:    (bool)$row['active'],
            createdAt: $row['created_at'] ?? '',
        );
    }
}
