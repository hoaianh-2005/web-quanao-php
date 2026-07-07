<?php

namespace App\Query;   // **Bắt buộc**

use App\Models\Menu;

class Query
{
    public static function MenuCon($parentid)
    {
        return Menu::where('parentid', $parentid)->get();
    }
}
