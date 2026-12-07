<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\County;
use App\Models\SubCounty;
use App\Models\Ward;
use App\Models\Area;

class LocationController extends Controller
{
    private function models()
    {
        return [
            'county' => County::class,
            'subcounty' => SubCounty::class,
            'ward' => Ward::class,
            'area' => Area::class,
        ];
    }

    public function index(Request $request)
    {
        $type = $request->get('type', 'county');

        abort_unless(array_key_exists($type, $this->models()), 404);

        $counties = County::withCount('subCounties')
            ->orderBy('name')
            ->paginate(15, ['*'], 'counties_page');

        $subCounties = SubCounty::with('county')
            ->withCount('wards')
            ->orderBy('name')
            ->paginate(15, ['*'], 'subcounties_page');

        $wards = Ward::with('subCounty.county')
            ->withCount('areas')
            ->orderBy('name')
            ->paginate(15, ['*'], 'wards_page');

        $areas = Area::with('ward.subCounty.county')
            ->orderBy('name')
            ->paginate(15, ['*'], 'areas_page');

        return view('admin.locations.index', compact(
            'type',
            'counties',
            'subCounties',
            'wards',
            'areas'
        ));
    }

    public function store(Request $request)
    {
        $type = $request->input('type');

        abort_unless(array_key_exists($type, $this->models()), 404);

        $rules = [
            'county' => [
                'name' => 'required|string|max:100|unique:counties,name',
                'code' => 'nullable|string|max:20|unique:counties,code',
            ],
            'subcounty' => [
                'county_id' => 'required|exists:counties,id',
                'name' => 'required|string|max:100',
            ],
            'ward' => [
                'sub_county_id' => 'required|exists:sub_counties,id',
                'name' => 'required|string|max:100',
            ],
            'area' => [
                'ward_id' => 'required|exists:wards,id',
                'name' => 'required|string|max:100',
            ],
        ];

        $data = $request->validate($rules[$type]);

        $model = $this->models()[$type];

        $model::create($data);

        return back()->with('success', ucfirst($type) . ' added successfully.');
    }

    public function update(Request $request, string $type, int $id)
    {
        abort_unless(array_key_exists($type, $this->models()), 404);

        $model = $this->models()[$type];

        $location = $model::findOrFail($id);

        $rules = [
            'county' => [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('counties', 'name')->ignore($id),
                ],
                'code' => [
                    'nullable',
                    'string',
                    'max:20',
                    Rule::unique('counties', 'code')->ignore($id),
                ],
            ],
            'subcounty' => [
                'county_id' => 'required|exists:counties,id',
                'name' => 'required|string|max:100',
            ],
            'ward' => [
                'sub_county_id' => 'required|exists:sub_counties,id',
                'name' => 'required|string|max:100',
            ],
            'area' => [
                'ward_id' => 'required|exists:wards,id',
                'name' => 'required|string|max:100',
            ],
        ];

        $data = $request->validate($rules[$type]);

        $location->update($data);

        return back()->with('success', ucfirst($type) . ' updated successfully.');
    }

    public function destroy(string $type, int $id)
    {
        abort_unless(array_key_exists($type, $this->models()), 404);

        $model = $this->models()[$type];

        $location = $model::findOrFail($id);

        // Prevent deleting locations that have children.
        $hasChildren = match ($type) {
            'county' => $location->subCounties()->exists(),
            'subcounty' => $location->wards()->exists(),
            'ward' => $location->areas()->exists(),
            default => false,
        };

        if ($hasChildren) {
            return back()->with(
                'error',
                'This location has associated locations. Remove or reassign them first.'
            );
        }

        $location->delete();

        return back()->with('success', ucfirst($type) . ' deleted successfully.');
    }
}
