<?php
require_once __DIR__ . '/../includes/auth.php';

// Super Admin only
require_role(['super_admin']);

// Redirect Super Admin to the actual event creation page
header("Location: ../event_manager/create_event.php");
exit;
