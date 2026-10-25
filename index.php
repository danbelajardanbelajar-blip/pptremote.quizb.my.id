<?php
// Fallback router for Apache/PHP environments
if (file_exists(__DIR__ . '/index.html')) {
    include __DIR__ . '/index.html';
} else {
    echo "PPT Remote Landing Page";
}
