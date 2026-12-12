<?php

/**
 * Poori website ke common helpers. Framework start hote hi load hota hai.
 */

/** Site.php ki value, khali ho to '' */
function site(string $key): string
{
    return (string) (config('Site')->getComp()[$key] ?? '');
}

/** {company3} jaise tokens bharta hai. Page title aur description me kaam aata hai. */
function fill(string $text): string
{
    $missing = false;
    $text    = preg_replace_callback('/\{(\w+)\}/', static function ($m) use (&$missing) {
        $value   = site($m[1]);
        $missing = $missing || $value === '';

        return $value;
    }, $text);

    return $missing ? '' : $text;
}

/** "Home / Contact us" wali line. $crumbs: [path => name, ..., name] */
function breadcrumb(array $crumbs): string
{
    $html = '';
    foreach ($crumbs as $path => $name) {
        $html .= '<li class="breadcrumb-item">' . (is_string($path) ? '<a href="' . site_url($path) . '">' . esc($name) . '</a>' : '<span aria-current="page">' . esc($name) . '</span>') . '</li>';
    }

    return $html ? '<nav aria-label="Breadcrumb"><ol class="breadcrumb mb-3"><li class="breadcrumb-item"><a href="' . base_url() . '">' . icon('house-door') . 'Home</a></li>' . $html . '</ol></nav>' : '';
}

function tel_link(): string
{
    $digits = preg_replace('/\D/', '', site('phone'));

    return 'tel:' . (strlen($digits) === 10 ? '+91' : '') . $digits;
}

function wa_link(string $text = 'Hi, I need a quote for shifting.'): string
{
    return 'https://wa.me/' . preg_replace('/\D/', '', site('whatsapp')) . '?text=' . rawurlencode($text);
}

/** SVG sprite se icon */
function icon(string $name, string $class = ''): string
{
    return '<svg class="icon ' . $class . '" aria-hidden="true"><use href="' . base_url('assets/img/icons.svg') . '?v=' . filemtime(FCPATH . 'assets/img/icons.svg') . "#{$name}\"/></svg>";
}

/** WebP image. Har photo ki ek hi file hai, chhota bada size CSS se hota hai. */
function img(string $file, string $alt, string $class = '', bool $lazy = true): string
{
    $path = "assets/img/{$file}.webp";
    if (! is_file(FCPATH . $path)) {
        return '';
    }
    [$w, $h] = getimagesize(FCPATH . $path);
    $attr    = [
        'src'      => base_url($path),
        'alt'      => $alt,
        'width'    => $w,
        'height'   => $h,
        'class'    => $class,
        'decoding' => 'async',
        $lazy ? 'loading' : 'fetchpriority' => $lazy ? 'lazy' : 'high',
    ];

    return '<img' . stringify_attributes($attr) . '>';
}

/** Admin uploads (blog, gallery): full URL ya upload folder ki file, na mile to '' */
function upload_url(string $folder, ?string $image): string
{
    if (preg_match('#^https?://#i', (string) $image)) {
        return $image;
    }
    $name = basename((string) $image);

    return $name !== '' && is_file(FCPATH . "assets/uploads/{$folder}/{$name}") ? base_url("assets/uploads/{$folder}/{$name}") : '';
}

/** Admin uploads: ek WebP file (max 1000px, 100 KB tak), SEO-friendly file name ke saath. Error par '' */
function save_webp(string $source, string $folder, string $title): string
{
    $image = @imagecreatefromstring((string) @file_get_contents($source));
    if (! $image) {
        return '';
    }
    imagepalettetotruecolor($image);
    $name = substr(url_title(strtolower($title), '-', true) ?: $folder, 0, 70) . '-' . substr(uniqid(), -5) . '.webp';
    $dir  = FCPATH . "assets/uploads/{$folder}/";
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $image   = imagesx($image) > 1000 ? imagescale($image, 1000, -1, IMG_BICUBIC) : $image;
    $quality = 84;
    do {
        imagewebp($image, $dir . $name, $quality);
        clearstatcache(true, $dir . $name);
        $quality -= 8;
    } while (filesize($dir . $name) > 100 * 1024 && $quality > 40);

    return $name;
}

if (!function_exists('redirect')) {
    /**
     * Dual CI4/CI3 compatible redirect helper
     *
     * @param string|null $route
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     */
    function redirect(?string $route = null)
    {
        if ($route !== null) {
            if ($route === 'login' || $route === 'app' || strpos($route, 'admin') === 0) {
                $dest = site_url('admin/' . trim($route, '/'));
                header("Location: " . $dest);
                exit;
            }
            return service('redirectresponse')->to($route);
        }

        return service('redirectresponse');
    }
}

