<?php

namespace Modules\Blog\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Template\Controllers\Template;

class Blog extends BaseController
{
    public function index(): string
    {
        $posts = $this->db->table('blog')->orderBy('b_id', 'DESC')->get()->getResult();

        return Template::page('Modules\Blog\Views\blog', [
            'title'       => 'Relocation and Logistics Guides | {company3} Blog',
            'description' => 'Guides on shifting house in Mumbai and Navi Mumbai: choosing movers, packing a kitchen, vehicle papers and costs. Written for tenants, families and businesses.',
            'type'        => 'CollectionPage',
            'crumbs'      => ['Blog'],
        ], ['posts' => $posts]);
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

        return Template::page('Modules\Blog\Views\article', [
            'title'       => ($post->meta_title ?: $post->title) . ' | {company3}',
            'description' => $description,
            'ogType'      => 'article',
            'imageUrl'    => $image ?: null,
            'crumbs'      => ['blog' => 'Blog', $post->title],
            'extraSchema' => [[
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
            ]],
        ], ['post' => $post, 'description' => $description, 'image' => $image, 'more' => $more]);
    }
}
