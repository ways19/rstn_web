<?php

namespace App\Modules\Navigation\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Permission;
use App\Modules\Navigation\Requests\MenuRequest;
use App\Modules\Navigation\Services\MenuService;
use Illuminate\Http\Request;

class AdminMenuController extends Controller
{
    public function __construct(
        protected MenuService $menuService
    ) {}

    public function index(Request $request)
    {
        $location = 'public';

        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [5, 10, 25, 50, 100])) {
            $perPage = 10;
        }

        $menus = $this->menuService->getPaginatedMenus($location, $search, $perPage);
        $menus->appends([
            'location' => $location,
            'search' => $search,
            'per_page' => $perPage,
        ]);

        $stats = $this->menuService->getStats();
        $publicParents = $this->menuService->getParentsByLocation('public');
        $adminParents = $this->menuService->getParentsByLocation('admin');
        $permissions = Permission::all();

        $buildParentList = function ($parents) {
            $list = [];
            foreach ($parents as $p) {
                $list[] = [
                    'id' => $p->id,
                    'title' => $p->title . ' (Level 1)',
                    'level' => 1,
                    'parent_id' => null,
                ];
                if ($p->relationLoaded('children') || isset($p->children)) {
                    foreach ($p->children as $c) {
                        $list[] = [
                            'id' => $c->id,
                            'title' => '└─ ' . $c->title . ' (Level 2)',
                            'level' => 2,
                            'parent_id' => $p->id,
                        ];
                    }
                }
            }
            return $list;
        };

        $publicParentsList = $buildParentList($publicParents);
        $adminParentsList = $buildParentList($adminParents);

        return view('admin.navigation.menus.index', compact(
            'menus',
            'location',
            'stats',
            'search',
            'perPage',
            'publicParentsList',
            'adminParentsList',
            'permissions'
        ));
    }

    public function create(Request $request)
    {
        $location = 'public';
        $parents = $this->menuService->getParentsByLocation($location);
        $permissions = Permission::all();
        $pages = Page::orderBy('title')->get();

        return view('admin.navigation.menus.create', compact(
            'location',
            'parents',
            'permissions',
            'pages'
        ));
    }

    public function store(MenuRequest $request)
    {
        $data = $request->validated();
        $data['location'] = 'public';

        $menu = $this->menuService->createMenu($data);

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu {$menu->title} berhasil ditambahkan.");
    }

    public function edit(Menu $menu)
    {
        $parents = $this->menuService->getParentsByLocation($menu->location, $menu->id);
        $permissions = Permission::all();
        $pages = Page::orderBy('title')->get();

        return view('admin.navigation.menus.edit', compact(
            'menu',
            'parents',
            'permissions',
            'pages'
        ));
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        $data = $request->validated();
        $data['location'] = 'public';

        $this->menuService->updateMenu($menu, $data);

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu {$menu->title} berhasil diperbarui.");
    }

    public function destroy(Menu $menu)
    {
        $title = $menu->title;
        $this->menuService->deleteMenu($menu);

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu {$title} dan seluruh sub-menunya berhasil dihapus.");
    }

    public function toggle(Menu $menu)
    {
        $this->menuService->toggleMenu($menu);

        $statusText = $menu->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Menu {$menu->title} berhasil {$statusText}.");
    }
}
