<?php

namespace Modules\Gallery\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Gallery extends BaseController
{
    public function photos(): string
    {
        $photos = $this->db->table('gallery')->where('status', 1)->orderBy('auto_id', 'DESC')->get()->getResult();

        $data['title']       = "Packing and Moving Photo Gallery | " . $this->comp['company3'];
        $data['description'] = "Photos of packing, loading, storage and vehicle transport, with notes on what good packing looks like and how to photograph your own goods before a move.";
        $data['type']        = 'ImageGallery';
        $data['crumbs']      = ['Photo gallery'];
        $data['photos']      = array_filter($photos, static fn ($photo) => upload_url('gallery', $photo->image) !== '');
        $data['page']        = 'photo-gallery';
        $data['module']      = 'gallery';
        $data['view_file']   = 'Modules\Gallery\Views\photo-gallery';

        return Template::layout2($data);
    }

    public function videos(): string
    {
        $data['title']       = "Video Gallery and Video Survey Guide | " . $this->comp['company3'];
        $data['description'] = "Watch packing and moving videos, learn how a video survey works, how to record your home for a quote and what to check in any mover's videos before booking.";
        $data['crumbs']      = ['Video gallery'];
        $data['videos']      = $this->db->table('video_gallery')->where('status', 1)->orderBy('auto_id', 'DESC')->get()->getResult();
        $data['page']        = 'video-gallery';
        $data['module']      = 'gallery';
        $data['view_file']   = 'Modules\Gallery\Views\video-gallery';

        return Template::layout2($data);
    }
}
