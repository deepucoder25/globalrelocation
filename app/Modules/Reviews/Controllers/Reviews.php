<?php

namespace Modules\Reviews\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Reviews extends BaseController
{
    private const PER_PAGE = 9;

    public function index(): string
    {
        $no      = max(1, (int) $this->request->getGet('page'));
        $reviews = $this->db->table('reviews')->where('status', 1)->orderBy('r_id', 'DESC')
            ->limit(self::PER_PAGE + 1, ($no - 1) * self::PER_PAGE)->get()->getResult();
        $more    = count($reviews) > self::PER_PAGE ? '<p class="mt-4 mb-0"><a href="' . site_url('reviews?page=' . ($no + 1)) . '">Older reviews</a></p>' : '';

        $data['title']       = "Customer Reviews of " . $this->comp['company3'] . ", Navi Mumbai";
        $data['description'] = "Read customer reviews of " . $this->comp['company3'] . " in Navi Mumbai, share your own, and learn how we check reviews and how to judge any mover's ratings.";
        $data['crumbs']      = ['Reviews'];
        $data['reviews']     = array_slice($reviews, 0, self::PER_PAGE);
        $data['more']        = $more;
        $data['page']        = 'reviews';
        $data['module']      = 'reviews';
        $data['view_file']   = 'Modules\Reviews\Views\reviews';

        return Template::layout2($data);
    }

    public function submit()
    {
        $valid = $this->validate([
            'name'          => ['label' => 'Name', 'rules' => 'required|max_length[100]'],
            'email'         => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|is_unique[reviews.email]', 'errors' => ['is_unique' => 'A review from this email address is already with us.']],
            'city'          => ['label' => 'Route or area', 'rules' => 'permit_empty|max_length[100]'],
            'review'        => ['label' => 'Review', 'rules' => 'required|max_length[2000]'],
            'rating'        => ['label' => 'Rating', 'rules' => 'required|in_list[1,2,3,4,5]'],
            'review_images' => ['label' => 'Photos', 'rules' => 'is_image[review_images]|mime_in[review_images,image/jpeg,image/png,image/webp]|max_size[review_images,4096]'],
        ]);
        $photos = array_filter($this->request->getFileMultiple('review_images') ?? [], static fn ($file) => $file->isValid());

        if (! $valid) {
            return $this->reply(false, implode(' ', $this->validator->getErrors()));
        }
        if (count($photos) > 5) {
            return $this->reply(false, 'You can add up to 5 photos.');
        }

        $saved = [];
        foreach ($photos as $photo) {
            if ($name = save_webp($photo->getTempName(), 'reviewimg', 'customer-review')) {
                $saved[] = "assets/uploads/reviewimg/{$name}";
            }
        }

        $form = $this->validator->getValidated();
        $this->db->table('reviews')->insert([
            'b_id'        => 0,
            'name'        => $form['name'],
            'email'       => $form['email'],
            'r_title'     => $form['city'],
            'city'        => $form['city'],
            'r_desc'      => $form['review'],
            'r_img'       => implode(',', $saved),
            'stars'       => $form['rating'],
            'views'       => 0,
            'status'      => 0, // admin approve karega tab dikhega
            'posted_date' => date('Y-m-d H:i:s'),
        ]);

        return $this->reply(true, 'Thank you. Your review will appear here once our team has checked it.');
    }

    private function reply(bool $ok, string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['ok' => $ok, 'message' => $message]);
        }
        session()->setFlashdata('message', $message);

        return redirect()->to(site_url('reviews'));
    }
}
