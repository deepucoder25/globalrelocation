<?php

namespace Modules\Template\Libraries;

/**
 * Har page ka JSON-LD @graph. Khali values apne aap hat jati hain.
 */
class Schema
{
    public static function graph(array $page, string $content): string
    {
        $home = base_url();
        $url  = current_url();
        $org  = ['@id' => "{$home}#company"];

        $graph = [
            self::company($home),
            ['@type' => 'WebSite', '@id' => "{$home}#website", 'url' => $home, 'name' => site('company3'), 'publisher' => $org, 'inLanguage' => 'en-IN'],
            [
                '@type'              => $page['type'] ?? 'WebPage',
                '@id'                => "{$url}#webpage",
                'url'                => $url,
                'name'               => $page['title'],
                'description'        => $page['description'],
                'isPartOf'           => ['@id' => "{$home}#website"],
                'about'              => $org,
                'primaryImageOfPage' => self::image($page),
                'breadcrumb'         => $page['crumbs'] ? ['@id' => "{$url}#breadcrumb"] : null,
                'inLanguage'         => 'en-IN',
            ],
        ];

        if ($page['crumbs']) {
            $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home]];
            foreach ($page['crumbs'] as $path => $name) {
                $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $name, 'item' => is_string($path) ? site_url($path) : $url];
            }
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => "{$url}#breadcrumb", 'itemListElement' => $items];
        }

        if (isset($page['service'])) {
            $graph[] = [
                '@type'       => 'Service',
                '@id'         => "{$url}#service",
                'name'        => $page['service'],
                'serviceType' => $page['service'],
                'description' => $page['description'],
                'url'         => $url,
                'image'       => self::image($page),
                'provider'    => $org,
                'areaServed'  => array_map(static fn ($c) => ['@type' => 'City', 'name' => $c], (array) ($page['area'] ?? ['Navi Mumbai', 'Mumbai', 'Thane'])),
            ];
        }

        // FAQ view ke HTML se hi banta hai, dobara likhna nahi padta
        preg_match_all('~<details class="faq"[^>]*>\s*<summary>(.*?)</summary>\s*<div class="prose">(.*?)</div>~s', $content, $faqs, PREG_SET_ORDER);
        if ($faqs) {
            $graph[] = [
                '@type'      => 'FAQPage',
                '@id'        => "{$url}#faq",
                'mainEntity' => array_map(static fn ($faq) => [
                    '@type'          => 'Question',
                    'name'           => self::text($faq[1]),
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => self::text($faq[2])],
                ], $faqs),
            ];
        }

        foreach ($page['extraSchema'] ?? [] as $node) {
            $graph[] = $node;
        }

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_map(self::clean(...), $graph)],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
        );
    }

    private static function company(string $home): array
    {
        // Sirf poore page link Google ko jaate hain, 'https://www.facebook.com/' jaisa khali link nahi
        $social = array_values(array_filter(array_map('site', ['facebook', 'instagram', 'youtube', 'linkedin', 'twitter', 'googleLink']), static fn ($url) => trim((string) parse_url($url, PHP_URL_PATH), '/') !== ''));

        return [
            '@type'        => 'MovingCompany',
            '@id'          => "{$home}#company",
            'name'         => site('company3'),
            'url'          => $home,
            'logo'         => base_url('assets/img/logo/logo.png'),
            'image'        => base_url('assets/img/relocation-and-logistics-truck.webp'),
            'telephone'    => site('phone'),
            'email'        => site('mail'),
            'foundingDate' => site('startYear'),
            'taxID'        => site('gstNumber'),
            'priceRange'   => '₹₹',
            'address'      => site('address') === '' ? null : [
                '@type'           => 'PostalAddress',
                'streetAddress'   => site('address1'),
                'addressLocality' => site('addressRegion'),
                'addressRegion'   => site('companystate'),
                'postalCode'      => site('postalCode'),
                'addressCountry'  => 'IN',
            ],
            'areaServed'   => [['@type' => 'City', 'name' => 'Navi Mumbai'], ['@type' => 'City', 'name' => 'Mumbai'], ['@type' => 'City', 'name' => 'Thane'], ['@type' => 'Country', 'name' => 'India']],
            'sameAs'       => $social,
        ];
    }

    private static function text(string $html): string
    {
        return trim(html_entity_decode(strip_tags(str_replace('</p><p>', ' ', $html)), ENT_QUOTES));
    }

    private static function image(array $page): ?string
    {
        return $page['imageUrl'] ?? (isset($page['image']) ? base_url("assets/img/{$page['image']}.webp") : null);
    }

    private static function clean(array $node): array
    {
        return array_filter($node, static fn ($v) => $v !== null && $v !== '' && $v !== []);
    }
}
