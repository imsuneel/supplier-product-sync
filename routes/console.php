<?php

use Illuminate\Support\Facades\Schedule;


Schedule::command('supplier:sync --file=supplier_feeds/sample_feed.csv --queue')
    ->dailyAt('02:00');
