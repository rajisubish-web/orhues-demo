<?php

namespace App\Observers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

class SiteSettingObserver
{
    public function saved(SiteSetting $setting): void
    {
        $this->flush();
    }

    public function deleted(SiteSetting $setting): void
    {
        $this->flush();
    }

    /**
     * Settings are written from inside the page editors' transaction, so clear
     * the cache only once the new values are actually visible to other
     * connections. Runs inline when there is no transaction open.
     */
    protected function flush(): void
    {
        DB::afterCommit(fn () => SiteSetting::flushCache());
    }
}
