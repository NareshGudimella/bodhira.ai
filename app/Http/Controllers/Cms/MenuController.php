<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\MenuItem;
use App\Models\Cms\NavigationMenu;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = NavigationMenu::orderBy('name')->get();
        $active = $request->query('menu')
            ? $menus->firstWhere('key', $request->query('menu'))
            : $menus->first();

        $items = $active
            ? $active->items()->whereNull('parent_id')->with('children')->orderBy('sort_order')->get()
            : collect();

        return view('cms.menus.index', compact('menus', 'active', 'items'));
    }

    public function itemStore(Request $request, NavigationMenu $menu)
    {
        $data = $this->validateItem($request);
        $menu->items()->create($data + [
            'sort_order' => ($menu->items()->max('sort_order') ?? -1) + 1,
        ]);
        Audit::log('cms.menu.item.created', $menu);

        return back()->with('status', 'Menu item added.');
    }

    public function itemUpdate(Request $request, MenuItem $item)
    {
        $item->update($this->validateItem($request));

        return back()->with('status', 'Menu item updated.');
    }

    public function itemDestroy(MenuItem $item)
    {
        $item->delete();

        return back()->with('status', 'Menu item removed.');
    }

    public function reorder(Request $request, NavigationMenu $menu)
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            MenuItem::where('navigation_menu_id', $menu->id)->where('id', $id)->update(['sort_order' => $i]);
        }

        return response()->json(['ok' => true]);
    }

    protected function validateItem(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'target' => ['nullable', Rule::in(['_self', '_blank'])],
            'icon' => ['nullable', 'string', 'max:60'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
