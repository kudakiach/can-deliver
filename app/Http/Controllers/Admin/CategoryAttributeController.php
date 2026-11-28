<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryAttributeController extends Controller
{
    private array $inputTypes = [
        'text',
        'textarea',
        'number',
        'select',
        'radio',
        'checkbox',
        'date',
        'email',
        'url',
    ];

    public function index(Category $category)
    {
        $attributes = $category->attributes()
            ->withCount([])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        $stats = [
            'total' => $category->attributes()->count(),
            'active' => $category->attributes()->where('is_active', true)->count(),
            'required' => $category->attributes()->where('is_required', true)->count(),
            'filterable' => $category->attributes()->where('is_filterable', true)->count(),
        ];

        return view('admin.categories.attributes.index', compact(
            'category',
            'attributes',
            'stats'
        ));
    }

    public function create(Category $category)
    {
        return view('admin.categories.attributes.create', [
            'category' => $category,
            'inputTypes' => $this->inputTypes,
        ]);
    }

    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('category_attributes', 'slug')
                    ->where('category_id', $category->id),
            ],
            'input_type' => ['required', Rule::in($this->inputTypes)],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:100'],
            'validation_rules' => ['nullable', 'array'],
            'validation_rules.*' => ['nullable', 'string', 'max:100'],
            'is_required' => ['nullable', 'boolean'],
            'is_filterable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validationRules = array_filter(
            $request->input('validation_rules', []),
            fn ($value) => $value !== null && $value !== ''
        );

        $options = $this->cleanArray($validated['options'] ?? []);
        $rules = $this->cleanArray($validated['validation_rules'] ?? []);

        if (in_array($validated['input_type'], ['select', 'radio', 'checkbox']) && empty($options)) {
            return back()
                ->withInput()
                ->withErrors(['options' => 'Add at least one option for this input type.']);
        }

        $category->attributes()->create([
    'name' => $request->name,
    'slug' => $request->slug,
    'input_type' => $request->input_type,
    'options' => $options,
    'validation_rules' => $validationRules,
    'is_required' => $request->boolean('is_required'),
    'is_filterable' => $request->boolean('is_filterable'),
    'is_active' => $request->boolean('is_active'),
    'sort_order' => $request->sort_order ?? 0,
]);

        return redirect()
            ->route('admin.categories.attributes.index', $category)
            ->with('success', 'Attribute created successfully.');
    }

    public function edit(Category $category, CategoryAttribute $attribute)
    {
        $attribute = $category->attributes()->findOrFail($attribute->id);

        return view('admin.categories.attributes.edit', [
            'category' => $category,
            'attribute' => $attribute,
            'inputTypes' => $this->inputTypes,
        ]);
    }

    public function update(
        Request $request,
        Category $category,
        CategoryAttribute $attribute
    ) {
        $attribute = $category->attributes()->findOrFail($attribute->id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('category_attributes', 'slug')
                    ->where('category_id', $category->id)
                    ->ignore($attribute->id),
            ],
            'input_type' => ['required', Rule::in($this->inputTypes)],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:100'],
            'validation_rules' => ['nullable', 'array'],
            'validation_rules.*' => ['nullable', 'string', 'max:100'],
            'is_required' => ['nullable', 'boolean'],
            'is_filterable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $options = $this->cleanArray($validated['options'] ?? []);
        $rules = $this->cleanArray($validated['validation_rules'] ?? []);

        if (in_array($validated['input_type'], ['select', 'radio', 'checkbox']) && empty($options)) {
            return back()
                ->withInput()
                ->withErrors(['options' => 'Add at least one option for this input type.']);
        }

        $attribute->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'input_type' => $validated['input_type'],
            'options' => $options ?: null,
            'validation_rules' => $rules ?: null,
            'is_required' => $request->boolean('is_required'),
            'is_filterable' => $request->boolean('is_filterable'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.categories.attributes.index', $category)
            ->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Category $category, CategoryAttribute $attribute)
    {
        $attribute = $category->attributes()->findOrFail($attribute->id);

        $attribute->delete();

        return back()->with('success', 'Attribute deleted successfully.');
    }

    public function toggleStatus(Category $category, CategoryAttribute $attribute)
    {
        $attribute = $category->attributes()->findOrFail($attribute->id);

        $attribute->update([
            'is_active' => !$attribute->is_active,
        ]);

        return back()->with('success', 'Attribute status updated.');
    }

    private function cleanArray(array $items): array
    {
        return collect($items)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn ($item) => trim($item))
            ->values()
            ->all();
    }
}
