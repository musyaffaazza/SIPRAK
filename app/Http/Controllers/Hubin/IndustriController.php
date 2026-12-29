<?php

namespace App\Http\Controllers\Hubin;

use App\Http\Controllers\Admin\IndustriController as AdminIndustriController;

class IndustriController extends AdminIndustriController
{
    protected string $routePrefix = 'hubin.industri';
    protected string $layoutName = 'layouts.hubin';
    protected bool $canManage = true;
}
