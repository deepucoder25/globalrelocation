<?php

namespace Modules\Gallery\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Gallery extends BaseController
{
    public function photos(): string
    {
        $photos = $this->db->table('gallery')->where('status', 1)->orderBy('auto_id', 'DESC')->get()->getResult();
        $photos = array_filter($photos, static fn ($photo) => upload_url('gallery', $photo->image) !== '');

        return Template::page('Modules\Gallery\Views\photo-gallery', [
            'title'       => 'Packing and Moving Photo Gallery | {company3}',
            'description' => 'Photos of packing, loading, storage and vehicle transport, with notes on what good packing looks like and how to photograph your own goods before a move.',
            'type'        => 'ImageGallery',
            'crumbs'      => ['Photo gallery'],
        ], ['photos' => $photos]);
    }

    public function videos(): string
    {
        $videos = $this->db->table('video_gallery')->where('status', 1)->orderBy('auto_id', 'DESC')->get()->getResult();

        return Template::page('Modules\Gallery\Views\video-gallery', [
            'title'       => 'Video Gallery and Video Survey Guide | {company3}',
            'description' => 'Watch packing and moving videos, learn how a video survey works, how to record your home for a quote and what to check in any mover\'s videos before booking.',
            'crumbs'      => ['Video gallery'],
        ], ['videos' => $videos]);
    }
}
