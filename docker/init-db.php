<?php
/**
 * Auto-seed MySQL database on first boot from /var/www/html/quanlykhachsan.sql.
 * Safe to run on every container startup (idempotent: skips if `settings` table already exists).
 */

$mysql_url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
if ($mysql_url !== '' && strpos($mysql_url, 'mysql://') === 0) {
  $parsed = parse_url($mysql_url);
  $hname = $parsed['host'] ?? '';
  $port  = (int)($parsed['port'] ?? 3306);
  $uname = isset($parsed['user']) ? urldecode($parsed['user']) : 'root';
  $pass  = isset($parsed['pass']) ? urldecode($parsed['pass']) : '';
  $db    = isset($parsed['path']) ? ltrim($parsed['path'], '/') : 'quanlykhachsan';
} else {
  $hname = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: '';
  $port  = (int)(getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306);
  $uname = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
  $pass  = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
  $db    = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'quanlykhachsan';
}

if ($hname === '') {
  fwrite(STDERR, "[init-db] No database host configured yet; skipping DB init.\n");
  exit(0);
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = null;
for ($attempt = 1; $attempt <= 20; $attempt++) {
  $con = @mysqli_connect($hname, $uname, $pass, $db, $port);
  if ($con) {
    break;
  }
  fwrite(STDERR, "[init-db] Waiting for MySQL ({$attempt}/20): " . mysqli_connect_error() . "\n");
  sleep(2);
}

if (!$con) {
  fwrite(STDERR, "[init-db] Could not connect to MySQL after retries; continuing to start Apache.\n");
  exit(0);
}

mysqli_set_charset($con, 'utf8mb4');

$check = mysqli_query($con, "SHOW TABLES LIKE 'settings'");
if ($check && mysqli_num_rows($check) > 0) {
  fwrite(STDERR, "[init-db] Database already initialized (settings table exists).\n");
} else {
  $sql_file = '/usr/local/share/quanlykhachsan.sql';
  if (!file_exists($sql_file)) {
    fwrite(STDERR, "[init-db] SQL file not found at {$sql_file}\n");
    mysqli_close($con);
    exit(0);
  }

  $sql = file_get_contents($sql_file);
  if ($sql === false || trim($sql) === '') {
    fwrite(STDERR, "[init-db] SQL file is empty or unreadable.\n");
    mysqli_close($con);
    exit(0);
  }

  fwrite(STDERR, "[init-db] Importing quanlykhachsan.sql into database '{$db}'...\n");
  mysqli_query($con, "SET FOREIGN_KEY_CHECKS = 0");
  mysqli_query($con, "SET SESSION sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");

  if (mysqli_multi_query($con, $sql)) {
    $stmt_count = 0;
    do {
      if ($res = mysqli_store_result($con)) {
        mysqli_free_result($res);
      }
      $stmt_count++;
      if (mysqli_errno($con)) {
        fwrite(STDERR, "[init-db] SQL error at statement #{$stmt_count}: " . mysqli_error($con) . "\n");
      }
    } while (mysqli_more_results($con) && mysqli_next_result($con));

    if (mysqli_errno($con)) {
      fwrite(STDERR, "[init-db] Final SQL error: " . mysqli_error($con) . "\n");
    } else {
      fwrite(STDERR, "[init-db] Imported quanlykhachsan.sql successfully ({$stmt_count} statements).\n");
    }
  } else {
    fwrite(STDERR, "[init-db] Failed to start import: " . mysqli_error($con) . "\n");
  }

  mysqli_query($con, "SET FOREIGN_KEY_CHECKS = 1");
}

// Ensure PRIMARY KEY + AUTO_INCREMENT exist on tables whose phpMyAdmin dump omitted them
$pk_tables = [
  'admin_cred'        => 'sr_no',
  'carousel'          => 'sr_no',
  'contact_details'   => 'sr_no',
  'facilities'        => 'id',
  'features'          => 'id',
  'food_items'        => 'id',
  'hotel_items'       => 'id',
  'otp_codes'         => 'id',
  'rating_review'     => 'sr_no',
  'receptionist_cred' => 'id',
  'rooms'             => 'id',
  'room_facilities'   => 'sr_no',
  'room_features'     => 'sr_no',
  'room_images'       => 'sr_no',
  'room_items'        => 'id',
  'room_numbers'      => 'id',
  'settings'          => 'sr_no',
  'team_details'      => 'sr_no',
  'user_cred'         => 'id',
];

$fixed = 0;
foreach ($pk_tables as $table => $col) {
  $t_res = mysqli_query($con, "SHOW TABLES LIKE '{$table}'");
  if (!$t_res || mysqli_num_rows($t_res) === 0) {
    continue;
  }
  $pk_res = mysqli_query(
    $con,
    "SELECT COUNT(*) AS c FROM information_schema.KEY_COLUMN_USAGE
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '{$table}' AND CONSTRAINT_NAME = 'PRIMARY'"
  );
  $row = $pk_res ? mysqli_fetch_assoc($pk_res) : null;
  if ($row && (int)$row['c'] === 0) {
    if (mysqli_query($con, "ALTER TABLE `{$table}` ADD PRIMARY KEY (`{$col}`)")) {
      mysqli_query($con, "ALTER TABLE `{$table}` MODIFY `{$col}` int(11) NOT NULL AUTO_INCREMENT");
      $fixed++;
    } else {
      fwrite(STDERR, "[init-db] Could not add PK on {$table}.{$col}: " . mysqli_error($con) . "\n");
    }
  }
}
if ($fixed > 0) {
  fwrite(STDERR, "[init-db] Applied PRIMARY KEY + AUTO_INCREMENT to {$fixed} tables.\n");
}

mysqli_close($con);
exit(0);
