-- Track whether a submenu was soft-deleted as part of its parent menu.
-- This avoids restoring independently deleted submenus when timestamps collide.
SET @has_deleted_with_menu = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'sub_menu'
      AND column_name = 'deleted_with_menu'
);
SET @deleted_with_menu_ddl = IF(
    @has_deleted_with_menu = 0,
    'ALTER TABLE sub_menu ADD COLUMN deleted_with_menu TINYINT(1) NOT NULL DEFAULT 0 AFTER deleted_at',
    'SELECT 1'
);
PREPARE deleted_with_menu_stmt FROM @deleted_with_menu_ddl;
EXECUTE deleted_with_menu_stmt;
DEALLOCATE PREPARE deleted_with_menu_stmt;
