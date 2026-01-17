<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index() {
        $menus = Menu::all();
        return view('admin.menus.index', compact('menus'));
    }

    public function create() {
        return view('admin.menus.create');
    }

    public function store(Request $r) {
        Menu::create($r->all());
        return redirect()->route('menus.index');
    }

    public function edit(Menu $menu) {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $r, Menu $menu) {
        $menu->update($r->all());
        return redirect()->route('menus.index');
    }

    public function destroy(Menu $menu) {
        $menu->delete();
        return back();
    }
}
