<?php
require_once __DIR__ . '/../includes/db.php';

echo "<pre>";
echo "Starting Alumni ERP Menu Registration...\n";

try {
    $pdo->beginTransaction();

    // 1. Get all roles
    $roles = $pdo->query("SELECT role_key FROM sys_roles")->fetchAll(PDO::FETCH_COLUMN);
    echo "Found " . count($roles) . " roles.\n";

    // 2. Check if parent menu "Alumni ERP" exists
    $stmt = $pdo->prepare("SELECT id FROM sys_pages WHERE page_name = 'Alumni ERP' AND page_url = '#'");
    $stmt->execute();
    $parentId = $stmt->fetchColumn();

    if (!$parentId) {
        $stmt = $pdo->prepare("INSERT INTO sys_pages (parent_id, page_name, page_url, icon_class, sort_order) VALUES (0, 'Alumni ERP', '#', 'bi bi-mortarboard-fill', 10)");
        $stmt->execute();
        $parentId = $pdo->lastInsertId();
        echo "Created parent menu 'Alumni ERP' (ID: $parentId).\n";

        // Grant parent access to all roles
        $permStmt = $pdo->prepare("INSERT IGNORE INTO role_access (role_key, page_id) VALUES (?, ?)");
        foreach ($roles as $rKey) {
            $permStmt->execute([$rKey, $parentId]);
        }
    } else {
        echo "Parent menu 'Alumni ERP' already exists (ID: $parentId).\n";
    }

    // 3. Define sub-pages
    $subPages = [
        ['name' => 'Main Dashboard', 'url' => 'alumni_erp/admin/dashboard.php', 'icon' => 'bi bi-speedometer2'],
        ['name' => 'Alumni Profile', 'url' => 'alumni_erp/dashboard/profile.php', 'icon' => 'bi bi-person-badge'],
        ['name' => 'Student Module', 'url' => 'alumni_erp/dashboard/students.php', 'icon' => 'bi bi-mortarboard'],
        ['name' => 'Messaging System', 'url' => 'alumni_erp/dashboard/messages.php', 'icon' => 'bi bi-chat-dots'],
        ['name' => 'Alumni Directory', 'url' => 'alumni_erp/dashboard/directory.php', 'icon' => 'bi bi-people'],
        ['name' => 'Job Portal', 'url' => 'alumni_erp/dashboard/jobs.php', 'icon' => 'bi bi-briefcase'],
        ['name' => 'Events Registration', 'url' => 'alumni_erp/dashboard/events.php', 'icon' => 'bi bi-calendar-event'],
        ['name' => 'Gallery & Memories', 'url' => 'alumni_erp/dashboard/gallery.php', 'icon' => 'bi bi-images']
    ];

    foreach ($subPages as $index => $page) {
        // Check if page exists
        $stmt = $pdo->prepare("SELECT id FROM sys_pages WHERE page_url = ?");
        $stmt->execute([$page['url']]);
        $pageId = $stmt->fetchColumn();

        if (!$pageId) {
            $stmt = $pdo->prepare("INSERT INTO sys_pages (parent_id, page_name, page_url, icon_class, sort_order) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$parentId, $page['name'], $page['url'], $page['icon'], $index + 1]);
            $pageId = $pdo->lastInsertId();
            echo "Added page '{$page['name']}' (ID: $pageId).\n";
        } else {
            echo "Page '{$page['name']}' already exists (ID: $pageId). Updating parent and icon...\n";
            $stmt = $pdo->prepare("UPDATE sys_pages SET parent_id = ?, icon_class = ? WHERE id = ?");
            $stmt->execute([$parentId, $page['icon'], $pageId]);
        }

        // Assign/Update Permissions
        $permStmt = $pdo->prepare("INSERT IGNORE INTO role_access (role_key, page_id) VALUES (?, ?)");
        foreach ($roles as $rKey) {
            $permStmt->execute([$rKey, $pageId]);
        }
    }

    $pdo->commit();
    echo "\nSuccess! Alumni ERP menu items have been registered.\n";
    echo "Please refresh your dashboard to see the changes in the sidebar.\n";
    echo "<a href='/universal/dashboard/admin/dashboard.php'>Go to Dashboard</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "\nError: " . $e->getMessage();
}
echo "</pre>";
?>