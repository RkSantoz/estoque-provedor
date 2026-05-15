<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('summary:update')->hourly();