<?php

helper(['url', 'html', 'form']);

foreach (['header_error', 'navigation', 'error_404_content', 'footer'] as $part) {
    echo view("Modules\\Template\\Views\\{$part}");
}
