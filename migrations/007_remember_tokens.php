<?php
return function (mysqli $db): void {
    if (!mig_table_exists($db, 'remember_tokens')) {
        mig_exec($db, "CREATE TABLE remember_tokens (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            selector CHAR(32) NOT NULL,
            token_hash CHAR(64) NOT NULL,
            user_id INT NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_remember_selector (selector),
            KEY idx_remember_user (user_id),
            KEY idx_remember_expiry (expires_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
};
