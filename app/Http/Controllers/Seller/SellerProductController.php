<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class SellerProductController extends Controller
{
    /**
     * Display only the authenticated seller's products.
     */
    public function index(Request $request)
    {
        $query = Product::where('user_id', Auth::id())
            ->with(['category', 'primaryImage']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => Product::where('user_id', Auth::id())->count(),
            'published' => Product::where('user_id', Auth::id())
                ->where('status', 'published')->count(),
            'pending' => Product::where('user_id', Auth::id())
                ->where('status', 'pending')->count(),
            'draft' => Product::where('user_id', Auth::id())
                ->where('status', 'draft')->count(),
        ];

        return view('seller.products.index', compact(
            'products',
            'categories',
            'stats'
        ));
    }

    /**
     * Show the product creation form.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store a new product.
     * We'll add validation and attribute/image saving after confirming
     * the related table structures.
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category_id' => [
            'required',
            'exists:categories,id',
        ],
        'price' => 'nullable|numeric|min:0',
        'currency' => 'required|string|max:10',
        'price_type' => 'required|string|max:30',
        'condition' => 'required|string|max:50',

        'county' => 'required|string|max:100',
        'town' => 'required|string|max:100',
        'area' => 'nullable|string|max:100',

        'contact_preferences' => 'nullable|array',
        'contact_preferences.*' => 'string|in:phone,whatsapp',

        'images' => 'required|array|min:1|max:5',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

        'attributes' => 'nullable|array',
    ]);

    $category = Category::where('is_active', true)
        ->findOrFail($request->category_id);

    // Get attributes belonging to this category and its parents.
    $attributes = $category->getAllAttributes();

    // Validate category-specific attribute values.
    $attributeRules = [];

    foreach ($attributes as $attribute) {
        $field = "attributes.{$attribute->id}";

        $rules = [];

        if ($attribute->input_type === 'checkbox') {
            $rules[] = $attribute->is_required ? 'required' : 'nullable';
            $rules[] = 'array';
        } else {
            $rules[] = $attribute->is_required ? 'required' : 'nullable';
        }

        switch ($attribute->input_type) {
            case 'number':
                $rules[] = 'numeric';

                $validation = $attribute->validation_rules ?? [];

                if (isset($validation['min'])) {
                    $rules[] = 'min:' . $validation['min'];
                }

                if (isset($validation['max'])) {
                    $rules[] = 'max:' . $validation['max'];
                }
                break;

            case 'select':
            case 'radio':
                $options = $attribute->options ?? [];

                if (!empty($options)) {
                    $rules[] = Rule::in($options);
                }
                break;

            case 'checkbox':
                $options = $attribute->options ?? [];

                if (!empty($options)) {
                    $attributeRules["{$field}.*"] = [
                        Rule::in($options),
                    ];
                }
                break;

            case 'email':
                $rules[] = 'email';
                break;

            case 'url':
                $rules[] = 'url';
                break;

            case 'date':
                $rules[] = 'date';
                break;

            default:
                $rules[] = 'string';

                $validation = $attribute->validation_rules ?? [];

                if (isset($validation['min'])) {
                    $rules[] = 'min:' . $validation['min'];
                }

                if (isset($validation['max'])) {
                    $rules[] = 'max:' . $validation['max'];
                }
                break;
        }

        $attributeRules[$field] = $rules;
    }

    $request->validate($attributeRules);

    $storedFiles = [];

    try {
        DB::transaction(function () use (
            $request,
            $attributes,
            &$storedFiles
        ) {
            $product = Product::create([
                'user_id' => Auth::id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $this->generateSlug($request->title),
                'description' => $request->description,
                'price' => $request->price,
                'currency' => $request->currency,
                'price_type' => $request->price_type,
                'condition' => $request->condition,
                'status' => 'pending',
                'county' => $request->county,
                'town' => $request->town,
                'area' => $request->area,
                'contact_preferences' => $request->contact_preferences ?? [],
            ]);

            // Save category attribute values.
            $submittedAttributes = $request->input('attributes', []);

            foreach ($attributes as $attribute) {
                $value = $submittedAttributes[$attribute->id] ?? null;

                if ($value === null || $value === '') {
                    continue;
                }

                $valueData = [
                    'category_attribute_id' => $attribute->id,
                    'value_text' => null,
                    'value_number' => null,
                    'value_boolean' => null,
                    'value_json' => null,
                ];

                switch ($attribute->input_type) {
                    case 'number':
                        $valueData['value_number'] = $value;
                        break;

                    case 'checkbox':
                        $valueData['value_json'] = array_values((array) $value);
                        break;

                    default:
                        $valueData['value_text'] = $value;
                        break;
                }

                $product->attributeValues()->create($valueData);
            }

            // Save product images.
            foreach ($request->file('images', []) as $index => $image) {
                $path = $image->store(
                    'products/' . $product->id,
                    'public'
                );

                $storedFiles[] = $path;

                $product->images()->create([
                    'image_path' => $path,
                    'disk' => 'public',
                    'alt_text' => $product->title,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                    'size_bytes' => $image->getSize(),
                    'mime_type' => $image->getMimeType(),
                ]);
            }
        });
    } catch (\Throwable $e) {
        foreach ($storedFiles as $path) {
            Storage::disk('public')->delete($path);
        }

        throw $e;
    }

    return redirect()
        ->route('seller.products.index')
        ->with('success', 'Your product has been submitted for review.');
}

    /**
     * Display one of the seller's products.
     */
   public function show(Product $product)
{
    $product = $this->sellerProduct($product)
        ->with([
            'category',
            'images',
            'primaryImage',
            'attributeValues.categoryAttribute',
        ])
        ->firstOrFail();

    return view('seller.products.show', compact('product'));
}

    /**
     * Show the edit form.
     */
    public function edit(Product $product)
    {
        $product = $this->sellerProduct($product)
            ->with(['category', 'images', 'attributeValues'])
            ->firstOrFail();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('seller.products.edit', compact(
            'product',
            'categories'
        ));
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product)
    {
        $product = $this->sellerProduct($product)->firstOrFail();

        // Implementation follows after confirming the product
        // attribute-value and image table structures.
    }

    /**
     * Soft-delete a seller's own product.
     */
    public function destroy(Product $product)
    {
        $product = $this->sellerProduct($product)->firstOrFail();

        $product->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Reusable ownership-scoped query.
     */
    private function sellerProduct(Product $product)
    {
        return Product::where('user_id', Auth::id())
            ->whereKey($product->getKey());
    }

    private function generateSlug(string $title): string
{
    $slug = Str::slug($title);
    $originalSlug = $slug;
    $counter = 1;

    while (Product::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $counter++;
    }

    return $slug;
}
}