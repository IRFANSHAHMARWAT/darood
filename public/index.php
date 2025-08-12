<?php
// public/index.php
session_start();

// load DB connection
require_once __DIR__ . '/../config/database.php';

// base url constant (adjust if deploying to subfolder)
define('BASE_URL', '/');

// front controller
require_once __DIR__ . '/../routes/web.php';
