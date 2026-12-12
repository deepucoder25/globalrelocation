<?php

namespace Modules\Blog\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Template\Controllers\Template;

class Blog extends BaseController
{
    public function index(): string
    {
        $data['title']       = "Relocation and Logistics Guides | " . $this->comp['company3'] . " Blog";
        $data['description'] = "Guides on shifting house in Mumbai and Navi Mumbai: choosing movers, packing a kitchen, vehicle papers and costs. Written for tenants, families and businesses.";
        $data['type']        = 'CollectionPage';
        $data['crumbs']      = ['Blog'];
        $data['posts']       = $this->db->table('blog')->orderBy('b_id', 'DESC')->get()->getResult();
        $data['page']        = 'blog';
        $data['module']      = 'blog';
        $data['view_file']   = 'Modules\Blog\Views\blog';

        return Template::layout2($data);
    }

    public function read(string $slug): string
    {
        $post = $this->db->table('blog')->where('slug', $slug)->get()->getRow();
        if (! $post) {
            throw PageNotFoundException::forPageNotFound();
        }
        $this->db->table('blog')->where('b_id', $post->b_id)->set('views', 'views + 1', false)->update();

        $description = $post->meta_desc ?: mb_strimwidth(strip_tags($post->description), 0, 155, '...');
        $image       = upload_url('blog', $post->image);
        $more        = $this->db->table('blog')->where('b_id !=', $post->b_id)->orderBy('b_id', 'DESC')->limit(3)->get()->getResult();

        $data['title']       = ($post->meta_title ?: $post->title) . " | " . $this->comp['company3'];
        $data['description'] = $description;
        $data['ogType']      = 'article';
        $data['imageUrl']    = $image ?: null;
        $data['crumbs']      = ['blog' => 'Blog', $post->title];
        $data['post']        = $post;
        $data['more']        = $more;
        $data['page']        = $slug;
        $data['module']      = 'blog';
        $data['view_file']   = 'Modules\Blog\Views\article';
        $data['extraSchema'] = [[
            '@type'            => 'BlogPosting',
            '@id'              => current_url() . '#article',
            'headline'         => mb_substr($post->title, 0, 110),
            'description'      => $description,
            'image'            => $image ?: null,
            'datePublished'    => date('c', strtotime($post->date) ?: strtotime($post->timestamp)),
            'dateModified'     => date('c', strtotime($post->timestamp)),
            'author'           => ['@type' => 'Organization', 'name' => site('company3'), 'url' => base_url()],
            'publisher'        => ['@id' => base_url() . '#company'],
            'mainEntityOfPage' => ['@id' => current_url() . '#webpage'],
        ]];

        return Template::layout2($data);
    }
}
