<?php
/**
 * autoload.php — Manual class loader.
 *
 * Load order:
 *   1. Database           (infrastructure, no dependencies)
 *   2. Entities           (depend only on Database)
 *   3. Controllers        (depend only on Entities)
 *
 * Boundary files are standalone PHP scripts – they are not loaded here.
 */

// ── Infrastructure ────────────────────────────────────────────────────────
require_once __DIR__ . '/src/Database.php';

// ── Entities (4 files – all DB access lives here) ─────────────────────────
require_once __DIR__ . '/src/Entities/UserAdmin.php';           // Stories #1–#12
require_once __DIR__ . '/src/Entities/Fundraiser.php';          // Stories #13–#23
require_once __DIR__ . '/src/Entities/Donee.php';               // Stories #24–#32
require_once __DIR__ . '/src/Entities/PlatformManagement.php';  // Stories #33–#42

// ── Controllers — Auth ────────────────────────────────────────────────────
require_once __DIR__ . '/src/Controllers/LoginController.php';              // #11 #18 #29 #38

// ── Controllers — User Admin: profiles (#1–#5) ────────────────────────────
require_once __DIR__ . '/src/Controllers/CreateUserProfileController.php';  // #1
require_once __DIR__ . '/src/Controllers/ViewUserProfileController.php';    // #2
require_once __DIR__ . '/src/Controllers/UpdateUserProfileController.php';  // #3
require_once __DIR__ . '/src/Controllers/SuspendUserProfileController.php'; // #4
require_once __DIR__ . '/src/Controllers/SearchUserProfilesController.php'; // #5

// ── Controllers — User Admin: accounts (#6–#10) ───────────────────────────
require_once __DIR__ . '/src/Controllers/CreateUserAccountController.php';  // #6
require_once __DIR__ . '/src/Controllers/ViewUserAccountController.php';    // #7
require_once __DIR__ . '/src/Controllers/UpdateUserAccountController.php';  // #8
require_once __DIR__ . '/src/Controllers/SuspendUserAccountController.php'; // #9
require_once __DIR__ . '/src/Controllers/SearchUserAccountsController.php'; // #10

// ── Controllers — Fundraiser: FRA management (#13–#17) ───────────────────
require_once __DIR__ . '/src/Controllers/CreateFRAController.php';          // #13
require_once __DIR__ . '/src/Controllers/ViewFRAController.php';            // #14
require_once __DIR__ . '/src/Controllers/UpdateFRAController.php';          // #15
require_once __DIR__ . '/src/Controllers/SuspendFRAController.php';         // #16
require_once __DIR__ . '/src/Controllers/SearchFRAController.php';          // #17

// ── Controllers — Fundraiser: tracking & history (#20–#23) ───────────────
require_once __DIR__ . '/src/Controllers/TrackViewsController.php';         // #20
require_once __DIR__ . '/src/Controllers/TrackShortlistsController.php';    // #21
require_once __DIR__ . '/src/Controllers/SearchClosedFRAController.php';    // #22
require_once __DIR__ . '/src/Controllers/ViewClosedFRAController.php';      // #23

// ── Controllers — Donee: discover & favourites (#24–#28) ─────────────────
require_once __DIR__ . '/src/Controllers/SearchDoneeFRAController.php';     // #24
require_once __DIR__ . '/src/Controllers/ViewDoneeFRAController.php';       // #25
require_once __DIR__ . '/src/Controllers/SaveFavouriteController.php';      // #26
require_once __DIR__ . '/src/Controllers/SearchFavouritesController.php';   // #27
require_once __DIR__ . '/src/Controllers/ViewFavouritesController.php';     // #28

// ── Controllers — Donee: donations (#31–#32) ──────────────────────────────
require_once __DIR__ . '/src/Controllers/SearchDonationsController.php';    // #31
require_once __DIR__ . '/src/Controllers/ViewDonationController.php';       // #32

// ── Controllers — Platform Manager: categories (#33–#37) ─────────────────
require_once __DIR__ . '/src/Controllers/CreateCategoryController.php';     // #33
require_once __DIR__ . '/src/Controllers/ViewCategoryController.php';       // #34
require_once __DIR__ . '/src/Controllers/UpdateCategoryController.php';     // #35
require_once __DIR__ . '/src/Controllers/SuspendCategoryController.php';    // #36
require_once __DIR__ . '/src/Controllers/SearchCategoryController.php';     // #37

// ── Controllers — Platform Manager: reports (#40–#42) ────────────────────
require_once __DIR__ . '/src/Controllers/DailyReportController.php';        // #40
require_once __DIR__ . '/src/Controllers/WeeklyReportController.php';       // #41
require_once __DIR__ . '/src/Controllers/MonthlyReportController.php';      // #42
