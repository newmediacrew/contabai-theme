<?php

namespace ContabaiTheme;

class PostShortcodes
{
    private const INLINE = ['strong' => [], 'em' => [], 'a' => ['href' => true]];
    private const GRID = 'grid gap-3 sm:grid-cols-2 lg:grid-cols-3';

    public function __construct()
    {
        add_shortcode('mitabon_quick_picks', [$this, 'quickPicks']);
        add_shortcode('mitabon_pick', [$this, 'pick']);
        add_shortcode('mitabon_card', [$this, 'card']);
        add_shortcode('mitabon_maps', [$this, 'maps']);
        add_shortcode('mitabon_facts', [$this, 'facts']);
        add_shortcode('mitabon_fact', [$this, 'fact']);
        add_shortcode('mitabon_steps', [$this, 'steps']);
        add_shortcode('mitabon_step', [$this, 'step']);
        add_shortcode('mitabon_tip', [$this, 'tip']);
        add_shortcode('mitabon_tip_item', [$this, 'tipItem']);
        add_shortcode('mitabon_faq', [$this, 'faq']);
        add_shortcode('mitabon_q', [$this, 'question']);
        add_shortcode('mitabon_list', [$this, 'bulletList']);
        add_shortcode('mitabon_quote', [$this, 'quote']);
        add_shortcode('mitabon_table', [$this, 'table']);
        add_shortcode('mitabon_item', '__return_empty_string');
        add_shortcode('mitabon_row', '__return_empty_string');
        add_filter('wpseo_schema_graph', [$this, 'schema'], 10, 2);
    }

    public function quickPicks($atts, $content = ''): string
    {
        $atts = shortcode_atts(['title' => '', 'image' => ''], $atts, 'mitabon_quick_picks');

        return self::band($atts['title'], '<div class="' . self::GRID . '">' . self::children((string) $content, 'mitabon_pick') . '</div>', $atts['image']);
    }

    public function pick($atts, $content = ''): string
    {
        $atts = shortcode_atts(['label' => ''], $atts, 'mitabon_pick');

        return '<div class="contabai-post-tile"><span class="contabai-post-tile-label">' . esc_html($atts['label']) . '</span>'
            . '<span class="contabai-post-tile-value contabai-display mt-2 block text-2xl font-semibold">' . self::text((string) $content) . '</span></div>';
    }

    public function card($atts, $content = ''): string
    {
        $atts = shortcode_atts([
            'number' => '', 'title' => '', 'best_for_label' => '', 'best_for' => '', 'badges' => '', 'band' => 'yes', 'image' => '',
            'lat' => '', 'lon' => '', 'schema' => '', 'locality' => '',
        ], $atts, 'mitabon_card');
        $content = (string) $content;

        $out = '<h2>' . esc_html($atts['number'] !== '' ? $atts['number'] . '. ' . $atts['title'] : $atts['title']) . '</h2>';

        $badges = array_filter(array_map('trim', explode('|', $atts['badges'])), 'strlen');
        if ($badges !== []) {
            $out .= '<ul class="m-0 mb-4 flex list-none flex-wrap gap-2 p-0">';
            foreach ($badges as $badge) {
                $out .= '<li class="inline-flex items-center rounded-full bg-neutral-100 px-2.5 py-0.5 text-xs font-semibold text-neutral-700">' . esc_html($badge) . '</li>';
            }
            $out .= '</ul>';
        }

        if ($atts['best_for'] !== '') {
            $out .= '<p>' . ($atts['best_for_label'] !== '' ? '<strong>' . esc_html($atts['best_for_label']) . '</strong> ' : '') . esc_html($atts['best_for']) . '</p>';
        }

        $out .= self::paragraphs((string) preg_replace('/' . get_shortcode_regex(['mitabon_fact', 'mitabon_maps', 'mitabon_list']) . '/', '', $content));

        $facts = self::children($content, 'mitabon_fact');
        if ($facts !== '') {
            $grid = '<div class="' . self::GRID . '">' . $facts . '</div>';
            $out .= $atts['band'] === 'no' ? $grid : self::band('', $grid, $atts['image']);
        }

        return $out . self::children($content, 'mitabon_list') . self::children($content, 'mitabon_maps');
    }

    public function maps($atts): string
    {
        $atts = shortcode_atts(['label' => '', 'url' => ''], $atts, 'mitabon_maps');
        $url  = html_entity_decode($atts['url'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($url === '') {
            return '';
        }

        return '<p><a href="' . esc_url($url) . '" class="inline-flex items-center gap-2 font-semibold">' . Heroicon::outline('map-pin', 'w-5 h-5') . esc_html($atts['label']) . '</a></p>';
    }

    public function facts($atts, $content = ''): string
    {
        $atts = shortcode_atts(['title' => '', 'image' => ''], $atts, 'mitabon_facts');

        return self::band($atts['title'], '<div class="' . self::GRID . '">' . self::children((string) $content, 'mitabon_fact') . '</div>', $atts['image']);
    }

    public function fact($atts, $content = ''): string
    {
        $atts = shortcode_atts(['label' => '', 'sub' => ''], $atts, 'mitabon_fact');
        $out  = '<div class="contabai-post-tile"><span class="contabai-post-tile-label">' . esc_html($atts['label']) . '</span>';
        if ($atts['sub'] !== '') {
            $out .= '<span class="contabai-post-tile-sub">' . esc_html($atts['sub']) . '</span>';
        }

        return $out . '<span class="contabai-post-tile-value mt-2 block text-lg">' . self::text((string) $content) . '</span></div>';
    }

    public function steps($atts, $content = ''): string
    {
        $atts = shortcode_atts(['title' => '', 'band' => 'no', 'image' => ''], $atts, 'mitabon_steps');
        $list = '<ol class="contabai-post-steps m-0 list-none space-y-5 p-0">' . self::children((string) $content, 'mitabon_step') . '</ol>';
        if ($atts['band'] === 'yes') {
            return self::band($atts['title'], $list, $atts['image']);
        }

        return ($atts['title'] !== '' ? '<h2>' . esc_html($atts['title']) . '</h2>' : '') . $list;
    }

    public function step($atts, $content = ''): string
    {
        $atts  = shortcode_atts(['title' => ''], $atts, 'mitabon_step');
        $title = $atts['title'] !== '' ? '<h3 class="mb-1 mt-1">' . esc_html($atts['title']) . '</h3>' : '';

        return '<li class="flex gap-4"><span class="contabai-post-step-num contabai-accent-bg"></span><div class="min-w-0 pt-1">'
            . $title . '<div>' . self::text((string) $content) . '</div></div></li>';
    }

    public function tip($atts, $content = ''): string
    {
        $atts = shortcode_atts(['title' => ''], $atts, 'mitabon_tip');
        $out  = '<aside class="contabai-post-tip">';
        if ($atts['title'] !== '') {
            $out .= '<h2 class="mb-3 mt-0 flex items-center gap-2 text-xl"><span class="contabai-post-accent">' . Heroicon::outline('light-bulb', 'w-5 h-5') . '</span>' . esc_html($atts['title']) . '</h2>';
        }

        return $out . '<ul class="m-0 list-none space-y-2 p-0">' . self::children((string) $content, 'mitabon_tip_item') . '</ul></aside>';
    }

    public function tipItem($atts, $content = ''): string
    {
        $atts = shortcode_atts(['label' => ''], $atts, 'mitabon_tip_item');

        return '<li>' . ($atts['label'] !== '' ? '<strong>' . esc_html($atts['label']) . '</strong> ' : '') . self::text((string) $content) . '</li>';
    }

    public function faq($atts, $content = ''): string
    {
        $atts = shortcode_atts(['title' => '', 'image' => ''], $atts, 'mitabon_faq');

        return self::band($atts['title'], '<div class="space-y-3">' . self::children((string) $content, 'mitabon_q') . '</div>', $atts['image']);
    }

    public function question($atts, $content = ''): string
    {
        [$q, $a] = self::qa((array) $atts, (string) $content);

        return '<details class="contabai-post-tile group">'
            . '<summary class="contabai-post-tile-value flex cursor-pointer list-none items-center justify-between gap-4 font-semibold [&::-webkit-details-marker]:hidden">' . esc_html($q)
            . '<span class="shrink-0 transition group-open:rotate-180">' . Heroicon::outline('chevron-down', 'w-4 h-4') . '</span></summary>'
            . '<div class="contabai-post-tile-sub mt-3 leading-relaxed">' . self::paragraphs($a) . '</div></details>';
    }

    public function bulletList($atts, $content = ''): string
    {
        $atts  = shortcode_atts(['title' => '', 'style' => 'dot', 'columns' => '', 'band' => 'no', 'image' => ''], $atts, 'mitabon_list');
        $style = in_array($atts['style'], ['check', 'links'], true) ? $atts['style'] : 'dot';
        preg_match_all('/' . get_shortcode_regex(['mitabon_item']) . '/', (string) $content, $matches, PREG_SET_ORDER);

        $items = '';
        foreach ($matches as $m) {
            $item = shortcode_atts(['label' => ''], shortcode_parse_atts($m[3]));
            $text = ($item['label'] !== '' ? '<strong>' . esc_html($item['label']) . '</strong> ' : '') . self::text($m[5]);
            if ($style === 'links') {
                $items .= '<li class="contabai-post-tile contabai-post-link-card">' . $text . '</li>';
            } elseif ($style === 'check') {
                $items .= '<li class="flex gap-3"><span class="contabai-post-accent mt-0.5 flex-none">' . Heroicon::solid('check-circle', 'w-5 h-5') . '</span><span class="min-w-0">' . $text . '</span></li>';
            } else {
                $items .= '<li class="flex gap-3"><span class="contabai-post-dot"></span><span class="min-w-0">' . $text . '</span></li>';
            }
        }

        $layout = $atts['columns'] === '2' ? 'grid gap-3 sm:grid-cols-2' : ($style === 'links' ? 'grid gap-3' : 'space-y-3');
        $list   = ($atts['title'] !== '' ? '<h3>' . esc_html($atts['title']) . '</h3>' : '') . '<ul class="m-0 mb-6 list-none p-0 ' . $layout . '">' . $items . '</ul>';

        return $atts['band'] === 'yes' ? self::band('', $list, $atts['image']) : $list;
    }

    public function table($atts, $content = ''): string
    {
        $atts      = shortcode_atts(['title' => '', 'head' => '', 'highlight' => '', 'caption' => ''], $atts, 'mitabon_table');
        $highlight = absint($atts['highlight']);
        $cell      = function (string $tag, string $text, int $column, string $attrs = '') use ($highlight): string {
            return '<' . $tag . $attrs . ($column === $highlight ? ' class="is-highlight"' : '') . '>' . $text . '</' . $tag . '>';
        };

        $head = '';
        if ($atts['head'] !== '') {
            foreach (array_map('trim', explode('|', $atts['head'])) as $i => $label) {
                $head .= $cell('th', esc_html($label), $i + 1, ' scope="col"');
            }
            $head = '<thead><tr>' . $head . '</tr></thead>';
        }

        $rows = '';
        preg_match_all('/' . get_shortcode_regex(['mitabon_row']) . '/', (string) $content, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $row  = shortcode_atts(['label' => ''], shortcode_parse_atts($m[3]));
            $line = $cell('th', esc_html($row['label']), 1, ' scope="row"');
            foreach (array_map('trim', explode('|', self::text($m[5]))) as $i => $text) {
                $line .= $cell('td', $text, $i + 2);
            }
            $rows .= '<tr>' . $line . '</tr>';
        }

        $out = $atts['title'] !== '' ? '<h3>' . esc_html($atts['title']) . '</h3>' : '';
        $out .= '<figure class="contabai-post-table"><div class="contabai-post-table-scroll"><table>' . $head . '<tbody>' . $rows . '</tbody></table></div>';
        if ($atts['caption'] !== '') {
            $out .= '<figcaption>' . esc_html($atts['caption']) . '</figcaption>';
        }

        return $out . '</figure>';
    }

    public function quote($atts, $content = ''): string
    {
        $atts = shortcode_atts(['cite' => ''], $atts, 'mitabon_quote');
        $out  = '<figure class="contabai-post-quote"><blockquote class="m-0"><p class="contabai-display">' . self::text((string) $content) . '</p></blockquote>';
        if ($atts['cite'] !== '') {
            $out .= '<figcaption class="contabai-post-quote-cite">' . esc_html($atts['cite']) . '</figcaption>';
        }

        return $out . '</figure>';
    }

    public function schema(array $graph, $context): array
    {
        if (! is_singular('post') || empty($context->post->post_content)) {
            return $graph;
        }
        $content = (string) $context->post->post_content;
        $url     = (string) get_permalink($context->post);

        $questions = [];
        preg_match_all('/' . get_shortcode_regex(['mitabon_q']) . '/', $content, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            [$q, $a] = self::qa((array) shortcode_parse_atts($m[3]), $m[5]);
            $questions[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => self::plain($a)]];
        }
        if ($questions !== []) {
            $graph[] = ['@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $questions];
        }

        $items = [];
        preg_match_all('/' . get_shortcode_regex(['mitabon_card']) . '/', $content, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $atts = (array) shortcode_parse_atts($m[3]);
            $type = (string) preg_replace('/[^A-Za-z]/', '', (string) ($atts['schema'] ?? ''));
            if ($type === '') {
                continue;
            }
            $item = ['@type' => $type, 'name' => self::plain((string) ($atts['title'] ?? ''))];
            if (! empty($atts['best_for'])) {
                $item['description'] = self::plain((string) $atts['best_for']);
            }
            if (is_numeric($atts['lat'] ?? null) && is_numeric($atts['lon'] ?? null)) {
                $item['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $atts['lat'], 'longitude' => (float) $atts['lon']];
            }
            if (! empty($atts['locality'])) {
                $item['address'] = ['@type' => 'PostalAddress', 'addressLocality' => self::plain((string) $atts['locality'])];
            }
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'item' => $item];
        }
        if ($items !== []) {
            $graph[] = ['@type' => 'ItemList', '@id' => $url . '#list', 'itemListElement' => $items];
        }

        return $graph;
    }

    private static function band(string $title, string $inner, string $imageId = ''): string
    {
        $img = wp_get_attachment_image(absint($imageId), 'full', false, ['class' => 'contabai-post-band-img', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '100vw']);
        if ($img === '') {
            $src = PhotoHero::image((int) get_the_ID());
            $img = $src !== '' ? '<img src="' . esc_url($src) . '" alt="" loading="lazy" decoding="async" class="contabai-post-band-img">' : '';
        }
        $out = '<section class="contabai-post-band">' . $img . '<div class="mx-auto w-full max-w-7xl px-4 py-32">';
        if ($title !== '') {
            $out .= '<h2 class="contabai-post-band-eyebrow mb-6 mt-0 text-xs uppercase tracking-[0.28em]">' . esc_html($title) . '</h2>';
        }

        return $out . $inner . '</div></section>';
    }

    private static function children(string $content, string $tag): string
    {
        preg_match_all('/' . get_shortcode_regex([$tag]) . '/', $content, $matches);

        return implode('', array_map('do_shortcode', $matches[0]));
    }

    private static function qa(array $atts, string $content): array
    {
        $q = (string) ($atts['q'] ?? '');
        if (preg_match('/' . get_shortcode_regex(['mitabon_question']) . '/', $content, $m)) {
            $content = str_replace($m[0], '', $content);
            if ($q === '') {
                $q = $m[5];
            }
        }

        return [self::plain($q), trim($content)];
    }

    private static function text(string $content): string
    {
        return trim(wp_kses($content, self::INLINE));
    }

    private static function paragraphs(string $content): string
    {
        $text = trim(wp_kses((string) preg_replace('#</?p>|<br\s*/?>#i', "\n", $content), self::INLINE));

        return $text !== '' ? wpautop($text, false) : '';
    }

    private static function plain(string $content): string
    {
        return trim(html_entity_decode(wp_strip_all_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}
