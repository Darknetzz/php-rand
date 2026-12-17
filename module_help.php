<?php
// Help text for one tool, loaded into the shared help modal by js/rand.js (openModuleHelp).
header('Content-Type: text/html; charset=utf-8');

require_once("includes/_includes.php");

$module = isset($_GET['module']) ? trim((string) $_GET['module']) : '';
$html = preg_match('/^[a-z0-9_]+$/', $module) ? module_help_html($module) : null;

if ($html === null) {
  http_response_code(404);
  echo alert("No help for this tool yet.", "warning");
  exit;
}

echo $html;
