<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\CategoryService;
use App\Models\Admin\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);
        CategoryService::build()->createCategory($request);
        return redirect()->route('utilities');
    }


    /**
     * @param Request $request
     * @param Category $category
     * @return RedirectResponse
     */
    public function update(Request $request, Category $category)
    {
        CategoryService::build()->updateCategory($request, $category);
        return redirect()->route('utilities');
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
    }
}
