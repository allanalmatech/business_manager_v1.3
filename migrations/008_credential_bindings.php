<?php
return function (mysqli $db): void {
    foreach (['remember_tokens', 'api_devices', 'password_resets'] as $table) {
        if (!mig_column_exists($db, $table, 'credential_tag')) {
            mig_exec($db, "ALTER TABLE `$table` ADD credential_tag CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL");
        }
    }
};
