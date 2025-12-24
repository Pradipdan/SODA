<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu.json'));
    $verticalMenuData = json_decode($verticalMenuJson);
    $horizontalMenuJson = file_get_contents(base_path('resources/menu/horizontalMenu.json'));
    $horizontalMenuData = json_decode($horizontalMenuJson);

    // Filter menu items based on user permissions
    if (Auth::check()) {
      $verticalMenuData = $this->filterMenuByPermissions($verticalMenuData);
      $horizontalMenuData = $this->filterMenuByPermissions($horizontalMenuData);
    }

    // Share all menuData to all the views
    \View::share('menuData', [$verticalMenuData, $horizontalMenuData]);
  }

  /**
   * Filter menu items based on user permissions
   */
  private function filterMenuByPermissions($menuData)
  {
    $user = Auth::user();
    $filteredMenu = [];
    $lastHeader = null;
    $headerHasItems = false;

    foreach ($menuData->menu as $menuItem) {
      // If it's a header, store it temporarily
      if (isset($menuItem->menuHeader)) {
        // Add previous header only if it had items
        if ($lastHeader !== null && $headerHasItems) {
          $filteredMenu[] = $lastHeader;
        }
        // Store new header and reset flag
        $lastHeader = $menuItem;
        $headerHasItems = false;
        continue;
      }

      // Check if user has permission for this menu item
      if ($this->userHasMenuPermission($user, $menuItem)) {
        // If menu has submenu, filter it too
        if (isset($menuItem->submenu)) {
          $filteredSubmenu = [];
          foreach ($menuItem->submenu as $subItem) {
            if ($this->userHasMenuPermission($user, $subItem)) {
              $filteredSubmenu[] = $subItem;
            }
          }
          if (count($filteredSubmenu) > 0) {
            $menuItem->submenu = $filteredSubmenu;
            // Add pending header if not already added
            if ($lastHeader !== null && !$headerHasItems) {
              $filteredMenu[] = $lastHeader;
              $headerHasItems = true;
            }
            $filteredMenu[] = $menuItem;
          }
        } else {
          // Add pending header if not already added
          if ($lastHeader !== null && !$headerHasItems) {
            $filteredMenu[] = $lastHeader;
            $headerHasItems = true;
          }
          $filteredMenu[] = $menuItem;
        }
      }
    }

    $menuData->menu = $filteredMenu;
    return $menuData;
  }

  /**
   * Check if user has permission for menu item
   */
  private function userHasMenuPermission($user, $menuItem)
  {
    // If menu item has a permission attribute, use it directly
    if (isset($menuItem->permission)) {
      return $user->can($menuItem->permission);
    }

    // Map menu slugs to permissions (fallback for backward compatibility)
    $permissionMap = [
      'dashboard' => null, // Dashboard is always accessible
      'users' => 'user-list',
      'roles' => 'role-list',
      'branches' => 'branch-list',
      'staff-attendance' => 'staff-attendance-list',
    ];

    $slug = $menuItem->slug ?? null;

    // If no slug or no permission required, allow access
    if (!$slug || !isset($permissionMap[$slug])) {
      return true;
    }

    $requiredPermission = $permissionMap[$slug];

    // If no permission required, allow access
    if (!$requiredPermission) {
      return true;
    }

    // Check if user has the required permission
    return $user->can($requiredPermission);
  }
}
