<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * عرض قائمة الفئات
     */
    public function index(Request $request)
    {
        $query = Category::with(['parent', 'children'])->withCount('products');

        // بحث
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
        }

        $categories = $query->parents()->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * عرض نموذج إضافة فئة جديدة
     */
    public function create()
    {
        $categories = Category::parents()->get();
        return view('categories.create', compact('categories'));
    }

    /**
     * حفظ فئة جديدة
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:categories,slug',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'تم إنشاء الفئة بنجاح');
    }

    /**
     * عرض تفاصيل فئة
     */
    public function show(Category $category)
    {
        $category->load(['parent', 'children', 'products' => function($q) {
            $q->latest()->take(10);
        }]);

        return view('categories.show', compact('category'));
    }

    /**
     * عرض نموذج تعديل فئة
     */
    public function edit(Category $category)
    {
        $categories = Category::where('id', '!=', $category->id)
            ->parents()
            ->get();

        return view('categories.edit', compact('category', 'categories'));
    }

    /**
     * تحديث فئة
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // منع تعيين الفئة كأب لنفسها
        if ($validated['parent_id'] == $category->id) {
            $validated['parent_id'] = null;
        }

        // منع تعيين فئة فرعية كأب لفئة رئيسية (منع الحلقات)
        if ($validated['parent_id']) {
            $parent = Category::find($validated['parent_id']);
            if ($parent && $parent->parent_id == $category->id) {
                return back()->with('error', 'لا يمكن تعيين فئة فرعية كفئة أم');
            }
        }

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح');
    }

    /**
     * حذف فئة
     */
    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف فئة تحتوي على منتجات');
        }

        if ($category->children()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف فئة تحتوي على فئات فرعية');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'تم حذف الفئة بنجاح');
    }

    /**
     * عرض منتجات فئة معينة
     */
    public function products(Category $category)
    {
        $products = $category->products()->with(['category', 'supplier'])->paginate(20);
        return view('categories.products', compact('category', 'products'));
    }

    /**
     * تصدير قائمة الفئات إلى CSV
     */
    public function exportList()
    {
        $categories = Category::with('parent')->get();

        $filename = 'categories_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // رؤوس CSV
        fputcsv($handle, [
            'ID',
            'الاسم',
            'الرابط (Slug)',
            'الوصف',
            'الفئة الأم',
            'عدد المنتجات',
            'الحالة',
            'تاريخ الإنشاء'
        ]);

        foreach ($categories as $category) {
            fputcsv($handle, [
                $category->id,
                $category->name,
                $category->slug,
                $category->description ?? '',
                $category->parent ? $category->parent->name : 'رئيسية (بدون أب)',
                $category->products()->count(),
                $category->is_active ? 'نشط' : 'غير نشط',
                $category->created_at->format('Y-m-d H:i')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * تبديل حالة الفئة (نشط/غير نشط)
     */
    public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'تم تحديث حالة الفئة بنجاح');
    }

    /**
     * إضافة سريعة لفئة (لـ AJAX)
     */
    public function quickStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = true;

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'category' => $category,
            'message' => 'تم إنشاء الفئة بنجاح'
        ]);
    }

    /**
     * البحث عن فئات (لـ AJAX / Select2)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $excludeId = $request->get('exclude_id');

        $categoriesQuery = Category::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%");

        if ($excludeId) {
            $categoriesQuery->where('id', '!=', $excludeId);
        }

        $categories = $categoriesQuery->take(20)->get();

        return response()->json($categories);
    }

    /**
     * إحصائيات الفئات
     */
    public function statistics()
    {
        $stats = [
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
            'with_products' => Category::has('products')->count(),
            'without_products' => Category::doesntHave('products')->count(),
            'parents' => Category::whereNull('parent_id')->count(),
            'children' => Category::whereNotNull('parent_id')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * الفئات الأكثر شعبية (حسب عدد المنتجات)
     */
    public function popularStats()
    {
        $popular = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();

        return response()->json($popular);
    }

    /**
     * الحصول على الفئات للـ API
     */
    public function getCategories()
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    /**
     * الحصول على الفئات الفرعية لفئة معينة
     */
    public function getSubcategories(Category $category)
    {
        $subcategories = $category->children()->withCount('products')->get();

        return response()->json($subcategories);
    }

    /**
     * طباعة فئة محددة
     */
    public function print(Category $category)
    {
        $category->load(['products', 'parent', 'children']);
        return view('categories.print', compact('category'));
    }

    /**
     * إعادة ترتيب الفئات (للميزات المتقدمة)
     */
    public function reorder(Request $request)
    {
        $order = $request->get('order', []);

        foreach ($order as $index => $id) {
            Category::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
