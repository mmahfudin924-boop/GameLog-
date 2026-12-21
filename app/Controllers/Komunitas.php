<?php

namespace App\Controllers;

class Komunitas extends BaseController
{
    public function index()
    {
        return view('komunitas/index', [
            'title'    => 'Komunitas',
            'invite'   => (string) env('discord.invite'),
            'serverId' => (string) env('discord.serverid'),
        ]);
    }
}
