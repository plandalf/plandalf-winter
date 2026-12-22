<?php

namespace Plandalf\Checkout\Updates;

use Plandalf\Checkout\Models\Settings;
use Symfony\Component\Finder\Finder;
use October\Rain\Database\Updates\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ApplicationException;

class SettingsCleanup extends Migration
{
    public function up()
    {
        // Winter stores settings in its shared table.
    }

    public function down()
    {
        // Hard components and Pages snippets require their PHP class on every request.
        // Keep the plugin installed until the owner removes those references.
        $files = Finder::create()->files()->in(themes_path())->name('*.htm')
            ->path('#^[^/]+/(pages|layouts|partials|content)/#');
        foreach ($files as $file) {
            $this->checkTemplate($file->getContents(), $file->getRelativePathname());
        }
        if (Schema::hasTable('cms_theme_templates')) {
            $templates = DB::table('cms_theme_templates')->whereNull('deleted_at')->cursor();
            foreach ($templates as $template) {
                $this->checkTemplate($template->content, $template->source.'/'.$template->path);
            }
        }
        Settings::instance()->resetDefault();
    }

    private function checkTemplate(string $source, string $path): void
    {
        if (preg_match('/^\s*\[plandalf(?:Buy|Checkout|Timer)(?:\s|\])/mi', $source)
            || preg_match('/data-component\s*=\s*"[^"]*Plandalf\\\\Checkout\\\\Components\\\\/i', $source)) {
            throw new ApplicationException('Remove the Plandalf snippet or make the component optional in '
                . e($path) . ' before removing Plandalf.');
        }
    }
}
