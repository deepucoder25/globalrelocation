<?php

namespace Modules\Template\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Template\Libraries\Schema;

class Template
{
    /**
     * Header + menu + page ka view + footer.
     * $page: title, description, crumbs, image... null ho to 404. $data: view ke liye baaki data.
     */
    public static function page(string $view, ?array $page, array $data = []): string
    {
        if ($page === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $page += ['crumbs' => [], 'robots' => 'index, follow, max-image-preview:large'];
        $page['title'] = fill($page['title']);
        if (mb_strlen($page['title']) > 65) { // Google me title kate nahi, isliye company name hata dete hain
            $page['title'] = explode(' | ', $page['title'])[0];
        }
        $page['description'] = fill($page['description']);

        $content        = view($view, $data + ['crumbs' => $page['crumbs']]);
        $page['schema'] = Schema::graph($page, $content);

        $html = '';
        foreach (['header', 'navigation', 'body', 'footer'] as $part) {
            $html .= view("Modules\\Template\\Views\\{$part}", ['page' => $page, 'content' => $content]);
        }

        return $html;
    }
}
