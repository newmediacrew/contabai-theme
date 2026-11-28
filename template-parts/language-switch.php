<?php

use ContabaiTheme\Heroicon;
use ContabaiTheme\Languages;

$languages = Languages::links();
if ($languages === []) {
    return;
}
$current = strtoupper(substr(get_locale(), 0, 2));
?>
<div class="relative hidden lg:block" x-data="{ langOpen: false }" x-on:click.outside="langOpen = false" x-on:keydown.escape.window="langOpen = false">
    <button type="button" x-on:click="langOpen = ! langOpen" x-bind:aria-expanded="langOpen" title="<?php esc_attr_e('Language', 'contabai-theme'); ?>" aria-label="<?php esc_attr_e('Language', 'contabai-theme'); ?>"
            class="contabai-header-icon inline-flex items-center gap-2 rounded-full border border-neutral-200 px-4 py-2 text-sm font-medium text-neutral-700 transition hover:bg-neutral-100">
        <?php echo Heroicon::outline('language', 'w-4 h-4'); ?><?php echo esc_html($current); ?>
    </button>
    <ul x-show="langOpen" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="contabai-lang-menu absolute right-0 top-full z-50 m-0 mt-1 min-w-28 list-none rounded-md border border-neutral-200 bg-white p-1">
        <?php foreach ($languages as $language) : ?>
            <li><a href="<?php echo esc_url($language['url']); ?>" hreflang="<?php echo esc_attr(strtolower($language['code'])); ?>"<?php echo $language['current'] ? ' aria-current="true"' : ''; ?> class="block rounded-full px-3.5 py-2 text-sm font-medium text-neutral-700 no-underline transition-colors hover:bg-neutral-100"><?php echo esc_html($language['code']); ?></a></li>
        <?php endforeach; ?>
    </ul>
</div>
