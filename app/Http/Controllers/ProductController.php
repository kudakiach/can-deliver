<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;


use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    /**
     * List hpublished products with search and filters.
     */
    #[Middleware('permission:products.view')]
 public function index()
    {
        
    $products = Product::published()
    ->with(['category', 'user', 'images'])
    ->latest()
    ->paginate(15);
        return view('products.index', compact(
            'products',
        ));
    }

    public function create()
{
    $categories = Category::whereNull('parent_id')
        ->where('is_active', true)
        ->with(['children' => function ($query) {
            $query->where('is_active', true);
        }])
        ->get();

    return view('seller.products.create', compact('categories'));
}

public function categoryAttributes(Category $category)
{
    abort_unless($category->is_active, 404);

    $attributes = $category->getAllAttributes()
        ->map(function ($attribute) {
            return [
                'id' => $attribute->id,
                'name' => $attribute->name,
                'slug' => $attribute->slug,
                'input_type' => $attribute->input_type,
                'options' => $attribute->options ?? [],
                'validation_rules' => $attribute->validation_rules ?? [],
                'is_required' => $attribute->is_required,
            ];
        })
        ->values();

    return response()->json($attributes);
}

    /**
     * Show a single product.
     */
    public function show($id)
    {
        $product = Product::published()
            ->with([
                'category.parent',
                'user:id,name',
                'images',
                'attributeValues.categoryAttribute',
            ])
            ->findOrFail($id);

        $product->incrementViews();

        return view('products.show', compact('product'));
    }

    // public function show(string $slug)
    // {
    //     $product = Product::published()
    //         ->with([
    //             'category.parent',
    //             'user',
    //             'images',
    //             'attributeValues.categoryAttribute',
    //         ])
    //         ->where('slug', $slug)
    //         ->firstOrFail();

    //     $product->incrementViews();

    //     return view('products.show', compact('product'));
    // }

    

    /**
     * Create a product listing.
     */
    #[Middleware('permission:products.create')]
    public function store(Request $request)
    {
    

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'price' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'price_type' => [
                'required',
                Rule::in(['fixed', 'negotiable', 'free', 'contact']),
            ],
            'condition' => [
                'required',
                Rule::in(['new', 'used', 'refurbished']),
            ],
            'county' => [
                'required',
                'string',
                'max:100',
            ],
            'town' => [
                'required',
                'string',
                'max:100',
            ],
            'area' => [
                'nullable',
                'string',
                'max:150',
            ],
            'contact_preferences' => [
                'nullable',
                'array',
            ],
            'contact_preferences.phone' => [
                'nullable',
                'boolean',
            ],
            'contact_preferences.chat' => [
                'nullable',
                'boolean',
            ],
            'images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'images.*' => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120',
            ],
            'attributes' => [
                'nullable',
                'array',
            ],
        ]);

        $category = Category::where('is_active', true)
            ->findOrFail($validated['category_id']);

        $attributes = $category->getAllAttributes()
            ->where('is_active', true);

        $this->validateAttributes(
            $validated['attributes'] ?? [],
            $attributes
        );

        $product = DB::transaction(function () use (
            $request,
            $validated,
            $category,
            $attributes
        ) {
            $product = Product::create([
                'user_id' => $request->user()->id,
                'category_id' => $category->id,
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title'])
                    . '-' . Str::lower(Str::random(6)),
                'description' => $validated['description'],
                'price' => $validated['price'] ?? null,
                'currency' => 'KES',
                'price_type' => $validated['price_type'],
                'condition' => $validated['condition'],
                'status' => 'pending',
                'county' => $validated['county'],
                'town' => $validated['town'],
                'area' => $validated['area'] ?? null,
                'contact_preferences' =>
                    $validated['contact_preferences'] ?? [
                        'phone' => true,
                        'chat' => true,
                    ],
                'views_count' => 0,
            ]);

            $this->saveAttributes(
                $product,
                $validated['attributes'] ?? [],
                $attributes
            );

            return $product;
        });

        try {
            $this->uploadImagesToProduct(
                $request,
                $product
            );
        } catch (\Throwable $e) {
            // Remove the newly created listing if image upload fails.
            $product->delete();

            throw $e;
        }

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Product submitted for review.',
        //     'data' => $product->load([
        //         'category',
        //         'images',
        //         'attributeValues.categoryAttribute',
        //     ]),
        // ], 201);
        return view('products.show', compact('product'));
    }

    /**
     * Update an existing listing.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'nullable|numeric|min:0',
            'price_type' => [
                'sometimes',
                'required',
                Rule::in(['fixed', 'negotiable', 'free', 'contact']),
            ],
            'county' => 'sometimes|required|string|max:100',
            'town' => 'sometimes|required|string|max:100',
            'area' => 'nullable|string|max:150',
            'contact_preferences' => 'nullable|array',
            'attributes' => 'sometimes|array',
        ]);

        $category = $product->category;
        $attributes = $category->getAllAttributes()
            ->where('is_active', true);

        if (array_key_exists('attributes', $validated)) {
            $this->validateAttributes(
                $validated['attributes'],
                $attributes
            );
        }

        DB::transaction(function () use (
            $product,
            $validated,
            $attributes
        ) {
            $product->fill(
                collect($validated)->except('attributes')->all()
            );

            // Editing a listing sends it back for review.
            $product->status = 'pending';
            $product->published_at = null;
            $product->save();

            if (array_key_exists('attributes', $validated)) {
                $product->attributeValues()->delete();

                $this->saveAttributes(
                    $product,
                    $validated['attributes'],
                    $attributes
                );
            }
        });

       return view('products.show', compact('product'));

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Product updated and submitted for review.',
        //     'data' => $product->fresh([
        //         'category',
        //         'images',
        //         'attributeValues.categoryAttribute',
        //     ]),
        // ]);
    }

    /**
     * Delete a product.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('delete', $product);

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }

    /**
     * Get authenticated user's listings.
     */
    public function myProducts(Request $request)
    {
        $products = Product::where(
            'user_id',
            $request->user()->id
        )
            ->with(['category', 'images'])
            ->latest()
            ->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Upload images for a product.
     */
    public function uploadImages(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $request->validate([
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $this->uploadImagesToProduct($request, $product);

        return response()->json([
            'success' => true,
            'message' => 'Images uploaded successfully.',
            'data' => $product->fresh('images'),
        ]);
    }

    /**
     * Delete a product image.
     */
    public function deleteImage($id, $imageId)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $image = $product->images()->findOrFail($imageId);

        Storage::disk($image->disk)->delete($image->image_path);

        $wasPrimary = $image->is_primary;

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $product->images()
                ->orderBy('sort_order')
                ->first();

            $nextImage?->update(['is_primary' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product image deleted.',
        ]);
    }

    /**
     * Change listing status.
     */
    public function updateStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['sold', 'archived']),
            ],
        ]);

        $product->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product status updated.',
            'data' => $product,
        ]);
    }

    /**
     * Validate category-specific attributes.
     */
    private function validateAttributes(
        array $submitted,
        $categoryAttributes
    ): void {
        $allowedIds = $categoryAttributes->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        foreach ($submitted as $attributeId => $value) {
            if (!in_array((string) $attributeId, $allowedIds, true)) {
                throw ValidationException::withMessages([
                    "attributes.$attributeId" =>
                        'This attribute does not belong to the selected category.',
                ]);
            }
        }

        foreach ($categoryAttributes as $attribute) {
            if (
                $attribute->is_required &&
                !array_key_exists((string) $attribute->id, $submitted) &&
                !array_key_exists($attribute->id, $submitted)
            ) {
                throw ValidationException::withMessages([
                    "attributes.{$attribute->id}" =>
                        "{$attribute->name} is required.",
                ]);
            }

            if (!array_key_exists((string) $attribute->id, $submitted)
                && !array_key_exists($attribute->id, $submitted)) {
                continue;
            }

            $value = $submitted[$attribute->id]
                ?? $submitted[(string) $attribute->id];

            if ($value === null || $value === '') {
                continue;
            }

            $this->validateAttributeValue($attribute, $value);
        }
    }

    /**
     * Validate an individual attribute value.
     */
    private function validateAttributeValue(
        CategoryAttribute $attribute,
        mixed $value
    ): void {
        switch ($attribute->input_type) {
            case 'number':
                if (!is_numeric($value)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "{$attribute->name} must be numeric.",
                    ]);
                }
                break;

            case 'boolean':
                if (!in_array($value, [true, false, 0, 1, '0', '1'], true)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "{$attribute->name} must be true or false.",
                    ]);
                }
                break;

            case 'select':
                if (!in_array($value, $attribute->options ?? [], true)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "Invalid option for {$attribute->name}.",
                    ]);
                }
                break;

            case 'multi_select':
                if (!is_array($value)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "{$attribute->name} must be an array.",
                    ]);
                }

                $invalid = array_diff(
                    $value,
                    $attribute->options ?? []
                );

                if (!empty($invalid)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "Invalid options for {$attribute->name}.",
                    ]);
                }
                break;

            default:
                if (!is_string($value)) {
                    throw ValidationException::withMessages([
                        "attributes.{$attribute->id}" =>
                            "{$attribute->name} must be text.",
                    ]);
                }
        }
    }

    /**
     * Save dynamic attribute values.
     */
    private function saveAttributes(
        Product $product,
        array $submitted,
        $categoryAttributes
    ): void {
        foreach ($submitted as $attributeId => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $attribute = $categoryAttributes->firstWhere(
                'id',
                (int) $attributeId
            );

            if (!$attribute) {
                continue;
            }

            $data = [
                'category_attribute_id' => $attribute->id,
                'value_text' => null,
                'value_number' => null,
                'value_boolean' => null,
                'value_json' => null,
            ];

            switch ($attribute->input_type) {
                case 'number':
                    $data['value_number'] = $value;
                    break;

                case 'boolean':
                    $data['value_boolean'] = (bool) $value;
                    break;

                case 'multi_select':
                    $data['value_json'] = $value;
                    break;

                default:
                    $data['value_text'] = $value;
                    break;
            }

            $product->attributeValues()->create($data);
        }
    }

    // /**
    //  * Upload images and save their database records.
    //  */
    // private function uploadImages(
    //     Request $request,
    //     Product $product
    // ): void {
    //     if ($request->hasFile('images')) {
    //         $this->uploadImagesToProduct($request, $product);
    //     }
    // }

    private function uploadImagesToProduct(
        Request $request,
        Product $product
    ): void {
        $existingCount = $product->images()->count();
        $files = $request->file('images', []);

        if ($existingCount + count($files) > 10) {
            throw ValidationException::withMessages([
                'images' => 'A listing cannot have more than 10 images.',
            ]);
        }

        foreach ($files as $index => $file) {
            $path = $file->store('products', 'public');

            $product->images()->create([
                'image_path' => $path,
                'disk' => 'public',
                'alt_text' => $product->title,
                'is_primary' => $existingCount === 0 && $index === 0,
                'sort_order' => $existingCount + $index + 1,
                'size_bytes' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
        }
    }






/**
 * Admin/moderator: Approve a listing.
 */
public function approve($id)
{
    $this->authorize('approve', Product::class);

    $product = Product::findOrFail($id);

    $product->update([
        'status' => 'published',
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
        'published_at' => now(),
        'rejection_reason' => null,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Product approved successfully.',
        'data' => $product->fresh(),
    ]);
}

/**
 * Admin/moderator: Reject a listing.
 */
public function reject(Request $request, $id)
{
    $this->authorize('reject', Product::class);

    $validated = $request->validate([
        'rejection_reason' => 'required|string|max:1000',
    ]);

    $product = Product::findOrFail($id);

    $product->update([
        'status' => 'rejected',
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
        'published_at' => null,
        'rejection_reason' => $validated['rejection_reason'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Product rejected successfully.',
        'data' => $product->fresh(),
    ]);
}

}
