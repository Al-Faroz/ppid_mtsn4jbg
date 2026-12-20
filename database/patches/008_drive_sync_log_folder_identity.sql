-- Keep Drive synchronization history tied to the exact configured folder.
-- Existing rows remain with NULL folder_id because their original identity
-- cannot be reconstructed reliably from the historical log.
SET @has_drive_sync_folder_id = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'drive_album_sync_log'
      AND column_name = 'folder_id'
);
SET @drive_sync_folder_id_ddl = IF(
    @has_drive_sync_folder_id = 0,
    'ALTER TABLE drive_album_sync_log ADD COLUMN folder_id VARCHAR(200) NULL AFTER source_key',
    'SELECT 1'
);
PREPARE drive_sync_folder_id_stmt FROM @drive_sync_folder_id_ddl;
EXECUTE drive_sync_folder_id_stmt;
DEALLOCATE PREPARE drive_sync_folder_id_stmt;

SET @has_drive_sync_folder_index = (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'drive_album_sync_log'
      AND index_name = 'idx_drive_album_sync_source_folder_created'
);
SET @drive_sync_folder_index_ddl = IF(
    @has_drive_sync_folder_index = 0,
    'CREATE INDEX idx_drive_album_sync_source_folder_created ON drive_album_sync_log (source_key, folder_id, created_at)',
    'SELECT 1'
);
PREPARE drive_sync_folder_index_stmt FROM @drive_sync_folder_index_ddl;
EXECUTE drive_sync_folder_index_stmt;
DEALLOCATE PREPARE drive_sync_folder_index_stmt;
