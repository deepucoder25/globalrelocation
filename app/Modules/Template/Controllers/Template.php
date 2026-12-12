<?php

namespace Modules\Template\Controllers;

use Modules\Template\Libraries\Schema;

class Template
{
    /**
     * Header + menu + page ka view + footer.
     * $data: title, description, view_file, crumbs, image... Baaki keys (posts, photos...) view ko milti hain.
     */
    public static function layout2(array $data): string
    {
        $view = $data['view_file'];
        unset($data['view_file']);
        $page = $data + ['crumbs' => [], 'robots' => 'index, follow, max-image-preview:large'];
        $page['title'] = fill($page['title']);
        if (mb_strlen($page['title']) > 65) { // Google me title kate nahi, isliye company name hata dete hain
            $page['title'] = explode(' | ', $page['title'])[0];
        }
        $page['description'] = fill($page['description']);

        $content        = view($view, $page);
        $page['schema'] = Schema::graph($page, $content);

        $html = '';
        foreach (['header', 'navigation', 'body', 'footer'] as $part) {
            $html .= view("Modules\\Template\\Views\\{$part}", ['page' => $page, 'content' => $content]);
        }

        return $html;
    }
}
