-- Add the local Datatable link field without disturbing existing content.
SET @has_tautan_column = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'item_konten'
      AND column_name = 'tautan'
);
SET @tautan_ddl = IF(
    @has_tautan_column = 0,
    'ALTER TABLE item_konten ADD COLUMN tautan VARCHAR(2048) NULL AFTER isi',
    'SELECT 1'
);
PREPARE tautan_stmt FROM @tautan_ddl;
EXECUTE tautan_stmt;
DEALLOCATE PREPARE tautan_stmt;
