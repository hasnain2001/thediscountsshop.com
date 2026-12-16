<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Quick jump: any search form submission lands on the results page.
     * (No more "redirect straight to store detail" since stores are removed.)
     */
    public function search(Request $request)
    {
        $query = trim((string) $request->input('query', ''));

        return redirect()->route('search_results', ['query' => $query]);
    }

    /**
     * Search results — blogs + categories only.
     */
    public function searchResults(Request $request)
    {
        $query      = trim((string) $request->input('query', ''));
        $searchType = $request->input('type', 'all'); // all | blogs | categories

        // Collections default to empty
        $blogs      = collect();
        $categories = collect();

        $totalBlogs      = 0;
        $totalCategories = 0;

        // Items shown per tab
        $itemsPerPage = [
            'all'        => 6,
            'blogs'      => 9,
            'categories' => 12,
        ];

        // Guard against empty query — avoid running useless LIKE '%' queries
        if ($query !== '') {

            switch ($searchType) {

                case 'blogs':
                    $blogs = Blog::where('status', 1)
                        ->where('name', 'like', "%{$query}%")
                        ->orderBy('created_at', 'desc')
                        ->paginate($itemsPerPage['blogs'])
                        ->appends(['query' => $query, 'type' => $searchType]);

                    $totalBlogs = $blogs->total();
                    break;

                case 'categories':
                    $categories = Category::where('status', 1)
                        ->where('name', 'like', "%{$query}%")
                        ->paginate($itemsPerPage['categories'])
                        ->appends(['query' => $query, 'type' => $searchType]);

                    $totalCategories = $categories->total();
                    break;

                default: // 'all'
                    // Totals for the tab counts
                    $totalBlogs      = Blog::where('status', 1)
                        ->where('name', 'like', "%{$query}%")->count();

                    $totalCategories = Category::where('status', 1)
                        ->where('name', 'like', "%{$query}%")->count();

                    // Limited preview collections
                    $blogs = Blog::where('status', 1)
                        ->where('name', 'like', "%{$query}%")
                        ->orderBy('created_at', 'desc')
                        ->limit($itemsPerPage['all'])
                        ->get();

                    $categories = Category::where('status', 1)
                        ->where('name', 'like', "%{$query}%")
                        ->limit($itemsPerPage['all'])
                        ->get();
                    break;
            }
        }

        return view('front-end.search_result', compact(
            'blogs',
            'categories',
            'query',
            'searchType',
            'totalBlogs',
            'totalCategories'
        ));
    }
}