<?php
// Prepare layout include with content path
$title = isset($project) ? 'Edit Project' : 'Create Project';
$content = __DIR__ . '/partials/form_content.php';
require __DIR__ . '/../layouts/admin.php';
