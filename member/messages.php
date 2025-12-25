<?php
require_once __DIR__ . '/../includes/auth.php';

// Only General Members
require_role(['member']);

// Redirect members to messaging inbox
header("Location: ../messaging/inbox.php");
exit;
